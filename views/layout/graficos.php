<?php include ('../partials/head.php'); ?>

<div id="layoutSidenav_content"></div>
<div class="container-fluid px-4">

    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>
    <h1 class="display-6 focus-ring focus-ring-primary mt-4">Dashboard Tabulação</h1>
    <div class="row">&nbsp;</div>
    <div class="row">
        <div class="col-lg-5 col-xl-8">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div id="tabulacao_por_dia"></div>
            </div>
        </div>

        <div class="col-lg-5 col-xl-4">
            <?php 
                $data_h = date('Ymd');
                $ano = substr($data_h, 0, 4);
                $mes = substr($data_h, 4 ,2);
                $diah = substr($data_h, 6 ,2);

                function random_color($start = 0x000000, $end = 0xFFFFFF) {
                    return sprintf('#%06x', mt_rand($start, $end));
                }

                // Faz o select do banco
                $stmt = mysqli_prepare(
                    $con,
                    "SELECT opcao_tabulacao, 
                            p.descricao as descricao, 
                            count(opcao_tabulacao) as qtd_tabulacao
                     FROM tabulacao t
                     INNER JOIN tipo_tabulacao p ON t.opcao_tabulacao = p.id
                     WHERE EXTRACT(YEAR FROM data_tabulacao) = ? 
                     AND EXTRACT(MONTH FROM data_tabulacao) = ?
                     GROUP BY opcao_tabulacao, p.descricao
                     ORDER BY qtd_tabulacao DESC
                     LIMIT 10;"
                );

                mysqli_stmt_bind_param($stmt, "ii", $ano, $mes);
                mysqli_stmt_execute($stmt);

                mysqli_stmt_bind_result(
                    $stmt,
                    $opcao,
                    $descricao,
                    $qtd
                );

                $valores = ''; $desc = ''; $cores = ''; $colorl = ''; 
                $cont = 0;
                while (mysqli_stmt_fetch($stmt))
                {
                    $cont++;
                    $qte[$cont] = $qtd;
                    $descricaoTab[$cont] = $descricao;

                    $color[$cont] = random_color();
                    
                    $valores .= '&quot;'.$qte[$cont].'&quot;,';
                    $desc .= '&quot;'.$descricaoTab[$cont].'&quot;,';    
                    $cores .= '&quot;'.$color[$cont].'&quot;,';
                    $colorl .= '&quot;#ffffff&quot;,';
                }    

               	mysqli_stmt_close($stmt);

                // retira a ultima virgula
                $valores = substr($valores,0,-1);
                $desc = substr($desc,0,-1);                                  
                $cores = substr($cores,0,-1);
                $colorl = substr($colorl,0,-1);
            ?>

            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="text-primary fw-bold m-0">Tabulação</h6>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas data-bss-chart="{&quot;type&quot;:&quot;doughnut&quot;,&quot;data&quot;
                        :{&quot;labels&quot;
                        :[<?= $desc; ?>],&quot;datasets&quot;
                        :[{&quot;label&quot;:&quot;&quot;,&quot;backgroundColor&quot;
                        :[<?= $cores; ?>],&quot;borderColor&quot;
                        :[<?= $colorl; ?>],&quot;data&quot;
                        :[<?= $valores; ?>]}]},&quot;options&quot;
                        :{&quot;maintainAspectRatio&quot;:false,&quot;legend&quot;
                        :{&quot;display&quot;:false,&quot;labels&quot;
                        :{&quot;fontStyle&quot;:&quot;normal&quot;}},&quot;title&quot;
                        :{&quot;fontStyle&quot;:&quot;normal&quot;}}}">
                    </canvas>
                </div>
                <div class="text-center small mt-4">
                <?php 
                    for($ct=1;$ct<=$cont;$ct++) {
                    ?>
                        <span class="me-2"><i class="fas fa-circle" style="color: <?= $color[$ct]; ?>"></i>&nbsp;<?= $descricaoTab[$ct]; ?></span>
                    <?php 
                    }
                ?>
                </div>
            </div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
            <div class="row">&nbsp;</div>
        </div>
    </div>

    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>
    <div class="row">
        <div class="col-lg-5 col-xl-4">
            <div id="top_10_atendentes" style="width: 800px; height: 600px; margin-top: 20px;"></div>
        </div>
    </div>

    <div class="row">&nbsp;</div>

    <?php include('../partials/footer.php'); ?>

    <script>
        // Gráfico em linha das Tabulações por dia
        google.charts.load('current', {'packages':['line']});
        google.charts.setOnLoadCallback(drawChartTabulacao);
        function drawChartTabulacao() {

            console.log('Grafico de Tabulação por dia');

            var data = new google.visualization.DataTable();
            data.addColumn('number', 'Day');

            <?php
                /* ==============================
                BUSCA TIPOS DE TABULACAO
                ============================== */
                $tipos = array();

                $res = mysqli_query($con, "SELECT id, descricao FROM tipo_tabulacao ORDER BY id");

                while ($row = mysqli_fetch_assoc($res)) {

                    $tipos[] = $row['id'];

                    echo "data.addColumn('number','".addslashes($row['descricao'])."');\n";
                }

                $query = "SELECT EXTRACT(DAY FROM data_tabulacao) as dia, 
                                 opcao_tabulacao, 
                                 count(opcao_tabulacao) as qtd_tabulacao
                          FROM tabulacao
                          WHERE EXTRACT(YEAR FROM data_tabulacao) = ? 
                          AND EXTRACT(MONTH FROM data_tabulacao) = ?
                          GROUP BY dia, opcao_tabulacao
                          ORDER BY dia, opcao_tabulacao;";
                $stmt = mysqli_prepare($con, $query);
                mysqli_stmt_bind_param($stmt, "ii", $ano, $mes);
                mysqli_stmt_execute($stmt);

                mysqli_stmt_bind_result($stmt,$dia,$opcao,$qtd);

                $diaAtual = 0;
                $dadosDia = array();
                
                while(mysqli_stmt_fetch($stmt))
                {
                
                    if($diaAtual != $dia)
                    {
                        if($diaAtual > 0)
                        {
                            $linha = $diaAtual;
                
                            foreach($tipos as $t)
                            {
                                $linha .= ",".(isset($dadosDia[$t]) ? $dadosDia[$t] : 0);
                            }
                
                            echo "data.addRows([[{$linha}]]);\n";
                        }
                
                        $diaAtual = $dia;
                        $dadosDia = array();
                    }
                
                    $dadosDia[$opcao] = $qtd;
                }
                
                /* imprime último dia */
                
                if($diaAtual > 0)
                {
                    $linha = $diaAtual;
                
                    foreach($tipos as $t)
                    {
                        $linha .= ",".(isset($dadosDia[$t]) ? $dadosDia[$t] : 0);
                    }
                
                    echo "data.addRows([[{$linha}]]);\n";
                }
                else
                {
                    echo 'console.log("Nao tem dados no grafico");';
                }
                
                mysqli_stmt_close($stmt);                
            ?>

            var options = {
                chart:  {
                            title: 'Tabulação por dia',
                            subtitle: 'por Quantidade'
                        },
                width: 700,
                height: 500,
                axes:   {
                            x: { 0: {side: 'top'} }
                        }
            };

            var chart = new google.charts.Line(document.getElementById('tabulacao_por_dia'));
            chart.draw(data, google.charts.Line.convertOptions(options));
        }

        // grafico em barras top 10 atendentes
        google.charts.load('current', {'packages':['bar']});
        google.charts.setOnLoadCallback(drawStuff);
        function drawStuff() {

            console.log('Gráfico Top 10 atendentes');

            // Create the data table.
            var data1 = new google.visualization.arrayToDataTable([
                ['Atendente', 'Quantidade'],
                <?php
                    $query = "SELECT u.name, count(telefone) as soma
                              FROM tabulacao t
                              INNER JOIN user u ON t.user_id = u.id
                              WHERE EXTRACT(YEAR FROM data_tabulacao) = ? 
                              AND EXTRACT(MONTH FROM data_tabulacao) = ?
                              GROUP BY u.name 
                              ORDER BY soma DESC
                              LIMIT 10;";

                    $stmt = mysqli_prepare($con, $query);
                    mysqli_stmt_bind_param($stmt, "ss", $ano, $mes);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_bind_result($stmt, $name, $soma);

                    while (mysqli_stmt_fetch($stmt))
                    {
                        $nome=explode(" ", $name);
                        $primeiro = $nome[0];
                        echo "['".$primeiro."',".$soma."],";
                    }
                   	mysqli_stmt_close($stmt);
                ?>
            ]); 

            var options = {
                width: 800,
                legend: { position: 'none' },
                chart:  {
                            title: 'Top 10 Atendentes',
                            subtitle: '' 
                        },
                axes:   {
                            x: { 0: { side: 'top', label: 'Atendentes'}  } // Top x-axis.
                        },
                bar:    { groupWidth: "90%" }
            };

            var chart = new google.charts.Bar(document.getElementById('top_10_atendentes'));
            chart.draw(data1, google.charts.Bar.convertOptions(options));
        }
    </script>
    <?php
        mysqli_close($con_asternic); // Fecho a conexão
        mysqli_close($con_d);
        mysqli_close($con);
    ?>


