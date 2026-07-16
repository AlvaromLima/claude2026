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
                    <h4>Grupo
                        <a href="nivel-acesso-create.php" class="btn btn-success btn-sm  float-end">Registrar</a>
                    </h4>
                </div>
                <div class="card-body">

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Grupo</th>
                                <th>Descrição</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $query = "SELECT * FROM nivel_acesso order by nivel;";
                                $query_run = mysqli_query($con, $query);

                                if(mysqli_num_rows($query_run) > 0)
                                {
                                    while ($nivel = mysqli_fetch_array($query_run))
                                    {
                                        ?>
                                        <tr>
                                            <td><?= $nivel['nivel']; ?></td>
                                            <td align="left"><?= $nivel['descricao']; ?></td>
                                            <td>
                                                <form action="../../models/code.php" method="POST" class="d-inline" onsubmit="return valida();">
                                                    <button type="submit" name="delete_nivel_acesso" value="<?=$nivel['nivel'];?>" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }
                                else
                                {
                                    echo "<h5> Nenhum Grupo encontrado!!!</h5>";
                                }
                            ?>
                            
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <?php include('../partials/footer.php'); ?>

