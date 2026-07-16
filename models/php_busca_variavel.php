<?php
	session_start();
	require 'dbcon.php';

    $uniqueid_new = $_POST['variable'];

	// Faz o select do banco
	$stmt = mysqli_prepare(
        $con_d,
        "SELECT DISTINCT uniqueid,datahora,queuename,agentname,event,info1,info2 
		 FROM distribution_callflow WHERE uniqueid = ?;"
    );

	mysqli_stmt_bind_param($stmt, "s", $uniqueid_new);
    mysqli_stmt_execute($stmt);

	$json = '[';

	/* bind dos campos retornados */
	mysqli_stmt_bind_result(
		$stmt,
		$uniqueid,
		$datahora,
		$queuename,
		$agentname,
		$event,
		$info1,
		$info2
	);

	while (mysqli_stmt_fetch($stmt))
	{
		$segundos = 0;
		if ($event == 'CONNECT'){
			$segundos = $info1;
		}
		if ($event == 'COMPLETEAGENT' || $event == 'COMPLETECALLER' || $event == 'ABANDON'){
			$segundos = $info1 + $info2;
		}

		$date_aux = date( 'd/m/Y' , strtotime( $datahora ) );
		$hora_aux = substr($datahora,10,9);

		$evento = '';
		switch ( $event ){
			case 'DID':
				$evento = 'ENTROU NA FILA';
				break;
			case 'ENTERQUEUE':
				$evento = 'FILA';
				break;
			case 'CONNECT':
				$evento = 'CONECTOU';
				break;
			case 'COMPLETECALLER':
				$evento = 'CLIENTE DESLIGOU';
				break;
			case 'COMPLETEAGENT':
				$evento = 'OPERADOR DESLIGOU';
				break;
			case 'ABANDON':
				$evento = 'CLIENTE ABANDONOU';
				break;
			default:
				$evento = $event;
				break;
		}
		
		// Faz o select do banco
		$stmt2 = mysqli_prepare(
			$con,
			"SELECT protocolo 
			 FROM tabulacao WHERE uniqueid = ?;"
		);

		mysqli_stmt_bind_param($stmt2, "s", $uniqueid);
		mysqli_stmt_execute($stmt2);
		mysqli_stmt_bind_result($stmt2, $protocolo);
		mysqli_stmt_fetch($stmt2);
		mysqli_stmt_close($stmt2);
	
		$json .= '{"Data":"' . $date_aux.' '.$hora_aux
			. '","QueueName":"' . $queuename
			. '","Event":"' . $evento
			. '","AgentName":"' . $agentname
			. '","Info1":"' . $info1
			. '","Info2":"' . $info2
			. '","Seconds":"' . $segundos 
			. '","Protocolo":"'. $protocolo . '"},';

	}

	mysqli_close($con_d);
	mysqli_close($con);
	$json_final_callflow = rtrim($json, ",");
	$json_final_callflow .= "]";

	echo mysqli_stmt_num_rows($stmt)."-".$json_final_callflow;
	mysqli_stmt_close($stmt);

?>