<?php include '../partials/head.php'; ?>

    <div id="layoutSidenav_content"></div>
    <div class="container mt-4">
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>

        <div class="row">
            <?php include('message.php'); ?>
            
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Adicionar Operação
                            <a href="operacao.php" class="btn btn-danger float-end">VOLTAR</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="../../models/code.php" method="POST">

                            <div class="mb-3">
                                <label>Ip</label>
                                <input type="text" name="Ip" class="form-control" placeholder="numero do ip com . ex: 168.134.10.33" required>
                            </div>
                            <div class="mb-3">
                                <label>Operação</label>
                                <input type="text" name="Operacao" class="form-control" placeholder="Nome da Operação" required>
                            </div>
                            <div class="mb-3">
                                <label>Operação Resumida</label>
                                <input type="text" name="OpResumida" class="form-control" placeholder="primeira palavra da operação em minúsculo" required>
                            </div>
                            <div class="mb-3">
                                <label>Gerencial ou TI</label>
                                <input type="text" name="GerencialTi" class="form-control" placeholder="G ou T" required>
                            </div>
                            <div class="mb-3">
                                <button type="submit" name="save_operacao" class="btn btn-primary">Salvar</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <?php include '../partials/footer.php'; ?>

