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
                        <h4>Edit Link
                            <a href="programa.php" class="btn btn-danger float-end">VOLTAR</a>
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
                                "SELECT * FROM programa WHERE id=?;"
                            );

                            mysqli_stmt_bind_param($stmt, "i", $id);
                            mysqli_stmt_execute($stmt);

                            mysqli_stmt_bind_result(
                                $stmt,
                                $id,
                                $nome_programa,
                                $descricao,
                                $id_menu_n0,
                                $id_menu_n1,
                                $createdat,
                                $status
                            );

                            if (!mysqli_stmt_fetch($stmt)) {
                                echo "<h4>Nenhum Link encontrado</h4>";
                                mysqli_stmt_close($stmt);
                                exit;
                            }
                        
                            mysqli_stmt_close($stmt); // 🔥 FECHA ANTES DE QUALQUER OUTRA QUERY                        

                    ?>
                            <form action="../../models/code.php" method="POST">
                                <input type="hidden" name="Id" value="<?= $id; ?>">

                                <div class="mb-3">
                                    <label>Id</label>
                                    <input type="number" class="form-control" value="<?=$id; ?>" disabled>
                                </div>
                                <div class="mb-3">
                                    <label>Nome do Link</label>
                                    <input type="text" name="Programa" class="form-control" value="<?=$nome_programa; ?>">
                                </div>
                                <div class="mb-3">
                                    <label>Descrição</label>
                                    <input type="text" name="Descricao" class="form-control" value="<?=$descricao; ?>">
                                </div>
                                <div class="mb-3">
                                    <label>Status</label>
                                    <input type="text" name="Status" class="form-control" value="<?=$status; ?>">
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
                                                    $ass_aux = $nivel['id'];
                                                    $descricao = $nivel['descricao'];
                                        ?>
                                                    <option value="<?= $ass_aux; ?>" <?= ($ass_aux == $id_menu_n0) ? 'selected':''; ?>><?= $descricao; ?></option>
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
                                                while ($nivel = mysqli_fetch_array($query_run))
                                                {
                                                    $ass_aux = $nivel['id'];
                                                    $descricao = $nivel['descricao'];
                                        ?>
                                                    <option value="<?= $ass_aux; ?>" <?= ($ass_aux == $id_menu_n1) ? 'selected':''; ?>><?= $descricao; ?></option>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </select>
                                </div>                
                                <div class="mb-3">
                                    <button type="submit" name="update_programa" class="btn btn-primary">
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

