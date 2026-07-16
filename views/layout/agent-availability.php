<?php
    require '../../models/dbcon.php';
    require '../../models/function_System.php';

    // Monta csv qdo é clicado no botão na tela 
    // If form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){

        $dtaInicio = $_GET['DataInicio'];
        $dtaFinal =  $_GET['DataFim'];

        // CRIA UMA VARIAVEL E ARMAZENA A HORA ATUAL DO FUSO-HORÀRIO DEFINIDO (BRASÍLIA)
        $agora = date('Ymd_His', time());

        $tligacoes_atendidas = 0;
        $tfailed = 0;
        $tduracao_sessao = 0;
        $tduracao_pausa = 0;
        $tsessoes = 0;
        $tpausas = 0;
        $ttempo_conversando = 0;
        $twrapup_time = 0; 
        $thold_time = 0;
        $tperc_session = 0.00;
        $taht = 0.00;
        $tperc_pausado = 0.00;
        $tfailed_out = 0;
        $trejected = 0;

        header( 'Content-type: application/csv' );   
        header( 'Content-Disposition: attachment; filename=agent_availability_'.$agora.'.csv' );   
        header( 'Content-Transfer-Encoding: binary' );
        header( 'Pragma: no-cache');

        $out = fopen( 'php://output', 'w' );
        $fields = array('Data', 'Agente', 'Ligacoes Atendidas', 'Failed', 'Duracao da Sessao', 'Duracao da Pausa', 'Sessoes', 'Pausas', 'Tempo conversando', 'Wrapup time', 'Hold time', '% Session', 'AHT', '% Pausado', 'Failed Out', 'Rejected'); // CSV column headings
        fputcsv($out, $fields, ';');

        $campo = array();

        // Faz o select do banco
        $stmt = mysqli_prepare(
            $con_d,
            "SELECT * FROM agent_availability 
             WHERE DATE(datahora) >= ?
             AND DATE(datahora) <= ?
             GROUP BY agent;"
        );

        mysqli_stmt_bind_param($stmt, "ss", $dtaInicio, $dtaFinal);
        mysqli_stmt_execute($stmt);

        /* bind dos campos retornados */
        mysqli_stmt_bind_result(
            $stmt,
            $id,
            $datahora,
            $agent,
            $ligacoes_atendidas,
            $failed,
            $duracao_sessao,
            $duracao_pausa,
            $sessoes,
            $pausas,
            $tempo_conversando,
            $wrapup_time,
            $hold_time,
            $perc_session,
            $aht,
            $perc_pausado,
            $failed_out,
            $rejected,
            $tempo_ocioso
        );

        while (mysqli_stmt_fetch($stmt))
        {
            $date_aux = date( 'd/m/Y' , strtotime( $datahora ) );

            $campo = array($date_aux, 
                           $agent, 
                           number_format($ligacoes_atendidas,0,",","."), 
                           number_format($failed,0,",","."), 
                           gmdate("H:i:s",$duracao_sessao), 
                           gmdate("H:i:s",$duracao_pausa), 
                           $sessoes, 
                           $pausas, 
                           gmdate("H:i:s",$tempo_conversando), 
                           gmdate("H:i:s",$wrapup_time), 
                           gmdate("H:i:s",$hold_time), 
                           number_format($perc_session,2,",",".")."%", 
                           gmdate("H:i:s",$aht), 
                           number_format($perc_pausado,2,",",".")."%", 
                           number_format($failed_out,0,",","."), 
                           number_format($rejected,0,",","."));
            fputcsv($out, $campo, ';');

            $tligacoes_atendidas += $ligacoes_atendidas;
            $tfailed += $failed;                                                 
            $tduracao_sessao += $duracao_sessao;
            $tduracao_pausa += $duracao_pausa;
            $tsessoes += $sessoes;
            $tpausas += $pausas;
            $ttempo_conversando += $tempo_conversando;
            $twrapup_time += $wrapup_time;
            $thold_time += $hold_time;
            $tperc_session += $perc_session;
            $taht += $aht;
            $tperc_pausado += $perc_pausado;
            $tfailed_out += $failed_out;                                                 
            $trejected += $rejected;                                                 

        }

        //Linha de Totais no csv
        $campo = array('Total', '', 
                        number_format($tligacoes_atendidas,0,",","."), 
                        number_format($tfailed,0,",","."), 
                        formatarSegundosParaHora($tduracao_sessao), 
                        formatarSegundosParaHora($tduracao_pausa), 
                        $tsessoes,
                        $tpausas, 
                        formatarSegundosParaHora($ttempo_conversando), 
                        formatarSegundosParaHora($twrapup_time), 
                        formatarSegundosParaHora($thold_time), 
                        number_format($tperc_session,2,",",".")."%", 
                        formatarSegundosParaHora($taht), 
                        number_format($tperc_pausado,2,",",".")."%",
                        number_format($tfailed_out,0,",","."), 
                        number_format($trejected,0,",","."));
        fputcsv( $out, $campo, ";");
        
        fclose( $out );
      	mysqli_stmt_close($stmt);
        mysqli_close($con_d);
        mysqli_close($con);

        exit();
    }    
?>

    <?php include ('../partials/head.php'); ?>

    <style>
        /* Estilos para a nova tabela */
        .novaTabela {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px; /* Margem superior para separar da tabela anterior */
        }

        .novaTabela th, .novaTabela td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        .novaTabela th {
            background-color: #f2f2f2;
        }

        /* Estilo específico para a primeira coluna da nova tabela */
        .novaTabela th:first-child,
        .novaTabela td:first-child {
            width: 200px; /* Largura da primeira coluna */
        }
    </style>    

        <div id="layoutSidenav_content"></div>
        <div class="container-fluid px-4">

            <?php
                 $dtaInicio = $_GET['DataInicio'];
                 $dtaFinal =  $_GET['DataFim'];

                 $dateI_aux = date( 'd/m/Y' , strtotime( $dtaInicio ) );
                 $dateF_aux = date( 'd/m/Y' , strtotime( $dtaFinal ) );

                 if (isset($_GET['pagina'])){
                     $pagina = $_GET['pagina'];
                 }else{
                     $pagina = 1;
                 }
             
                 $stmt = mysqli_prepare(
                     $con_d,
                     "SELECT COUNT(*) FROM agent_availability 
                      WHERE DATE(datahora) >= ?
                      AND DATE(datahora) <= ?;"
                 );

                 mysqli_stmt_bind_param($stmt, "ss", $dtaInicio, $dtaFinal);
                 mysqli_stmt_execute($stmt);
                 mysqli_stmt_bind_result($stmt, $total_registros_final);
                 mysqli_stmt_fetch($stmt);    
                 mysqli_stmt_close($stmt);

                 if ( $total_registros_final < 100){
                     $limite = 10;
                 }else{
                     $limite = $total_registros_final * 10 / 100;
                 }
                 $limite = intval($limite);
                 $num_pagina = ceil($total_registros_final/$limite);
             
                 $inicio = ($pagina * $limite) - $limite;

                 $stmt = mysqli_prepare(
                     $con_d,
                     "SELECT COUNT(*) FROM agent_availability  
                      WHERE DATE(datahora) >= ?
                      AND DATE(datahora) <= ? 
                      limit $limite offset $inicio;"
                 );

                 mysqli_stmt_bind_param($stmt, "ss", $dtaInicio, $dtaFinal);
                 mysqli_stmt_execute($stmt);
                 mysqli_stmt_bind_result($stmt, $total_registros);
                 mysqli_stmt_fetch($stmt);    
                 mysqli_stmt_close($stmt);
            ?>

            <div class="row">&nbsp;</div>
            <div class="row">
            <div class="row">&nbsp;</div>
                <form action="" method="post">
                    <h4 style="text-align: center;" class="display-6 focus-ring focus-ring-primary mt-4">Disponibilidade dos Agentes
                         <input type="submit" value="CSV" class="btn btn-primary float-end">
                    </h4>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr></tr>
                            </thead>
                            <tbody>
                                <tr>&nbsp;</tr>
                                <tr>
                                    <td style="text-align: left;"><label class="form-label">Agente:&nbsp;</label><input type="text" id="filtro_nome" placeholder="Filtrar por nome"></td>
                                    <td style="text-align: left;">
                                        <label class="form-label">Periodo:&nbsp;</label>
                                        <input type="text" name="dtaInicial" disabled value="<?php echo $dateI_aux; ?>">
                                        <label class="form-label">&nbsp;a&nbsp;</label>
                                        <input type="text" name="dtaFinal" disabled value="<?php echo $dateF_aux; ?>">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </form>
                
                <div class="col-md-12">
                    <div class="card">
                        <input type="hidden" name="dtaInicial" id="dtaInicial" value="<?php echo $dtaInicio; ?>">
                        <input type="hidden" name="dtaFinal" id="dtaFinal" value="<?php echo $dtaFinal; ?>">

                        <div class="card-body">
                            <table class="table table-bordered table-striped" id="tabela_clientes">
                                <thead>
                                    <tr>
                                        <th style="display: none;">Data</th>
                                        <th>Agente</th>
                                        <th>Ligações Atendidas</th>
                                        <th>Failed</th>
                                        <th>Duração da Sessão</th>
                                        <th>Duração da Pausa</th>
                                        <th>Sessões</th>
                                        <th>Pausas</th>
                                        <th>Tempo conversando</th>
                                        <th>Wrapup time</th>
                                        <th>Hold time</th>
                                        <th>% Session</th>
                                        <th>AHT</th>
                                        <th>% Pausado</th>
                                        <th>Failed Out</th>
                                        <th>Rejected</th>
                                        <th>Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                        $tligacoes_atendidas = 0;
                                        $tfailed = 0;
                                        $tduracao_sessao = 0;
                                        $tduracao_pausa = 0;
                                        $tsessoes = 0;
                                        $tpausas = 0;
                                        $ttempo_conversando = 0;
                                        $twrapup_time = 0; 
                                        $thold_time = 0;
                                        $tperc_session = 0.00;
                                        $taht = 0.00;
                                        $tperc_pausado = 0.00;
                                        $tfailed_out = 0;
                                        $trejected = 0;
                                        $tlimite = intval($limite);

                                        $stmt = mysqli_prepare(
                                            $con_d,
                                            "SELECT * FROM agent_availability 
                                             WHERE DATE(datahora) >= ?
                                             AND DATE(datahora) <= ?
                                             GROUP BY agent 
                                             limit $limite offset $inicio;"
                                        );

                                        mysqli_stmt_bind_param($stmt, "ss", $dtaInicio, $dtaFinal);
                                        mysqli_stmt_execute($stmt);
                                        
                                        /* bind dos campos retornados */
                                        mysqli_stmt_bind_result(
                                            $stmt,
                                            $id,
                                            $datahora,
                                            $agent,
                                            $ligacoes_atendidas,
                                            $failed,
                                            $duracao_sessao,
                                            $duracao_pausa,
                                            $sessoes,
                                            $pausas,
                                            $tempo_conversando,
                                            $wrapup_time,
                                            $hold_time,
                                            $perc_session,
                                            $aht,
                                            $perc_pausado,
                                            $failed_out,
                                            $rejected,
                                            $tempo_ocioso
                                        );

                                        $existe = false;
                                        while (mysqli_stmt_fetch($stmt))
                                        {
                                            $existe = true;
                                            $date_aux = date( 'd/m/Y' , strtotime( $datahora ) );
                                            $tligacoes_atendidas += $ligacoes_atendidas;
                                            $tfailed += $failed;                                                 
                                            $tduracao_sessao += $duracao_sessao;
                                            $tduracao_pausa += $duracao_pausa;
                                            $tsessoes += $sessoes;
                                            $tpausas += $pausas;
                                            $ttempo_conversando += $tempo_conversando;
                                            $twrapup_time += $wrapup_time;
                                            $thold_time += $hold_time;
                                            $tperc_session += $perc_session;
                                            $taht += $aht;
                                            $tperc_pausado += $perc_pausado;
                                            $tfailed_out += $failed_out;                                                 
                                            $trejected += $rejected;                                                 
                                            ?>
                                            <tr>
                                                <td style="display: none;"><?= $date_aux; ?></td>
                                                <td><?= $agent; ?></td>
                                                <td><?= number_format($ligacoes_atendidas,0,",","."); ?></td>
                                                <td><?= number_format($failed,0,",","."); ?></td>
                                                <td><?= gmdate("H:i:s",$duracao_sessao); ?></td>
                                                <td><?= gmdate("H:i:s",$duracao_pausa); ?></td>
                                                <td><?= $sessoes; ?></td>
                                                <td><?= $pausas; ?></td>
                                                <td><?= gmdate("H:i:s",$tempo_conversando); ?></td>
                                                <td><?= gmdate("H:i:s",$wrapup_time); ?></td>
                                                <td><?= gmdate("H:i:s",$hold_time); ?></td>
                                                <td><?= number_format($perc_session,2,",","."); ?>%</td>
                                                <td><?= gmdate("H:i:s",$aht); ?></td>
                                                <td><?= number_format($perc_pausado,2,",","."); ?>%</td>
                                                <td><?= number_format($failed_out,0,",","."); ?></td>
                                                <td><?= number_format($rejected,0,",","."); ?></td>
                                                <td><button onclick="exibirNovaTabela(this)" style="width: 5px; border: none;"><i class="fa fa-plus-square" style="color: #008CBA;" aria-hidden="true"></i></button></td>
                                            </tr>
                                        <?php
                                        }

                                        if ($existe){
                                        ?>
                                            <tr>
                                                <td>Total</td>
                                                <td></td>
                                                <td><?= number_format($tligacoes_atendidas,0,",","."); ?></td>
                                                <td><?= number_format($tfailed,0,",","."); ?></td>
                                                <td><?= formatarSegundosParaHora($tduracao_sessao); ?></td>
                                                <td><?= formatarSegundosParaHora($tduracao_pausa); ?></td>
                                                <td><?= $tsessoes; ?></td>
                                                <td><?= $tpausas; ?></td>
                                                <td><?= formatarSegundosParaHora($ttempo_conversando); ?></td>
                                                <td><?= formatarSegundosParaHora($twrapup_time); ?></td>
                                                <td><?= formatarSegundosParaHora($thold_time); ?></td>
                                                <td><?= number_format($tperc_session,2,",","."); ?>%</td>
                                                <td><?= formatarSegundosParaHora($taht); ?></td>
                                                <td><?= number_format($tperc_pausado,2,",","."); ?>%</td>
                                                <td><?= number_format($tfailed_out,0,",","."); ?></td>
                                                <td><?= number_format($trejected,0,",","."); ?></td>
                                                <td></td>
                                            </tr>
                                            <?php
                                        }else{
                                            echo "<h5> Nenhum Agente disponível para esse dia!!!</h5>";
                                        }
                                        mysqli_stmt_close($stmt);
                                    ?>
                                </tbody>
                            </table>

                        </div>
                        <?php
                            //Verificar a pagina anterior e posterior
                            $pagina_anterior = $pagina - 1;
                            $pagina_posterior = $pagina + 1;
                        ?>
                        <div class="col-md-6">
                            <nav class="d-lg-flex justify-content-lg-end dataTables_paginate paging_simple_numbers">
                                <ul class="pagination justify-content-lg-end" >
                                    <li>
                                        <?php
                                        if($pagina_anterior != 0){ ?>
                                            <a class="page-link" href="agent-availability.php?DataInicio=<?php echo $dtaInicio; ?>&DataFim=<?php echo $dtaFinal; ?>&pagina=<?php echo $pagina_anterior; ?>" aria-label="Previous">
                                                <span class="page-item" aria-hidden="true">&laquo;</span>
                                            </a>
                                        <?php }else{ ?>
                                            <span class="page-item" aria-hidden="true">&laquo;</span>
                                        <?php }  ?>
                                    </li>
                                    <?php 
                                        //Apresentar a paginacao
                                        for($i = 1; $i < $num_pagina + 1; $i++){ ?>
                                            <li class="page-item"><a class="page-link" href="agent-availability.php?DataInicio=<?php echo $dtaInicio; ?>&DataFim=<?php echo $dtaFinal; ?>&pagina=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                                    <?php } ?>
                                    <li>
                                        <?php
                                        if($pagina_posterior <= $num_pagina){ ?>
                                            <a class="page-link" href="agent-availability.php?DataInicio=<?php echo $dtaInicio; ?>&DataFim=<?php echo $dtaFinal; ?>&pagina=<?php echo $pagina_posterior; ?>" aria-label="Next">
                                                <span class="page-item" aria-hidden="true">&raquo;</span>
                                            </a>
                                        <?php }else{ ?>
                                            <span class="page-item" aria-hidden="true">&raquo;</span>
                                        <?php }  ?>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>    
                </div>
            </div>                            

            <?php include('../partials/footer.php'); ?>
            

    <script>

        function exibirNovaTabela(botao) {
            // Encontra a linha da tabela principal
            var linhaBotao = botao.parentNode.parentNode;

            var conteudoColunaData = linhaBotao.cells[0].innerHTML;
            var conteudoColunaAgente = linhaBotao.cells[1].innerHTML;
            console.log(conteudoColunaData);
            console.log(conteudoColunaAgente);

            $.ajax({
                type: 'POST',
                url: '../../models/php_busca_agente.php',
                data: {'data': conteudoColunaData,
                       'agente': conteudoColunaAgente 
                      },
                success: function(retorno) {
                    console.log("JSON:",retorno);
                    console.log(retorno.length);
                    
                    if (retorno.length<3){
                        alert("Não tem movimento para esse Agente!!!");
                    }else{
                        let obj = JSON.parse(retorno);

                        // Cria a nova tabela
                        var novaTabela = document.createElement("table");
                        novaTabela.className = "novaTabela";

                        // Cria o cabeçalho da nova tabela
                        var cabecalho = novaTabela.createTHead();
                        var linhaCabecalho = cabecalho.insertRow();
                        var th1 = document.createElement("th");
                        th1.textContent = "Data";
                        var th2 = document.createElement("th");
                        th2.textContent = "Fila";
                        var th3 = document.createElement("th");
                        th3.textContent = "Agente";
                        var th4 = document.createElement("th");
                        th4.textContent = "Evento";
                        var th5 = document.createElement("th");
                        th5.textContent = "Data";
                        var th6 = document.createElement("th");
                        th6.textContent = "Duração";
                        linhaCabecalho.appendChild(th1);
                        linhaCabecalho.appendChild(th2);
                        linhaCabecalho.appendChild(th3);
                        linhaCabecalho.appendChild(th4);
                        linhaCabecalho.appendChild(th5);
                        linhaCabecalho.appendChild(th6);
                        var novaLinha = linhaBotao.parentNode.insertRow(linhaBotao.rowIndex);

                        obj.forEach(function(row) {

                            var linha = novaTabela.insertRow();
                            var celula1 = linha.insertCell();
                            celula1.textContent = row.DataHoje;
                            var celula2 = linha.insertCell();
                            celula2.textContent = row.Fila;
                            var celula3 = linha.insertCell();
                            celula3.textContent = row.Agente;
                            var celula4 = linha.insertCell();
                            celula4.textContent = row.Evento;
                            var celula5 = linha.insertCell();
                            celula5.textContent = row.Data;
                            var celula6 = linha.insertCell();
                            celula6.textContent = row.Duracao;
                            novaLinha = linhaBotao.parentNode.insertRow(linhaBotao.rowIndex + 1);
                            
                        })

                        // Iterar sobre as linhas da tabela
                        for (var i = 1; i < novaTabela.rows.length; i++) {
                            var celula = novaTabela.rows[i].cells[3]; // Coluna 5 (índice 4)

                            switch ( celula.textContent.trim() ){
                                case 'INICIO DA CHAMADA':
                                    celula.style.color = '#22BB33';
                                    break;
                                case 'CLIENTE DESLIGOU':
                                    celula.style.color = '#22AA33';
                                    break;
                                case 'OPERADOR DESLIGOU':
                                    celula.style.color = '#559900';
                                    break;
                                case 'FIM DA PAUSA':
                                case 'INICIO DA PAUSA':
                                case 'COMPUTADO O INICIO DA PAUSA':
                                    celula.style.color = '#C600DD';
                                    break;
                                case 'INICIO DA SESSÃO':
                                case 'FIM DA SESSÃO':
                                    celula.style.color = '#0000FF';
                                    break;
                                default:
                                    celula.style.color = '#22BB33';
                                    break;
                            }

                        }

                        // Cria uma célula na nova linha e insere a nova tabela
                        var novaCelula = novaLinha.insertCell();

                        novaCelula.colSpan = 16; // Define o número de colunas que a célula ocupará
                        novaCelula.appendChild(novaTabela);

                    }    
                },
                // erro de ajax
                error: function(erro) {
                        console.log("não deu php_busca_agente.php!!!");
                }    
            });

        }

        function atualizarTabela() {
            var filtroNome = document.getElementById('filtro_nome').value.toUpperCase();
            var tabela = document.getElementById('tabela_clientes');
            var linhas = tabela.getElementsByTagName('tr');
            for (var i = 1; i < linhas.length; i++) {
                var nome = linhas[i].getElementsByTagName('td')[1].innerText.toUpperCase();
                if (nome.includes(filtroNome)) {
                    linhas[i].style.display = '';
                } else {
                    linhas[i].style.display = 'none';
                }
            }
        }

        document.getElementById('filtro_nome').addEventListener('keyup', atualizarTabela);

    </script> 
    
