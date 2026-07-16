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
                        <h4>Editar Pausa
                            <a href="pausa.php" class="btn btn-danger float-end">VOLTAR</a>
                        </h4>
                    </div>
                    <div class="card-body">

                        <?php
                        if(isset($_GET['Id']))
                        {
                            $id = mysqli_escape_string($con, $_GET['Id']);

                            // Faz o select do banco
                            $stmt = mysqli_prepare(
                                $con,
                                "SELECT * FROM pausa WHERE id=?;"
                            );

                            mysqli_stmt_bind_param($stmt, "i", $id);
                            mysqli_stmt_execute($stmt);

                            mysqli_stmt_bind_result(
                                $stmt,
                                $id_pausa,
                                $descricao,
                                $tempo
                            );

                            if (mysqli_stmt_fetch($stmt))
                            {
                                ?>
                                <form action="../../models/code.php" method="POST">
                                    <input type="hidden" name="Id" value="<?= $id_pausa; ?>">

                                    <div class="mb-3">
                                        <label>Descrição</label>
                                        <input type="text" name="Descricao" value="<?= $descricao; ?>" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label>Tempo em Minutos</label>
                                        <input type="number" name="Tempo" value="<?= $tempo; ?>" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <button type="submit" name="update_pausa" class="btn btn-primary">
                                            Atualizar Pausa
                                        </button>
                                    </div>

                                </form>
                                <?php
                            }
                            else
                            {
                                echo "<h4>Nenhuma Pausa encontrada</h4>";
                            }
                        }
                        mysqli_stmt_close($stmt);
                        ?>
                    </div>
                </div>
            </div>
            
            <?php include '../partials/footer.php'; ?>
