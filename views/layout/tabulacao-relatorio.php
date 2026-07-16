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
                    <p class="text-primary m-0 fw-bold">Relatório de Tabulação</p>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="card" id="TableSorterCard"></div>
        </div>

        <section class="text-start position-relative py-4 py-xl-5">
            <div class="card-body">
                
                <form action="../../models/relatorio_tabulacao.php" method="POST">

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-primary"></tr>
                            </thead>
                            <tbody>
                                <tr></tr>
                                <tr>
                                    <td><label class="form-label">Data Inicial:&nbsp;</label><input type="date" name="DataInicio" required>&nbsp;</td>
                                    <td><label class="form-label">Hora Inicial:&nbsp;</label><input type="time" name="HoraInicio" value="00:00" required>&nbsp;</td>
                                </tr>
                                <tr></tr>
                                <tr>
                                    <td><label class="form-label">Data Final:&nbsp;&nbsp;&nbsp;</label><input type="date" name="DataFim" required>&nbsp;</td>
                                    <td><label class="form-label">Hora Final:&nbsp;&nbsp;&nbsp;</label><input type="time" name="HoraFim" value="23:59" required>&nbsp;</td>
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
                                        <form action="../../models/relatorio_tabulacao.php" method="POST" class="d-inline">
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

    <?php include('../partials/footer.php'); ?>

