<?php
session_start();

require 'dbcon.php';
require '../libs/ECCP.class.php';
require 'fila_ami.php';

// Recebendo a variável JavaScript enviada pelo AJAX
if (isset($_POST['tipo'])) {
    $tipo = $_POST['tipo'];

    $ramal = $_SESSION["ramal"];
    $fila = $_SESSION["fila"];
    $nivel = $_SESSION["nivel_acesso"];
    $eccp_password = $_SESSION["eccp_password"];  // Para teste tem que comentar esse linha

    //verifica se pode usar o eccp - pausa pelo its
    $query = "SELECT count(*) as total FROM eccp WHERE flag_eccp is not null";
    $result_eccp = mysqli_query($con, $query);
    $dados_eccp = mysqli_fetch_array($result_eccp);
    $eccp = $dados_eccp["total"];

    if ($nivel=='9' && $eccp==1){
        //somente atendente que tem ramal
        if ($fila!='' && $ramal!=''){
            pausanafila($fila, $ramal, $eccp_password, $tipo);
        }
    }

    echo 'ok';

}
?>
