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
                        <h4>Adicionar Link
                            <a href="programa.php" class="btn btn-danger float-end">VOLTAR</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="../../models/code.php" method="POST">

                            <div class="mb-3">
                                <label>Nome do Link</label>
                                <input type="text" name="Programa" class="form-control" placeholder="Informe o Nome do link a ser executado" required>
                            </div>
                            <div class="mb-3">
                                <label>Descrição</label>
                                <input type="text" name="Descricao" class="form-control" placeholder="Descrição resumida que aparecerá no menu" required>
                            </div>
                            <div class="mb-3">
                                <label>Menu</label>
                                <select class="form-select" name="inputMenu0">
                                    <?php
                                        $query = "SELECT * FROM menu_n0 order by id;";
                                        $query_run = mysqli_query($con, $query);

                                        if(mysqli_num_rows($query_run) > 0)
                                        {
                                            while ($nivel = mysqli_fetch_array($query_run))
                                            {
                                                ?>
                                                <option value="<?= $nivel['id']; ?>"> <?= $nivel['descricao']; ?></option>
                                                <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>                
                            <div class="mb-3">
                                <label>SubMenu</label>
                                <select class="form-select" name="inputMenu1">
                                    <?php
                                        $query = "SELECT * FROM menu_n1 order by id;";
                                        $query_run = mysqli_query($con, $query);

                                        if(mysqli_num_rows($query_run) > 0)
                                        {
                                            while ($nivel1 = mysqli_fetch_array($query_run))
                                            {
                                                ?>
                                                <option value="<?= $nivel1['id']; ?>"> <?= $nivel1['descricao']; ?></option>
                                                <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>                
                            <div class="mb-3">
                                <button type="submit" name="save_programa" class="btn btn-primary">Salvar</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <?php include '../partials/footer.php'; ?>

