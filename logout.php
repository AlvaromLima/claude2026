<?php
// Conexão com o banco de dados
require 'models/dbcon.php';
require 'libs/ECCP.class.php';
require 'models/fila_ami.php';

session_start();

$stmt = mysqli_prepare(
    $con,
    "SELECT eccp from user_login ul 
     WHERE DATE(datahoralogin) BETWEEN CURRENT_DATE - INTERVAL 1 DAY AND CURRENT_DATE  
     AND datahoralogout is null 
     AND id_user=?;"
);

mysqli_stmt_bind_param($stmt, "i", $_SESSION["id_usuario"]);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $eccp);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if ($_SESSION["nivel_acesso"]=='9' && $eccp=='S'){
    if ($_SESSION["fila"]!='' && $_SESSION["ramal"]!=''){
        removerdafila($_SESSION["fila"],$_SESSION["ramal"]);
        
        //Atualiza a tabela de movimentos dos agentes usado no realtime
        $stmt = mysqli_prepare(
            $con,
            "UPDATE movimentos
                SET data_movimento=CURRENT_TIMESTAMP,
                    telefone=0, 
                    status='Deslogado'
            WHERE date(data_movimento) = CURRENT_DATE
            AND fila=? 
            AND ramal=?;"
        );
        mysqli_stmt_bind_param(
            $stmt, 
            "ss",   
            $_SESSION["fila"],
            $_SESSION["ramal"]);
        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

    }
} 

$motivo = '';
if (isset($_POST['logout_sistema'])) {
    $motivo = 'Deslogado do microsip';
}

if (!isset($_SESSION["id_usuario"])) {
    exit;
}

$stmt = mysqli_prepare(
    $con,
    "UPDATE user_login
        SET datahoralogout = CURRENT_TIMESTAMP,
            motivo = ?
     WHERE id_user = ?
     AND DATE(datahoralogin) BETWEEN CURRENT_DATE - INTERVAL 1 DAY AND CURRENT_DATE
     AND datahoralogout IS NULL;"
);

if ($motivo == '') {
    $motivo = null;
}

mysqli_stmt_bind_param($stmt, "si", $motivo, $_SESSION["id_usuario"]);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

//Fechando os bancos
mysqli_close($con);
mysqli_close($con_d);

session_destroy();

header("Location: index.html");
?>
