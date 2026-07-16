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
        header( 'Content-Disposition: attachment; filename=distribution_by_day_'.$agora.'.csv' );   
        header( 'Content-Transfer-Encoding: binary' );
        header( 'Pragma: no-cache');

        $out = fopen( 'php://output', 'w' );
        $fields = array('Data','Fila','Total Ligacoes', 'Ligacoes Atendidas', 'Ligacoes Abandonadas', 'transferidas', 'TME', 'TMA', 'Max Ligacoes', '% Atendidas', '% Nao Atendidas', 'NS'); // CSV column headings
        fputcsv($out, $fields, ';');

        $campo = array();
        $query = "SELECT * FROM distribution_by_day 
                  LEFT JOIN queue ON fila = descricao  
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
            $id,
            $data,
            $total_ligacoes,
            $ligacoes_atendidas,
            $ligacoes_abandonadas,
            $transferidas,
            $tme,
            $tma,
            $max_ligacoes,
            $perc_atendidas,
            $perc_nao_atendidas,
            $nivel_servico,
            $fila,
            $ip,
            $queue,
            $descricao,
            $exibe,
            $nome_operacao_a_exibir,
            $nome_fila_a_exibir,
            $order_fila
        );

        $existe = false;
        while (mysqli_stmt_fetch($stmt))
        {
            $existe = true;

            $total_lig = $total_ligacoes;
            if ($total_lig==0) $total_lig = 1;

            $dsFila = ($fila=='') ? '' : $nome_fila_a_exibir;

            $date_aux = date( 'd/m/Y' , strtotime( $data ) );
            $campo = array($date_aux, 
                           $dsFila, 
                           number_format($total_ligacoes,0,",","."), 
                           number_format($ligacoes_atendidas,0,",","."), 
                           $ligacoes_abandonadas, 
                           $transferidas, 
                           gmdate("H:i:s",($tme)), 
                           gmdate("H:i:s",($tma)), 
                           $max_ligacoes, 
                           number_format(($ligacoes_atendidas/$total_lig) * 100,2,",",".")."%", 
                           number_format(($ligacoes_abandonadas/$total_lig) * 100,2,",",".")."%", 
                           number_format($nivel_servico,2,",",".")."%");
            fputcsv($out, $campo, ';');

            $cont++;
            $ttotal_ligacoes += $total_ligacoes;
            $tligacoes_atendidas += $ligacoes_atendidas;
            $tligacoes_abandonadas += $ligacoes_abandonadas;                                                 
            $ttransferidas += $transferidas;
            $ttme += $tme;
            $ttma += $tma;
            $ns += $nivel_servico;
            if ($max_ligacoes > $tmax_ligacoes) $tmax_ligacoes = $r['max_ligacoes'];
        }

        if (!$existe) {
            $cont = 1;
            $ttotal_ligacoes = 1;
        }    

        //Linha de Totais no csv
        $campo = array('Total', '', 
                        number_format($ttotal_ligacoes,0,",","."),
                        number_format($tligacoes_atendidas,0,",","."), 
                        $tligacoes_abandonadas, 
                        $ttransferidas, 
                        gmdate("H:i:s",($ttme/$cont)), 
                        gmdate("H:i:s",($ttma/$cont)), 
                        $tmax_ligacoes, 
                        number_format(($tligacoes_atendidas/$ttotal_ligacoes) * 100,2,",",".")."%", 
                        number_format(($tligacoes_abandonadas/$ttotal_ligacoes) * 100,2,",",".")."%", 
                        number_format($ns/$cont,2,",",".")."%");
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
                    <h4 style="text-align: center;" class="display-6 focus-ring focus-ring-primary mt-4">Ligações por Dia
                         <input type="submit" value="CSV" class="btn btn-primary float-end">
                    </h4>
                </form>

                <div class="col-md-12">
                    <div class="card">
                        <input type="hidden" name="dtaInicial" id="dtaInicial" value="<?php echo $dtaInicio; ?>">
                        <input type="hidden" name="dtaFinal" id="dtaFinal" value="<?php echo $dtaFinal; ?>">
                        <input type="hidden" name="fila" id="fila" value="<?php echo $fila; ?>">

                        <!--div class="card-header"><i class="fas fa-table me-1"></i><span>Ligações por Dia</span></div-->
                        <div class="card-body">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Data</th>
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

                                        $query = "SELECT * FROM distribution_by_day 
                                                  LEFT JOIN queue ON fila = descricao  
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
                                            $id,
                                            $data,
                                            $total_ligacoes,
                                            $ligacoes_atendidas,
                                            $ligacoes_abandonadas,
                                            $transferidas,
                                            $tme,
                                            $tma,
                                            $max_ligacoes,
                                            $perc_atendidas,
                                            $perc_nao_atendidas,
                                            $nivel_servico,
                                            $fila,
                                            $ip,
                                            $queue,
                                            $descricao,
                                            $exibe,
                                            $nome_operacao_a_exibir,
                                            $nome_fila_a_exibir,
                                            $order_fila
                                        );

                                        $existe = false;
                                        while (mysqli_stmt_fetch($stmt))
                                        {       
                                            $existe = true;

                                            $cont++;
                                            $date_aux = date( 'd/m/Y' , strtotime( $data ) );
                                            $ttotal_ligacoes += $total_ligacoes;
                                            $tligacoes_atendidas += $ligacoes_atendidas;
                                            $tligacoes_abandonadas += $ligacoes_abandonadas;                                                 
                                            $ttransferidas += $transferidas;
                                            $ttme += $tme;
                                            $ttma += $tma;
                                            $ns += $nivel_servico;
                                            if ($max_ligacoes > $tmax_ligacoes) $tmax_ligacoes = $max_ligacoes;
                                            
                                            $id = $id;
                                            $data = $data;
                                            $dsFila = ($fila=='') ? '' : $nome_fila_a_exibir;
                                            ?>
                                            <tr>
                                                <td style="color: #0066CC;"><?= $date_aux; ?></td>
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
                                                    <a href="distribution-detail.php?Data=<?= $data; ?>" class="fa fa-plus-square" aria-hidden="true"></a>
                                                </td>
                                            </tr>
                                            <?php
                                        }

                                        if ($existe){

                                            ?>
                                            <tr>
                                                <td>Total</td>
                                                <td></td>
                                                <td><?= number_format($ttotal_ligacoes,0,",","."); ?></td>
                                                <td><?= number_format($tligacoes_atendidas,0,",","."); ?></td>
                                                <td><?= $tligacoes_abandonadas; ?></td>
                                                <td><?= $ttransferidas; ?></td>
                                                <td><?= gmdate("H:i:s",($ttme/$cont)); ?></td>
                                                <td><?= gmdate("H:i:s",($ttma/$cont)); ?></td>
                                                <td><?= $tmax_ligacoes; ?></td>
                                                <td><?= number_format(($tligacoes_atendidas/$ttotal_ligacoes) * 100,2,",","."); ?>%</td>
                                                <td><?= number_format(($tligacoes_abandonadas/$ttotal_ligacoes) * 100,2,",","."); ?>%</td>
                                                <td><?= number_format($ns/$cont,2,",","."); ?>%</td>
                                                <td></td>
                                            </tr>
                                            <?php
                                        }else{
                                            echo "<h5> Nenhuma Ligação encontrada para esse dia!!!</h5>";
                                        }

                                        mysqli_stmt_close($stmt);
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="row">
                        <?php
                            if ($fila == 0) {
                                $sqlFilas = "SELECT DISTINCT descricao, 
                                                    nome_fila_a_exibir
                                             FROM queue q
                                             JOIN distribution_by_day dbd ON q.descricao = dbd.fila 
                                             ORDER BY descricao";
                                $res = mysqli_query($con_d, $sqlFilas);
                                $i = 0;
                                echo '<div class="row">';
                                while ($row = mysqli_fetch_assoc($res)) {
                                    echo '<div class="col-xl-6"><div class="card mb-4">
                                            <div id="chart_'.$row['descricao'].'" style="width:100%; height:400px;"></div>
                                          </div></div>';
                                    $i++;
                                    if ($i % 2 == 0) echo '</div><div class="row">';
                                }
                                echo '</div>';
                            } else {
                                echo '<div id="chart_distr_by_day" style="width:900px; height:500px;"></div>';
                            }
                        ?>
                        </div>
                    </div>    
                </div>
            </div>                            
            
    <?php include('../partials/footer.php'); ?>

    <script>

        // Gráfico em linha das Ligacoes por dia
        google.charts.load('current', {'packages':['corechart'], 'language': 'PT-BR'});
        google.charts.setOnLoadCallback(drawAll);

        function drawAll() {
            <?php
                
                if ($fila == 0) {
                
                    // Buscar todas as filas do período
                    $query = "SELECT DISTINCT dbd.fila, q.nome_fila_a_exibir 
                              FROM distribution_by_day dbd
                              JOIN queue q ON dbd.fila = q.descricao
                              WHERE data >= ? AND data <= ?
                              ORDER BY dbd.fila";  
                    $stmt = mysqli_prepare($con_d, $query);
                    mysqli_stmt_bind_param($stmt, 'ss', $dtaInicio, $dtaFinal);
                    mysqli_stmt_execute($stmt);
                    
                    /* bind dos campos retornados */
                    mysqli_stmt_bind_result(
                        $stmt,
                        $fila,
                        $nome_fila
                    );
                                
                    while (mysqli_stmt_fetch($stmt))
                    {
                        $filaId   = $fila;
                        $nomeFila = $nome_fila;

                        // Montar dataset para essa fila
                        $sqlData = "SELECT data, ligacoes_atendidas, transferidas, ligacoes_abandonadas, total_ligacoes FROM distribution_by_day 
                                    WHERE fila = ? 
                                    AND data >= ? AND data <= ?
                                    ORDER BY data";
                        $stmt1 = mysqli_prepare($con_d, $sqlData);
                        mysqli_stmt_bind_param($stmt1, 'sss', $filaId, $dtaInicio, $dtaFinal);
                        mysqli_stmt_execute($stmt1);

                        /* bind dos campos retornados */
                        mysqli_stmt_bind_result(
                            $stmt1,
                            $data, 
                            $ligacoes_atendidas, 
                            $transferidas, 
                            $ligacoes_abandonadas, 
                            $total_ligacoes
                        );

                        echo "var data_{$filaId} = google.visualization.arrayToDataTable([\n";
                        echo "['Dia','Atendidas','Transferidas','Abandonadas','Não Atendidas'],\n";

                        $existe = false;
                        while (mysqli_stmt_fetch($stmt1))
                        {
                            $existe = true;
                            $date_aux = date('d-m-Y', strtotime($data));
                            $lig_atendidas   = $ligacoes_atendidas;
                            $transferidas    = $transferidas;
                            $lig_abandonadas = $ligacoes_abandonadas;
                            $lig_nao_atendidas = $total_ligacoes - ($lig_atendidas + $lig_abandonadas + $transferidas);
                            echo "['".$date_aux."',".$lig_atendidas.",".$transferidas.",".$lig_abandonadas.",".$lig_nao_atendidas."],\n";
                        }
                        if (!$existe) {
                            $date_aux = date('d-m-Y', strtotime($dtaInicio));
                            echo "['".$date_aux."',0,0,0,0],\n";
                        }

                        echo "]);\n";

                        // opções e render
                        echo "var options_{$filaId} = {title: 'Ligações por Dia (".addslashes($nomeFila).")', seriesType: 'bars'};\n";
                        echo "var chart_{$filaId} = new google.visualization.ComboChart(document.getElementById('chart_{$filaId}'));\n";
                        echo "chart_{$filaId}.draw(data_{$filaId}, options_{$filaId});\n\n";

                        mysqli_stmt_close($stmt1);
                    }
                    mysqli_stmt_close($stmt);

                } else {
                    // Apenas 1 fila
            ?>
                    var data = google.visualization.arrayToDataTable([
                        ['Day','Atendidas','Transferidas','Abandonadas','Não Atendidas'],

                    <?php

                        $query = "SELECT data, ligacoes_atendidas, transferidas, ligacoes_abandonadas, total_ligacoes, nome_fila_a_exibir FROM distribution_by_day dbd 
                                  JOIN queue q ON dbd.fila = q.descricao 
                                  WHERE data >= ? AND data <= ? 
                                  AND fila = ? 
                                  ORDER BY data";
                        $stmt = mysqli_prepare($con_d, $query);
                        mysqli_stmt_bind_param($stmt, 'sss', $dtaInicio, $dtaFinal, $fila);
                        mysqli_stmt_execute($stmt);

                        /* bind dos campos retornados */
                        mysqli_stmt_bind_result(
                            $stmt,
                            $data, 
                            $ligacoes_atendidas, 
                            $transferidas, 
                            $ligacoes_abandonadas, 
                            $total_ligacoes,
                            $nome_fila_a_exibir
                        );

                        $nomeFila = $fila;

                        $existe = false;
                        while (mysqli_stmt_fetch($stmt))
                        {
                            $existe = true;
                            $date_aux = date('d-m-Y', strtotime($data));
                            $lig_atendidas   = $ligacoes_atendidas;
                            $transferidas    = $transferidas;
                            $lig_abandonadas = $ligacoes_abandonadas;
                            $lig_nao_atendidas = $total_ligacoes - ($lig_atendidas + $lig_abandonadas + $transferidas);

                            echo "['".$date_aux."',".$lig_atendidas.",".$transferidas.",".$lig_abandonadas.",".$lig_nao_atendidas."],";
                            $nomeFila = $nome_fila_a_exibir;
                        }
                        mysqli_stmt_close($stmt);

                        if (!$existe){
                            $sql = "SELECT nome_fila_a_exibir FROM queue WHERE descricao = ?";

                            $stmt = mysqli_prepare($con_d, $sql);
                            mysqli_stmt_bind_param($stmt, 's', $fila);
                            mysqli_stmt_execute($stmt);

                            /* vincula o campo retornado */
                            mysqli_stmt_bind_result($stmt, $nomeFila);

                            /* busca o registro */
                            mysqli_stmt_fetch($stmt);

                            mysqli_stmt_close($stmt);
                       
                            $date_aux = date('d-m-Y', strtotime($dtaInicio));
                            echo "['".$date_aux."',0,0,0,0],";
                        }
                    ?>
                    ]);
                    var options = {title: 'Ligações por Dia (<?= addslashes($nomeFila) ?>)', seriesType: 'bars'};
                    var chart = new google.visualization.ComboChart(document.getElementById('chart_distr_by_day'));
                    chart.draw(data, options);
            <?php
            }
            ?>
        }

    </script>
