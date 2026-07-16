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
                        <h4>Adicionar Grupo
                            <a href="nivel-acesso.php" class="btn btn-danger float-end">VOLTAR</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="../../models/code.php" method="POST">

                            <div class="mb-3">
                                <label>Grupo</label>
                                <input type="text" name="Nivel" class="form-control" placeholder="Informe o Nivel de Acesso" required>
                            </div>
                            <div class="mb-3">
                                <label>Descrição</label>
                                <input type="text" name="Descricao" class="form-control" placeholder="Nome do Nível de Acesso" required>
                            </div>
                            <div class="mb-3">
                                <button type="submit" name="save_nivel_acesso" class="btn btn-primary">Salvar</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <?php include '../partials/footer.php'; ?>

