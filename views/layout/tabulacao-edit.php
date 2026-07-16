<?php include ('../partials/head.php'); ?>

<div id="layoutSidenav_content"></div>
<div class="container-fluid px-4">

    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>

        <?php include('message.php'); ?>

        <div class="container-fluid">
            <div class="card shadow">
                <div class="card-header py-3">
                    <p class="text-primary m-0 fw-bold">Editar Atendimento
                    <a href="tabulacao.php" class="btn btn-danger float-end">VOLTAR</a>
                    </p>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="card" id="TableSorterCard"></div>
        </div>

        <section class="text-start position-relative py-4 py-xl-5">
            <div class="card-body">
            <?php
                if(isset($_GET['id']))
                {
                    $id = mysqli_escape_string($con, $_GET['id']);
                    
                    // Faz o select do banco
                    $stmt = mysqli_prepare(
                        $con,
                        "SELECT id, telefone, protocolo, data_tabulacao, hora_tabulacao, opcao_tabulacao, descricao FROM tabulacao WHERE id=?;"
                    );

                    mysqli_stmt_bind_param($stmt, "i", $id);
                    mysqli_stmt_execute($stmt);

                    /* bind dos campos retornados */
                    mysqli_stmt_bind_result(
                        $stmt,
                        $id,
                        $telefone,
                        $protocolo,
                        $data_tabulacao,
                        $hora_tabulacao,
                        $opcao_tabulacao,
                        $descricao_tab
                    );

                    if (!mysqli_stmt_fetch($stmt)) {
                        echo "<h4>Nenhum Tabulação encontrada</h4>";
                        mysqli_stmt_close($stmt);
                        exit;
                    }
                
                    mysqli_stmt_close($stmt); // 🔥 FECHA ANTES DE QUALQUER OUTRA QUERY                        

                    ?>
                    <form action="../../models/code.php" method="POST">
                        <input type="hidden" name="Id" value="<?= $id; ?>">

                        <div class="row align-items-end">

                            <!-- Telefone -->
                            <div class="col-md-3">
                                <label class="form-label">Telefone:</label>
                                <input 
                                    class="form-control" 
                                    type="text" 
                                    name="Telefone" 
                                    id="telefone" 
                                    value="<?= $telefone; ?>"
                                    disabled
                                >
                            </div>

                            <!-- Protocolo -->
                            <div class="col-md-3">
                                <label class="form-label">Protocolo:</label>
                                <input 
                                    class="form-control" 
                                    type="number" 
                                    name="Protocolo" 
                                    id="protocolo" 
                                    value="<?= $protocolo; ?>"
                                    disabled
                                >
                            </div>

                            <!-- Tabulação -->
                            <div class="col-md-3" style="width: 530px;">
                                <label class="form-label text-center w-100">Tipo de Tabulação:</label>
                                <select class="form-control" name="inputTabulacao" id="inputtabulacao">
                                    <optgroup label="Tabulação">
                                        <?php
                                            $query = "SELECT * FROM tipo_tabulacao ORDER BY id";
                                            $query_run = mysqli_query($con, $query);

                                            while ($nivel = mysqli_fetch_assoc($query_run)) {
                                                $ass_aux = $nivel['id'];
                                                $descricao = $nivel['descricao'];
                                        ?>
                                            <option value="<?= $ass_aux; ?>" <?= ($ass_aux == $opcao_tabulacao) ? 'selected':''; ?>><?= $descricao; ?></option>
                                        <?php } ?>
                                    </optgroup>
                                </select>
                            </div>

                        </div>         
                        
                        <div class="row">&nbsp;</div>
                        <div class="row">&nbsp;</div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-primary"></tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><label class="form-label">Data:&nbsp;</label><input type="date" name="DataTabulacao" value="<?= $data_tabulacao; ?>" disabled>&nbsp;</td>
                                        <td><label class="form-label">Hora:&nbsp;</label><input type="time" name="HoraTabulacao" value="<?= $hora_tabulacao; ?>" disabled>&nbsp;</td>
                                    </tr>
                                    <tr></tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- campos: Nome -->
                        <!--div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-primary"></tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><label class="form-label">Cliente:&nbsp;</label><input type="text" class="form-control" name="Nome" id="nome" placeholder="Digite o nome do cliente" style="width: 1100px;">&nbsp;</td>
                                    </tr>
                                    <tr></tr>
                                    <tr></tr>
                                    <tr></tr>
                                </tbody>
                            </table>
                        </div-->

                        <label class="form-label text-center d-xl-flex justify-content-xl-center">Descrição do atendimento</label>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr></tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td></td>
                                        <td><textarea class="bg-info-subtle border-2 form-control" cols="150" rows="3" name="Observacoes"><?= $descricao_tab; ?></textarea></td>
                                        <td></td>
                                    </tr>
                                    <tr></tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr></tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr></tr>
                                </thead>
                                <tbody>
                                    <tr></tr>
                                    <tr></tr>
                                    <tr>
                                        <td></td>
                                        <td class="text-center d-xl-flex justify-content-xl-center">
                                            <form action="../../models/code.php" method="POST" class="d-inline">
                                                <input class="btn btn-lg btn-primary d-xl-flex justify-content-xl-center align-items-xl-center" type="submit" readonly="" name="update_tabulacao">
                                            </form>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                
                    </form>
            <?php
                }
            ?>    
            </div>

        </section>

    <?php include('../partials/footer.php'); ?>

