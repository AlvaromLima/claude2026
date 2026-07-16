<?php
session_start();
require 'dbcon.php';

if (!isset($_SESSION['2fa_user_id'])) {
    header("Location: ../index.html");
    exit;
}

$codigo = trim($_POST['codigo']);
$idUser = $_SESSION['2fa_user_id'];

$stmt = mysqli_prepare(
    $con,
    "SELECT * FROM user_2fa
     WHERE id_user = ?
     AND codigo = ?
     AND validado = 'N'
     AND expira_em >= NOW()
     ORDER BY id DESC
     LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "is", $idUser,$codigo);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);

    // marca como validado
    $stmt1 = mysqli_prepare(
        $con,
        "UPDATE user_2fa
            SET validado = 'S'
        WHERE id_user = ? AND codigo = ?;"
    );

    mysqli_stmt_bind_param($stmt1, "is", $idUser,$codigo);
    mysqli_stmt_execute($stmt1);
    mysqli_stmt_close($stmt1);

    // 🔥 AGORA SIM você pode redirecionar para
    // um arquivo que finalize o login (ex: login_final.php)
    header("Location: ../login_final.php");
    exit;

} else {
    mysqli_stmt_close($stmt);
    echo "<script>
        alert('Código inválido ou expirado!');
        window.location.href='../views/layout/verifica-codigo.php';
    </script>";
}
