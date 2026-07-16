<?php

//ECCP 
function ECCP_logar($fila, $ramal, $central)
{

    $manager_host = $central->ip;
    $manager_user = $central->man_user;
    $manager_pass = $central->man_pass;
    $agentpass = '';

    if (isset($_SESSION["eccp_password"])) {
        $agentpass = $_SESSION["eccp_password"];
    }

    $agentname = 'SIP/'.$ramal;
    $extension = $ramal;
    
    $x = new ECCP();
    try {
        print "Connect...\n";
        $cr = $x->connect($manager_host, "agentconsole", "agentconsole");
        if (isset($cr->failure)) die('Failed to connect to ECCP - '.$cr->failure->message."\n");
        $x->setAgentNumber($agentname);
        $x->setAgentPass($agentpass);
        print_r($x->getAgentStatus());
        print "Login agent\n";
        $r = $x->loginagent($extension);
        print_r($r);
        $bFalloLogin = FALSE;
        if (!isset($r->failure) && !isset($r->loginagent_response->failure))
        {
            while (!$bFalloLogin) {
                $x->wait_response(1);
                while ($e = $x->getEvent()) {
                    print_r($e);
                    foreach ($e->children() as $ee) $evt = $ee;
                    if ($evt->getName() == 'agentfailedlogin') {
                        $bFalloLogin = TRUE;
                        break;
                    }
                }
                break;
            }
        }    
        print "Disconnect...\n";
        $x->disconnect();
    } catch (Exception $e) {
        print_r($e);
        print_r($x->getParseError());
    }
    
}

function ECCP_deslogar($fila, $ramal, $central)
{

    $manager_host = $central->ip;
    $manager_user = $central->man_user;
    $manager_pass = $central->man_pass;
    $agentpass = '';

    if (isset($_SESSION["eccp_password"])) {
        $agentpass = $_SESSION["eccp_password"];
    }

    $agentname = 'SIP/'.$ramal;

    $x = new ECCP();
    try {
        print "Connect...\n";
        $cr = $x->connect($manager_host, "agentconsole", "agentconsole");
        if (isset($cr->failure)) die('Failed to connect to ECCP - '.$cr->failure->message."\n");
        $x->setAgentNumber($agentname);
        $x->setAgentPass($agentpass);
        print_r($x->logoutagent());
        print "Disconnect...\n";
        $x->disconnect();
    } catch (Exception $e) {
        print_r($e);
        print_r($x->getParseError());
    }
}

function ECCP_pausar($fila, $ramal, $central, $eccp, $tipo){

    $manager_host = $central->ip;
    $manager_user = $central->man_user;
    $manager_pass = $central->man_pass;
    $agentpass = $eccp;

    $agentname = 'SIP/'.$ramal;
    $pausa = $tipo;
    
    $x = new ECCP();
    try {
        print "Connect...\n";
        $cr = $x->connect($manager_host, "agentconsole", "agentconsole");
        if (isset($cr->failure)) die('Failed to connect to ECCP - '.$cr->failure->message."\n");
        $x->setAgentNumber($agentname);
        $x->setAgentPass($agentpass);
        print_r($x->getAgentStatus());
        print "Entrando en pausa...\n";
        $r = $x->pauseagent($pausa);
        print_r($r);
        print "Disconnect...\n";
        $x->disconnect();
    } catch (Exception $e) {
        print_r($e);
        print_r($x->getParseError());
    }
    
}

function ECCP_despausar($fila, $ramal, $central, $eccp){
    
    $manager_host = $central->ip;
    $manager_user = $central->man_user;
    $manager_pass = $central->man_pass;
    $agentpass = $eccp;

    $agentname = 'SIP/'.$ramal;
    //$agentpass = 'ec3c99e69b9d5b82d55da3c90b67a931ff9b5865';
    
    $x = new ECCP();
    try {
        print "Connect...\n";
        $cr = $x->connect($manager_host, "agentconsole", "agentconsole");
        if (isset($cr->failure)) die('Failed to connect to ECCP - '.$cr->failure->message."\n");
        $x->setAgentNumber($agentname);
        $x->setAgentPass($agentpass);
        print_r($x->getAgentStatus());
        print "Saliendo de pausa...\n";
        $r = $x->unpauseagent();
        print_r($r);
        print "Disconnect...\n";
        $x->disconnect();
    } catch (Exception $e) {
        print_r($e);
        print_r($x->getParseError());
    }    

}

/*
function ECCP_status($fila, $ramal, $central){
    
    $manager_host = $central->ip;
    $manager_user = $central->man_user;
    $manager_pass = $central->man_pass;

    $agentname = 'SIP/'.$ramal;
    
    $x = new ECCP();
    try {
        print "Connect...\n";
        $cr = $x->connect($manager_host, "agentconsole", "agentconsole");
        if (isset($cr->failure)) die('Failed to connect to ECCP - '.$cr->failure->message."\n");
        $x->setAgentNumber($agentname);
        $agentStatus = $x->getAgentStatus();
    //	print_r($x->getAgentStatus());
    //	print "Disconnect...\n";
    // Acessa o valor do campo "status"
        $status = (string) $agentStatus->status;
    // Retorna o status no formato JSON
        echo json_encode(["status" => $status]);
        $x->disconnect();
    } catch (Exception $e) {
        print_r($e);
        print_r($x->getParseError());
    }
    
}
*/

function ECCP_status($fila, $ramal, $central)
{

    $ramal = preg_replace('/[^0-9A-Za-z_\-\*]/', '', $ramal);
    $comando = "asterisk -rx \"core show hint {$ramal}\" 2>&1";
    $output = shell_exec($comando);

    $status = 'DESCONHECIDO';

    if (stripos($output, 'State:Idle') !== false) {
        $status = 'LIVRE';
    } elseif (stripos($output, 'State:InUse') !== false) {
        $status = 'OCUPADO';
    } elseif (stripos($output, 'State:Unavailable') !== false) {
        $status = 'DESLOGADO';
    }

    echo json_encode(["status" => $status]);
    
}

function ipDaCentral()
{

    $charset = "utf8mb4"; 
    require 'ami.php';

    try {

        $dsn = "mysql:host=$host_ami;dbname=$dbname_ami;charset=$charset";
        $conexao = new PDO($dsn, $user_ami, $pass_ami, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        //$conexao->setAttribute(PDO::ATTR_ERRMODE ==> PDO::ERRMODE_EXCEPTION);    

        // display a message if not connected to the PostgreSQL successfully
        if(!$conexao){
            echo "Is not Connected to the $dbname database successfully!";
        }else{

            $query = "SELECT ip, usuario, senha FROM ips WHERE ativo = :ativo;"; 

            $statement = $conexao->prepare($query);
            $statement->bindValue(':ativo', 'S', PDO::PARAM_STR);
            $statement->execute();
            $query_result = $statement->fetch();
    
            $central = new StdClass();
            $central->ip = $query_result['ip'];
            $central->man_user = $query_result['usuario'];
            $central->man_pass = $query_result['senha'];
                    
            $conexao = null; // Fecha a conexão com o banco com PDO
            return $central; // ip do issabel homologacao

        }

        $conexao = null; // Fecha a conexão com o banco com PDO

    } catch(PDOException $e) {
        echo 'ERROR: ' . $e->getMessage();
    }

}

function adicionarnafila($fila, $ramal)
{
    $central = ipDaCentral();
    $xml = ECCP_logar($fila, $ramal, $central);
    //var_dump($xml);
}

function removerdafila($fila, $ramal){
    $central = ipDaCentral();
    $xml = ECCP_deslogar($fila, $ramal, $central);
    //var_dump($xml);
}

function pausanafila($fila, $ramal, $eccp, $tipo)
{
    $central = ipDaCentral();
    $xml = ECCP_pausar($fila, $ramal, $central, $eccp, $tipo);
    //var_dump($xml);
}

function despausanafila($fila, $ramal, $eccp)
{
    $central = ipDaCentral();
    $xml = ECCP_despausar($fila, $ramal, $central, $eccp);
    //var_dump($xml);
}

function statusagente($fila, $ramal)
{
    $central = ipDaCentral();
    $xml = ECCP_status($fila, $ramal, $central);
    //var_dump($xml);
}
    
    
