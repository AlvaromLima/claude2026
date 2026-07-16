<?php
require 'models/dbcon.php';
require 'libs/Email2FA.php';
require 'libs/password_compat/password.php';

session_start();

/* ===============================
   Funções auxiliares (mantidas)
================================ */
function senhaEhHash($senha) {
    return preg_match('/^\$2[aby]\$/', $senha);
}

function precisaTrocarSenha($senhaBanco, $dataUltimaTroca) {
    if (!senhaEhHash($senhaBanco)) return true;
    if (empty($dataUltimaTroca)) return true;

    $ultima = new DateTime($dataUltimaTroca);
    $agora  = new DateTime();
    return $ultima->diff($agora)->days >= 30;
}

/* ===============================
   Dados do formulário
================================ */
$login = isset($_POST["Email"]) ? trim($_POST["Email"]) : false;
$senha = isset($_POST["Password"]) ? trim($_POST["Password"]) : false;

if (!$login || !$senha) {
    echo "<script>alert('Informe login e senha');location.href='index.html';</script>";
    session_destroy();
    exit;
}

/* ===============================
   Consulta usuário
================================ */
$stmt = mysqli_prepare(
    $con,
    "SELECT id, name, password, nivel_acesso,
           data_ultima_troca, enviar_email
    FROM user
    WHERE email = ?;"
);

mysqli_stmt_bind_param($stmt, "s", $login);
mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result(
    $stmt,
    $idUser,
    $name,
    $senhaBanco,
    $nivelAcesso,
    $dataTroca,
    $enviarEmail
);

if (!mysqli_stmt_fetch($stmt)) {
    echo "<script>alert('Login inválido');location.href='index.html';</script>";
    session_destroy();
    exit;
}

mysqli_stmt_close($stmt);

/* ===============================
   Validação da senha
================================ */
if (senhaEhHash($senhaBanco)) {
    if (!password_verify($senha, $senhaBanco)) {
        echo "<script>alert('Senha inválida');location.href='index.html';</script>";
        session_destroy();
        exit;
    }
} else {
    if ($senha !== $senhaBanco) {
        echo "<script>alert('Senha inválida');location.href='index.html';</script>";
        session_destroy();
        exit;
    }
}

/* ===============================
   Aviso simples de troca de senha
================================ */
if ($dataTroca != '') {
    $dataTrocaTS = strtotime($dataTroca);
    $expiraTS = strtotime("+30 days", $dataTrocaTS);
    $diasRestantes = floor(($expiraTS - time()) / 86400);

    if ($diasRestantes <= 10) {
        $_SESSION['aviso_troca_senha'] = true;
        $_SESSION['dias_restantes']    = $diasRestantes;
        $_SESSION['trocar_senha_user'] = $idUser;
        $_SESSION['nome_usuario']      = $name;
    }
}

/* ===============================
   Força troca de senha
================================ */
if (precisaTrocarSenha($senhaBanco, $dataTroca)) {
    $_SESSION['trocar_senha_user'] = $idUser;
    $_SESSION['nome_usuario']      = $name;
    header("Location: views/layout/troca-senha.php");
    exit;
}

/* =====================================================
   🔐 AQUI ENTRA O 2FA POR E-MAIL (NOVA PARTE)
===================================================== */
if ($nivelAcesso!='9' && $enviarEmail=='S'){
    // gera código
    $codigo = gerarCodigo2FA_54();
    $expira = date('Y-m-d H:i:s', strtotime('+10 minutes'));

    // grava no banco
    $stmt = mysqli_prepare(
        $con,
        "INSERT INTO user_2fa (id_user, codigo, expira_em)
         VALUES (?, ?, ?);"
    );
    mysqli_stmt_bind_param(
        $stmt, 
        "iss", 
        $idUser,
        $codigo,
        $expira);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // envia e-mail
    $enviado = enviarCodigoEmail($login, $codigo);

    if ($enviado){
        // guarda dados temporários
        $_SESSION['2fa_user_id'] = $idUser;
        $_SESSION['2fa_login']   = $login;

        // 👉 NÃO cria sessão definitiva aqui
        header("Location: views/layout/verifica-codigo.php");
        exit;
    }
}

// guarda dados temporários
$_SESSION['2fa_user_id'] = $idUser;
$_SESSION['2fa_login']   = $login;

header("Location: login_final.php");
exit;
