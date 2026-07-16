<?php
    session_start();
    require 'dbcon.php';

    // DEFINE O FUSO HORARIO COMO O HORARIO DE BRASILIA
    date_default_timezone_set('America/Sao_Paulo');

    // CRIA UMA VARIAVEL E ARMAZENA A HORA ATUAL DO FUSO-HORÀRIO DEFINIDO (BRASÍLIA)
    $agora = date('Ymd_His', time());

    if(isset($_POST['relatorio']))
    {

        $dataInicio = $_POST['DataInicio'];
        $dataFim    = $_POST['DataFim'];
        $HoraInicio = $_POST['HoraInicio'];
        $HoraFinal = $_POST['HoraFim'];
   
        if  ( $_SESSION["nivel_acesso"] != 9 ){
            $query = "SELECT u.name as ".'"Operador",'.
                            "t.telefone as ".'"Telefone",'.
                            "t.protocolo as ".'"Protocolo",'.
                            "t.nome as ".'"Cliente",'. 
                            "DATE_FORMAT(t.data_tabulacao, '%d/%m/%Y') as ".'"Data Tabulacao",'. 
                            "t.hora_tabulacao as ".'"Hora Tabulacao",'. 
                            "t.opcao_tabulacao as ".'"Tabulacao",'.
                            "p.descricao".'"Descricao da Tabulacao",'.
                            "t.descricao as ".'"Descricao do Atendimento" '.
                     "FROM tabulacao t 
                      INNER JOIN user u ON t.user_id = u.id 
                      INNER JOIN tipo_tabulacao p ON t.opcao_tabulacao = p.id "; 
            $query.= "WHERE t.data_tabulacao >= ? AND t.data_tabulacao <= ?
                        AND t.hora_tabulacao >= ? AND t.hora_tabulacao <= ?
                      ORDER BY u.name, t.data_tabulacao, t.hora_tabulacao;";
            $stmt = mysqli_prepare($con, $query);

            mysqli_stmt_bind_param(
                $stmt, 
                'ssss', 
                $dataInicio, 
                $dataFim, 
                $HoraInicio,
                $HoraFinal);
        }else{             
            $query = "SELECT u.name as ".'"Operador",'.
                            "t.telefone as ".'"Telefone",'.
                            "t.protocolo as ".'"Protocolo",'.
                            "t.nome as ".'"Cliente",'. 
                            "DATE_FORMAT(t.data_tabulacao, '%d/%m/%Y') as ".'"Data Tabulacao",'. 
                            "t.hora_tabulacao as ".'"Hora Tabulacao",'. 
                            "t.opcao_tabulacao as ".'"Tabulacao",'.
                            "p.descricao".'"Descricao da Tabulacao",'.
                            "t.descricao as ".'"Descricao do Atendimento" '.
                     "FROM tabulacao t 
                      INNER JOIN user u ON t.user_id = u.id 
                      INNER JOIN tipo_tabulacao p ON t.opcao_tabulacao = p.id "; 
            $query.= "WHERE u.id = ?
                      AND t.data_tabulacao >= ? AND t.data_tabulacao <= ?
                      AND t.hora_tabulacao >= ? AND t.hora_tabulacao <= ?
                      ORDER BY u.name, t.data_tabulacao, t.hora_tabulacao;";
            $stmt = mysqli_prepare($con, $query);
            $idUser = $_SESSION["id_usuario"];

            mysqli_stmt_bind_param(
                $stmt, 
                'issss',
                $idUser, 
                $dataInicio, 
                $dataFim, 
                $HoraInicio,
                $HoraFinal);
        }          

        mysqli_stmt_execute($stmt);
        
        /* bind dos campos retornados */
        mysqli_stmt_bind_result(
            $stmt,
            $operador,
            $telefone,
            $protocolo,
            $cliente,
            $data_tabulacao,
            $hora_tabulacao,
            $tabulacao,
            $descricaoTab,
            $descricaoAte
        );

        header( 'Content-type: application/csv' );   
        header( 'Content-Disposition: attachment; filename=tabulacao_'.$agora.'.csv' );   
        header( 'Content-Transfer-Encoding: binary' );
        header( 'Pragma: no-cache');

        $out = fopen( 'php://output', 'w' );

        // Cabeçalhos do CSV
        $fields = ['Operador', 'Telefone', 'Protocolo', 'Data Tabulacao', 'Hora Tabulacao', 'Tabulacao', 'Descricao da Tabulacao', 'Descricao do Atendimento'];
        fputcsv($out, $fields, ';');

        // Dados do CSV
        while (mysqli_stmt_fetch($stmt))
        {
            $campo = [
                $operador,
                $telefone,
                $protocolo,
                $data_tabulacao,
                $hora_tabulacao,
                $tabulacao,
                $descricaoTab,
                $descricaoAte
            ];

            fputcsv($out, $campo, ';');
        }

        mysqli_stmt_close($stmt);
        fclose( $out );
        mysqli_close($con);
    }    

?>
