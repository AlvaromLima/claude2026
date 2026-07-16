<?php
    // Monta csv qdo é clicado no botão na tela 
    // If form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){

        require '../../models/dbcon.php';

        $dtaInicio = $_GET['DataInicio'];
        $dtaFinal =  $_GET['DataFim'];
        $fila = $_GET['Fila'];

        // CRIA UMA VARIAVEL E ARMAZENA A HORA ATUAL DO FUSO-HORÀRIO DEFINIDO (BRASÍLIA)
        $agora = date('Ymd_His', time());

        $ttotal_ligacoes = 0;
        $tligacoes_atendidas = 0;
        $tligacoes_abandonadas = 0;                                                 
        $ttransferidas = 0;
        $ttme = 0;
        $ttma = 0;
        $tmax_ligacoes = 0;
        $cont = 0;
        $ns = 0.00;

        header( 'Content-type: application/csv' );   
        header( 'Content-Disposition: attachment; filename=distribution_by_hour_'.$agora.'.csv' );   
        header( 'Content-Transfer-Encoding: binary' );
        header( 'Pragma: no-cache');

        $out = fopen( 'php://output', 'w' );
        $fields = array('Periodo', $dtaInicio);
        fputcsv($out, $fields, ';');
        $fields = array('Hora', 'Fila', 'Total Ligacoes', 'Ligacoes Atendidas', 'Ligacoes Abandonadas', 'transferidas', 'TME', 'TMA', 'Max Ligacoes', '% Atendidas', '% Nao Atendidas', 'NS'); // CSV column headings
        fputcsv($out, $fields, ';');

        $campo = array();
        $query = "SELECT hora, 
                         fila, 
                         total_ligacoes, 
                         ligacoes_atendidas, 
                         ligacoes_abandonadas, 
                         transferidas, 
                         tme, 
                         tma, 
                         nivel_servico, 
                         max_ligacoes, 
                         perc_atendidas, 
                         perc_nao_atendidas, 
                         nivel_servico, 
                         nome_fila_a_exibir
                  FROM distribution_by_hour 
                  LEFT JOIN queue ON fila = descricao  
                  WHERE data >= ?
                  AND data <= ?  
                  AND fila = ?
                  order by fila, data, hora";

        $types  = "sss";

        /* variável auxiliar */
        $filaFiltro = ($fila == 0) ? '' : $fila;

        $stmt = mysqli_prepare($con_d, $query);
        mysqli_stmt_bind_param($stmt, 
            $types,
            $dtaInicio, 
            $dtaFinal, 
            $filaFiltro
        );
        mysqli_stmt_execute($stmt);

        /* bind dos campos retornados */
        mysqli_stmt_bind_result(
            $stmt,
            $hora, 
            $fila, 
            $total_ligacoes, 
            $ligacoes_atendidas, 
            $ligacoes_abandonadas, 
            $transferidas, 
            $tme, 
            $tma, 
            $nivel_servico, 
            $max_ligacoes, 
            $perc_atendidas, 
            $perc_nao_atendidas, 
            $nivel_servico, 
            $nome_fila_a_exibir
        );

        while (mysqli_stmt_fetch($stmt))
        {
            $total_lig = $total_ligacoes;
            if ($total_lig==0) $total_lig = 1;
            
            $dsFila = $nome_fila_a_exibir;

            $campo = array($hora, 
                           $dsFila, 
                           number_format($total_ligacoes,0,",","."), 
                           number_format($ligacoes_atendidas,0,",","."), 
                           $ligacoes_abandonadas, 
                           $transferidas, 
                           gmdate("H:i:s",($tme)), 
                           gmdate("H:i:s",($tma)), 
                           $max_ligacoes, 
                           number_format(($ligacoes_atendidas/$total_lig) * 100,2,",",".")."%", 
                           number_format(($rligacoes_abandonadas/$total_lig) * 100,2,",",".")."%", 
                           number_format($nivel_servico,2,",",".")."%");
            fputcsv($out, $campo, ';');
        }
       	mysqli_stmt_close($stmt);

        $query = "SELECT total_ligacoes, 
                         ligacoes_atendidas, 
                         ligacoes_abandonadas, 
                         transferidas, 
                         tme, 
                         tma, 
                         nivel_servico, 
                         max_ligacoes 
                  FROM distribution_by_day 
                  WHERE data >= ? AND data <= ?
                  AND fila = ?";

        $types  = "sss";

        /* variável auxiliar */
        $filaFiltro = ($fila == 0) ? '' : $fila;

        $stmt = mysqli_prepare($con_d, $query);
        mysqli_stmt_bind_param($stmt, 
            $types,
            $dtaInicio, 
            $dtaFinal, 
            $filaFiltro
        );
        mysqli_stmt_execute($stmt);

        /* bind dos campos retornados */
        mysqli_stmt_bind_result(
            $stmt,
            $total_ligacoes, 
            $ligacoes_atendidas, 
            $ligacoes_abandonadas, 
            $transferidas, 
            $tme, 
            $tma, 
            $nivel_servico, 
            $max_ligacoes
        );

        while (mysqli_stmt_fetch($stmt))
        {
            $ttotal_ligacoes += $total_ligacoes;
            $tligacoes_atendidas += $ligacoes_atendidas;
            $tligacoes_abandonadas += $ligacoes_abandonadas;                                                 
            $ttransferidas += $transferidas;
            $ttme += $tme;
            $ttma += $tma;
            $ns += $nivel_servico;
            if ($max_ligacoes > $tmax_ligacoes) $tmax_ligacoes = $max_ligacoes;
        }

        if ($ttotal_ligacoes==0) $ttotal_ligacoes=1;
        
        //Linha de Totais no csv
        $campo = array('Total', 
                        '', 
                        number_format($ttotal_ligacoes,0,",","."), 
                        number_format($tligacoes_atendidas,0,",","."), 
                        $tligacoes_abandonadas, 
                        $ttransferidas, 
                        gmdate("H:i:s",($ttme)), 
                        gmdate("H:i:s",($ttma)), 
                        $tmax_ligacoes, 
                        number_format(($tligacoes_atendidas/$ttotal_ligacoes) * 100,2,",",".")."%", 
                        number_format(($tligacoes_abandonadas/$ttotal_ligacoes) * 100,2,",",".")."%", 
                        number_format($ns,2,",",".")."%");
        fputcsv( $out, $campo, ";");

        fclose( $out );
       	mysqli_stmt_close($stmt);
        mysqli_close($con_d);
        mysqli_close($con);

        exit();
    }
?>

    <?php include ('../partials/head.php'); ?>

        <div id="layoutSidenav_content"></div>
        <div class="container-fluid px-4">

            <?php
                $dtaInicio = $_GET['DataInicio'];
                $dtaFinal =  $_GET['DataFim'];
                $fila = $_GET['Fila'];
            ?>

            <div class="row">&nbsp;</div>
            <div class="row">
            <div class="row">&nbsp;</div>
                <form action="" method="post">
                    <h4 style="text-align: center;" class="display-6 focus-ring focus-ring-primary mt-4">Ligações por Hora
                         <input type="submit" value="CSV" class="btn btn-primary float-end">
                    </h4>
                </form>

                <div class="col-md-12">
                    <div class="card">
                        <input type="hidden" name="dtaInicial" id="dtaInicial" value="<?php echo $dtaInicio; ?>">
                        <input type="hidden" name="dtaFinal" id="dtaFinal" value="<?php echo $dtaFinal; ?>">
                        <input type="hidden" name="fila" id="fila" value="<?php echo $fila; ?>">

                        <!--div class="card-header">
                            <h4 style="text-align: center;">Ligações por Hora</h4>
                        </div-->
                        <div class="card-body">

                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>                                        
                                        <th>Hora</th>
                                        <th>Fila</th>
                                        <th>Total Ligações</th>
                                        <th>Ligações Atendidas</th>
                                        <th>Ligações Abandonadas</th>
                                        <th>Transferidas</th>
                                        <th>TME</th>
                                        <th>TMA</th>
                                        <th>Max Ligações</th>
                                        <th>% Atendidas</th>
                                        <th>% Não Atendidas</th>
                                        <th>NS</th>
                                        <th>Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                        $ttotal_ligacoes = 0;
                                        $tligacoes_atendidas = 0;
                                        $tligacoes_abandonadas = 0;                                                 
                                        $ttransferidas = 0;
                                        $ttme = 0;
                                        $ttma = 0;
                                        $tmax_ligacoes = 0;
                                        $cont = 0;
                                        $ns = 0.00;

                                        $query = "SELECT data,
                                                         hora, 
                                                         fila, 
                                                         total_ligacoes, 
                                                         ligacoes_atendidas, 
                                                         ligacoes_abandonadas, 
                                                         transferidas, 
                                                         tme, 
                                                         tma, 
                                                         nivel_servico, 
                                                         max_ligacoes, 
                                                         perc_atendidas, 
                                                         perc_nao_atendidas, 
                                                         nivel_servico, 
                                                         nome_fila_a_exibir
                                                  FROM distribution_by_hour 
                                                  LEFT JOIN queue ON fila = descricao  
                                                  WHERE data >= ?
                                                  AND data <= ?  
                                                  AND fila = ?
                                                  order by fila, data, hora";

                                        $types  = "sss";

                                        /* variável auxiliar */
                                        $filaFiltro = ($fila == 0) ? '' : $fila;

                                        $stmt = mysqli_prepare($con_d, $query);
                                        mysqli_stmt_bind_param($stmt, 
                                            $types,
                                            $dtaInicio, 
                                            $dtaFinal, 
                                            $filaFiltro
                                        );
                                        mysqli_stmt_execute($stmt);

                                        /* bind dos campos retornados */
                                        mysqli_stmt_bind_result(
                                            $stmt,
                                            $data,
                                            $hora, 
                                            $fila, 
                                            $total_ligacoes, 
                                            $ligacoes_atendidas, 
                                            $ligacoes_abandonadas, 
                                            $transferidas, 
                                            $tme, 
                                            $tma, 
                                            $nivel_servico, 
                                            $max_ligacoes, 
                                            $perc_atendidas, 
                                            $perc_nao_atendidas, 
                                            $nivel_servico, 
                                            $nome_fila_a_exibir
                                        );

                                        while (mysqli_stmt_fetch($stmt))
                                        {
                                            $cont++;
                                            $ttotal_ligacoes += $total_ligacoes;
                                            $tligacoes_atendidas += $ligacoes_atendidas;
                                            $tligacoes_abandonadas += $ligacoes_abandonadas;                                                 
                                            $ttransferidas += $transferidas;
                                            $ttme += $tme;
                                            $ttma += $tma;
                                            $ns += $nivel_servico;
                                            if ($max_ligacoes > $tmax_ligacoes) $tmax_ligacoes = $max_ligacoes;
                                            
                                            $dsFila = $nome_fila_a_exibir;
                                            ?>
                                            <tr>
                                                <td style="width: 20%"><?= $hora; ?></td>
                                                <td><?= $dsFila; ?></td>
                                                <td><?= number_format($total_ligacoes,0,",","."); ?></td>
                                                <td><?= number_format($ligacoes_atendidas,0,",","."); ?></td>
                                                <td><?= $ligacoes_abandonadas; ?></td>
                                                <td><?= $transferidas; ?></td>
                                                <td><?= gmdate("H:i:s",$tme); ?></td>
                                                <td><?= gmdate("H:i:s",$tma); ?></td>
                                                <td><?= $max_ligacoes; ?></td>
                                                <td><?= number_format($perc_atendidas,2,",","."); ?>%</td>
                                                <td><?= number_format($perc_nao_atendidas,2,",","."); ?>%</td>
                                                <td><?= number_format($nivel_servico,2,",","."); ?>%</td>
                                                <td>
                                                    <a href="distribution-detail.php?Data=<?= $data; ?> <?= $hora; ?>" class="fa fa-plus-square" aria-hidden="true"></a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        mysqli_stmt_close($stmt);

                                        if  ($cont>0){
                                            $ttotal_ligacoes = 0;
                                            $tligacoes_atendidas = 0;
                                            $tligacoes_abandonadas = 0;                                                 
                                            $ttransferidas = 0;
                                            $ttme = 0;
                                            $ttma = 0;
                                            $ns = 0.00;
                                            $max_ligacoes = 0;

                                            $query = "SELECT total_ligacoes, 
                                                             ligacoes_atendidas, 
                                                             ligacoes_abandonadas, 
                                                             transferidas, 
                                                             tme, 
                                                             tma, 
                                                             nivel_servico, 
                                                             max_ligacoes
                                                      FROM distribution_by_day 
                                                      WHERE data >= ? AND data <= ?
                                                      AND fila = ?";

                                            $types  = "sss";

                                            /* variável auxiliar */
                                            $filaFiltro = ($fila == 0) ? '' : $fila;

                                            $stmt = mysqli_prepare($con_d, $query);
                                            mysqli_stmt_bind_param($stmt, 
                                                $types,
                                                $dtaInicio, 
                                                $dtaFinal, 
                                                $filaFiltro
                                            );
                                            mysqli_stmt_execute($stmt);

                                            /* bind dos campos retornados */
                                            mysqli_stmt_bind_result(
                                                $stmt,
                                                $total_ligacoes, 
                                                $ligacoes_atendidas, 
                                                $ligacoes_abandonadas, 
                                                $transferidas, 
                                                $tme, 
                                                $tma, 
                                                $nivel_servico, 
                                                $max_ligacoes
                                            );

                                            while (mysqli_stmt_fetch($stmt))
                                            {
                                                $ttotal_ligacoes += $total_ligacoes;
                                                $tligacoes_atendidas += $ligacoes_atendidas;
                                                $tligacoes_abandonadas += $ligacoes_abandonadas;                                                 
                                                $ttransferidas += $transferidas;
                                                $ttme += $tme;
                                                $ttma += $tma;
                                                $ns += $nivel_servico;
                                                $tmax_ligacoes = $max_ligacoes;
                                                ?>
                                                    <tr>
                                                        <td>Total</td>
                                                        <td></td>
                                                        <td><?= number_format($ttotal_ligacoes,0,",","."); ?></td>
                                                        <td><?= number_format($tligacoes_atendidas,0,",","."); ?></td>
                                                        <td><?= $tligacoes_abandonadas; ?></td>
                                                        <td><?= $ttransferidas; ?></td>
                                                        <td><?= gmdate("H:i:s",$ttme); ?></td-->
                                                        <td><?= gmdate("H:i:s",$ttma); ?></td-->
                                                        <td><?= $tmax_ligacoes; ?></td>
                                                        <td><?= number_format(($tligacoes_atendidas/$ttotal_ligacoes) * 100,2,",","."); ?>%</td>
                                                        <td><?= number_format(($tligacoes_abandonadas/$ttotal_ligacoes) * 100,2,",","."); ?>%</td>
                                                        <td><?= number_format($ns,2,",","."); ?>%</td>
                                                        <td></td>
                                                    </tr>
                                                <?php
                                            }    
                                            mysqli_stmt_close($stmt);
                                        }    

                                        if ($cont==0){
                                            echo "<h5> Nenhuma Ligação por Hora encontrada para esse dia!!!</h5>";
                                        }
                                    ?>
                                    
                                </tbody>
                            </table>
                        </div>

                        <?php
                            // Buscar filas a exibir
                            $filas = [];
                            $query = "SELECT DISTINCT d.fila, 
                                             COALESCE(q.nome_fila_a_exibir, d.fila) AS nome_fila 
                                      FROM distribution_by_hour d
                                      LEFT JOIN queue q ON q.descricao = d.fila
                                      WHERE data >= ? AND data <= ?";

                            $types  = "ss";
                            if ($fila!=0){
                                $query .= " AND d.fila = ?";
                                $types .= "s";
                            }
                            $query .= " ORDER BY d.fila";

                            $stmt = mysqli_prepare($con_d, $query);
                            if ($fila!=0)
                            {
                                mysqli_stmt_bind_param(
                                    $stmt, 
                                    $types, 
                                    $dtaInicio, 
                                    $dtaFinal, 
                                    $fila
                                );
                            }else{
                                mysqli_stmt_bind_param(
                                    $stmt, 
                                    $types,
                                    $dtaInicio, 
                                    $dtaFinal 
                                );
                            }
                            mysqli_stmt_execute($stmt);

                            /* bind dos campos retornados */
                            mysqli_stmt_bind_result($stmt, $fila_db, $nome_fila);

                            /* leitura dos registros */
                            while (mysqli_stmt_fetch($stmt)) {
                                $filas[] = array(
                                    'fila' => $fila_db,
                                    'nome_fila' => $nome_fila
                                );
                            }
                           	mysqli_stmt_close($stmt);
                        ?>

                        <div class="row">
                        <?php foreach ($filas as $f): ?>
                            <div class="col-xl-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-area me-1"></i>
                                        Ligações por hora - <?= $f['nome_fila'] ?> (Atendido/Abandonado)
                                    </div>
                                    <div class="card-body">
                                        <div id="gr_distr_by_hour_<?= $f['fila'] ?>" style="width:100%;height:300px;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-bar me-1"></i>
                                        TME/TMA - <?= $f['nome_fila'] ?>
                                    </div>
                                    <div class="card-body">
                                        <div id="gr_distr_by_hour_tme_<?= $f['fila'] ?>" style="width:100%;height:300px;"></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </div>

                    </div>
                </div>
            </div>

            <?php include('../partials/footer.php'); ?>

            <script>

                google.charts.load('current', {'packages':['line']});
                google.charts.setOnLoadCallback(drawAllCharts);

                function drawAllCharts(){
                    <?php foreach ($filas as $f): ?>
                        drawChartDistbyHour_<?= $f['fila'] ?>();
                        drawChartDistbyHourTme_<?= $f['fila'] ?>();
                    <?php endforeach; ?>
                }

                <?php foreach ($filas as $f): 
                    $filaId = $f['fila'];

                    // Query Atendidas/Abandonadas
                    $query = "SELECT hora, ligacoes_atendidas, ligacoes_abandonadas 
                              FROM distribution_by_hour 
                              WHERE data >= ? AND data <= ?
                              AND fila = ?
                              ORDER BY hora";
                    $stmt = mysqli_prepare($con_d, $query);
                    mysqli_stmt_bind_param($stmt, 'sss', $dtaInicio, $dtaFinal, $filaId);
                    mysqli_stmt_execute($stmt);

                    /* bind dos campos retornados */
                    mysqli_stmt_bind_result(
                        $stmt, 
                        $hora, 
                        $ligacoes_atendidas, 
                        $ligacoes_abandonadas
                    );

                    $rows = [];
                    /* leitura dos registros */
                    while (mysqli_stmt_fetch($stmt)) {
                        $rows[] = "['".$hora."', ".$ligacoes_atendidas.", ".$ligacoes_abandonadas."]";
                    }
                    if(empty($rows)) $rows[] = "['0',0,0]";
                   	mysqli_stmt_close($stmt);
                ?>

                function drawChartDistbyHour_<?= $filaId ?>(){
                    var data = new google.visualization.DataTable();
                    data.addColumn('string', 'Hora');
                    data.addColumn('number', 'Atendidas');
                    data.addColumn('number', 'Abandonadas');
                    data.addRows([<?= implode(",", $rows) ?>]);

                    var chart = new google.charts.Line(document.getElementById("gr_distr_by_hour_<?= $filaId ?>"));
                    chart.draw(data, google.charts.Line.convertOptions({width:600, height:300}));
                }

                <?php
                    // Query TME/TMA
                    $query = "SELECT hora, tme, tma 
                              FROM distribution_by_hour 
                              WHERE data >= ? AND data <= ?
                              AND fila = ?
                              ORDER BY hora";
                    $stmt = mysqli_prepare($con_d, $query);
                    mysqli_stmt_bind_param($stmt, 'sss', $dtaInicio, $dtaFinal, $filaId);
                    mysqli_stmt_execute($stmt);

                    /* bind dos campos retornados */
                    mysqli_stmt_bind_result(
                        $stmt, 
                        $hora, 
                        $tme, 
                        $tma
                    );

                    $rows = [];
                    /* leitura dos registros */
                    while (mysqli_stmt_fetch($stmt)) {
                        $rows[] = "['".$hora."', ".$tme.", ".$tma."]";
                    }
                    if(empty($rows)) $rows[] = "['0',0,0]";
                   	mysqli_stmt_close($stmt);
                ?>

                function drawChartDistbyHourTme_<?= $filaId ?>(){
                    var data = new google.visualization.DataTable();
                    data.addColumn('string', 'Hora');
                    data.addColumn('number', 'TME');
                    data.addColumn('number', 'TMA');
                    data.addRows([<?= implode(",", $rows) ?>]);

                    var chart = new google.charts.Line(document.getElementById("gr_distr_by_hour_tme_<?= $filaId ?>"));
                    chart.draw(data, google.charts.Line.convertOptions({width:600, height:300}));
                }

                <?php endforeach; ?>

            </script>
