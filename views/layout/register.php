<?php
    session_start();
    require '../../models/dbcon.php';
?>

<!DOCTYPE html>
<html data-bs-theme="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Register - Its/Asternic</title>
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../assets/css/styles-1.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css">
    <link rel="stylesheet" href="../../assets/css/Footer-Clean-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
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

<body class="bg-primary">

    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">

                    <?php include('message.php'); ?>

                    <div class="row justify-content-center">
                        <div class="col-lg-7">
                            <div class="card border-0 shadow-lg rounded-lg mt-3">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-2">Criar Conta</h3>
                                </div>
                                <div class="card-body">
                                    <form action="../../models/code.php" method="post">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3 mb-md-0"><input class="form-control form-control" type="text" id="inputFirstName" placeholder="Entre com seu primeiro nome" name="inputFirstName"><label class="form-label" for="inputFirstName">Primeiro Nome</label></div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating"><input class="form-control form-control" type="text" id="inputLastName" placeholder="Entre com seu Sobrenome" name="inputLastName"><label class="form-label" for="inputLastName">Sobrenome</label></div>
                                            </div>
                                        </div>
                                        <div class="form-floating mb-3"><input class="form-control form-control" type="email" id="inputEmail" placeholder="name@example.com" name="inputEmail"><label class="form-label" for="inputEmail">Email</label></div>
                                        <div class="form-floating mb-3"><input class="form-control form-control" type="text" id="inputMatricula" placeholder="matricula" name="inputMatricula"><label class="form-label" for="inputMatricula">Matricula</label></div>
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control form-control" 
                                                     type="password" 
                                                     id="inputPassword" 
                                                     name="inputPassword" 
                                                     placeholder="Crie sua senha"
                                                     pattern="(?=.*[A-Z])(?=.*[\W_]).{8,}"
                                                     title="Mínimo 8 caracteres, com uma letra maiúscula e um caracter especial"
                                                     required>
                                                    <i class="fa-solid fa-eye-slash toggle-password"
                                                       onclick="toggleSenha('inputPassword', this)"></i>
                                                    <label class="form-label" for="inputPassword">Senha</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3 mb-md-0">
                                                    <input class="form-control form-control" 
                                                     type="password" 
                                                     id="inputPasswordConfirm" 
                                                     placeholder="Confirma Senha" 
                                                     name="inputPasswordConfirm"
                                                     pattern="(?=.*[A-Z])(?=.*[\W_]).{8,}"
                                                     title="Mínimo 8 caracteres, com uma letra maiúscula e um caracter especial"
                                                     required>
                                                    <i class="fa-solid fa-eye-slash toggle-password"
                                                       onclick="toggleSenha('inputPasswordConfirm', this)"></i>
                                                    <label class="form-label" for="inputPasswordConfirm">Confirma Senha</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating mb-3 mb-md-0"><input class="form-control form-control" type="number" id="inputRamal" placeholder="Ramal" name="inputRamal"><label class="form-label" for="inputRamal">Ramal</label></div>
                                            </div>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <select class="form-select" name="inputSupervisor">
                                                <optgroup label="Escolha um Supervisor">
                                                    <option value="0">Nenhum</option>
                                                    <?php
                                                        $nivel = 3;  //Nivel Supervisor

                                                        // Faz o select do banco
                                                        $stmt1 = mysqli_prepare(
                                                            $con,
                                                            "SELECT id, name FROM user where nivel_acesso = ? order by name;"
                                                        );

                                                        mysqli_stmt_bind_param($stmt1, "i", $nivel);
                                                        mysqli_stmt_execute($stmt1);

                                                        /* bind dos campos retornados */
                                                        mysqli_stmt_bind_result(
                                                            $stmt1,
                                                            $id_sup,
                                                            $nome_sup
                                                        );

                                                        while (mysqli_stmt_fetch($stmt1))                                                    
                                                        {
                                                            ?>
                                                            <option value="<?= $id_sup; ?>"> <?= $nome_sup; ?></option>
                                                            <?php
                                                        }
                                                        mysqli_stmt_close($stmt1);
                                                    ?>
                                                </optgroup>
                                            </select><label class="form-label" for="inputSupervisor" width="50%">Supervisor Responsável</label>
                                        </div>                
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" name="inputFila" id="inputFila">
                                                        <optgroup label="Escolha uma Fila">
                                                            <option value="0">Nenhuma</option>
                                                            <?php
                                                                $query = "SELECT * FROM queue ORDER BY ip, queue;";
                                                                $query_run = mysqli_query($con_d, $query);

                                                                if(mysqli_num_rows($query_run) > 0)
                                                                {
                                                                    while ($queue = mysqli_fetch_array($query_run))
                                                                    {
                                                                        $ass_aux = $queue['descricao'];
                                                                        $descricao = $queue['nome_fila_a_exibir'];
                                                            ?>
                                                                        <option value="<?= $ass_aux; ?>"><?= $descricao; ?></option>
                                                            <?php
                                                                    }
                                                                }
                                                            ?>
                                                        </optgroup>
                                                    </select><label class="form-label" for="inputFila" width="50%">Fila</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating mb-3">
                                                    <select class="form-select" name="inputNivel">
                                                        <optgroup label="Escolha um Grupo">
                                                            <?php
                                                                $query = "SELECT * FROM nivel_acesso order by nivel;";
                                                                $query_run = mysqli_query($con, $query);
                                                                if(mysqli_num_rows($query_run) > 0)
                                                                {
                                                                    while ($nivel = mysqli_fetch_array($query_run))
                                                                    {
                                                                        ?>
                                                                            <option value="<?= $nivel['nivel']; ?>"> <?= $nivel['descricao']; ?></option>
                                                                        <?php
                                                                    }
                                                                }
                                                            ?>
                                                        </optgroup>
                                                    </select><label class="form-label" for="inputNivel" width="50%">Group</label>
                                                </div>                
                                            </div>
                                        </div>                
                                        <div class="mt-4 mb-0">
                                            <div class="d-grid"><!--a class="btn btn-primary btn-block" role="button" href="login.html">Create Account</a-->
                                                <button type="submit" name="save_user" class="btn btn-primary">Create Account</button>
                                            </div>                               
                                        </div>
                                    </form>
                                </div>
                                <!--div class="card-footer text-center py-3">
                                    <div class="small"><a href="../../index.html">Você já tem conta? Vai para login</a></div>
                                </div-->
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
        <!--div id="layoutAuthentication_footer">
            <footer class="bg-light mt-auto py-4">
                <div class="container-fluid px-4">
                    <div class="d-flex justify-content-between align-items-center small">
                        <div class="text-muted"><span>Copyright © ITSCS-Website 2025</span></div>
                        <div><a href="#">Privacy Policy</a><span> · </span><a href="#">Terms &amp; Conditions</a></div>
                    </div>
                </div>
            </footer>
        </div-->
    </div>
    <script src="../../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!--script src="../../adaps/assets/js/js/scripts.js"></script-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>
    <!--script src="../../assets/js/assets/demo/chart-area-demo.js"></script>
    <script src="../../assets/js/assets/demo/chart-bar-demo.js"></script>
    <script src="../../assets/js/assets/demo/chart-pie-demo.js"></script-->
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <!--script src="../../assets/js/js/datatables-simple-demo.js"></script-->
    <script src="../../assets/js/Application-Form-Bootstrap-Image-Uploader.js"></script>
    <script src="../../assets/js/Application-Form-submit-form.js"></script>
    <script src="../../assets/js/bs-init.js"></script>
    <script src="../../assets/js/chart.min.js"></script>
    <script src="../../assets/js/jquery.min.js"></script>
    <script src="../../assets/js/theme.js"></script>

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