<?php
require 'dbcon.php';
require '../libs/Email2FA.php';

session_start();

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;";
$pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
//$conexao->setAttribute(PDO::ATTR_ERRMODE ==> PDO::ERRMODE_EXCEPTION);    

// display a message if not connected to the PostgreSQL successfully
if(!$pdo){
    echo "Is not Connected to the $dbname database successfully!";
}else{

    $email = $_POST['email'];

    $sql = 'SELECT id, nivel_acesso, enviar_email FROM user WHERE email = :email';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if (!$user) {
        echo "<script>alert('E-Mail não cadastrado!');history.back();</script>";
        exit;
    }

    if ($user['nivel_acesso'] == 9) {

        // gera código
        //$codigo = gerarCodigo2FA_54();
        $pdo->prepare(
            "UPDATE user 
             SET flag_reset_senha = 1
             WHERE id = :id"
        )->execute(['id' => $user['id']]);

        echo "<script>alert('Usuário $email. Sua Solicitação de Reset da Senha foi encaminhada. Favor aguardar liberação do pessoal da TI.');location.href='../index.html';</script>";
        exit;
    }

    if  ($user['enviar_email'] == "S"){
        // gera código
        $codigo = gerarCodigo2FA_54();
        $expira = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        // grava no banco
        $pdo->prepare(
            "INSERT INTO user_2fa (id_user, codigo, expira_em)
             VALUES (:id, :codigo, :expira)"
        )->execute(['id' => $user['id'], 'codigo' => $codigo, 'expira' => $expira]);

        // envia e-mail
        $enviado = enviarCodigoEmail($email, $codigo);

        if ($enviado){
            // guarda dados temporários
            $_SESSION['2fa_user_id'] = $user['id'];
            $_SESSION['2fa_login']   = $email;
            $_SESSION['trocar_senha_user'] = $user['id'];

            header("Location: ../views/layout/verifica-codigo-reset.php");
            exit;
        }
    }else{
        $_SESSION['trocar_senha_user'] = $user['id'];

        header("Location: ../views/layout/reset-senha.php");
        exit;
    }    

}

