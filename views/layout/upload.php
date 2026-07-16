<?php
$uploadDir = '../../uploads/'; // Pasta onde o arquivo será armazenado temporariamente
//Produçao  
//$uploadDir = '/www/wwwroot/its.cagece.local/uploads/'; // Pasta onde o arquivo será armazenado temporariamente
//Termino Produçao

if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $uploadFile = $uploadDir . basename($file['name']);

    if (move_uploaded_file($file['tmp_name'], $uploadFile)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Nenhum arquivo enviado.']);
}
?>
