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
                    <h4>Permissões 
                        <a href="permissao-create.php" class="btn btn-success btn-sm  float-end">Registrar</a>
                    </h4>
                </div>
                <div class="card-body">

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Grupo</th>
                                <th>Link</th>
                                <th>Menu</th>
                                <th>SubMenu</th>
                                <th>Link Inicial</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $status = 'S';

                                // Faz o select do banco
                                $stmt = mysqli_prepare(
                                    $con,
                                    "SELECT np.id, 
                                            np.id_nivel, 
                                            np.id_programa,
                                            n.descricao as descricao_nivel, 
                                            p.nome_programa,
                                            p.descricao as descricao_programa,
                                            n0.descricao as descricao_n0,
                                            n1.descricao as descricao_n1,
                                            programa_inicial
                                    FROM nivel_programa np
                                    inner JOIN  nivel_acesso n ON n.nivel = np.id_nivel 
                                    inner JOIN  programa p ON p.id = np.id_programa
                                    inner JOIN  menu_n0 n0 ON p.id_menu_n0 = n0.id
                                    inner JOIN  menu_n1 n1 ON p.id_menu_n1 = n1.id
                                    where p.status = ? 
                                    order by n.descricao, n0.descricao, n1.descricao;"
                                );

                                mysqli_stmt_bind_param($stmt, "s", $status);
                                mysqli_stmt_execute($stmt);

                                /* bind dos campos retornados */
                                mysqli_stmt_bind_result(
                                    $stmt,
                                    $id,
                                    $id_nivel,
                                    $id_programa,
                                    $descricao_nivel,
                                    $nome_programa,
                                    $descricao_programa,
                                    $descricao_n0,
                                    $descricao_n1,
                                    $programa_inicial
                                );

                                $existe = false;
                                while (mysqli_stmt_fetch($stmt))
                                {
                                    $existe = true;
                                    ?>
                                    <tr>
                                        <td><?= $id; ?></td>
                                        <td align="left"><?= $descricao_nivel; ?></td>
                                        <td align="left"><?= $descricao_programa." - (".$nome_programa.")"; ?></td>
                                        <td align="left"><?= $descricao_n0; ?></td>
                                        <td align="left"><?= $descricao_n1; ?></td>
                                        <td align="left"><?= $programa_inicial; ?></td>
                                        <td> 
                                            <a href="permissao-edit.php?id=<?= $id; ?>" class="btn btn-success btn-sm">Editar</a>
                                            <form action="../../models/code.php" method="POST" class="d-inline" onsubmit="return valida();">
                                                <button type="submit" name="delete_permissao" value="<?=$id; ?>" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                if (!$existe)
                                {
                                    echo "<h5> Nenhum Nivel X Link encontrado!!!</h5>";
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

