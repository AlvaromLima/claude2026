<?php include ('../partials/head.php');?>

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
                    <h4>Pausa
                        <a href="pausa-create.php" class="btn btn-success btn-sm  float-end">Registrar</a>
                    </h4>
                </div>
                <div class="card-body">

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Descrição</th>
                                <th>Tempo em Minutos</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $query = "SELECT * FROM pausa order by id;";
                                $query_run = mysqli_query($con, $query);

                                if(mysqli_num_rows($query_run) > 0)
                                {
                                    while ($menu = mysqli_fetch_array($query_run))
                                    {
                                        ?>
                                        <tr>
                                            <td><?= $menu['id']; ?></td>
                                            <td align="left"><?= $menu['descricao']; ?></td>
                                            <td><?= $menu['tempo']; ?></td>
                                            <td>
                                                <a href="pausa-edit.php?Id=<?= $menu['id']; ?>" class="btn btn-success btn-sm">Editar</a>
                                                <form action="../../models/code.php" method="POST" class="d-inline" onsubmit="return valida();">
                                                    <button type="submit" name="delete_pausa" value="<?=$menu['id'];?>" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }
                                else
                                {
                                    echo "<h5> Nenhuma Pausa encontrado!!!</h5>";
                                }
                            ?>
                            
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <?php include('../partials/footer.php'); ?>

