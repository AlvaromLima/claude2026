<?php

    // Caminho do arquivo de áudio .gsm
    $arquivo_gsm = $_POST['arquivogsm'];
    $caminho = $_POST['caminho'];
    $arquivo = $_POST['arquivo'];

    //renomeando para extensão .mp3
    $arquivo_new = str_replace(".gsm",".mp3",$arquivo);

    // Caminho do arquivo de áudio .mp3 de destino
    $arquivo_mp3 = $caminho.$arquivo_new; 

    // Comando FFmpeg para converter .gsm para .mp3
    $comando_ffmpeg = "ffmpeg -i $arquivo_gsm -acodec libmp3lame $arquivo_mp3";
    
    // Executa o comando FFmpeg
    exec($comando_ffmpeg, $output, $status);
    //print_r($output);
    //echo "Status: $status";

    // Verifica se o arquivo .mp3 foi criado com sucesso
    if (file_exists($arquivo_mp3)) {
        // O arquivo .mp3 foi criado com sucesso, agora você pode reproduzi-lo
        echo $arquivo_mp3;
    } else {
        // Ocorreu um erro ao criar o arquivo .mp3
        echo "Erro ao converter o arquivo .gsm para .mp3.";
    }
?>
