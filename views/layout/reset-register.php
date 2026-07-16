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
                    <h4>Lista de Usuarios para reset das Senhas
                    </h4>
                </div>
                <div class="card-body">

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Ramal</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 

                                $reset = 1;  //true

                                // Faz o select do banco
                                $stmt1 = mysqli_prepare(
                                    $con,
                                    "SELECT id, name, email, ramal FROM user  
                                     where flag_reset_senha = ?
                                     order by name;"
                                );

                                mysqli_stmt_bind_param($stmt1, "s", $reset);
                                mysqli_stmt_execute($stmt1);

                                /* bind dos campos retornados */
                                mysqli_stmt_bind_result(
                                    $stmt1,
                                    $id,
                                    $name,
                                    $email,
                                    $ramal
                                );

                                $existe = false;
                                while (mysqli_stmt_fetch($stmt1))                                                    
                                {
                                    $existe = true;
                                    ?>
                                    <tr>
                                        <td><?= $id; ?></td>
                                        <td><?= $name; ?></td>
                                        <td><?= $email; ?></td>
                                        <td><?= $ramal; ?></td>
                                        <td>
                                            <form action="../../models/code.php" method="POST" class="d-inline">
                                                <button type="submit" name="reset_senha" value="<?=$id; ?>" class="btn btn-danger btn-sm">Reset</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                }

                                if (!$existe) {
                                    echo "<h5> Nenhum Usuário encontrado </h5>";
                                }
                                mysqli_stmt_close($stmt1);

                            ?>
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include('../partials/footer.php'); ?>

