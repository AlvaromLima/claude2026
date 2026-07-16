<?php
//ini_set('display_errors', 1);
//error_reporting(E_ALL);

session_start();

require 'dbcon.php';
require '../libs/ECCP.class.php';
require '../libs/password_compat/password.php';
require 'fila_ami.php';
require 'function_System.php';

if (isset($_POST['delete_operacao'])) {

    $ip = $_POST['delete_operacao'];

    $stmt = mysqli_prepare(
        $con_d,
        "DELETE FROM ips WHERE ip = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $ip);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Operação excluída com sucesso.";
    } else {
        $_SESSION['message'] = "Não foi possível excluir a Operação!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con_d);

    header("Location: ../views/layout/operacao.php");
    exit;
}

if (isset($_POST['update_operacao'])) {

    $ip = $_POST['Ip'];
    $operacao   = strtoupper($_POST['Operacao']);
    $status     = strtoupper($_POST['Ativo']);
    $opResumida = strtolower($_POST['OpResumida']);
    $GT         = strtoupper($_POST['GerencialTi']);

    // Se status vier vazio, transforma em NULL
    if ($status === '') {
        $status = null;
    }

    $stmt = mysqli_prepare(
        $con_d,
        "UPDATE ips 
            SET operacao = ?, 
                ativo = ?, 
                opresumida = ?, 
                gerencialti = ?
          WHERE ip = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $operacao,
        $status,
        $opResumida,
        $GT,
        $ip
    );

    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) >= 0) {
        $_SESSION['message'] = "Operação atualizada com sucesso";
    } else {
        $_SESSION['message'] = "Operação não atualizada";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con_d);

    header("Location: ../views/layout/operacao.php");
    exit;
}

if (isset($_POST['save_operacao'])) {

    $ip = $_POST['Ip'];

    $usuario = $user_operacao;
    $senha = password_hash($password_operacao, PASSWORD_DEFAULT); // 🔐 hash da senha
    
    $autenticacao = $autenticacao_operacao;
    $status = "S";

    $operacao   = strtoupper($_POST['Operacao']);
    $opResumida = strtolower($_POST['OpResumida']);
    $GT         = strtoupper($_POST['GerencialTi']);

    $stmt = mysqli_prepare(
        $con_d,
        "INSERT INTO ips 
               (ip, usuario, senha, operacao, autorizacao, opresumida, ativo, gerencialti) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssss",
        $ip,
        $usuario,
        $senha,
        $operacao,
        $autenticacao,
        $opResumida,
        $status,
        $GT
    );

    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Operação cadastrada com sucesso!";
    } else {
        $_SESSION['message'] = "Operação não cadastrada";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con_d);

    header("Location: ../views/layout/operacao-create.php");
    exit;
}

if (isset($_POST['update_fila'])) {

    $chave = $_POST['Ip'];

    $pieces = explode(" ", $chave);
    $ip = $pieces[0];
    $fila = (int)$pieces[1];

    // 1️⃣ Busca ordem atual
    $stmt = mysqli_prepare(
        $con_d,
        "SELECT ordem_fila FROM queue WHERE ip = ? AND queue = ?"
    );
    mysqli_stmt_bind_param($stmt, "si", $ip, $fila);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $ordem);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    $exibe = strtoupper($_POST['Exibe']);
    $nomeFila = strtoupper($_POST['NomeFila']);
    $nomeOperacao = strtoupper($_POST['NomeOperacao']);
    $ordemFila = (int)($_POST['OrdemFila'] ?: 1);

    // 2️⃣ Verifica duplicidade de ordem
    if ($ordemFila !== $ordem) {

        $stmt = mysqli_prepare(
            $con_d,
            "SELECT 1 FROM queue WHERE ip = ? AND ordem_fila = ?"
        );
        mysqli_stmt_bind_param($stmt, "si", $ip, $ordemFila);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $total = mysqli_stmt_num_rows($stmt);
        mysqli_stmt_close($stmt);

        if ($total > 0) {
            $_SESSION['message'] = "Já existe essa ordem da Fila cadastrada!";
            header("Location: ../views/layout/fila.php");
            exit;
        }

    }

    // 3️⃣ Update seguro
    $stmt = mysqli_prepare(
        $con_d,
        "UPDATE queue 
         SET exibe = ?, 
             nome_fila_a_exibir = ?, 
             nome_operacao_a_exibir = ?, 
             ordem_fila = ?
         WHERE ip = ? AND queue = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssisi",
        $exibe,
        $nomeFila,
        $nomeOperacao,
        $ordemFila,
        $ip,
        $fila
    );

    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) >= 0) {
        $_SESSION['message'] = "Fila atualizada com sucesso";
    } else {
        $_SESSION['message'] = "Fila não atualizada";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con_d);

    header("Location: ../views/layout/fila.php");
    exit;
}

if (isset($_POST['save_fila'])) {

    $ip = $_POST['Ip'];
    $descricao = strtoupper($_POST['Queue']);
    $exibe = strtoupper($_POST['Exibe']);
    $nomeFila = strtoupper($_POST['NomeFila']);
    $nomeOperacao = strtoupper($_POST['NomeOperacao']);
    $ordemFila = $_POST['OrdemFila'] === '' ? 1 : (int)$_POST['OrdemFila'];

    // 1️⃣ Verifica se já existe descrição
    $stmt = mysqli_prepare(
        $con_d,
        "SELECT 1 FROM queue WHERE ip = ? AND descricao = ?"
    );
    mysqli_stmt_bind_param($stmt, "ss", $ip, $descricao);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $total = mysqli_stmt_num_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($total > 0) {
        $_SESSION['message'] = "Já existe essa Fila cadastrada!";
        header("Location: ../views/layout/fila.php");
        exit;
    }

    // 2️⃣ Verifica se já existe ordem
    $stmt = mysqli_prepare(
        $con_d,
        "SELECT 1 FROM queue WHERE ip = ? AND ordem_fila = ?"
    );
    mysqli_stmt_bind_param($stmt, "si", $ip, $ordemFila);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $total = mysqli_stmt_num_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($total > 0) {
        $_SESSION['message'] = "Já existe essa ordem da Fila cadastrada!";
        header("Location: ../views/layout/fila.php");
        exit;
    }

    // 3️⃣ Busca próximo número da queue (melhor prática: usar AUTO_INCREMENT se possível)
    $stmt = mysqli_prepare(
        $con_d,
        "SELECT COALESCE(MAX(queue),0) + 1 AS nova_queue FROM queue WHERE ip = ?"
    );
    mysqli_stmt_bind_param($stmt, "s", $ip);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $queue);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    // 4️⃣ Insert seguro
    $stmt = mysqli_prepare(
        $con_d,
        "INSERT INTO queue 
            (ip, queue, descricao, exibe, nome_fila_a_exibir, nome_operacao_a_exibir, ordem_fila)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sissssi",
        $ip,
        $queue,
        $descricao,
        $exibe,
        $nomeFila,
        $nomeOperacao,
        $ordemFila
    );

    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Fila cadastrada com sucesso";
    } else {
        $_SESSION['message'] = "Fila não cadastrada";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con_d);

    header("Location: ../views/layout/fila.php");
    exit;
}

if (isset($_POST['delete_fila'])) {

    $chave = $_POST['delete_fila'];
    $pieces = explode("-", $chave);
    $ip = $pieces[0];
    $descricao = $pieces[1];

    $stmt = mysqli_prepare(
        $con_d,
        "DELETE FROM queue WHERE ip = ? AND descricao = ?"
    );

    mysqli_stmt_bind_param($stmt, "ss", $ip, $descricao);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Fila excluída com sucesso";
    } else {
        $_SESSION['message'] = "Fila não excluída";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con_d);

    header("Location: ../views/layout/fila.php");
    exit;
}

if(isset($_POST['delete_tabulacao']))
{
    $id = $_POST['delete_tabulacao'];

    $stmt = mysqli_prepare(
        $con,
        "DELETE FROM tabulacao WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Tabulacao excluído com sucesso.";
    } else {
        $_SESSION['message'] = "Não foi possivel excluir a Tabulação!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/tabulacao.php");
    exit;
}

if (isset($_POST['update_tabulacao'])) {

    $id = (int)$_POST['Id'];
    $opcaoTabulacao = $_POST['inputTabulacao'];
    $observacoes = $_POST['Observacoes'];
    $nome = $_POST['Nome'];

    // Remove caracteres especiais (sua regra mantida)
    $stringSemEspeciais = preg_replace(
        '/[^\p{L}\p{N}\s\.\,\-\!\?]+/u',
        '',
        $observacoes
    );

    $stmt = mysqli_prepare(
        $con,
        "UPDATE tabulacao 
            SET nome = ?, 
                descricao = ?, 
                opcao_tabulacao = ?, 
                data_alteracao = CURRENT_TIMESTAMP
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssi",
        $nome,
        $stringSemEspeciais,
        $opcaoTabulacao,
        $id
    );

    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) >= 0) {
        $_SESSION['message'] = "Tabulação atualizada com sucesso.";
    } else {
        $_SESSION['message'] = "Tabulação não atualizada!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/tabulacao.php");
    exit;
}

if (isset($_POST['save_tabulacao'])) {

    header('Content-Type: application/json; charset=utf-8');

    $ura = '';
    $ptc = '';

    $protocolo = trim($_POST['Protocolo']);
    $telefone = $_POST['Telefone'];
    $data = $_POST['DataTabulacao'];
    $hora = $_POST['HoraTabulacao'];
    $opcaoTabulacao = $_POST['inputTabulacao'];
    $observacoes = $_POST['Observacoes'];
    $nome = $_POST['Nome'];
    $uniqueId = $_POST['UniqueId'];

    $user_id = (int)$_SESSION["id_usuario"];

    if ($telefone == '' || strlen($telefone) < 4){
        echo json_encode([
            "status" => "erro",
            "mensagem" => "Telefone invalido. Favor refazer a tabulação."
        ]);        
        exit;
    }

    // Só verifica protocolo duplicado se ele for válido
    if (!empty($protocolo) && strlen($protocolo) > 9){
        $stmt = mysqli_prepare(
            $con,
            "SELECT 1 FROM tabulacao WHERE protocolo = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "s", $protocolo);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        $total = mysqli_stmt_num_rows($stmt);

        mysqli_stmt_close($stmt);

        if ($total > 0) {
            echo json_encode([
                "status" => "erro",
                "tipo" => "protocolo_existente",
                "mensagem" => "Protocolo já existe. Refaça a tabulação com novo protocolo gerado."
            ]);
            exit;
        }
    }
    
    $stmt = mysqli_prepare(
        $con,
        "INSERT INTO tabulacao 
            (protocolo, telefone, ura, data_tabulacao, 
             hora_tabulacao, descricao, user_id, data_envio, 
             opcao_tabulacao, nome, uniqueid) 
         VALUES (?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssissi",
        $protocolo,
        $telefone,
        $ura,
        $data,
        $hora,
        $observacoes,
        $user_id,
        $opcaoTabulacao,
        $nome,
        $uniqueId
    );

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode([
            "status" => "sucesso",
            "mensagem" => "Tabulação gravada com sucesso."
        ]);
    } else {
        echo json_encode([
            "status" => "erro",
            "mensagem" => "Erro ao gravar tabulação."
        ]);
    }
    mysqli_stmt_close($stmt);
    mysqli_close($con);
    exit;
}

if(isset($_POST['delete_tipo_tabulacao']))
{
    $id = $_POST['delete_tipo_tabulacao'];

    $stmt = mysqli_prepare(
        $con,
        "DELETE FROM tipo_tabulacao WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Tipo de Tabulação excluído com sucesso.";
    } else {
        $_SESSION['message'] = "Não foi possivel excluir o tipo de tabulacao!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/tipo-tabulacao.php");
    exit;
}

if(isset($_POST['update_tipo_tabulacao']))
{
    $id = (int)$_POST['Id'];
    $descricao = $_POST['Descricao'];

    $stmt = mysqli_prepare(
        $con,
        "UPDATE tipo_tabulacao SET descricao = ? WHERE id = ?;"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $descricao,
        $id
    );

    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) >= 0) {
        $_SESSION['message'] = "Tipo de tabulação atualizada com sucesso.";
    } else {
        $_SESSION['message'] = "Tipo de tabulação não atualizada!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/tipo-tabulacao.php");
    exit;
}

if(isset($_POST['save_tipo_tabulacao']))
{
    $descricao = $_POST['Descricao'];

    $stmt = mysqli_prepare(
        $con,
        "INSERT INTO tipo_tabulacao (descricao) VALUES  (?);"
    );

    mysqli_stmt_bind_param($stmt, "s", $descricao);

    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) >= 0) {
        $_SESSION['message'] = "Tipo de Tabulação cadastrado com sucesso.";
    } else {
        $_SESSION['message'] = "Tipo de Tabulação não cadastrado!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/tipo-tabulacao.php");
    exit;
}

if(isset($_POST['delete_user']))
{
    $id = $_POST['delete_user'];

    $stmt = mysqli_prepare(
        $con,
        "DELETE FROM user WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Usuário excluido com sucesso.";
    } else {
        $_SESSION['message'] = "Não foi possivel excluir o Usuário!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/list-register.php");
    exit;
}

if(isset($_POST['update_user'])) {

    $id = (int)$_POST['Id'];
    $name = $_POST['nome'];
    $email = $_POST['email'];
    $ramal = (int)$_POST['ramal'];
    $nivel = (int)$_POST['nivel'];
    $fila = $_POST['fila'];

    // Verifica se o ramal já existe
    if ($ramal > 0) {
        $stmt = mysqli_prepare($con, "SELECT id FROM user WHERE ramal = ?");
        mysqli_stmt_bind_param($stmt, "i", $ramal);
        mysqli_stmt_execute($stmt);
        
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            mysqli_stmt_bind_result($stmt, $id_user);
            mysqli_stmt_fetch($stmt);
    
            if ($id != $id_user) {
                $_SESSION['message'] = "Ramal já cadastrado para outro usuário!";
                mysqli_stmt_close($stmt);
                header("Location: ../views/layout/list-register.php");
                exit(0);
            }
        }
        mysqli_stmt_close($stmt);
    }

    // Atualiza usuário de forma segura
    $stmt = mysqli_prepare(
        $con,
        "UPDATE user 
            SET name = ?, 
                email = ?, 
                nivel_acesso = ?, 
                ramal = ?, 
                fila = ? 
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssissi",
        $name,
        $email,
        $nivel,
        $ramal,
        $fila,
        $id
    );

    mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    if($affected >= 0) {
        $_SESSION['message'] = "Usuário atualizado com sucesso.";
    } else {
        $_SESSION['message'] = "Usuário não atualizado.";
    }

    header("Location: ../views/layout/list-register.php");
    exit(0);
}

if(isset($_POST['save_user']))
{

    $name = mysqli_real_escape_string($con, $_POST['inputFirstName']) . " " . mysqli_real_escape_string($con, $_POST['inputLastName']);
    $email = mysqli_real_escape_string($con, $_POST['inputEmail']);
    $senha = $_POST['inputPassword']; // password_hash vai cuidar da segurança
    $senha_conf = $_POST['inputPasswordConfirm'];
    $nivel = mysqli_real_escape_string($con, $_POST['inputNivel']);
    $fila = mysqli_real_escape_string($con, $_POST['inputFila']);
    $ramal = $_POST['inputRamal'];

    if ($nivel != '9' && $nivel != '10') $fila = '';
    if ($ramal == '') $ramal = 0;

    $erros = senhaValida($senha);    
    
    if ($senha != $senha_conf || strlen($senha) < 8){
        $_SESSION['message'] = "Senha não confere!";
        header("Location: ../views/layout/register.php");
        exit(0);
    }
    
    if (!empty($erros)) {
        foreach ($erros as $erro) {
            $_SESSION['message'] = $erro;
        }
        header("Location: ../views/layout/register.php");
        exit(0);
    }

    // Verifica se o email já existe
    $stmt = mysqli_prepare($con, "SELECT id FROM user WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        $_SESSION['message'] = "Usuário já cadastrado com esse email!!";
        mysqli_stmt_close($stmt);
        header("Location: ../views/layout/register.php");
        exit(0);
    }
    mysqli_stmt_close($stmt);

    // Verifica se o ramal já existe
    if ($ramal > 0) {
        $stmt = mysqli_prepare($con, "SELECT id FROM user WHERE ramal = ?");
        mysqli_stmt_bind_param($stmt, "i", $ramal);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $_SESSION['message'] = "Ramal já cadastrado para outro usuário!";
            mysqli_stmt_close($stmt);
            header("Location: ../views/layout/register.php");
            exit(0);
        }
        mysqli_stmt_close($stmt);
    }

    // Criptografa a senha
    $hash = password_hash($senha, PASSWORD_DEFAULT);

    // Insere o usuário
    $stmt = mysqli_prepare(
        $con, 
        "INSERT INTO user 
            (name,email,password,nivel_acesso,ramal,createdAt,fila)
        VALUES (?,?,?,?,?,NOW(),?)");

    mysqli_stmt_bind_param(
        $stmt,
        "sssiis",
        $name,
        $email,
        $hash,
        $nivel,
        $ramal,
        $fila
    );

    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($con);

    if($result) {
        $_SESSION['message'] = "Usuário cadastrado com sucesso.";
        header("Location: ../views/layout/list-register.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Usuário não cadastrado!";
        header("Location: ../views/layout/list-register.php");
        exit(0);
    }
}

if(isset($_POST['save_user_pause']))
{

    $tipo =  mysqli_real_escape_string($con, $_POST['tipo']);
    $hh =  mysqli_real_escape_string($con, $_POST['hora']);
    $min =  mysqli_real_escape_string($con, $_POST['minutos']);
    if ($tipo == '10' && $min == '00') $min = '10';
    if ($tipo == '11' && $min == '00') $min = '20';
    if ($tipo == '7'  && $min == '00') $min = '60';
    if ($tipo == '8'  && $min == '00') $min = '30';
    if ($min == '60' ){
        $min = '0';
        $hh = '1';    
    }
    $seg =  mysqli_real_escape_string($con, $_POST['segundos']);

    if ($tipo != '7') $hh = '0';
    $hh_sem_tracos = str_replace('-', '', $hh);
    $min_sem_tracos = str_replace('-', '', $min);
    $seg_sem_tracos = str_replace('-', '', $seg);

    // Converte para inteiro
    $hh_int = (int) $hh_sem_tracos;
    $min_int = (int) $min_sem_tracos;
    $seg_int = (int) $seg_sem_tracos;    

    $format = sprintf('%02d:%02d:%02d', $hh_int, $min_int, $seg_int);
    $usuario = $_SESSION["id_usuario"];
    $ramal = $_SESSION["ramal"];
    $fila = $_SESSION["fila"];
    $nivel = $_SESSION["nivel_acesso"];
    $eccp_password = $_SESSION["eccp_password"];

    //verifica se pode usar o eccp - pausa pelo its
    $query = "SELECT count(*) as total FROM eccp WHERE flag_eccp is not null";
    $result_eccp = mysqli_query($con, $query);
    $dados_eccp = mysqli_fetch_array($result_eccp);
    $eccp = $dados_eccp["total"];

    if ($nivel=='9' && $eccp==1){
        if ($fila!='' && $ramal!=''){
            despausanafila($fila, $ramal, $eccp_password);

            // Verifica o horário que o usuário entrou no sistema via ECCP
            $stmt = mysqli_prepare(
                $con,
                "SELECT id_user, datahoralogin, TIME(datahoralogin) as hora 
                 FROM user_login
                 WHERE DATE(datahoralogin) = CURDATE()
                 AND id_user = ?
                 AND eccp = 'S'
                 AND datahoralogout IS NULL
                 ORDER BY datahoralogin DESC
                 LIMIT 1;"
            );
            mysqli_stmt_bind_param($stmt, "i", $usuario);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $id_user, $datahoralogin, $hora);

            /* tenta buscar o registro */
            if (mysqli_stmt_fetch($stmt)) {

                $userlogin = array(
                    'id_user' => $id_user,
                    'datahoralogin' => $datahoralogin,
                    'hora' => $hora
                );

                // Verifica se há tabulação para este agente após o login via ECCP
                $stmt2 = mysqli_prepare(
                    $con,
                    "SELECT * FROM tabulacao
                     WHERE data_tabulacao = CURDATE()
                     AND user_id = ?
                     AND hora_tabulacao > ?;"
                );
                mysqli_stmt_bind_param($stmt2, "is", $usuario, $userlogin['hora']);
                mysqli_stmt_execute($stmt2);
                mysqli_stmt_store_result($stmt2);

                if (mysqli_stmt_num_rows($stmt2) == 0) {
                    sleep(3); // 3 segundos
                    removerdafila($fila, $ramal);
                    adicionarnafila($fila, $ramal);
                }

                mysqli_stmt_close($stmt2);
            }
            mysqli_stmt_close($stmt);

        }
    }

    if ($format!='00:00:00'){

        $result = true; // garante que não terá undefined
        
        $stmt = mysqli_prepare(
            $con,
            "UPDATE audit
                SET data_pausa_final = CURRENT_TIMESTAMP
             WHERE id_user = ?  
             AND id_pausa = ? 
             AND (
                    (
                    TIME(data_pausa_inicio) BETWEEN '23:00:00' AND '23:59:59'
                    AND DATE(data_pausa_inicio) = CURDATE() - INTERVAL 1 DAY
                    )
                    OR DATE(data_pausa_inicio) = CURDATE()
                 )
             AND data_pausa_final IS NULL;"
        );
        mysqli_stmt_bind_param($stmt, "is", $usuario, $tipo);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // Agora verifica se já existe registro igual nos últimos 10 segundos
        $stmt2 = mysqli_prepare(
            $con,
            "SELECT 1
             FROM user_pausa
             WHERE id_user = ?
             AND tipo = ?
             AND ABS(TIMESTAMPDIFF(SECOND, data_pausa, NOW())) < 10
             LIMIT 1;"
        );
        mysqli_stmt_bind_param($stmt2, "is", $usuario, $tipo);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_store_result($stmt2);

        if (mysqli_stmt_num_rows($stmt2) == 0) {
            $stmt = mysqli_prepare(
                $con,
                "INSERT INTO user_pausa (id_user, data_pausa, tempo_pausa, tipo) 
                 VALUES (?, CURRENT_TIMESTAMP, ?, ?);"
            );
            mysqli_stmt_bind_param($stmt, "iss", $usuario, $format, $tipo);
            $result = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($stmt2);
        mysqli_close($con);

        if(!$result) {
            $_SESSION['message'] = "Pausa do Operador não cadastrada. Verifique!!!";
            header("Location: ../views/layout/tabulacao-create.php");
            exit(0);
        }
    }
}

if(isset($_POST['delete_menu_nivel1']))
{
    $id = $_POST['delete_menu_nivel1'];

    $stmt = mysqli_prepare(
        $con,
        "DELETE FROM menu_n1 WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "SubMenu excluído com sucesso.";
    } else {
        $_SESSION['message'] = "Não foi possivel excluir o SubMenu!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/menu-nivel1.php");
    exit;
}

if(isset($_POST['update_menu_nivel1']))
{
    $id = $_POST['Id'];
    $descricao = $_POST['Descricao'];

    $stmt = mysqli_prepare(
        $con,
        "UPDATE menu_n1 SET descricao = ? WHERE id = ?;"
    );

    mysqli_stmt_bind_param($stmt, "si", $descricao, $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "SubMenu atualizado com sucesso.";
    } else {
        $_SESSION['message'] = "SubMenu não atualizada!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/menu-nivel1.php");
    exit;
}

if(isset($_POST['save_menu_nivel1']))
{
    $descricao = $_POST['Descricao'];

    $stmt = mysqli_prepare(
        $con,
        "INSERT INTO menu_n1 ( descricao ) VALUES (?);"
    );

    mysqli_stmt_bind_param($stmt, "s", $descricao);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "SubMenu cadastrado com sucesso!";
    } else {
        $_SESSION['message'] = "SubMenu não cadastrado!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/menu-nivel1.php");
    exit;
}

if(isset($_POST['delete_menu_nivel0']))
{
    $id = $_POST['delete_menu_nivel0'];

    $stmt = mysqli_prepare(
        $con,
        "DELETE FROM menu_n0 WHERE id=?;"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Menu excluído com sucesso.";
    } else {
        $_SESSION['message'] = "Não foi possivel excluir o Menu!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/menu-nivel0.php");
    exit;
}

if(isset($_POST['update_menu_nivel0']))
{
    $id = $_POST['Id'];
    $descricao = $_POST['Descricao'];

    $stmt = mysqli_prepare(
        $con,
        "UPDATE menu_n0 SET descricao = ? WHERE id = ?;"
    );

    mysqli_stmt_bind_param($stmt, "si", $descricao, $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Menu atualizado com sucesso.";
    } else {
        $_SESSION['message'] = "Menu não atualizada!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/menu-nivel0.php");
    exit;
}

if(isset($_POST['save_menu_nivel0']))
{
    $descricao = $_POST['Descricao'];

    $stmt = mysqli_prepare(
        $con,
        "INSERT INTO menu_n0 ( descricao ) VALUES (?);"
    );

    mysqli_stmt_bind_param($stmt, "s", $descricao);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Menu cadastrado com sucesso!";
    } else {
        $_SESSION['message'] = "Menu não cadastrado!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/menu-nivel0-create.php");
    exit;
}

if(isset($_POST['delete_nivel_acesso']))
{
    $nivel = $_POST['delete_nivel_acesso'];

    $stmt = mysqli_prepare(
        $con,
        "DELETE FROM nivel_acesso WHERE nivel=?;"
    );

    mysqli_stmt_bind_param($stmt, "i", $nivel);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Nível de Acesso excluído com sucesso.";
    } else {
        $_SESSION['message'] = "Não foi possivel excluir o Nível de Acesso!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/nivel-acesso.php");
    exit;
}

if(isset($_POST['save_nivel_acesso']))
{
    $nivel = $_POST['Nivel'];
    $descricao = $_POST['Descricao'];

    $stmt = mysqli_prepare(
        $con,
        "INSERT INTO nivel_acesso ( nivel, descricao ) VALUES (?, ?);"
    );

    mysqli_stmt_bind_param($stmt, "is", $nivel, $descricao);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Nível de Acesso cadastrado com sucesso!";
    } else {
        $_SESSION['message'] = "Nível de Acesso não cadastrado!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/nivel-acesso-create.php");
    exit;
}

if(isset($_POST['save_programa']))
{
    $nome = $_POST['Programa'];
    $descricao = $_POST['Descricao'];
    $menu_0 = $_POST['inputMenu0'];
    $menu_1 = $_POST['inputMenu1'];

    $stmt = mysqli_prepare(
        $con,
        "INSERT INTO programa ( nome_programa, descricao, id_menu_n0, id_menu_n1, status ) 
         VALUES (?, ?, ?, ?, 'S');"
    );

    mysqli_stmt_bind_param(
        $stmt, 
        "ssii", 
        $nome, 
        $descricao, 
        $menu_0, 
        $menu_1
    );
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Link cadastrado com sucesso!";
    } else {
        $_SESSION['message'] = "Link não cadastrado!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/programa-create.php");
    exit;
}

if(isset($_POST['update_programa']))
{
    $id = (int) $_POST['Id'];

    $nome = $_POST['Programa'];
    $descricao = $_POST['Descricao'];
    $menu_0 = (int) $_POST['inputMenu0'];
    $menu_1 = (int) $_POST['inputMenu1'];
    $status = $_POST['Status'];
    if($status != "S") $status = "N";

    $stmt = mysqli_prepare(
        $con,
        "UPDATE programa
            SET nome_programa=?,
                descricao=?, 
                id_menu_n0=?, 
                id_menu_n1=?,
                status=?
         WHERE id=?;"
    );

    mysqli_stmt_bind_param(
        $stmt, 
        "ssiisi", 
        $nome, 
        $descricao, 
        $menu_0, 
        $menu_1,
        $status,
        $id
    );
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Link alterado com sucesso!";
    } else {
        $_SESSION['message'] = "Link não alterado!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/programa.php");
    exit;
}

if(isset($_POST['delete_permissao']))
{
    $id = $_POST['delete_permissao'];

    $stmt = mysqli_prepare(
        $con,
        "DELETE FROM nivel_programa WHERE id=?;"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Permissão de Grupos excluído com sucesso.";
    } else {
        $_SESSION['message'] = "Não é possivel excluir a Permissão de Grupos!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/permissao.php");
    exit;
}

if(isset($_POST['update_permissao']))
{
    $id = (int) $_POST['Id'];
    $simnao = $_POST['inputProgramaPrincipal'];

    $sn = '';
    if ($simnao=="Sim") $sn = 'S';

    $stmt = mysqli_prepare(
        $con,
        "UPDATE nivel_programa
            SET programa_inicial=?
         WHERE id=?;"
    );

    mysqli_stmt_bind_param($stmt, "si", $sn, $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Permissão alterado com sucesso!";
    } else {
        $_SESSION['message'] = "Permissao não alterado!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/permissao.php");
    exit;
}

if(isset($_POST['save_permissao']))
{
    $nivel = (int) $_POST['inputNivel'];
    $programa = (int) $_POST['inputPrograma'];
    $simnao = $_POST['inputProgramaPrincipal'];

    $sn = '';
    if ($simnao=="Sim") $sn = 'S';

    $stmt = mysqli_prepare(
        $con,
        "INSERT INTO nivel_programa (id_nivel, id_programa, programa_inicial) 
         VALUES (?, ?, ?);"
    );

    mysqli_stmt_bind_param($stmt, "iis", $nivel, $programa, $sn);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Permissões cadastrado com sucesso!";
    } else {
        $_SESSION['message'] = "Permissões não cadastrado!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/permissao-create.php");
    exit;
}

if(isset($_POST['delete_pausa']))
{
    $id = (int) $_POST['delete_pausa'];

    $stmt = mysqli_prepare(
        $con,
        "DELETE FROM pausa WHERE id=?;"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Pausa excluída com sucesso.";
    } else {
        $_SESSION['message'] = "Não foi possivel excluir a Pausa!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/pausa.php");
    exit;
}

if(isset($_POST['update_pausa']))
{
    $id = (int) $_POST['Id'];
    $descricao = $_POST['Descricao'];
    $tempo = (int) $_POST['Tempo'];

    $stmt = mysqli_prepare(
        $con,
        "UPDATE pausa 
            SET descricao = ?, 
                tempo = ? 
         WHERE id = ?;"
    );

    mysqli_stmt_bind_param($stmt, "sii", $descricao, $tempo, $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Pausa atualizado com sucesso.";
    } else {
        $_SESSION['message'] = "Pausa não atualizada!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/pausa.php");
    exit;
}

if(isset($_POST['save_pausa']))
{
    $descricao = $_POST['Descricao'];
    $tempo = (int) $_POST['Tempo'];
    if ($tempo == '') $tempo = 0;

    $stmt = mysqli_prepare(
        $con,
        "INSERT INTO pausa ( descricao, tempo )
         VALUES (?, ?);"
    );

    mysqli_stmt_bind_param($stmt, "si", $descricao, $tempo);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['message'] = "Pausa cadastrado com sucesso!";
    } else {
        $_SESSION['message'] = "Pausa não cadastrado!";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($con);

    header("Location: ../views/layout/pausa-create.php");
    exit;
}

if(isset($_POST['logout_sistema']))
{
    $ramal = $_SESSION["ramal"];
    $fila = $_SESSION["fila"];
    $nivel = $_SESSION["nivel_acesso"];
    $usuario = $_SESSION["id_usuario"];
    
    //verifica se pode usar o eccp - pausa pelo its
    $query = "SELECT count(*) as total FROM eccp WHERE flag_eccp is not null";
    $result_eccp = mysqli_query($con, $query);
    $dados_eccp = mysqli_fetch_array($result_eccp);
    $eccp = $dados_eccp["total"];

    if ($nivel=='9' && $eccp==1){
        if ($fila != '' && $ramal != '') {

            // 1️⃣ Verifica se o usuário está logado
            $stmt = mysqli_prepare(
                $con,
                "SELECT 1 
                 FROM user_login
                 WHERE id_user = ?
                 AND eccp = 'S'
                 AND (DATE(datahoralogin) = CURDATE()
                    OR DATE(datahoralogin) = CURDATE() - INTERVAL 1 DAY)
                 AND datahoralogout IS NULL
                 LIMIT 1"
            );

            mysqli_stmt_bind_param($stmt, "i", $usuario);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {

                mysqli_stmt_close($stmt);

                // 2️⃣ Atualiza user_login
                $stmt = mysqli_prepare(
                    $con,
                    "UPDATE user_login
                     SET motivo = 'Deslogado do microsip'
                     WHERE id_user = ?
                     AND eccp = 'S'
                     AND (DATE(datahoralogin) = CURDATE()
                        OR DATE(datahoralogin) = CURDATE() - INTERVAL 1 DAY)
                     AND datahoralogout IS NULL"
                );

                mysqli_stmt_bind_param($stmt, "i", $usuario);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                // 3️⃣ Atualiza movimentos
                $stmt = mysqli_prepare(
                    $con,
                    "UPDATE movimentos
                     SET data_movimento = CURRENT_TIMESTAMP,
                         telefone = 0,
                         status = 'Deslogado'
                     WHERE DATE(data_movimento) = CURDATE()
                     AND fila = ?
                     AND ramal = ?"
                );

                mysqli_stmt_bind_param($stmt, "si", $fila, $ramal);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            } else {
                mysqli_stmt_close($stmt);
            }

            mysqli_close($con);
            echo "ok";
        }
        
    }
}

if(isset($_POST['processa_troca_senha']))
{

    if (!isset($_SESSION['trocar_senha_user'])) {
        header('Location: ../index.html');
        exit;
    }

    $senha1 = isset($_POST['nova_senha']) ? $_POST['nova_senha'] : '';
    $senha2 = isset($_POST['confirma_senha']) ? $_POST['confirma_senha'] : '';

    $erros = senhaValida($senha1);    
    if ($senha1 !== $senha2 || strlen($senha1) < 8) {
        echo "<script>alert('Senha não confere');history.back();</script>";
        exit;
    }

    if (!empty($erros)) {
        foreach ($erros as $erro) {
            echo "<script>alert($erro);history.back();</script>";
        }
        exit;
    }
 
    $userId = (int) $_SESSION['trocar_senha_user'];

    // 🔎 Busca senha atual no MySQL
    $stmt = mysqli_prepare($con, "SELECT password FROM user WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result($stmt, $password);
    mysqli_stmt_fetch($stmt);

    mysqli_stmt_close($stmt);
    $senhaBanco = $password;

    // 🚫 Impede reutilizar a mesma senha
    if (senhaEhHashT($senhaBanco)) {
        if (password_verify($senha1, $senhaBanco)) {
            echo "<script>alert('Senha deve ser diferente da anterior, tente outra');history.back();</script>";
            exit;
        }
    }

    // 🔐 Gera novo hash
    $hash = password_hash($senha1, PASSWORD_DEFAULT);

    // 🔄 Atualiza no MySQL
    $stmt = mysqli_prepare(
        $con,
        "UPDATE user
         SET password = ?,
             data_ultima_troca = NOW(),
             flag_reset_senha = 0
         WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "si", $hash, $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    unset($_SESSION['trocar_senha_user']);

    echo "<script>alert('Senha alterada com sucesso!');location.href='../index.html';</script>";
    exit;
}

if(isset($_POST['reset_senha']))
{
    $id = (int) $_POST['reset_senha'];

    // Sempre gerar hash
    $senhaPadrao = password_hash($user_padrao, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare(
        $con,
        "UPDATE user
            SET password = ?,
                data_ultima_troca = NOW() - INTERVAL 30 DAY,
                flag_reset_senha = 0
         WHERE id = ?
           AND flag_reset_senha = 1"
    );

    mysqli_stmt_bind_param($stmt, "si", $senhaPadrao, $id);
    $query_run = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_close($con);

    if($query_run) {
        $_SESSION['message'] = "Senha resetada com sucesso!";
        header("Location: ../views/layout/reset-register.php");
        exit(0);
    }
}

/* ===============================
   Funções auxiliares (mantidas)
================================ */
function senhaEhHashT($senha) {
    return preg_match('/^\$2[aby]\$/', $senha);
}

?>
