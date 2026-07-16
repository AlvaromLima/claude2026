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
                        <h4>Detalhes das Operações
                            <a href="operacao-create.php" class="btn btn-primary float-end">Adicionar Operação</a>
                        </h4>
                    </div>
                    <div class="card-body">

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>IP</th>
                                    <th>Operação</th>
                                    <th>Ativo</th>
                                    <th>Oper Resumida</th>
                                    <th>Gerencial ou TI</th>
                                    <th>Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $query = "SELECT * FROM ips";
                                    $query_run = mysqli_query($con_d, $query);

                                    if(mysqli_num_rows($query_run) > 0)
                                    {
                                        while ($operacao = mysqli_fetch_array($query_run))
                                        {
                                            ?>
                                            <tr>
                                                <td><?= $operacao['ip']; ?></td>
                                                <td><?= $operacao['operacao']; ?></td>
                                                <td><?= $operacao['ativo']; ?></td>
                                                <td><?= $operacao['opresumida']; ?></td>
                                                <td><?= $operacao['gerencialti']; ?></td>
                                                <td>
                                                    <a href="operacao-edit.php?Ip=<?= $operacao['ip']; ?>" class="btn btn-success btn-sm">Editar</a>
                                                    <form action="../../models/code.php" method="POST" class="d-inline" onsubmit="return valida();">
                                                        <button type="submit" name="delete_operacao" value="<?= $operacao['ip'];?>" class="btn btn-danger btn-sm">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    else
                                    {
                                        echo "<h5> Nenhuma operação cadastrada </h5>";
                                    }
                                ?>
                                
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>

    <?php include '../partials/footer.php'; ?>
