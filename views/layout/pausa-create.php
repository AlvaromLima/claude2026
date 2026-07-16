<?php include ('../partials/head.php'); ?>

<div id="layoutSidenav_content"></div>
<div class="container-fluid px-4">
    
    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>

    <div class="row">
        <?php include('message.php'); ?>

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Adicionar Pausa
                        <a href="pausa.php" class="btn btn-danger float-end">VOLTAR</a>
                    </h4>
                </div>
                <div class="card-body">
                    <form action="../../models/code.php" method="POST">

                        <div class="mb-3">
                            <label>Descrição</label>
                            <input type="text" name="Descricao" class="form-control" placeholder="descrição da Pausa">
                        </div>
                        <div class="mb-3">
                            <label>Tempo em Minutos</label>
                            <input type="number" name="Tempo" class="form-control" placeholder="0">
                        </div>
                        <div class="mb-3">
                            <button type="submit" name="save_pausa" class="btn btn-primary">Salvar</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include('../partials/footer.php'); ?>

