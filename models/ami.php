<?php
require_once __DIR__ . '/../libs/env.php';

//Usado na fila_ami.php
$host_ami = getenv('HOST_AMI');
$port_ami = getenv('PORT_AMI');
$dbname_ami = getenv('DBNAME_AMI');
$user_ami = getenv('USER_AMI');
$pass_ami = getenv('PASS_AMI');
?>