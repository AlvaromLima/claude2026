<?php include ('../partials/head.php'); ?>

<div id="layoutSidenav_content"></div>
<div class="container-fluid px-4">

    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>

        <?php include('message.php'); ?>

        <div class="container-fluid">
            <div class="card shadow">
                <div class="card-header py-3">
                    <p class="text-primary m-0 fw-bold">Relatório Ligações por Hora</p>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="card" id="TableSorterCard"></div>
        </div>

        <section class="text-start position-relative py-4 py-xl-5">
            <div class="card-body">
                
                <form action="distribution-by-hour.php" method="GET">

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-primary"></tr>
                            </thead>
                            <tbody>
                                <tr></tr>
                                <tr>
                                    <td><label class="form-label">Data Inicial:&nbsp;</label><input type="date" id="DataInicio" name="DataInicio" required>&nbsp;</td>
                                </tr>
                                <tr></tr>
                                <tr>
                                    <td><label class="form-label">Data Final:&nbsp;&nbsp;&nbsp;</label><input type="date" id="DataFim" name="DataFim" required>&nbsp;</td>
                                </tr>
                                <tr>
                                    <td><label class="form-label" style="width: 80px; text-align: right;">Fila:</label>
                                        <select style="height: 30px; width: 140px;" name="Fila" class="form-label">
                                            <option value="0">Todos</option>
                                            <?php
                                                $query = "SELECT * FROM queue ORDER BY ip, queue;";
                                                $query_run = mysqli_query($con_d, $query);

                                                if(mysqli_num_rows($query_run) > 0)
                                                {
                                                    while ($queue = mysqli_fetch_array($query_run))
                                                    {
                                                        $ass_aux = $queue['descricao'];
                                                        $descricao = $queue['nome_fila_a_exibir'];
                                            ?>
                                                        <option value="<?= $ass_aux; ?>"><?= $descricao; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr></tr>
                            </thead>
                            <tbody>
                                <tr>&nbsp;</tr>
                                <tr>
                                </tr>
                                <tr>&nbsp;</tr>
                                <tr>&nbsp;</tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr></tr>
                            </thead>
                            <tbody>
                                <tr>&nbsp;</tr>
                                <tr>&nbsp;</tr>
                                <tr>&nbsp;</tr>
                                <tr>&nbsp;</tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr></tr>
                            </thead>
                            <tbody>
                                <tr>&nbsp;</tr>
                                <tr>&nbsp;</tr>
                                <tr>&nbsp;</tr>
                                <tr>&nbsp;</tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr></tr>
                            </thead>
                            <tbody>
                                <tr>&nbsp;</tr>
                                <tr>&nbsp;</tr>
                                <tr>&nbsp;</tr>
                                <tr>&nbsp;</tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr></tr>
                            </thead>
                            <tbody>
                                <tr>&nbsp;</tr>
                                <tr>&nbsp;</tr>
                                <tr>&nbsp;</tr>
                                <tr>&nbsp;</tr>
                                <tr></tr>
                                <tr></tr>
                                <tr>
                                    <td></td>
                                    <td class="text-center d-xl-flex justify-content-xl-center">
                                        <form action="distribution-by-hour.php" method="GET" class="d-inline">
                                            <input class="btn btn-lg btn-primary d-xl-flex justify-content-xl-center align-items-xl-center" type="submit" name='relatorio'>
                                        </form>
                                    </td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                </form>
            </div>

        </section>

    <script>
        document.getElementById('DataFim').addEventListener('change', function() {
            var dataInicial = document.getElementById('DataInicio').value;
            var dataFinal = this.value;
            
            if (dataFinal !== dataInicial) {
                alert("A data final deve ser igual à data inicial.");
                this.value = dataInicial; // Define a data final igual à data inicial
            }
        });
    </script>        

    <?php include('../partials/footer.php'); ?>

