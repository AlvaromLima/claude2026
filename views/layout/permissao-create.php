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
                        <h4>Adicionar Permissões
                            <a href="permissao.php" class="btn btn-danger float-end">VOLTAR</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="../../models/code.php" method="POST">

                            <div class="mb-3">
                                <label>Grupo</label>
                                <select class="form-select" name="inputNivel">
                                    <?php
                                        $query = "SELECT * FROM nivel_acesso order by nivel;";
                                        $query_run = mysqli_query($con, $query);

                                        if(mysqli_num_rows($query_run) > 0)
                                        {
                                            while ($nivel = mysqli_fetch_array($query_run))
                                            {
                                                ?>
                                                <option value="<?= $nivel['nivel']; ?>"> <?= $nivel['descricao']; ?></option>
                                                <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>                
                            <div class="mb-3">
                                <label>Link</label>
                                <select class="form-select" name="inputPrograma">
                                    <?php
                                        $query = "SELECT p.id, 
                                                         p.descricao as descpro, 
                                                         nome_programa, 
                                                         n0.descricao as descm0
                                                  FROM   programa p 
                                                  JOIN   menu_n0 n0 ON p.id_menu_n0 = n0.id
                                                  order by p.id;";
                                        $query_run = mysqli_query($con, $query);

                                        if(mysqli_num_rows($query_run) > 0)
                                        {
                                            while ($programa = mysqli_fetch_array($query_run))
                                            {
                                                ?>
                                                <option value="<?= $programa['id']; ?>"> <?= $programa['descpro']." - (".$programa['nome_programa']." - ".$programa['descm0'].")"; ?></option>
                                                <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>                
                            <div class="mb-3">
                                <label>Link Inicial</label><br>
                                <input type="radio" id="inputSim" name="inputProgramaPrincipal" value="Sim">
                                <label for="inputSim">Sim</label>
                                <input type="radio" id="inputNao" name="inputProgramaPrincipal" value="Nao" checked>
                                <label for="inputNao">Não</label><br>
                            </div>                
                            <div class="mb-3">
                                <button type="submit" name="save_permissao" class="btn btn-primary">Salvar</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <?php include '../partials/footer.php'; ?>

