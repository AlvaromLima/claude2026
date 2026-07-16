<?php
/*
header('Content-Type: application/json');

// Definir o caminho de destino
$diretorioDestino = '/var/lib/asterisk/sounds/custom/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar se o arquivo foi enviado corretamente
    if (isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] === UPLOAD_ERR_OK) {
        // Obter informações do arquivo
        $nomeArquivo = $_FILES['arquivo']['name'];
        $arquivoTmp = $_FILES['arquivo']['tmp_name'];

        // URL do servidor de destino
        $urlServidorDestino = '/var/lib/asterisk/sounds/custom/';

        // Inicializar cURL
        $ch = curl_init();

        // Configurar os dados da requisição
        if (function_exists('curl_file_create')) {
            // Para versões mais modernas
            $arquivo = curl_file_create($arquivoTmp, mime_content_type($arquivoTmp), $nomeArquivo);
        } else {
            // Para PHP 5.6
            $arquivo = '@' . $arquivoTmp . ';filename=' . $nomeArquivo . ';type=' . mime_content_type($arquivoTmp);
        }

        $dadosPost = [
            'arquivo' => $arquivo
        ];

        // Configurar opções do cURL
        curl_setopt($ch, CURLOPT_URL, $urlServidorDestino);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dadosPost);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        // Enviar a requisição e obter a resposta
        $resposta = curl_exec($ch);
        $erro = curl_error($ch);

        // Fechar cURL
        curl_close($ch);

        // Verificar se houve erros
        if ($erro) {
            echo json_encode(['message' => 'Erro ao enviar arquivo: ' . $erro]);
            http_response_code(500);
        } else {
            // Retornar a resposta do servidor remoto
            echo json_encode(['message' => 'Arquivo enviado com sucesso!']);
        }
    } else {
        echo json_encode(['message' => 'Nenhum arquivo foi enviado ou ocorreu um erro no envio.']);
        http_response_code(400);
    }
} else {
    echo json_encode(['message' => 'Método inválido. Use POST.']);
    http_response_code(405);
}
*/
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['arquivo'])) {
        $nomeArquivo = $_FILES['arquivo']['name'];
        $arquivoTmp = $_FILES['arquivo']['tmp_name'];
        $destino = '/var/lib/asterisk/sounds/custom/URA_TI.gsm';

        if (move_uploaded_file($arquivoTmp, $destino)) {
            echo json_encode(['message' => 'Arquivo enviado com sucesso!']);
        } else {
            echo json_encode(['message' => 'Erro ao mover o arquivo.']);
        }
    } else {
        echo json_encode(['message' => 'Nenhum arquivo enviado.']);
    }
} else {
    echo json_encode(['message' => 'Use o método POST.']);
}

?>
