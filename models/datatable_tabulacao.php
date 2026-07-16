<?php
    $data_hoje = date('Ym');
    $protocolo_filtro = '';

    if (isset($_GET['protocolo'])) {
        $protocolo_filtro = trim($_GET['protocolo']);
    }

   //$limite = 10000;
    if (isset($_GET['pagina'])){
        $pagina = max(1, intval($_GET['pagina']));
    }else{
        $pagina = 1;
    }

    if ($protocolo_filtro != '') {
        $stmt = mysqli_prepare(
            $con,
            "SELECT COUNT(*) FROM tabulacao WHERE protocolo = ?;"
        );

        mysqli_stmt_bind_param($stmt, "s", $protocolo_filtro);
    } else {
        $stmt = mysqli_prepare(
            $con,
            "SELECT COUNT(*) FROM tabulacao WHERE DATE_FORMAT(data_tabulacao, '%Y%m') = ?;"
        );

        mysqli_stmt_bind_param($stmt, "s", $data_hoje);
    }
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $total_registros_final);
    mysqli_stmt_fetch($stmt);    
    mysqli_stmt_close($stmt);

    if ( $total_registros_final < 100){
        $limite = 10;
    }else{
        $limite = $total_registros_final * 10 / 100;
    }
    $limite = intval($limite);
    $num_pagina = ceil($total_registros_final/$limite);

    if ($num_pagina > 0 && $pagina > $num_pagina) {
        $pagina = $num_pagina;
    }

    $inicio = ($pagina * $limite) - $limite;

?>