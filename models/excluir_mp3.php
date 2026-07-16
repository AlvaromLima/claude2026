<?php

// Exclui um .mp3 especifico da pasta temp
if(isset($_POST['arquivo']))
{
    $arquivo = $_POST['arquivo'];

    unlink($arquivo);
    echo $arquivo;

}
?>
