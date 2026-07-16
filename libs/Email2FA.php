<?php
/* =============================================
   Includes PHPMailer 5.2
============================================= */
require_once __DIR__ . '/PHPMailer-5.2.28/class.phpmailer.php';
require_once __DIR__ . '/PHPMailer-5.2.28/class.smtp.php';
require_once __DIR__ . '/env.php';

/* =============================================
   Includes PHPMailer (sem Composer) - Localhost - php > 7
============================================== */
//use PHPMailer\PHPMailer\PHPMailer;
//use PHPMailer\PHPMailer\Exception;

//require_once __DIR__ . '/PHPMailer/Exception.php';
//require_once __DIR__ . '/PHPMailer/PHPMailer.php';
//require_once __DIR__ . '/PHPMailer/SMTP.php';
//require_once __DIR__ . '/env.php';

/* ===============================
   Autoload do Composer - Produçao
================================ */
//use PHPMailer\PHPMailer\PHPMailer;
//use PHPMailer\PHPMailer\Exception;
//require_once __DIR__ . '/../vendor/autoload.php';
//require_once __DIR__ . '/env.php';

/* ===============================
   Gera código
================================ */
function gerarCodigo2FA_7() {
    return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

/* ===============================
   Gera código
================================ */
function gerarCodigo2FA_54() {

   // PHP 5.4 não tem random_int
   $numero = mt_rand(0,999999);

   return str_pad($numero,6,'0',STR_PAD_LEFT);
}

/* ===============================
   Envia e-mail com PHPMailer
================================ */
function enviarCodigoEmail($email, $codigo) {

    //dados do email
    $pass_email   = getenv('PASS_EMAIL');
    $host_email   = getenv('HOST_EMAIL');
    $user_email   = getenv('USER_EMAIL');
    $port_email   = getenv('PORT_EMAIL');
    $operacao_email = getenv('OPERACAO_EMAIL');

    $mail = new PHPMailer(true);

    try {
        /* SMTP */
        $mail->IsSMTP();
        $mail->Host       = $host_email;
        $mail->SMTPAuth   = true;
        $mail->Username   = $user_email; 
        $mail->Password   = $pass_email;
        $mail->Port       = $port_email;

        /* Segurança */
        $mail->SMTPSecure = 'ssl';

        /* IMPORTANTE PARA SERVIDORES ANTIGOS */
        $mail->SMTPAutoTLS = true;

        /* Debug (0 = desligado) */
        $mail->SMTPDebug = 0;

        $mail->Helo = "impactateleatendimento.com.br";
        $mail->SMTPOptions = array(
            'ssl' => array(
                  'verify_peer' => false,
                  'verify_peer_name' => false,
                  'allow_self_signed' => true
            )
        );        

        /* Remetente */
        $mail->From = $user_email;
        $mail->FromName = "ITS Customer Service";

        /* Destinatario */
        $mail->AddAddress($email);

        /* Conteúdo */
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = 'Código de acesso - '.$operacao_email;

        $mail->Body = "
            <div style='font-family:Arial'>
                <p>Seu código de acesso é:</p>
                <h2 style='color:#0d6efd'>$codigo</h2>
                <p>Este código expira em 10 minutos.</p>
            </div>
        ";

        $mail->AltBody = "Seu código de acesso é: $codigo";

        if(!$mail->Send()){
         error_log("Erro PHPMailer: ".$mail->ErrorInfo);
         return false;
        }
         return true;

    } catch (Exception $e) {
        error_log("Erro PHPMailer: {$mail->ErrorInfo}");
        return false;
    }
}
