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
                    <h4>Lista de Usuarios
                        <a href="register.php" class="btn btn-success btn-sm  float-end">Register</a>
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
                                <th>Matricula</th>
                                <th>Grupo</th>
                                <th>Fila</th>
                                <th>Data da Criação</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $query = "SELECT id, 
                                                 name, 
                                                 email, 
                                                 ramal, 
                                                 matricula, 
                                                 a.descricao, 
                                                 createdAt, 
                                                 fila 
                                          FROM user u 
                                          JOIN nivel_acesso a ON a.nivel = u.nivel_acesso
                                          ORDER BY name";
                                $query_run = mysqli_query($con, $query);

                                if(mysqli_num_rows($query_run) > 0)
                                {
                                    while ($user = mysqli_fetch_array($query_run))
                                    {
                                        $descricao = 'Nenhuma';

                                        if ($user['fila']){
                                            $fila = $user['fila'];
                                            $query = "SELECT nome_fila_a_exibir as descricao FROM queue
                                                      WHERE descricao = ?;";
                                            $stmt = mysqli_prepare($con_d, $query);
                                            mysqli_stmt_bind_param($stmt, "s", $fila);
                                            mysqli_stmt_execute($stmt);
                                            mysqli_stmt_bind_result($stmt, $descricao);
                                            mysqli_stmt_fetch($stmt);
                                            mysqli_stmt_close($stmt);
                                        }
                                        ?>
                                        <tr>
                                            <td><?= $user['id']; ?></td>
                                            <td><?= $user['name']; ?></td>
                                            <td><?= $user['email']; ?></td>
                                            <td><?= $user['ramal']; ?></td>
                                            <td><?= $user['matricula']; ?></td>
                                            <td><?= $user['descricao']; ?></td>
                                            <td><?= $descricao; ?></td>
                                            <td><?= $user['createdAt']; ?></td>
                                            <td>
                                                <a href="register-edit.php?id=<?= $user['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                                                <form action="../../models/code.php" method="POST" class="d-inline" onsubmit="return valida();">
                                                    <button type="submit" name="delete_user" value="<?=$user['id'];?>" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }
                                else
                                {
                                    echo "<h5> Nenhum Usuário encontrado </h5>";
                                }
                           	mysqli_stmt_close($stmt);
                            ?>
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include('../partials/footer.php'); ?>

