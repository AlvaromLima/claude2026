<?php
require_once __DIR__ . '/../libs/env.php';

// Banco callcenter
$host_a   = getenv('DB_HOST_ASTERNIC');
$port_a   = getenv('DB_PORT_ASTERNIC');
$dbname_a = getenv('DB_NAME_ASTERNIC_CALLCENTER');
$user_a   = getenv('DB_USER_ASTERNIC');
$pass_a   = getenv('DB_PASS_ASTERNIC');

$con_asternic = mysqli_connect($host_a,$user_a,$pass_a,$dbname_a);

if(mysqli_connect_errno()){
    echo('Connection Failed: '.mysqli_connect_error());
}

$dbname_b = getenv('DB_NAME_ASTERNIC_CDRDB');
$con_asternic_b = mysqli_connect($host_a,$user_a,$pass_a,$dbname_b);

if(mysqli_connect_errno()){
    echo('Connection Failed: '.mysqli_connect_error());
}

$dbname_stats = getenv('DB_NAME_ASTERNIC_QSTATS');
$con_asternic_stats = mysqli_connect($host_a,$user_a,$pass_a,$dbname_stats);

if(mysqli_connect_errno()){
    echo('Connection Failed: '.mysqli_connect_error());
}

?>
