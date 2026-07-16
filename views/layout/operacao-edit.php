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
                        <h4>Editar Operação 
                            <a href="operacao.php" class="btn btn-danger float-end">VOLTAR</a>
                        </h4>
                    </div>
                    <div class="card-body">

                        <?php
                        if(isset($_GET['Ip']))
                        {
                            $ip = mysqli_escape_string($con_d, $_GET['Ip']);

                            $stmt = mysqli_prepare(
                                $con_d,
                                "SELECT ip,
                                        operacao,
                                        opresumida,
                                        ativo,
                                        gerencialti
                                 FROM ips WHERE ip=?;"
                            );

                            mysqli_stmt_bind_param($stmt, "s", $ip);
                            mysqli_stmt_execute($stmt);

                            mysqli_stmt_bind_result(
                                $stmt,
                                $ip_ope,
                                $operacao,
                                $opresumida,
                                $ativo,
                                $gerencialti
                            );

                            if (mysqli_stmt_fetch($stmt))
                            {
                                ?>
                                <form action="../../models/code.php" method="POST">
                                    <input type="hidden" name="Ip" value="<?= $ip_ope; ?>">

                                    <div class="mb-3">
                                        <label>Operação</label>
                                        <input type="text" name="Operacao" value="<?=$operacao; ?>" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label>Operação Resumida</label>
                                        <input type="text" name="OpResumida" value="<?=$opresumida; ?>" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label>Ativo</label>
                                        <input type="text" name="Ativo" value="<?=$ativo; ?>" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label>Gerencial ou Ti</label>
                                        <input type="text" name="GerencialTi" value="<?=$gerencialti; ?>" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <button type="submit" name="update_operacao" class="btn btn-primary">
                                            Atualizar Operação
                                        </button>
                                    </div>

                                </form>
                                <?php
                            }
                            else
                            {
                                echo "<h4>Nenhuma Operação encontrada</h4>";
                            }
                            mysqli_stmt_close($stmt);
                        }
                        ?>
                    </div>
                </div>
            </div>
            
            <?php include '../partials/footer.php'; ?>
