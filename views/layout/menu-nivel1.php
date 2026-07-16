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
                    <h4>SubMenu
                        <a href="menu-nivel1-create.php" class="btn btn-success btn-sm  float-end">Registrar</a>
                    </h4>
                </div>
                <div class="card-body">

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Descrição</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $query = "SELECT * FROM menu_n1 order by id;";
                                $query_run = mysqli_query($con, $query);

                                if(mysqli_num_rows($query_run) > 0)
                                {
                                    while ($menu = mysqli_fetch_array($query_run))
                                    {
                                        ?>
                                        <tr>
                                            <td><?= $menu['id']; ?></td>
                                            <td align="left"><?= $menu['descricao']; ?></td>
                                            <td>
                                                <a href="menu-nivel1-edit.php?Id=<?= $menu['id']; ?>" class="btn btn-success btn-sm">Editar</a>
                                                <form action="../../models/code.php" method="POST" class="d-inline" onsubmit="return valida();">
                                                    <button type="submit" name="delete_menu_nivel1" value="<?=$menu['id'];?>" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }
                                else
                                {
                                    echo "<h5> Nenhum SubMenu encontrado!!!</h5>";
                                }
                            ?>
                            
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <?php include('../partials/footer.php'); ?>

