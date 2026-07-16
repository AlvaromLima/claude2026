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
                        <h4>Detalhes das Filas
                            <a href="fila-create.php" class="btn btn-primary float-end">Adicionar Fila</a>
                        </h4>
                    </div>
                    <div class="card-body">

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Ip</th>
                                    <th>Fila</th>
                                    <th>Exibe Fila</th>
                                    <th>Nome da Operação a ser Exibido</th>
                                    <th>Nome da Fila a ser Exibida</th>
                                    <th>Ordem da Fila a ser Exibida</th>
                                    <!--th>Porta Web</th-->
                                    <th>Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $query = "SELECT * FROM queue ORDER BY ip, ordem_fila";
                                    $query_run = mysqli_query($con_d, $query);

                                    if(mysqli_num_rows($query_run) > 0)
                                    {
                                        while ($queue = mysqli_fetch_array($query_run))
                                        {
                                            ?>
                                            <tr>
                                                <td><?= $queue['ip']; ?></td>
                                                <td><?= $queue['descricao']; ?></td>
                                                <td><?= $queue['exibe']; ?></td>
                                                <td><?= $queue['nome_operacao_a_exibir']; ?></td>
                                                <td><?= $queue['nome_fila_a_exibir']; ?></td>
                                                <td><?= $queue['ordem_fila']; ?></td>
                                                <!--td><?= $queue['porta_web']; ?></td-->
                                                <td>
                                                    <a href="fila-edit.php?Ip=<?= $queue['ip']?>&Queue=<?= $queue['queue']?>" class="btn btn-success btn-sm">Editar</a>
                                                    <form action="../../models/code.php" method="POST" class="d-inline" onsubmit="return valida();">
                                                       <button type="submit" name="delete_fila" value="<?=$queue['ip']."-".$queue['descricao'];?>" class="btn btn-danger btn-sm">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    else
                                    {
                                        echo "<h5> Nenhuma fila cadastrada </h5>";
                                    }
                                ?>
                                
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
            <?php include '../partials/footer.php'; ?>
