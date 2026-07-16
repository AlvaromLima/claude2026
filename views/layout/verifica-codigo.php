<?php
session_start();

if (!isset($_SESSION['2fa_user_id'])) {
    header("Location: ../../index.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Confirmação de Acesso</title>
<style>
    body {
        margin: 0;
        height: 100vh;
        background:  #102b44;
        color: rgb(24,59,91);
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: Arial, sans-serif;
    }

    .card {
        background: #fff;
        width: 360px;
        border-radius: 6px;
        padding: 30px;
        box-shadow: 0 5px 15px rgba(0,0,0,.2);
    }

    .card h5 {
        text-align: center;
        margin-bottom: 20px;
    }

    .info {
        font-size: 14px;
        color: #555;
        text-align: center;
        margin-bottom: 20px;
    }

    .form-group {
        background: #eef5ff;
        border-radius: 5px;
        padding: 10px;
        margin-bottom: 15px;
    }

    .form-group input {
        width: 100%;
        border: none;
        background: transparent;
        font-size: 16px;
        outline: none;
        text-align: center;
        letter-spacing: 6px;
        font-weight: bold;
    }

    button {
        width: 100%;
        padding: 14px;
        background-color: #e2573a;
        border: none;
        color: #fff;
        font-size: 15px;
        border-radius: 4px;
        cursor: pointer;
    }

    button:hover {
        background-color: #cf4e33;
    }

    .links {
        text-align: center;
        margin-top: 15px;
    }

    .links a {
        font-size: 13px;
        color: #0d6efd;
        text-decoration: none;
        display: block;
        margin-top: 5px;
    }
</style>
</head>

<body style="background: #102b44;color: rgb(24,59,91);">

<div class="card">
    <img class="img-fluid" src="../../assets/img/asternic_logo1.png" loading="auto" style="margin-top: 5px;padding-right: 0px;padding-top: 0px;margin-right: -28px;padding-left: 0px;margin-left: 140px;" width="108" height="44">
    <h5 class="text-center font-weight-light my-4">Confirmação de Acesso</h5>

    <div class="info">
        Enviamos um código de 6 dígitos para seu e-mail.
    </div>

    <form method="POST" action="../../models/valida_codigo.php">
        <div class="form-group">
            <input type="text"
                   name="codigo"
                   maxlength="6"
                   placeholder="••••••"
                   required>
        </div>

        <button type="submit">Validar código</button>
    </form>

    <div class="links">
        <!--a href="reenviar_codigo.php">Reenviar código</a-->
        <a href="../../index.html">Voltar ao login</a>
    </div>
</div>

</body>
</html>

