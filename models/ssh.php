<?php
require_once __DIR__ . '/../libs/env.php';

// Definir detalhes da conexão SSH
$usuario_ssh = getenv('USER_SSH');
$ip_servidor_ssh = getenv('HOST_SSH');
$senha_ssh = getenv('PASS_SSH');

$dir_mp3 = getenv('DIR_MP3');
?>

