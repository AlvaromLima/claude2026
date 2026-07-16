<?php include ('../partials/head.php'); ?>

<div id="layoutSidenav_content"></div>
<div class="container-fluid px-4">

    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>

    <div class="row">
        <?php include('message.php'); ?>
        <?php include('../../models/datatable_tabulacao.php') ?>

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Tabulação
                        <!--a href="tabulacao-create.php" class="btn btn-success btn-sm  float-end">Registrar</a-->
                    </h4>
                </div>
                <div class="card-body">
                    <?php $protocolo_filtro_html = htmlspecialchars($protocolo_filtro, ENT_QUOTES, 'UTF-8'); ?>
                    <form method="get" action="tabulacao.php" class="row g-2 align-items-end mb-3">
                        <div class="col-md-4">
                            <label class="form-label" for="protocolo">Protocolo</label>
                            <input type="text" class="form-control" id="protocolo" name="protocolo" value="<?= $protocolo_filtro_html; ?>" placeholder="Informe o protocolo">
                        </div>
                        <div class="col-md-auto">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filtrar</button>
                            <?php if ($protocolo_filtro != '') { ?>
                                <a href="tabulacao.php" class="btn btn-secondary"><i class="fas fa-times"></i> Limpar</a>
                            <?php } ?>
                        </div>
                    </form>

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Usuário</th>
                                <th>Telefone</th>
                                <th>Protocolo</th>
                                <th>Data</th>
                                <th>Hora</th>
                                <th>Tabulação</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $data_hoje = date('Ym');

                                // Faz o select do banco
                                if ($protocolo_filtro != '') {
                                    $stmt = mysqli_prepare(
                                        $con,
                                        "SELECT t.id, 
                                                u.name, 
                                                telefone, 
                                                protocolo,
                                                data_tabulacao, 
                                                hora_tabulacao, 
                                                opcao_tabulacao, 
                                                p.descricao 
                                         FROM tabulacao t 
                                         INNER JOIN user u ON t.user_id = u.id
                                         INNER JOIN tipo_tabulacao p ON t.opcao_tabulacao = p.id
                                         where t.protocolo = ? 
                                         order by t.data_tabulacao desc, t.hora_tabulacao desc 
                                         limit $limite offset $inicio;"
                                    );

                                    mysqli_stmt_bind_param($stmt, "s", $protocolo_filtro);
                                } else {
                                    $stmt = mysqli_prepare(
                                        $con,
                                        "SELECT t.id, 
                                                u.name, 
                                                telefone, 
                                                protocolo,
                                                data_tabulacao, 
                                                hora_tabulacao, 
                                                opcao_tabulacao, 
                                                p.descricao 
                                         FROM tabulacao t 
                                         INNER JOIN user u ON t.user_id = u.id
                                         INNER JOIN tipo_tabulacao p ON t.opcao_tabulacao = p.id
                                         where DATE_FORMAT(data_tabulacao, '%Y%m') = ? 
                                         order by t.data_tabulacao desc, t.hora_tabulacao desc 
                                         limit $limite offset $inicio;"
                                    );

                                    mysqli_stmt_bind_param($stmt, "s", $data_hoje);
                                }

                                mysqli_stmt_execute($stmt);

                                /* bind dos campos retornados */
                                mysqli_stmt_bind_result(
                                    $stmt,
                                    $id,
                                    $nome,
                                    $telefone,
                                    $protocolo,
                                    $data_tabulacao, 
                                    $hora_tabulacao,
                                    $opcao_tabulacao,
                                    $descricao
                                );

                                $existe = false;
                                while (mysqli_stmt_fetch($stmt))                                                    
                                {
                                    $existe = true;
                                    $date_aux = date( 'd/m/Y' , strtotime( $data_tabulacao ))
                                    ?>
                                    <tr>
                                        <td><?= $id; ?></td>
                                        <td align="left"><?= $nome; ?></td>
                                        <td><?= $telefone; ?></td>
                                        <td><?= $protocolo; ?></td>
                                        <td><?= $date_aux; ?></td>
                                        <td><?= $hora_tabulacao; ?></td>
                                        <td align="left"><?= $descricao; ?></td>
                                        <td>
                                            <a href="tabulacao-edit.php?id=<?= $id; ?>" class="btn btn-success btn-sm">Edit</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                if (!$existe) {
                                    $mensagem_sem_registro = ($protocolo_filtro != '') ? 'Protocolo n&atilde;o encontrado' : 'Nenhuma Tabula&ccedil;&atilde;o encontrada!!!';
                                    echo "<tr><td colspan=\"8\"><h5 class=\"mb-0\">$mensagem_sem_registro</h5></td></tr>";
                                }
                                mysqli_stmt_close($stmt);

                            ?>
                            
                        </tbody>
                    </table>
                </div>
                <?php
                    //Verificar a pagina anterior e posterior
                    $pagina_anterior = $pagina - 1;
                    $pagina_posterior = $pagina + 1;
                    $parametros_paginacao = ($protocolo_filtro != '') ? '&amp;protocolo=' . urlencode($protocolo_filtro) : '';
                ?>
                <!--div class="row"-->
                    <div class="col-md-6">
                        <nav class="d-lg-flex justify-content-lg-end dataTables_paginate paging_simple_numbers">
                            <ul class="pagination justify-content-lg-end" >
                                <li>
                                    <?php
                                    if($pagina_anterior != 0){ ?>
                                        <a class="page-link" href="tabulacao.php?pagina=<?php echo $pagina_anterior . $parametros_paginacao; ?>" aria-label="Previous">
                                            <span class="page-item" aria-hidden="true">&laquo;</span>
                                        </a>
                                    <?php }else{ ?>
                                        <span class="page-item" aria-hidden="true">&laquo;</span>
                                    <?php }  ?>
                                </li>
                                <?php 
                                    //Apresentar a paginacao
                                    for($i = 1; $i < $num_pagina + 1; $i++){ ?>
                                        <li class="page-item"><a class="page-link" href="tabulacao.php?pagina=<?php echo $i . $parametros_paginacao; ?>"><?php echo $i; ?></a></li>
                                <?php } ?>
                                <li>
                                    <?php
                                    if($pagina_posterior <= $num_pagina){ ?>
                                        <a class="page-link" href="tabulacao.php?pagina=<?php echo $pagina_posterior . $parametros_paginacao; ?>" aria-label="Next">
                                            <span class="page-item" aria-hidden="true">&raquo;</span>
                                        </a>
                                    <?php }else{ ?>
                                        <span class="page-item" aria-hidden="true">&raquo;</span>
                                    <?php }  ?>
                                </li>
                            </ul>
                        </nav>
                    </div>
                <!--/div-->

            </div>
        </div>
    </div>

    <?php include('../partials/footer.php'); ?>

