<?php
require_once __DIR__ . '/../libs/env.php';

// DEFINE O FUSO HORARIO COMO O HORARIO DE BRASILIA
date_default_timezone_set('America/Sao_Paulo');

// Banco principal
$host   = getenv('DB_HOST');
$port   = getenv('DB_PORT');
$dbname = getenv('DB_NAME');
$user   = getenv('DB_USER');
$pass   = getenv('DB_PASS');

// Banco dashboard
$dbname_d = getenv('DB_DASHBOARD_NAME');

// Variáveis adicionais
$user_operacao        = getenv('USER_OPERACAO');
$password_operacao    = getenv('PASS_OPERACAO');
$autenticacao_operacao = getenv('AUTH_OPERACAO');

// senha padrao user
$user_padrao  = getenv('PASS_PUSER');

// url geral
$url_sistema = getenv('URL_SISTEMA');

// Pasta de gravacoes
$dir_downloads  = getenv('DIR_DOWNLOADS');
$url_gravacoes  = getenv('URL_GRAVACOES');

//url socket
$url_socket     = getenv('URL_SOCKET');

//url status ramal
$url_status_ramal = getenv('URL_STATUS_RAMAL');

$con = mysqli_connect($host,  $user, $pass , $dbname);
if(mysqli_connect_errno()){
    echo('Connection Failed: '.mysqli_connect_error());
}
mysqli_set_charset($con, "utf8mb4"); // Define o conjunto de caracteres para UTF-8

$con_d = mysqli_connect($host,  $user, $pass , $dbname_d);
if(mysqli_connect_errno()){
    echo('Connection Failed: '.mysqli_connect_error());
}
mysqli_set_charset($con_d, "utf8mb4"); // Define o conjunto de caracteres para UTF-8

?>
