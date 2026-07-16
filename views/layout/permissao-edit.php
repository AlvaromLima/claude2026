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
                        <h4>Editar Permissôes
                            <a href="permissao.php" class="btn btn-danger float-end">VOLTAR</a>
                        </h4>
                    </div>
                    <div class="card-body">
                    <?php
                        if(isset($_GET['id']))
                        {
                            $id = mysqli_escape_string($con, $_GET['id']);

                            // Faz o select do banco
                            $stmt = mysqli_prepare(
                                $con,
                                "SELECT * FROM nivel_programa WHERE id=?;"
                            );

                            mysqli_stmt_bind_param($stmt, "i", $id);
                            mysqli_stmt_execute($stmt);

                            mysqli_stmt_bind_result(
                                $stmt,
                                $id_permissao,
                                $id_nivel,
                                $id_programa,
                                $create_date,
                                $programa_inicial
                            );

                            if (!mysqli_stmt_fetch($stmt)) {
                                echo "<h4>Nenhuma Permissão encontrada</h4>";
                                mysqli_stmt_close($stmt);
                                exit;
                            }
                        
                            mysqli_stmt_close($stmt); // 🔥 FECHA ANTES DE QUALQUER OUTRA QUERY                        

                    ?>
                            <form action="../../models/code.php" method="POST">
                                <input type="hidden" name="Id" value="<?= $id_permissao; ?>">

                                <div class="mb-3">
                                    <label>Id</label>
                                    <input type="number" class="form-control" value="<?=$id_permissao; ?>" disabled>
                                </div>

                                <div class="mb-3">
                                    <label>Grupo</label>
                                    <select class="form-select" name="inputNivel" disabled>
                                        <?php
                                            $query = "SELECT * FROM nivel_acesso order by nivel;";
                                            $query_run = mysqli_query($con, $query);

                                            if(mysqli_num_rows($query_run) > 0)
                                            {
                                                while ($nivel = mysqli_fetch_array($query_run))
                                                {
                                                    $ass_aux = $nivel['nivel'];
                                                    $descricao = $nivel['descricao'];

                                                    ?>
                                                    <option value="<?= $ass_aux; ?>" <?= ($ass_aux == $id_nivel) ? 'selected':''; ?>><?= $descricao; ?></option>
                                                    <?php
                                                }
                                            }
                                        ?>
                                    </select>
                                </div>                

                                <div class="mb-3">
                                    <label>Link</label>
                                    <select class="form-select" name="inputPrograma" disabled>
                                        <?php
                                            $query = "SELECT * FROM programa order by id;";
                                            $query_run = mysqli_query($con, $query);

                                            if(mysqli_num_rows($query_run) > 0)
                                            {
                                                while ($programa = mysqli_fetch_array($query_run))
                                                {
                                                    $ass_aux = $programa['id'];
                                                    $descricao = $programa['descricao']." - (".$programa['nome_programa'].")";
                                                    ?>
                                                    <option value="<?= $ass_aux; ?>" <?= ($ass_aux == $id_programa) ? 'selected' : ''; ?>><?= $descricao; ?></option>
                                                    <?php
                                                }
                                            }
                                        ?>
                                    </select>
                                </div>                

                                <div class="mb-3">
                                    <label>Link Inicial</label><br>
                                    <?php
                                        if ($programa_inicial=="S"){
                                            ?>
                                                <input type="radio" id="inputSim" name="inputProgramaPrincipal" value="Sim" checked>
                                                <label for="inputSim">Sim</label>
                                                <input type="radio" id="inputNao" name="inputProgramaPrincipal" value="Nao">
                                                <label for="inputNao">Não</label><br>
                                            <?php
                                        }else{   
                                            ?>
                                                <input type="radio" id="inputSim" name="inputProgramaPrincipal" value="Sim">
                                                <label for="inputSim">Sim</label>
                                                <input type="radio" id="inputNao" name="inputProgramaPrincipal" value="Nao" checked>
                                                <label for="inputNao">Não</label><br>
                                            <?php
                                        }   
                                    ?>
                                </div>                

                                <div class="mb-3">
                                    <button type="submit" name="update_permissao" class="btn btn-primary">
                                        Atualizar
                                    </button>
                                </div>

                            </form>
                    <?php
                        }
                    ?>

                    </div>
                </div>
            </div>

            <?php include '../partials/footer.php'; ?>

