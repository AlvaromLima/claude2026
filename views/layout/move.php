<?php
$uploadDir = 'uploads/'; // Pasta onde o arquivo foi inicialmente enviado
//Produçao  
//$uploadDir = '/www/wwwroot/its.cagece.local/uploads/'; // Pasta onde o arquivo será armazenado temporariamente
//Termino Produçao

$data = json_decode(file_get_contents('php://input'), true);
$destinationFolder = $data['destination'];

if (!is_dir($destinationFolder)) {
    mkdir($destinationFolder, 0777, true);
}

$files = glob($uploadDir . '*'); // Pega todos os arquivos na pasta de upload

if (empty($files)) {
    echo json_encode(['success' => false, 'message' => 'Nenhum arquivo encontrado para mover.']);
    exit;
}

$filename = basename($files[0]); // Assume que há apenas um arquivo para mover
$sourceFile = $uploadDir . $filename;
$destinationFile = rtrim($destinationFolder, '/') . '/' . $filename;
$destinationFile = rtrim($destinationFolder, '/') . '/Reprocessar.xlsx';

if (rename($sourceFile, $destinationFile)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>
