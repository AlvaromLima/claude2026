<?php
session_start();

require 'models/dbcon.php';
require 'models/dbcon_asternic.php';
require 'libs/ECCP.class.php';
require 'models/fila_ami.php';

/* =========================================
   Segurança: só entra aqui após 2FA
========================================= */

if (!isset($_SESSION['2fa_login'])) {
    header("Location: index.html");
    exit;
}

/* =========================================
   🔔 AVISO DE TROCA DE SENHA (NOVO)
========================================= */
$mostrarAvisoTroca = false;
$diasAviso = 0;

if (!empty($_SESSION['aviso_troca_senha'])) {
    $mostrarAvisoTroca = true;
    $diasAviso = (int) $_SESSION['aviso_troca_senha'];
    unset($_SESSION['aviso_troca_senha']);
}

/* =========================================
   Busca dados do usuário novamente
========================================= */
$idUser = (int) $_SESSION['2fa_user_id'];

// remove controle 2FA
unset($_SESSION['2fa_user_id']);
unset($_SESSION['2fa_login']);

$stmt = mysqli_prepare(
    $con,
    "SELECT id, name, password, ramal, nivel_acesso,
           matricula, fila, supervisor_responsavel
     FROM user
     WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $idUser);
mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result(
    $stmt,
    $idUser,
    $name,
    $password,
    $ramal,
    $nivelAcesso,
    $matricula,
    $fila,
    $supervisorResponsavel
);

if (!mysqli_stmt_fetch($stmt)) {
    session_destroy();
    header("Location: index.html");
    exit;
}

mysqli_stmt_close($stmt);

/* =========================================
   IP do usuário
========================================= */
if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ip_do_usuario = $_SERVER['HTTP_X_FORWARDED_FOR'];
} else {
    $ip_do_usuario = $_SERVER['REMOTE_ADDR'];
}

/* =========================================
   Sessão definitiva
========================================= */
$_SESSION["id_usuario"]   = $idUser;
$_SESSION["nome_usuario"] = stripslashes($name);
$_SESSION["senha"]        = $password;
$_SESSION["nivel_acesso"] = $nivelAcesso;
$_SESSION["ramal"]        = $ramal;
$_SESSION["matricula"]    = $matricula;
$_SESSION["fila"]         = $fila;
$_SESSION["supervisor_responsavel"] = $supervisorResponsavel;

/* =========================================
   ECCP / FILA
========================================= */
$nacesso = $nivelAcesso;
$adicionaFila = '';

$query = "SELECT count(*) as total FROM eccp WHERE flag_eccp is not null";
$result_eccp = mysqli_query($con, $query);
$dados_eccp = mysqli_fetch_array($result_eccp);
$eccp = $dados_eccp["total"];

if ($nacesso == '9' && $eccp == 1) {

    $stmt = mysqli_prepare(
        $con_asternic,
        "SELECT eccp_password, name FROM agent WHERE number = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $ramal);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result($stmt,$eccp_pass,$nome_eccp);

    if(mysqli_stmt_fetch($stmt)){
        $_SESSION["nome_usuario_eccp"]=stripslashes($nome_eccp);
        $_SESSION["eccp_password"]=$eccp_pass;
    }
    mysqli_stmt_close($stmt);

    if ($fila != '' && $ramal != '') {
        adicionarnafila($fila, $ramal);
        $adicionaFila = 'S';
    }
}

/* =========================================
   Grava login
========================================= */
$stmt = mysqli_prepare(
    $con,
    "INSERT INTO user_login
            (id_user, datahoralogin, ip, eccp)
     VALUES (?, CURRENT_TIMESTAMP, ?, ?);"
);
$eccp = ($adicionaFila === 'S') ? 'S' : null;

mysqli_stmt_bind_param(
    $stmt, 
    "iss", 
    $idUser,
    $ip_do_usuario,
    $eccp
);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

/* =========================================
   Movimentos
========================================= */
if ($adicionaFila == 'S') {

    $stmt = mysqli_prepare(
        $con,
        "SELECT 1 FROM movimentos
         WHERE DATE(data_movimento) = CURRENT_DATE
         AND fila = ?
         AND ramal = ?
         LIMIT 1"
    );

    mysqli_stmt_bind_param(
        $stmt, 
        "ss", 
        $fila,
        $ramal);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result($stmt, $existe);
    $registroExiste = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if ($registroExiste) {
        $stmt = mysqli_prepare(
            $con,
            "UPDATE movimentos
                SET data_movimento = CURRENT_TIMESTAMP,
                   status = 'Disponivel'
             WHERE DATE(data_movimento) = CURRENT_DATE
             AND fila = ?
             AND ramal = ?"
        );
    } else {
        $stmt = mysqli_prepare(
            $con,
            "INSERT INTO movimentos
                (data_movimento, fila, ramal, status)
             VALUES (CURRENT_TIMESTAMP, ?, ?, 'Disponivel')"
        );
    }
    mysqli_stmt_bind_param(
        $stmt, 
        "ss", 
        $fila,
        $ramal);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

/* =========================================
   Programa inicial
========================================= */
$stmt = mysqli_prepare(
    $con,
    "SELECT p.nome_programa
     FROM nivel_programa np
     JOIN programa p ON p.id = np.id_programa
     WHERE p.status = 'S'
     AND programa_inicial = 'S'
     AND id_nivel = ?;"
);

mysqli_stmt_bind_param(
    $stmt, 
    "s", 
    $nacesso);
mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result($stmt,$programa);
if(mysqli_stmt_fetch($stmt)){
    $redirectFinal="views/layout/".$programa;
}else{
    $redirectFinal="views/layout/dashboard.php";
}
mysqli_stmt_close($stmt);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<?php if ($mostrarAvisoTroca): ?>
<script>
    if (confirm('Sua senha expira em <?= $diasAviso ?> dia(s). Deseja trocar agora?')) {
        window.location.href = "views/layout/troca-senha.php";
    } else {
        window.location.href = '<?= $redirectFinal ?>';
    }
</script>
<?php else: ?>
<script>
    window.location.href = '<?= $redirectFinal ?>';
</script>
<?php endif; ?>

</body>
</html>
<?php

exit;
