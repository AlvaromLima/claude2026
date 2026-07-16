<?php
	session_start();
	require 'dbcon.php';

    $dta = $_POST['data'];
    $agente = $_POST['agente'];

	// Cria um objeto DateTime a partir do formato dd/mm/yyyy
	$data = DateTime::createFromFormat('d/m/Y', $dta);

	// Formata a data no formato yyyy-mm-dd
	$dataFormatada = $data->format('Y-m-d');

	$stmt = mysqli_prepare(
        $con_d,
        "SELECT * FROM agent_detail 
		 WHERE DATE(datahoje) = ? AND agente LIKE ?
		 ORDER BY data,evento desc;"
    );

	$agenteLike = "%" . $agente . "%";

	mysqli_stmt_bind_param($stmt, "ss", $dataFormatada, $agenteLike);
    mysqli_stmt_execute($stmt);

	/* bind dos campos retornados */
	mysqli_stmt_bind_result(
		$stmt,
		$datahoje,
		$fila,
		$agente_db,
		$evento_db,
		$data,
		$duracao
	);

	$json = '[';

	while (mysqli_stmt_fetch($stmt))
	{

		$evento = '';
		switch ( $evento_db ){
			case 'FAILED':
				$evento = 'FALHA';
				break;
			case 'START PAUSE':
				$evento = 'INICIO DA PAUSA';
				break;
			case 'END SESSION':
				$evento = 'FIM DA SESSÃO';
				break;
			case 'END PAUSE':
				$evento = 'FIM DA PAUSA';
				break;
			case 'REJECT':
				$evento = 'REJEITADO';
				break;
			case 'END CALL COMPLETECALLER':
				$evento = 'CLIENTE DESLIGOU';
				break;
			case 'END CALL COMPLETEAGENT':
				$evento = 'OPERADOR DESLIGOU';
				break;
			case 'START SESSION':
				$evento = 'INICIO DA SESSÃO';
				break;
			case 'START CALL':
				$evento = 'INICIO DA CHAMADA';
				break;
			case 'COMPUTED START PAUSE':
				$evento = 'COMPUTADO O INICIO DA PAUSA';
				break;
			default:
				$evento = $evento_db;
				break;
		}

		$json .= '{"DataHoje":"' . $datahoje
			. '","Fila":"' . $fila
			. '","Agente":"' . $agente_db
			. '","Evento":"' . $evento
			. '","Data":"' . $data
			. '","Duracao":"' . $duracao
			. '"},';

	}

    mysqli_stmt_close($stmt);
	$json_final_download = rtrim($json, ",");
	$json_final_download .= "]";

	echo $json_final_download;

?>