<?php
session_start();

if (!isset($_SESSION['trocar_senha_user'])) {
    header('Location: ../../index.html');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Trocar Senha</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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

    .password-group {
        position: relative;
    }

    .password-group input {
        width: 100%;
        padding-right: 40px; /* espaço para o olho */
    }

    .toggle-password {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        cursor: pointer;
        font-size: 18px;
        color: #555;
        user-select: none;
    }

    .toggle-password:hover {
        color: #0d6efd;
    }

</style>

</head>

<body>

<div class="login-box">
    <div class="login-header">
        <img class="img-fluid" src="../../assets/img/asternic_logo1.png" loading="auto" style="margin-top: 5px;padding-right: 0px;padding-top: 0px;margin-right: -28px;padding-left: 0px;margin-left: 20px;" width="108" height="44">
        <h5 class="text-center font-weight-light my-4">Trocar Senha</h5>
    </div>

    <div class="login-body">

        <div class="info">
            Sua senha precisa ser alterada para continuar
        </div>

        <form method="POST" action="../../models/code.php">
            <div class="form-group password-group">
                <input class="form-control"
                 style="width: 280px;" 
                 type="password" 
                 name="nova_senha" 
                 id="nova_senha"
                 placeholder="Nova senha"
                 pattern="(?=.*[A-Z])(?=.*[\W_]).{8,}"
                 title="Mínimo 8 caracteres, com uma letra maiúscula e um caracter especial"
                 required>
                <i class="fa-solid fa-eye-slash toggle-password"
                 onclick="toggleSenha('nova_senha', this)"></i>
             </div>

            <div class="form-group password-group">
                <input class="form-control" 
                 style="width: 280px;" 
                 type="password" 
                 name="confirma_senha" 
                 id="confirma_senha"
                 placeholder="Confirmar nova senha"
                 pattern="(?=.*[A-Z])(?=.*[\W_]).{8,}"
                 title="Mínimo 8 caracteres, com uma letra maiúscula e um caracter especial"
                 required>
                <i class="fa-solid fa-eye-slash toggle-password"
                 onclick="toggleSenha('confirma_senha', this)"></i>
            </div>

            <button type="submit" name="processa_troca_senha" class="btn">Salvar nova senha</button>
        </form>

    </div>
</div>

<script>
    function toggleSenha(inputId, icon) {
        const input = document.getElementById(inputId);

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        }
    }
</script>

</body>
</html>

