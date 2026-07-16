<?php
session_start();
header('Content-Type: application/json');

require 'dbcon.php'; // conexão banco
require '../libs/password_compat/password.php';

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['status' => 'erro', 'msg' => 'Usuário não autenticado']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$senha = $data['senha'] ? $data['senha'] : '';

if (strlen($senha) < 8) {
    echo json_encode(['status' => 'erro', 'msg' => 'Senha inválida']);
    exit;
}

$senhaBanco = $_SESSION["senha"];
if (senhaEhHashT($senhaBanco)) {
    if (password_verify($senha, $senhaBanco)) {
        echo json_encode(['status' => 'erro', 'msg' => 'Senha deve ser diferente da anterior, tente outra']);
        exit;
    }
}

// Criptografia segura
$senha_hash = password_hash($senha, PASSWORD_BCRYPT);
$userId = (int) $_SESSION['id_usuario'];

$stmt = mysqli_prepare(
    $con,
    "UPDATE user
        SET password = ?,
            data_ultima_troca = NOW(),
            flag_reset_senha = 0
     WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "si", $senha_hash, $userId);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

echo json_encode(['status' => 'ok']);

/* ===============================
   Funções auxiliares (mantidas)
================================ */
function senhaEhHashT($senha) {
    return preg_match('/^\$2[aby]\$/', $senha);
}

