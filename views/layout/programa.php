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
                    <h4>Link
                        <a href="programa-create.php" class="btn btn-success btn-sm  float-end">Registrar</a>
                    </h4>
                </div>
                <div class="card-body">

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Nome Link</th>
                                <th>Descrição</th>
                                <th>Criado em</th>
                                <th>Menu</th>
                                <th>SubMenu</th>
                                <th>Status</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $query = "SELECT p.id, 
                                                 p.descricao as descricao_programa, 
                                                 nome_programa, 
                                                 DATE_FORMAT(createdat, '%d-%m-%Y %H:%i:%s') as datac,
                                                 status, 
                                                 a.descricao as descricao_m0, 
                                                 c.descricao as descricao_m1 
                                          FROM programa p
                                          inner JOIN  menu_n0 a ON a.id = p.id_menu_n0 
                                          inner JOIN  menu_n1 c ON c.id = p.id_menu_n1 
                                          order by a.id, p.id;";
                                $query_run = mysqli_query($con, $query);

                                if(mysqli_num_rows($query_run) > 0)
                                {
                                    while ($programa = mysqli_fetch_array($query_run))
                                    {
                                        $ativo = ($programa['status']=='S') ? 'Ativo' : 'Inativo';
                                        ?>
                                        <tr>
                                            <td><?= $programa['id']; ?></td>
                                            <td align="left"><?= $programa['nome_programa']; ?></td>
                                            <td align="left"><?= $programa['descricao_programa']; ?></td>
                                            <td><?= $programa['datac']; ?></td>
                                            <td><?= $programa['descricao_m0']; ?></td>
                                            <td><?= $programa['descricao_m1']; ?></td>
                                            <td><?= $ativo; ?></td>
                                            <td>
                                                <a href="programa-edit.php?id=<?= $programa['id']?>" class="btn btn-success btn-sm">Editar</a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }
                                else
                                {
                                    echo "<h5> Nenhum Link encontrado!!!</h5>";
                                }
                            ?>
                            
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <?php include('../partials/footer.php'); ?>

