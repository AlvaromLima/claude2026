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
                        <h4>Editar Fila 
                            <a href="fila.php" class="btn btn-danger float-end">VOLTAR</a>
                        </h4>
                    </div>
                    <div class="card-body">

                        <?php
                        if(isset($_GET['Ip']) && isset($_GET['Queue']))
                        {
                            $ip = mysqli_escape_string($con_d, $_GET['Ip']);
                            $fila = mysqli_escape_string($con_d, $_GET['Queue']);

                            // Faz o select do banco
                            $stmt = mysqli_prepare(
                                $con_d,
                                "SELECT * FROM queue WHERE ip=? AND queue.queue=?;"
                            );

                            mysqli_stmt_bind_param($stmt, "ss", $ip, $fila);
                            mysqli_stmt_execute($stmt);

                            mysqli_stmt_bind_result(
                                $stmt,
                                $ip_fila,
                                $queue_fila,
                                $descricao,
                                $exibe,
                                $nome_operacao,
                                $nome_fila,
                                $porta_web,
                                $ordem_fila
                            );
                            
                            if (mysqli_stmt_fetch($stmt))
                            {                                
                            ?>
                                <form action="../../models/code.php" method="POST">
                                    <input type="hidden" name="Ip" value="<?= $ip_fila; ?> <?= $queue_fila; ?>">

                                    <div class="mb-3">
                                        <label>Ip</label>
                                        <input type="text" name="Ip" value="<?= $ip_fila; ?>" class="form-control" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <label>Fila</label>
                                        <input type="text" name="Queue" value="<?= $queue_fila; ?>" class="form-control" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <label>Descrição</label>
                                        <input type="text" name="Descricao" value="<?=$descricao; ?>" class="form-control" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <label>Exibe Fila</label>
                                        <input type="text" 
                                               name="Exibe" 
                                               value="<?=$exibe; ?>" 
                                               class="form-control" 
                                               placeholder="S ou N"
                                               maxlength="1"
                                               pattern="[SNsn]"
                                               title="Digite apenas S ou N">
                                    </div>
                                    <div class="mb-3">
                                        <label>Nome da Operação a ser exibido</label>
                                        <input type="text" name="NomeOperacao" value="<?=$nome_operacao; ?>" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label>Nome da Fila a ser exibido</label>
                                        <input type="text" name="NomeFila" value="<?=$nome_fila; ?>" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label>Ordem da Fila a ser exibida</label>
                                        <input type="number" name="OrdemFila" value="<?=$ordem_fila; ?>" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <button type="submit" name="update_fila" class="btn btn-primary">
                                            Atualizar
                                        </button>
                                    </div>

                                </form>
                            <?php
                            }
                            else
                            {
                                echo "<h4>Nenhuma Fila encontrada</h4>";
                            }
                           	mysqli_stmt_close($stmt);

                        }
                        ?>
                    </div>
                </div>
            </div>
            <?php include '../partials/footer.php'; ?>
