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
                        <h4>Adicionar Fila
                            <a href="fila.php" class="btn btn-danger float-end">VOLTAR</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="../../models/code.php" method="POST">

                            <div class="mb-3">
                                <label>Ip</label>
                                <input type="text" name="Ip" class="form-control" placeholder="numero do ip com . ex: 168.134.10.33" required>
                            </div>
                            <div class="mb-3">
                                <label>Fila</label>
                                <input type="text" 
                                       name="Queue" 
                                       class="form-control" 
                                       maxlength="5" 
                                       oninput="this.value = this.value.replace(/[^0-9]/g, ''); this.value = this.value.replace(/(\..*)\./g, '$1');" 
                                       value=""
                                       placeholder="Ex: 1000,2000,20000"
                                       required>
                            </div>
                            <div class="mb-3">
                                <label>Exibe Fila</label>
                                <input type="text" 
                                       name="Exibe" 
                                       class="form-control" 
                                       placeholder="S ou N"
                                       maxlength="1"
                                       pattern="[SNsn]"
                                       title="Digite apenas S ou N">
                            </div>
                            <div class="mb-3">
                                <label>Nome da Operação a ser exibido</label>
                                <input type="text" name="NomeOperacao" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Nome da Fila a ser exibido</label>
                                <input type="text" name="NomeFila" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Ordem da Fila a ser exibida</label>
                                <input type="number" name="OrdemFila" class="form-control">
                            </div>
                            <!--div class="mb-3">
                                <label>Porta WEB</label>
                                <input type="text" name="NumeroPorta" class="form-control" placeholder="8080">
                            </div-->
                            <div class="mb-3">
                                <button type="submit" name="save_fila" class="btn btn-primary">Salvar</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <?php include '../partials/footer.php'; ?>
 