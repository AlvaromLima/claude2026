<?php
//ob_clean();
header('Content-Type: text/html; charset=utf-8');

session_start();
require '../../models/dbcon.php';
require '../../models/dbcon_asternic.php';

date_default_timezone_set('America/Sao_Paulo');

// Verifica se existe os dados da sessão de login
if(!isset($_SESSION["id_usuario"]) || !isset($_SESSION["nome_usuario"]))
{
    // Usuário não logado! Redireciona para a página de login
    header("Location: ../../index.html");
    exit;
}
?>

<!DOCTYPE html>
<html data-bs-theme="light" lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Atendimento</title>
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/fonts/fontawesome-all.min.css">
    <!--link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css"-->
    <link rel="stylesheet" href="../../assets/css/Footer-Clean-icons.css">
    <!--link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.css"-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery.tablesorter/2.31.2/css/theme.bootstrap_4.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
    <link rel="stylesheet" href="../../assets/css/styles-1.css">
    <link rel="stylesheet" href="../../assets/css/Ludens---1-Index-Table-with-Search--Sort-Filters-v20.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noty/3.1.4/noty.min.css">

    <style>
        /* Estilos CSS para adicionar margem aos inputs e selects -  Protocolos Adicionais - Final */
        .eye-inside {
            position: absolute;
            top: 28px; /* ajusta verticalmente */
            right: 12px;
            cursor: pointer;
            color: #6c757d;
        }

        .eye-inside:hover {
            color: #000;
        }

        .avatar-circle{
            width:32px;
            height:32px;
            border-radius:50%;
            background:#d96b43;
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:12px;
            font-weight:bold;
        }
    </style>

</head>

<body class="sb-nav-fixed">

    <nav class="sb-topnav navbar navbar-expand navbar-dark" style="background: #102b44;color: rgb(109,171,234);">
        <img class="img-fluid" src="../../assets/img/ITS1.png" loading="auto" style="margin-top: 1px;padding-right: 0px;padding-top: 0px;margin-right: -2px;padding-left: 0px;margin-left: 3px;" width="150" height="44">
        <?php
            $nivel =  $_SESSION["nivel_acesso"];
            $status_prg = "S";
            $programa_inicial = "S";
            $linkPrograma = "dashboard.php";

            // Faz o select do banco
            $stmt = mysqli_prepare(
                $con,
                "SELECT p.nome_programa as nprograma 
                 FROM   nivel_programa np 
                 JOIN   programa p ON p.id = np.id_programa 
                 WHERE  p.status = ? 
                 and    programa_inicial = ?
                 and    id_nivel = ?;"
            );

            mysqli_stmt_bind_param($stmt, "ssi", $status_prg, $programa_inicial, $nivel);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $nomePrograma);
            if (mysqli_stmt_fetch($stmt)) {
                $linkPrograma = $nomePrograma;
            }
            
            mysqli_stmt_close($stmt);            
        ?> 
            <a class="navbar-brand ps-3" href="<?= $linkPrograma; ?>" style="background: #102b44;">
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" style="margin-right: -13px;margin-left: 60px;">
                <i class="fas fa-magic" style="font-size: 21px;"></i>
            </button>
            <!-- img class="img-fluid" src="../../assets/img/asternic_logo1.png" loading="auto" style="background: #102b44;margin-top: 1px;padding-right: 0px;padding-top: 0px;margin-right: -28px;padding-left: 0px;margin-left: 46px;" width="108" height="44"-->
        </a>
        <form class="d-none d-md-inline-block ms-auto form-inline me-0 me-md-3 my-2 my-md-0">
            <div class="input-group"><input class="form-control form-control" type="text" aria-describedby="btnNavbarSearch" aria-label="Search for..." placeholder="Search for..." id="userFindInputText"><button class="btn btn-primary" type="button" onclick=findOnClick()><i class="fas fa-search"></i></button></div>
        </form>
        <ul class="nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <!--a class="nav-link dropdown-toggle" aria-expanded="false" data-bs-toggle="dropdown" href="#" id="navbarDropdown" role="button"><i class="fas fa-user fa-fw"></i></a-->
                <?php
                $nomeUsuario = $_SESSION["nome_usuario"];

                $partes = explode(' ', trim($nomeUsuario));

                $iniciais = strtoupper(substr($partes[0], 0, 1));

                if (count($partes) > 1) {
                    $iniciais .= strtoupper(substr($partes[count($partes)-1], 0, 1));
                }
                $primeiroNome = explode(' ', $nomeUsuario)[0];
                ?>

                <a class="nav-link dropdown-toggle d-flex align-items-center"
                aria-expanded="false"
                data-bs-toggle="dropdown"
                href="#"
                id="navbarDropdown"
                role="button">

                    <span class="avatar-circle">
                        <?= $iniciais ?>
                    </span>

                    <span class="ms-2 text-white">
                        <?= htmlspecialchars($primeiroNome) ?>
                    </span>

                </a>                

                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="#" data-toggle="modal" data-target="#modalTrocaSenha">Troca Senha</a></li>
                    <li><a class="dropdown-item" href="#!">Settings</a></li>
                    <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="https://192.168.10.250/sistema/logout.php">Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu" style="background: #183b5b;">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading"><span>INTERFACE</span></div>
                        <!-- Monta Menu dinâmico a partir da tabela menu, submenu, programa e nivel_programa -->
                        <?php
                            $nivel =  $_SESSION["nivel_acesso"];
                            $status_prg = "S";

                            // Faz o select do banco
                            $stmt = mysqli_prepare(
                                $con,
                                "SELECT nm.id, 
                                        nm.descricao as descricao_n0,
                                        p.id,
                                        nome_programa as nprograma, 
                                        p.descricao as descricao_programa, 
                                        m1.descricao as descricao_n1  
                                 FROM   menu_n0 nm 
                                 JOIN   programa p ON nm.id = p.id_menu_n0
                                 JOIN   nivel_programa np on p.id = np.id_programa 
                                 JOIN   menu_n1 m1 on p.id_menu_n1 = m1.id
                                 WHERE  p.status = ?
                                 AND    id_nivel = ?
                                 ORDER BY nm.id, m1.descricao, p.id;"
                            );

                            mysqli_stmt_bind_param($stmt, "si", $status_prg, $nivel);
                            mysqli_stmt_execute($stmt);

                            mysqli_stmt_bind_result(
                                $stmt,
                                $id_nm,
                                $descricao_n0_db,
                                $id_programa,
                                $nprograma_db,
                                $descricao_programa_db,
                                $descricao_n1_db
                            );

                            $tem_registro = false;
                            $descricao_n0 = '';
                            $descricao_n1 = '';
                            $flag = false;
                            $flag1 = false;
                            while (mysqli_stmt_fetch($stmt))
                            {
                                $tem_registro = true;
                            
                                $nivel_programa = array(
                                    'descricao_n0' => $descricao_n0_db,
                                    'descricao_n1' => $descricao_n1_db,
                                    'nprograma' => $nprograma_db,
                                    'descricao_programa' => $descricao_programa_db
                                );
    
                                if ($descricao_n0!=$nivel_programa['descricao_n0'] && $flag){
                                    $flag = false;
                                    if ($flag1){
                                        ?> 
                                            </nav></div>
                                        <?php
                                        $flag1 = false;
                                    }
                                    ?> 
                                        </nav></div>
                                    <?php
                                }

                                if ($descricao_n1!=$nivel_programa['descricao_n1'] && $flag1){
                                    $flag1 = false;
                                    ?> 
                                        </nav></div>
                                    <?php
                                }

                                if ($descricao_n0!=$nivel_programa['descricao_n0'])
                                {   
                                    $descricao = $nivel_programa['descricao_n0'];
                                    $descricao_n0 = preg_replace(array("/(á|à|ã|â|ä)/","/(Á|À|Ã|Â|Ä)/","/(é|è|ê|ë)/","/(É|È|Ê|Ë)/","/(í|ì|î|ï)/","/(Í|Ì|Î|Ï)/","/(ó|ò|õ|ô|ö)/","/(Ó|Ò|Õ|Ô|Ö)/","/(ú|ù|û|ü)/","/(Ú|Ù|Û|Ü)/","/(ñ)/","/(Ñ)/","/(ç|Ç)/"),explode(" ","a A e E i I o O u U n N c C"),$descricao);
                                    $resultado = str_replace(" ", "", $descricao_n0);
                                    $collapse = "#collapse".$resultado;
                                    $id =  "collapse".$resultado;
                                    $flag = true;
                                    $dataparent = "#sidenavAccordion";
                                    $sidenav = "sidenavAccordion".$resultado;

                                    // define os icon a nivel de menu
                                    $figura = 'fas fa-table';
                                    if ($resultado == 'Diretoria'){
                                        $figura = 'fas fa-industry';
                                    }
                                    if ($resultado == 'TI'){
                                        $figura = 'fas fa-database';
                                    }
                                    if ($resultado == 'Operacional' || $resultado == 'Receptivo' || $resultado == 'Callback' || $resultado == 'ControlDesk' ){
                                        $figura = 'fas fa-phone';
                                    }
                                    if ($resultado == 'Retrabalho'){
                                        $figura = 'fas fa-bell';
                                    }
                                    if (strpos($resultado, 'Pesquisa') !== false){
                                        $figura ='fas fa-search';
                                    }

                                    ?> 
                                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="<?= $collapse; ?>" aria-expanded="false" aria-controls="collapseLayouts">
                                            <div class="sb-nav-link-icon"><i class="<?= $figura; ?>"></i></div><?= $nivel_programa['descricao_n0']; ?>
                                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                        </a>
                                    <?php

                                    if ($descricao_n1 != $nivel_programa['descricao_n1'] && $nivel_programa['descricao_n1'] != '') {
                                        $descricao_n1 = $nivel_programa['descricao_n1'];
                                        $resultado1 = str_replace(" ", "", $descricao_n1);
                                        $admin =  "adminCollapse".$resultado1;
                                        $admin1 =  "#adminCollapse".$resultado1;
                                        $sidenav = "sidenavAccordion".$resultado;
                                        $id =  "collapse".$resultado;
                                        $dataparent = "#sidenavAccordion".$resultado1;
                                        $flag1 = true;

                                        // define os icon a nivel de submenu
                                        // retira os caracteres especiais do campo $descricao_n1(submenu)
                                        $nome_n1 = preg_replace(array("/(á|à|ã|â|ä)/","/(Á|À|Ã|Â|Ä)/","/(é|è|ê|ë)/","/(É|È|Ê|Ë)/","/(í|ì|î|ï)/","/(Í|Ì|Î|Ï)/","/(ó|ò|õ|ô|ö)/","/(Ó|Ò|Õ|Ô|Ö)/","/(ú|ù|û|ü)/","/(Ú|Ù|Û|Ü)/","/(ñ)/","/(Ñ)/","/(ç|Ç)/"),explode(" ","a A e E i I o O u U n N c C"),$descricao_n1);
                                        $figura = 'fas fa-table';
                                        if ($nome_n1 == 'Cadastros'){
                                            $figura = 'fas fa-archive';
                                        }
                                        if ($nome_n1 == 'Financeiro'){
                                            $figura = 'fas fa-donate';
                                        }
                                        if ($nome_n1 == 'Relatorios'){
                                            $figura = 'fas fa-print';
                                        }
                                        if ($nome_n1 == 'Usuarios'){
                                            $figura = 'fas fa-user-alt';
                                        }
        
                                        ?>
                                        <div class="collapse" id="<?= $id; ?>" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                            <nav class="sb-sidenav-menu-nested nav accordion" id="<?= $sidenav; ?>">
                                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="<?= $admin1; ?>" aria-expanded="false" aria-controls="<?= $admin; ?>">
                                                    <div class="sb-nav-link-icon"><i class="<?= $figura; ?>"></i></div><?= $descricao_n1; ?><div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                                </a>
                                        <?php
                                        $id =  $admin;
                                    }

                                    if ($flag1){
                                        ?>    
                                            <div class="collapse" id="<?= $id; ?>" aria-labelledby="headingOne" data-bs-parent="<?= $dataparent; ?>">
                                                <nav class="sb-sidenav-menu-nested nav">
                                        <?php
                                    }else{
                                        ?>    
                                            <div class="collapse" id="<?= $id; ?>" aria-labelledby="headingOne" data-bs-parent="<?= $dataparent; ?>">
                                                <nav class="sb-sidenav-menu-nested nav accordion" id="<?= $sidenav; ?>">
                                        <?php
                                    }
                                }

                                $descricao_n0 = $nivel_programa['descricao_n0'];

                                if ($descricao_n1 != $nivel_programa['descricao_n1'] && $nivel_programa['descricao_n1'] != '') {
                                    $descricao_n1 = $nivel_programa['descricao_n1'];
                                    $resultado1 = str_replace(" ", "", $descricao_n1);
                                    $admin =  "adminCollapse".$resultado1;
                                    $admin1 =  "#adminCollapse".$resultado1;
                                    $sidenav = "sidenavAccordion".$resultado;
                                    $dataparent = "#sidenavAccordion".$resultado;
                                    $flag1 = true;

                                    // define os icon a nivel de submenu
                                    // retira os caracteres especiais do campo $descricao_n1(submenu)
                                    $nome_n1 = preg_replace(array("/(á|à|ã|â|ä)/","/(Á|À|Ã|Â|Ä)/","/(é|è|ê|ë)/","/(É|È|Ê|Ë)/","/(í|ì|î|ï)/","/(Í|Ì|Î|Ï)/","/(ó|ò|õ|ô|ö)/","/(Ó|Ò|Õ|Ô|Ö)/","/(ú|ù|û|ü)/","/(Ú|Ù|Û|Ü)/","/(ñ)/","/(Ñ)/","/(ç|Ç)/"),explode(" ","a A e E i I o O u U n N c C"),$descricao_n1);
                                    $figura = 'fas fa-table';
                                    if ($nome_n1 == 'Cadastros'){
                                        $figura = 'fas fa-archive';
                                    }
                                    if ($nome_n1 == 'Financeiro'){
                                        $figura = 'fas fa-donate';
                                    }
                                    if ($nome_n1 == 'Relatorios'){
                                        $figura = 'fas fa-print';
                                    }
                                    if ($nome_n1 == 'Usuarios'){
                                        $figura = 'fas fa-user-alt';
                                    }

                                    ?>
                                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="<?= $admin1; ?>" aria-expanded="false" aria-controls="<?= $admin; ?>">
                                            <div class="sb-nav-link-icon"><i class="<?= $figura; ?>"></i></div><?= $descricao_n1; ?><div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                        </a>
                                        <div class="collapse" id="<?= $admin; ?>" aria-labelledby="headingOne" data-bs-parent="<?= $dataparent; ?>">
                                            <nav class="sb-sidenav-menu-nested nav">
                                    <?php
                                }

                                // monta o icon conforme a descrição do programa
                                $nome_puro = preg_replace(array("/(á|à|ã|â|ä)/","/(Á|À|Ã|Â|Ä)/","/(é|è|ê|ë)/","/(É|È|Ê|Ë)/","/(í|ì|î|ï)/","/(Í|Ì|Î|Ï)/","/(ó|ò|õ|ô|ö)/","/(Ó|Ò|Õ|Ô|Ö)/","/(ú|ù|û|ü)/","/(Ú|Ù|Û|Ü)/","/(ñ)/","/(Ñ)/","/(ç|Ç)/"),explode(" ","a A e E i I o O u U n N c C"),$nivel_programa['descricao_programa']);
                                $figura = 'fas fa-table';
                                if (strpos($nome_puro, 'Dashboard') !== false) {
                                    $figura = 'fas fa-chart-area';
                                }
                                if (strpos($nome_puro, 'Analitico') !== false) {
                                    $figura = 'fas fa-print';
                                }
                                if (strpos($nome_puro, 'Faturamento') !== false) {
                                    $figura = 'fas fa-money-bill-wave';
                                }
                                if (strpos($nome_puro, 'API') !== false || strpos($nome_puro, 'Api') !== false) {
                                    $figura = 'fas fa-rss';
                                }
                                if (strpos($nome_puro, 'Usuario') !== false) {
                                    $figura = 'fas fa-user-alt';
                                }
                                if (strpos($nivel_programa['nprograma'], 'relatorio') !== false) {
                                    $figura = 'fas fa-print';
                                }    
                                ?> 
                                    <a class="nav-link" href="<?= $nivel_programa['nprograma']; ?>"><div class="sb-nav-link-icon"><i class="<?= $figura; ?>"></i></div><?= $nivel_programa['descricao_programa']; ?></a>
                                <?php
                            } // Final do while
                            mysqli_stmt_close($stmt);

                            if ($tem_registro) {
                                if ($flag1){
                                    $flag1 = false;
                                    ?> 
                                        </nav></div>
                                    <?php
                                }
                                ?> 
                                    </nav></div>
                                <?php
                            // Não achou nada na query 
                            }else{ 
                                ?> 
                                    <!-- Monta menu fixo da TI-->
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseTI" aria-expanded="false" aria-controls="collapseTI">
                                        <div class="sb-nav-link-icon"><i class="fas fa-database"></i></div>TI
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="collapseTI" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                        <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionAdm">
                                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#adminCollapseCad" aria-expanded="false" aria-controls="adminCollapseCad">
                                                <div class="sb-nav-link-icon"><i class="fas fa-archive"></i></div>Cadastros <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                            </a>
                                            <div class="collapse" id="adminCollapseCad" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionAdm">
                                                <nav class="sb-sidenav-menu-nested nav">
                                                    <a class="nav-link" href="menu-nivel0.php"><div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>Menu</a>
                                                    <a class="nav-link" href="menu-nivel1.php"><div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>SubMenu</a>
                                                    <a class="nav-link" href="programa.php"><div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>Link</a>
                                                    <a class="nav-link" href="permissao.php"><div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>Permissão</a>
                                                </nav>
                                            </div>
                                        </nav>
                                    </div>
                                <?php
                            }
                        ?>
                    </div>
                </div>
                <!-- div class="sb-sidenav-footer" style="background: #183b5b;">
                    <div class="small"><span>Logged in as:</span></div><span><?php echo $_SESSION["nome_usuario"]; ?></span>
                </div-->
            </nav>
        </div>

