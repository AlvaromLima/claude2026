<?php
    session_start();
    require 'dbcon.php';
    require 'function_System.php';

    // DEFINE O FUSO HORARIO COMO O HORARIO DE BRASILIA
    date_default_timezone_set('America/Sao_Paulo');

    $nivel   = $_SESSION["nivel_acesso"];
	$supResp = $_SESSION["id_usuario"];
    $supAux = $_SESSION["supervisor_responsavel"];

    // CRIA UMA VARIAVEL E ARMAZENA A HORA ATUAL DO FUSO-HORÀRIO DEFINIDO (BRASÍLIA)
    $agora = date('Ymd_His', time());

    if(isset($_POST['relatorio']))
    {

        $dataInicio = $_POST['DataInicio'];
        $dataFim    = $_POST['DataFim'];

        $query = "SELECT
                    up.id_user,
                    u.ramal AS `Ramal`,
                    DATE(up.data_pausa) AS data_pausa,
                    CONCAT(
                        SUBSTRING_INDEX(u.name, ' ', 1), ' ',
                        SUBSTRING_INDEX(u.name, ' ', -1)
                    ) AS nome_agente,
                    SEC_TO_TIME(SUM(CASE WHEN p.id = 1 THEN TIME_TO_SEC(STR_TO_DATE(up.tempo_pausa, '%H:%i:%s')) ELSE 0 END)) AS `Hold`,
                    SEC_TO_TIME(SUM(CASE WHEN p.id = 2 THEN TIME_TO_SEC(STR_TO_DATE(up.tempo_pausa, '%H:%i:%s')) ELSE 0 END)) AS `Pausa 10 Min`,
                    SEC_TO_TIME(SUM(CASE WHEN p.id = 3 THEN TIME_TO_SEC(STR_TO_DATE(up.tempo_pausa, '%H:%i:%s')) ELSE 0 END)) AS `Pausa 20 Min`,
                    SEC_TO_TIME(SUM(CASE WHEN p.id = 4 THEN TIME_TO_SEC(STR_TO_DATE(up.tempo_pausa, '%H:%i:%s')) ELSE 0 END)) AS `Pausa Almoco`,
                    SEC_TO_TIME(SUM(CASE WHEN p.id = 5 THEN TIME_TO_SEC(STR_TO_DATE(up.tempo_pausa, '%H:%i:%s')) ELSE 0 END)) AS `Registro de Atendimento`,
                    SEC_TO_TIME(SUM(CASE WHEN p.id = 6 THEN TIME_TO_SEC(STR_TO_DATE(up.tempo_pausa, '%H:%i:%s')) ELSE 0 END)) AS `Feedback`,
                    SEC_TO_TIME(SUM(CASE WHEN p.id = 7 THEN TIME_TO_SEC(STR_TO_DATE(up.tempo_pausa, '%H:%i:%s')) ELSE 0 END)) AS `Banheiro/Agua`,
                    SEC_TO_TIME(SUM(CASE WHEN p.id = 8 THEN TIME_TO_SEC(STR_TO_DATE(up.tempo_pausa, '%H:%i:%s')) ELSE 0 END)) AS `Treinamento`,
                    SEC_TO_TIME(SUM(TIME_TO_SEC(STR_TO_DATE(up.tempo_pausa, '%H:%i:%s')))) AS total_pausa
                  FROM
                    user_pausa up
                  JOIN
                    pausa p ON up.tipo = p.id
                  JOIN
                    `user` u ON up.id_user = u.id
                  WHERE
                    DATE(up.data_pausa) >= ? AND DATE(up.data_pausa) <= ? ";
        
        $types  = "ss";
        if ($nivel == '3' && $supAux == '0') {
            $query .= " AND u.supervisor_responsavel = ?";
            $types .= "i";
        }
        
        $query .= 
               "GROUP BY
                    up.id_user,
                    u.ramal,
                    u.name,
                    DATE(up.data_pausa)
                ORDER BY
                    DATE(up.data_pausa), up.id_user;";

        $stmt = mysqli_prepare($con, $query);
        if ($nivel == '3' && $supAux == '0') {
            mysqli_stmt_bind_param(
                $stmt,
                $types,
                $dataInicio,
                $dataFim,
                $supResp                
            );
        }else{
            mysqli_stmt_bind_param(
                $stmt,
                $types,
                $dataInicio,
                $dataFim                
            );
        }    
      
        mysqli_stmt_execute($stmt);

        /* bind dos campos retornados */
        mysqli_stmt_bind_result(
            $stmt,
            $idUser,
            $ramal,
            $dataPausa,
            $agente,
            $hold,
            $p10min,
            $p20min,
            $pAlmoco,
            $reg_atendido,
            $feedback,
            $banAgua,
            $treinamento,
            $totPausa
        );

        header( 'Content-type: application/csv' );   
        header( 'Content-Disposition: attachment; filename=pausa_'.$agora.'.csv' );   
        header( 'Content-Transfer-Encoding: binary' );
        header( 'Pragma: no-cache');

        $out = fopen( 'php://output', 'w' );
        $fields = array('Ramal', 'Atendente', 'Hold', 'PAUSA 10 MINUTOS', 'PAUSA 20 MINUTOS', 'PAUSA ALMOÇO', 'REGISTRO DE ATENDIMENTO', 'FEEDBACK', 'BANHEIRO/AGUA','TREINAMENTO', 'TOTAL'); // CSV column headings
        fputcsv($out, $fields, ';');

        while (mysqli_stmt_fetch($stmt))
        {
            $campo = array($ramal, 
                           $agente,
                           $hold, 
                           $p10min, 
                           $p20min, 
                           $pAlmoco, 
                           $reg_atendido, 
                           $feedback, 
                           $banAgua, 
                           $treinamento, 
                           $totPausa);
            fputcsv( $out, $campo, ";");
        }

      	mysqli_stmt_close($stmt);
        fclose( $out );
        mysqli_close($con);

    }    

    function somarTemposDaTabela($tempos) {
        $timer = 0;
        foreach ($tempos as $tempo) {
            // Separar horas, minutos e segundos
            list($horas, $minutos, $segundos) = explode(':', $tempo);

            // Converter para int (segundos totais)
            $tempo_int = ($horas * 3600) + ($minutos * 60) + $segundos;

            $timer += $tempo_int;
        }
    
        // Converter int de volta para HH:MM:SS
        $horas_convertidas = floor($timer / 3600);
        $minutos_convertidos = floor(($timer % 3600) / 60);
        $segundos_convertidos = $timer % 60;

        $tempo_convertido = sprintf('%02d:%02d:%02d', $horas_convertidas, $minutos_convertidos, $segundos_convertidos);
        return $tempo_convertido;

    }

?>
