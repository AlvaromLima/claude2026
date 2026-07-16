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
                    <h4>Editar User
                        <a href="list-register.php" class="btn btn-danger float-end">VOLTAR</a>
                    </h4>
                </div>
                <div class="card-body">

                    <?php
                    if(isset($_GET['id']))
                    {
                        $id = mysqli_escape_string($con, $_GET['id']);

                        // Faz o select do banco
                        $stmt = mysqli_prepare(
                            $con,
                            "SELECT * FROM user WHERE id=?;"
                        );

                        mysqli_stmt_bind_param($stmt, "i", $id);
                        mysqli_stmt_execute($stmt);

                        mysqli_stmt_bind_result(
                            $stmt,
                            $id,
                            $name,
                            $email,
                            $nivel_acesso,
                            $password,
                            $createdAt,
                            $ramal,
                            $matricula,
                            $fila,
                            $supervisor_responsavel,
                            $data_ult_troca,
                            $enviar_email,
                            $flag_reset_senha
                        );

                        if (!mysqli_stmt_fetch($stmt)) {
                            echo "<h4>Nenhum Usuário encontrado</h4>";
                            mysqli_stmt_close($stmt);
                            exit;
                        }
                    
                        mysqli_stmt_close($stmt); // 🔥 FECHA ANTES DE QUALQUER OUTRA QUERY                        
                        $supervisor = $supervisor_responsavel;
                        if ($supervisor=='') $supervisor=0;

                        ?>
                        <form action="../../models/code.php" method="POST">
                            <input type="hidden" name="Id" value="<?= $id; ?>">

                            <div class="mb-3">
                                <label>Nome</label>
                                <input type="text" name="nome" class="form-control" value="<?=$name; ?>">
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="<?=$email; ?>">
                            </div>
                            <div class="mb-3">
                                <label>Ramal</label>
                                <input type="number" name="ramal" class="form-control" value="<?=$ramal; ?>">
                            </div>
                            <div class="mb-3">
                                <label>Matricula</label>
                                <input type="text" name="matricula" class="form-control" value="<?=$matricula; ?>">
                            </div>
                            <div class="mb-3">
                                <label>Supervisor Responsável</label>
                                <select class="form-select" name="supervisor">
                                    <optgroup label="Escolha um Supervisor">
                                        <option value="0" <?=($supervisor == 0) ? 'selected' : '';?>>Nenhum</option>
                                        <?php
                                            $nivel = 3;  //Nivel Supervisor

                                            // Faz o select do banco
                                            $stmt1 = mysqli_prepare(
                                                $con,
                                                "SELECT id, name FROM user where nivel_acesso = ? order by name;"
                                            );

                                            mysqli_stmt_bind_param($stmt1, "i", $nivel);
                                            mysqli_stmt_execute($stmt1);

                                            /* bind dos campos retornados */
                                            mysqli_stmt_bind_result(
                                                $stmt1,
                                                $id_sup,
                                                $nome_sup
                                            );

                                            while (mysqli_stmt_fetch($stmt1))                                                    
                                            {
                                                if ($supervisor == 0){
                                                    ?>
                                                    <option value="<?= $id_sup; ?>"> <?= $nome_sup; ?></option>
                                                    <?php
                                                }else{
                                                    $id_aux = $id_sup;
                                                    ?>
                                                    <option value="<?= $id_aux; ?>" <?= ($supervisor == $id_sup) ? 'selected':''; ?>><?= $nome_sup; ?></option>
                                                    <?php
                                                    }
                                            }
                                            mysqli_stmt_close($stmt1);

                                        ?>
                                    </optgroup>
                                </select>
                            </div>                
                            <div class="mb-3">
                                <label>Fila</label>
                                <select class="form-select" name="fila">
                                    <optgroup label="Escolha uma Fila">
                                        <option value="0" <?=($fila == '0' || $fila == '' || $fila == null ) ? 'selected' : ''; ?>>Nenhuma</option>
                                        <?php
                                            $query = "SELECT * FROM queue ORDER BY ip, queue;";
                                            $query_run = mysqli_query($con_d, $query);

                                            if(mysqli_num_rows($query_run) > 0)
                                            {
                                                while ($queue = mysqli_fetch_array($query_run))
                                                {
                                                    $ass_aux = $queue['descricao'];
                                                    $descricao = $queue['nome_fila_a_exibir'];
                                        ?>
                                                    <option value="<?= $ass_aux; ?>" <?= ($ass_aux == $fila) ? 'selected':''; ?>><?= $descricao; ?></option>
                                        <?php
                                                }
                                            }
                                        ?>                                            
                                    </optgroup>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Grupo</label>
                                <select class="form-select" name="nivel">
                                    <optgroup label="Selecione">
                                    <?php
                                        $query = "SELECT * FROM nivel_acesso order by nivel;";
                                        $query_run = mysqli_query($con, $query);

                                        if(mysqli_num_rows($query_run) > 0)
                                        {
                                            while ($nivel = mysqli_fetch_array($query_run))
                                            {
                                                $ass_aux = $nivel['nivel'];
                                                $descricao = $nivel['descricao'];
                                    ?>
                                                <option value="<?= $ass_aux; ?>" <?= ($ass_aux == $nivel_acesso) ? 'selected':''; ?>><?= $descricao; ?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                    </optgroup>
                                </select>
                            </div>

                            <div class="mb-3">
                                <button type="submit" name="update_user" class="btn btn-primary">
                                    Atualizar
                                </button>
                            </div>

                        </form>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <?php include('../partials/footer.php'); ?>
