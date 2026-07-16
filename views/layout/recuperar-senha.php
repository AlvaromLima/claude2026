<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Recuperar Senha</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, Helvetica, sans-serif;
        background:  #102b44;
        color: rgb(24,59,91);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-box {
        background: #fff;
        width: 380px;
        border-radius: 8px;
        box-shadow: 0 5px 20px rgba(0,0,0,.25);
    }

    .login-header {
        padding: 20px;
        text-align: center;
        font-size: 22px;
        font-weight: bold;
        border-bottom: 1px solid #ddd;
    }

    .login-body {
        padding: 25px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group input {
        width: 100%;
        padding: 12px;
        border-radius: 5px;
        border: 1px solid #cdd9e5;
        font-size: 14px;
        background: #f6f9fc;
    }

    .form-group input:focus {
        outline: none;
        border-color: #0d6efd;
        background: #fff;
    }

    .btn {
        width: 100%;
        padding: 14px;
        background-color: #e2573a;
        border: none;
        color: #fff;
        font-size: 15px;
        border-radius: 4px;
        cursor: pointer;
    }

    .btn:hover {
        background-color: #cf4e33;
    }

    .info {
        font-size: 13px;
        color: #666;
        text-align: center;
        margin-bottom: 15px;
    }

</style>

</head>

<body>
<div class="login-box">
    <div class="login-header">
        <img class="img-fluid" src="../../assets/img/asternic_logo1.png" loading="auto" style="margin-top: 5px;padding-right: 0px;padding-top: 0px;margin-right: -28px;padding-left: 0px;margin-left: 15px;" width="108" height="44">
        <h5 class="text-center font-weight-light my-4">Recuperar Senha</h5>
    </div>

    <div class="login-body">
        <form method="POST" action="../../models/processa_email.php">
            <div class="form-group">
                <label>E-mail cadastrado</label>
                <input type="email" name="email" placeholder="name@example.com.br" style="width: 300px;" required>
            </div>
            <div class="row">&nbsp;</div>

            <button type="submit" class="btn">Enviar</button>
        </form>
    </div>
</div>

</body>
</html>
