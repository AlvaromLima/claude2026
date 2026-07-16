<?php
function verificarDataSeMenorQueLimite($dtaInicio)
{
    // Calcula o limite mínimo (6 meses atrás)
    $dataLimite = new DateTime();
    $dataLimite->modify('-6 months'); // Voltar 6 meses
    
    // Formatar a data limite para o formato 'Y-m'
    $anoMesMinimo = $dataLimite->format('Ym');
    
    // Extrair ano e mês de $dtaInicio (supondo formato 'YYYY-MM-DD')
    $anoInicio = substr($dtaInicio, 0, 4); // Ano
    $mesInicio = substr($dtaInicio, 5, 2); // Mês
    
    // Concatenar o ano e mês de $dtaInicio
    $anoMesInicio = $anoInicio . $mesInicio;
    
    // Comparar e retornar se a data de início é anterior ao limite
    return $anoMesInicio <= $anoMesMinimo;
}

function formatarSegundosParaHora($segundos) {
    // Formatar os segundos em horas, minutos e segundos
    $horas = floor($segundos / 3600);
    $minutos = floor(($segundos % 3600) / 60);
    $segundos = $segundos % 60;

    // Se a hora for maior que 24, ajustamos as horas
    //if ($horas >= 24) {
    //    $dias = floor($horas / 24);
    //    $horas -= $dias * 24;
    //}

    // Formatando a string de hora
    return sprintf('%02d:%02d:%02d', $horas, $minutos, $segundos);
    
}

function buscanalista($uniqueid, $list)
{
    $array_uniqueid = [];
    
    foreach( $list as $key => $item ){
        if($item["uniqueid"] == $uniqueid)	
        {
            array_push($array_uniqueid, $item);
        }
    }
    
    return $array_uniqueid;
}

function infohorizontal($itemlist)
{
    $arraycolunainfo = [];
    
    foreach( $itemlist as $key => $item ){
        array_push($arraycolunainfo, $item["info"]);
    }

    return $arraycolunainfo;
}

function uniqueid_dist($callflow_f)
{
    $distinctidunique = [];
    $und = 0;
    foreach( $callflow_f as $key => $item ){
        
        if($item["uniqueid"] != $und)	
        {
            array_push($distinctidunique, $item["uniqueid"]);
            $und = $item["uniqueid"];
            
        }
    
    }

    return $distinctidunique;
}

function senhaValida($senha)
{
    $erros = [];

    if (strlen($senha) < 8) {
        $erros[] = 'A senha deve ter no mínimo 8 caracteres';
    }

    if (!preg_match('/[A-Z]/', $senha)) {
        $erros[] = 'A senha deve conter pelo menos uma letra maiúscula';
    }

    if (!preg_match('/[\W_]/', $senha)) {
        $erros[] = 'A senha deve conter pelo menos um caractere especial';
    }

    if (!preg_match('/[0-9]/', $senha)) {
        $erros[] = 'A senha deve conter pelo menos um número';
    }

    return $erros; // vazio = senha válida
}

?>
