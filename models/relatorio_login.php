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

        $query = "SELECT DATE_FORMAT(up.data_pausa, '%d/%m/%Y') as ".'"Data",'.
                        "(case when ul.ip = '::1' then '127.0.0.1' else ul.ip end) as ".'"IP",'.
                        "ul.datahoralogin as ".'"Logado",'.
                        "ul.datahoralogout as ".'"Deslogado",'.
                        "u.ramal as ".'"Ramal",'.
                        "u.name as ".'"Atendente",'.
                        "DATE_FORMAT(up.data_pausa, '%H:%i:%s') as ".'"Hora",'. 
                        "up.tempo_pausa as ".'"Tempo",'. 
                        "p.descricao as ".'"Pausa" '.
                 "FROM user_login ul 
                  JOIN user u ON u.id = ul.id_user  
                  JOIN user_pausa up ON ul.id_user = up.id_user
                  JOIN pausa p ON up.tipo  = p.id 
                  WHERE DATE(datahoralogin) >= ? 
                  AND DATE(datahoralogin) <= ?
                  AND DATE(ul.datahoralogin) = DATE(up.data_pausa)
                  AND ((datahoralogout is null  
                        AND up.data_pausa >= datahoralogin) 
                        OR 
                        (datahoralogout is not null 
                        AND up.data_pausa >= datahoralogin
                        AND up.data_pausa <= datahoralogout))";

        $types  = "ss";
        if ($nivel == '3' && $supAux == '0') {
            $query .= " AND u.supervisor_responsavel = ?";
            $types .= "i";
        }

        $query .= " ORDER BY u.name,up.data_pausa;";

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
            $data,
            $ip,
            $logado,
            $deslogado,
            $ramal,
            $atendente,
            $hora,
            $tempo,
            $pausa
        );

        header( 'Content-type: application/csv' );   
        header( 'Content-Disposition: attachment; filename=login_'.$agora.'.csv' );   
        header( 'Content-Transfer-Encoding: binary' );
        header( 'Pragma: no-cache');

        $out = fopen( 'php://output', 'w' );

        $fields = array('Data', 'IP', 'Logado em', 'Deslogado em','Ramal', 'Atendente', 'Descricao Pausa', 'Inicio Pausa', 'Final Pausa', 'Tempo de Pausa'); // CSV column headings
        fputcsv($out, $fields, ';');

        $atendente_aux = '';
        $tempoTB = '';
        $descPausa = '';
        $horaPausa = '';
        $tempoPausa = '';
        $tempos = array();

        while (mysqli_stmt_fetch($stmt))
        {
            if ($atendente_aux!=$atendente){
                if (count($tempos) > 0) {
                    $resultado_total = somarTemposDaTabela($tempos);
                    $campo = array('', '', '', '', '', 'Total Pausa', '', '', '', $resultado_total);
                    fputcsv( $out, $campo, ";");
                    $tempoTB = gmdate('H:i:s', strtotime( $deslogado ) - strtotime( $logado ) - strtotime( $resultado_total ) );
                    $campo = array('', '', '', '', '', 'Tempo Trabalhado', '', '', '', gmdate('H:i:s', strtotime($tempoTB)));
                    fputcsv( $out, $campo, ";");
                    //limpando o array $tempos
                    $tempos = array();
                }    
                $descPausa = '';
                $horaPausa = '';
                $tempoPausa = '';
                $atendente_aux = $atendente;
                $logado = $logado;
                $deslogado = ($deslogado == '') ? $deslogado : gmdate('H:i:s', strtotime($deslogado. ' -3 hours'));
                $tempoIP = gmdate('H:i:s', strtotime( $hora ) - strtotime( $tempo ) );
                $campo = array($data, $ip, gmdate('H:i:s', strtotime( $logado. ' -3 hours')), $deslogado, $ramal, $atendente, $pausa, $tempoIP, $hora, $tempo);
                fputcsv( $out, $campo, ";");
                // Adicionando os tempos usando array_push
                array_push($tempos, gmdate('H:i:s', strtotime($tempo. ' -3 hours')));
            }else{
                $atendente_aux = $atendente;
                $logado = $logado;
                $deslogado = ($deslogado == '') ? $deslogado : gmdate('H:i:s', strtotime($deslogado. ' -3 hours'));
                $tempoIP = gmdate('H:i:s', strtotime( $hora ) - strtotime( $tempo ) );
                if ($pausa != $descPausa && $hora != $horaPausa && $tempo != $tempoPausa){
                    $descPausa = $pausa;
                    $horaPausa = $hora;
                    $tempoPausa = $tempo;
                    $campo = array('', '', '', '', '', '', $pausa, $tempoIP, $hora, $tempo);
                    fputcsv( $out, $campo, ";");
                    // Adicionando os tempos usando array_push
                    array_push($tempos, gmdate('H:i:s', strtotime($tempo. ' -3 hours')));
                }
            }    
            
            if (count($tempos) > 0) {
                $resultado_total = somarTemposDaTabela($tempos);
                $campo = array('', '', '', '', '', 'Total Pausa', '', '', '', $resultado_total);
                fputcsv( $out, $campo, ";");
                $tempoTB = gmdate('H:i:s', strtotime( $deslogado ) - strtotime( $logado ) - strtotime( $resultado_total ) );
                $campo = array('', '', '', '', '', 'Tempo Trabalhado', '', '', '', gmdate('H:i:s', strtotime($tempoTB)));
                fputcsv( $out, $campo, ";");
            }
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
