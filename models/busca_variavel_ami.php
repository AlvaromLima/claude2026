<?php
session_start();

require 'dbcon.php';
require '../libs/ECCP.class.php';
require 'fila_ami.php';

// Recebendo a variável JavaScript enviada pelo AJAX
if (isset($_POST['tipo'])) {
    $tipoAux = $_POST['tipo'];
    list($parte1, $parte2) = explode('-', $tipoAux);
    // Converte para o tipo correto, se necessário
    $tipo = (int)$parte1;
    $ocupado = filter_var($parte2, FILTER_VALIDATE_BOOLEAN);

    $ramal = $_SESSION["ramal"];
    $fila = $_SESSION["fila"];
    $nivel = $_SESSION["nivel_acesso"];
    $eccp_password = $_SESSION["eccp_password"];
    $id_user = $_SESSION["id_usuario"];

    $tempo = '';
    $descricao = '';
    $numero_pausa_dia = 1;

    //busca na tabela o tempo da pausa para iniciar o cronometro em ordem decrescente 
    $stmt = mysqli_prepare(
        $con,
        "SELECT tempo, descricao FROM pausa where id = ?;"
    );
    mysqli_stmt_bind_param($stmt,"i", $tipo);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $tempo, $descricao);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if($tempo==''){
        $tempo = 0;
        if ($tipo=='10'){      //pausa 10 minutos 
            $tempo = 10;  
        }elseif ($tipo=='11'){ //pausa 20 minutos
            $tempo = 20;
        }elseif ($tipo=='7'){  //Almoço
            $tempo = 60;
        }elseif ($tipo=='8'){  //Lanche
            $tempo = 30;
        }
    }

    //busca na tabela user_pausa o numero de pausa que o usuario ja fez no dia corrente
    $stmt = mysqli_prepare(
        $con,
        "SELECT COUNT(*) FROM user_pausa where id_user = ? and date(data_pausa) = current_date;"
    );

    mysqli_stmt_bind_param($stmt,"i", $id_user);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $total_pausas);
    mysqli_stmt_fetch($stmt);
    $numero_pausa_dia = $total_pausas + 1;
    mysqli_stmt_close($stmt);

    //sera feita a pausa caso o atendente não estiver ocupado
    if (!$ocupado||$numero_pausa_dia==1){
		//grava na tabela audit o inicio da pausa
        $stmt = mysqli_prepare(
            $con,
            "INSERT INTO audit (id_user, id_pausa, data_pausa_inicio) 
             VALUES (?, ?, CURRENT_TIMESTAMP);"
        );
        mysqli_stmt_bind_param(
            $stmt, 
            "ii", 
            $id_user,
            $tipo
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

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
    }

    $ocup = (!$ocupado) ? "false" : "true";

    echo '***json====> [{"fila":"'.$fila.
            '","ramal":"'.$ramal.
            '","eccp_password":"'.$eccp_password.
            '","pausa":"'.$tipo.
            '","descricao":"'.$descricao.
            '","numero_pausa_dia":'.$numero_pausa_dia.
            ',"ocupado":"'.$ocup.
            '","tempo":'.$tempo.'}]';

}
?>
