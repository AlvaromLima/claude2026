<?php include ('../partials/head.php'); ?>
<style>
    #statusQuadro {
        width: 100px;
        height: 50px;
        border: 2px solid black;
        margin: 20px;
        text-align: center;
    }

    #quadroVerde {
        background-color: green;
    }

    #quadroVermelho {
        background-color: red;
    }

    #progress {
        width: 100%;
        background-color: #f3f3f3;
    }
    #progress-bar {
        width: 0%;
        height: 20px;
        background-color: #4caf50;
    }
</style>

<div id="layoutSidenav_content"></div>
<div class="container-fluid px-4">

    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>

    <div class="mb-3">
        Status Dialer
    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Descricao</th>
                    <th>total</th>
                    <th>Status</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Conexão Dialer</td>
                    <td id="conexaoDialer"></td>
                    <td id="statusDialer"></td>
                    <td>
                        <button onclick="stopDialer()" class="btn btn-danger btn-sm">Stop</button>
                        <button onclick="startDialer()" class="btn btn-success btn-sm">Start</button>
                        <!-- button onclick="encerrarTodos()" class="btn btn-success btn-sm">Encerrar Todos</button-->
                        <button id="killButton"  class="btn btn-success btn-sm">Executar Kill</button>
                    </td>    
                </tr>
            </tbody>
        </table>
        <div id="progress">
            <div id="progress-bar"></div>
        </div>
    </div>

    <?php include('../partials/footer.php'); ?>

<script>
    // Função que será chamada ao clicar no botão
    function stopDialer() {
        let comando = "/etc/init.d/issabeldialer stop"; // Substitua pelo comando que deseja executar
        dialer_ajax(comando, '0');
        comando = "systemctl is-active issabeldialer"; // Substitua pelo comando que deseja executar
        dialer_ajax(comando, '2');
    }

    // Função que será chamada ao clicar no botão
    function startDialer() {
        let comando = "/etc/init.d/issabeldialer start"; // Substitua pelo comando que deseja executar
        dialer_ajax(comando, '0');
        comando = "systemctl is-active issabeldialer"; // Substitua pelo comando que deseja executar
        dialer_ajax(comando, '2');
    }

    // Função que será chamada ao clicar no botão
    function encerrarTodos() {
        const comando = "pkill -9 dialer; while pgrep -x 'dialer' > /dev/null; do sleep 1; done; echo 'Processo finalizado.'"; // Substitua pelo comando que deseja executar
        dialer_ajax(comando, '3');
    }

    function conexaoDialer() {
        let comando = "ps aux | grep dialer | wc -l"; // Substitua pelo comando que deseja executar
        dialer_ajax(comando, '1');
        comando = "systemctl is-active issabeldialer"; // Substitua pelo comando que deseja executar
        dialer_ajax(comando, '2');
    }

    function dialer_ajax(comando, val) {
        // Usando $.ajax para enviar a requisição
        $.ajax({
            url: '../../models/executar_ssh.php', // O URL para o script PHP
            type: 'POST',                // Método da requisição (POST)
            data: { comando: comando },  // Envia o comando como dados
            success: function(response) {
                // Se a requisição for bem-sucedida, mostra a resposta
                console.log("Saída Dialer:", response);

                if (val == '1'){
                    const dialer = $('#conexaoDialer');
                    var operacao = document.getElementById('conexaoDialer');
                    operacao.innerText = response;
                    if (operacao.innerText<100){
                        dialer.css('background-color', 'cyan');
                    }else{
                        dialer.css('background-color', 'red');
                    }
                }
                if (val == '2'){
                    const opstatus = $('#statusDialer');
                    var opestatus = document.getElementById('statusDialer');
                    if (response.trim() == 'active'){
                        opestatus.innerText = "ATIVO";
                        opstatus.css('background-color', 'green');
                    }else{
                        opestatus.innerText = "PARADO";
                        opstatus.css('background-color', 'red');
                    }   
                }
                if (val == '3'){
                    alert(response);
                }    

            },
            error: function(xhr, status, error) {
                // Caso haja erro
                console.error("Erro na requisição:", status, error);
            }
        });
    }

    conexaoDialer(); // Chama a função pela primeira vez

    // Chama a função a cada 30 segundos
    setInterval(conexaoDialer, 30000);

    const killButton = document.getElementById('killButton');
    const progressBar = document.getElementById('progress-bar');

    killButton.addEventListener('click', function() {

        // Exibe a caixa de confirmação
        const confirmar = confirm('Tem certeza que deseja continuar?');

        if (!confirmar) {
            return; // Se o usuário cancelar, interrompe a execução
        }

        // Inicia a barra de progresso
        let startTime = Date.now();
        let interval = setInterval(updateProgress, 1000); // Atualiza a cada segundo

        // Função para atualizar a barra de progresso
        function updateProgress() {
            let elapsedTime = (Date.now() - startTime) / 1000; // tempo em segundos
            let progress = (elapsedTime / 10) * 100; // Porcentagem de 0 a 100

            // Atualiza a barra de progresso
            progressBar.style.width = Math.min(progress, 100) + '%';

            // Se passou o tempo máximo (digamos 10 segundos), pare a atualização
            if (progress >= 100) {
                clearInterval(interval);
            }
        }

        // Faz a requisição ao PHP para executar o comando
        fetch('../../models/executar_ssh.php', {
            method: 'POST',
            body: new URLSearchParams({
                killDialer: true
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Se o comando foi executado com sucesso
                console.log('Comando executado em ' + data.execution_time + ' segundos.');
            }
        })
        .catch(error => {
            console.error('Erro ao executar o comando:', error);
        });
    });

</script>    

