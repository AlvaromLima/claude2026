<?php 
include('../partials/head.php');
require('../../libs/ECCP.class.php');
require('../../models/fila_ami.php');

// pega a fila da sessão
$fila = $_SESSION["fila"];
$descricaoFila = $fila; // valor padrão caso não encontre nada

// tenta buscar no banco
$sql = "SELECT nome_fila_a_exibir FROM queue WHERE descricao = ?";
$stmt = $con_d->prepare($sql);
$stmt->bind_param("s", $fila);
$stmt->execute();
$stmt->bind_result($descricao);
if ($stmt->fetch()) {
    $descricaoFila = $descricao;
}
$stmt->close();
?>

<div id="layoutSidenav_content"></div>
<div class="container-fluid px-4">

    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>

    <?php include('message.php'); ?>

    <div class="container-fluid">
        <div class="card shadow">
            <div class="card-header py-3">
                <p class="text-primary m-0 fw-bold">Cadastro de Atendimento</p>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="card" id="TableSorterCard"></div>
    </div>

    <section class="text-start position-relative py-4 py-xl-5">
        <div class="card-body">
            <form id="frmTabucacaoCreate">
                <input type="hidden" name="ramal" id="ramal" value='<?= $_SESSION["ramal"]; ?>'>
                <input type="hidden" name="DataTabulacao" id="datatabulacao" value="">
                <input type="hidden" name="HoraTabulacao" id="horatabulacao" value="">
                <button type="button" id="pausa" class="btn btn-warning mb-2" data-toggle="modal" data-target="#modal_escolhe_pausa" style="width: 185px">Pausa</button>
                <input type="button" id="enviaDados" value="Salvar Tabulação" class="btn btn-success mb-2" style="width: 185px" name="save_tabulacao">

                <div class="row">
                    <div class="col">
                        <div class="form-floating mb-1">
                            <input type="text" class="form-control form-control-sm bg-info" id="sip" style="width: 220px; height:70px;" value='<?= $_SESSION["ramal"]; ?>' disabled>
                            <label for="floatingInput" style="width: 250px;">Ramal</label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-floating mb-1">
                            <input type="text" class="form-control form-control-sm bg-success" id="tempochamada" style="width:220px; height:70px;" value="00:00:00" disabled>
                            <label for="floatingInput" style="width: 250px;">Tempo de chamada</label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-floating mb-1">
                            <input type="text" class="form-control form-control-sm bg-info" id="fila" style="width: 220px; height:70px;" value='<?= htmlspecialchars($descricaoFila) ?>' disabled>
                            <label for="floatingInput" style="width: 250px;">Fila</label>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-floating mb-1">
                            <input type="text" class="form-control form-control-sm bg-success" id="status" style="width: 220px; height:70px;" value='Deslogado' disabled>
                            <label for="floatingInput" style="width: 250px;">Status</label>
                        </div>
                    </div>
                </div>

                <div class="row">&nbsp;</div>
                <div class="row">&nbsp;</div>

                <div class="row align-items-end">

                    <!-- Telefone -->
                    <div class="col-md-3">
                        <label class="form-label">Telefone:</label>
                        <input 
                            class="form-control" 
                            type="text" 
                            name="Telefone" 
                            id="telefone" 
                            value=""
                            required
                        >
                    </div>

                    <!-- Protocolo -->
                    <div class="col-md-3">
                        <label class="form-label">Protocolo:</label>
                        <input 
                            class="form-control" 
                            type="text" 
                            name="Protocolo" 
                            id="protocolo" 
                            oninput="this.value = this.value.replace(/[^0-9]/g, ''); this.value = this.value.replace(/(\..*)\./g, '$1');"
                            value="" 
                            required
                        >
                    </div>

                    <!-- Tabulação -->
                    <div class="col-md-3" style="width: 530px;">
                        <label class="form-label text-center w-100">Tipo de Tabulação</label>
                        <select class="form-control" name="inputTabulacao" id="inputtabulacao">
                            <optgroup label="Tabulação">
                                <?php
                                    $query = "SELECT * FROM tipo_tabulacao ORDER BY id";
                                    $query_run = mysqli_query($con, $query);

                                    while ($nivel = mysqli_fetch_assoc($query_run)) {
                                ?>
                                    <option value="<?= $nivel['id']; ?>"> <?= $nivel['descricao']; ?></option>
                                <?php } ?>
                            </optgroup>
                        </select>
                    </div>

                </div>         

                <div class="row">&nbsp;</div>
                <div class="row">&nbsp;</div>

                <!-- campo: Descrição do Atendimento -->
                <label class="form-label text-center d-xl-flex justify-content-xl-center">Motivo:</label>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td></td>
                                <td><textarea class="bg-info-subtle border-2 form-control" cols="150" rows="4" placeholder="Texto" name="Observacoes" id="observacoes"></textarea></td>
                                <td></td>
                            </tr>
                            <tr></tr>
                        </tbody>
                    </table>
                </div>

            </form>
        </div>
    </section>

    <!-- Janela Modal -->
    <div class="modal fade" id="modal_mostra_pausa" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <form class="form-group" id="form_fpausa" action="#" method="POST">
            <div class="modal-dialog d-flex justify-content-center align-items-center" role="document">
                <div class="modal-content shadow rounded-4 p-4 text-center" id="modalBody" style="max-width: 540px; background-color: #0c1e2c; color: #f44336;">
                    
                    <div class="modal-header border-0 d-block">
                        <h3 class="modal-title fw-bold mb-1" id="mostra_pausa_status" style="color: #f44336;"><?php echo $_SESSION["id_usuario"]; ?></h3>
                        <p style="color: #f44336; font-size: 1rem;">Pausa</p>
                    </div>

                    <div class="modal-body py-4">
                        <input type="hidden" class="form-control" id="idusuario" name="idusuario" value="<?php echo $_SESSION['id_usuario']; ?>">
                        <input type="hidden" class="form-control" id="idpausa" name="idpausa">
                        <h1 id="tempo_pausa" style="font-size: 5rem; font-weight: bold; color: #f44336;">00:00:00</h1>
                    </div>

                    <div class="modal-footer border-0 d-flex justify-content-center">
                        <button type="button" id="fim_pausa" onclick="stop()" class="btn btn-danger rounded-pill px-4 py-2 shadow" data-dismiss="modal">Fim da Pausa</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="modal_escolhe_pausa" tabindex="-1" role="dialog" aria-labelledby="modal_escolhe_pausaLabel" aria-hidden="true">
        <form class="form-group" id="form_pausa" action="#" method="POST">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal_escolhe_pausaLabel">Selecione o tipo de Pausa Sr(a).
                            <?php echo $_SESSION["nome_usuario"]; ?></h5>
                        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" class="form-control" id="idusuario" name="idusuario" value="<?php echo  $_SESSION["id_usuario"]; ?>">
                        <select name="tipo_pausa" id="tipo_pausa" class="form-control tabs col-md-10 ">
                            <optgroup label="Escolha um Tipo de Pausa">
                                <?php
                                    $query = "SELECT * FROM pausa where id>1 order by id;";
                                    $query_run = mysqli_query($con, $query);

                                    if(mysqli_num_rows($query_run) > 0)
                                    {
                                        while ($pausa = mysqli_fetch_array($query_run))
                                        {
                                            ?>
                                            <option value="<?= $pausa['id']; ?>"> <?= $pausa['descricao']; ?></option>
                                            <?php
                                        }
                                    }
                                ?>
                            </optgroup>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="button" id="stop" onclick="startPausa()" class="btn btn-warning" data-toggle="modal" data-target="#modal_mostra_pausa" data-dismiss="modal">Pausa</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Modal Troca Senha -->
    <div class="modal fade" id="modalTrocaSenha" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Trocar Senha</h5>
                    <button type="button" class="btn-close" data-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="form-group mb-3 position-relative">
                        <label>Nova senha</label>
                        <input type="password"
                            id="nova_senha"
                            class="form-control pr-5"
                            placeholder="Digite a nova senha"
                            pattern="(?=.*[A-Z])(?=.*[\W_]).{8,}"
                            title="Mínimo 8 caracteres, com uma letra maiúscula e um caracter especial"
                            required>

                        <span class="eye-inside"
                            onclick="toggleSenhaModal('nova_senha', this)">
                            <i class="fas fa-eye-slash"></i>
                        </span>
                    </div>

                    <div class="form-group mb-3 position-relative">
                        <label>Confirmar nova senha</label>
                        <input type="password"
                            id="confirma_senha"
                            class="form-control pr-5"
                            placeholder="Confirme a nova senha"
                            pattern="(?=.*[A-Z])(?=.*[\W_]).{8,}"
                            title="Mínimo 8 caracteres, com uma letra maiúscula e um caracter especial"
                            required>

                        <span class="eye-inside"
                            onclick="toggleSenhaModal('confirma_senha', this)">
                            <i class="fas fa-eye-slash"></i>
                        </span>
                    </div>

                    <div id="msgSenha" class="text-danger small"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="atualizarSenha()">Atualizar</button>
                </div>

            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="liveToast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-primary">
                <img src="https://furtaev.ru/preview/mail_3_small.png" width="24" height="24" class="rounded me-2" alt="...">
                <strong class="me-auto">Atenção</strong>
                <small>ITSCS</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
            </div>
        </div>
    </div>
    <!-- TOAST -->

</div>

<script src="../../assets/js/jquery.min.js"></script>
<script src="../../assets/popper/popper.min.js"></script>
<script src="../../assets/bootstrap/4.0.0-beta/js/bootstrap.min.js"></script>
<script src="../../assets/cdn/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/cdnjs/js/Chart.min.js"></script>
<script src="../../assets/js/bs-init.js"></script>
<script src="../../assets/js/chart.min.js"></script>
<script src="../../assets/cdnjs/js/jquery.tablesorter.js"></script>
<script src="../../assets/cdnjs/js/widgets/widget-filter.min.js"></script>
<script src="../../assets/cdnjs/js/widgets/widget-storage.min.js"></script>
<script src="../../assets/cdnjs/js/jquery-ui.min.js"></script>
<script src="../../assets/js/Ludens---1-Index-Table-with-Search--Sort-Filters-v20-Ludens---1-Index-Table-with-Search--Sort-Filters.js"></script>
<script src="../../assets/js/Ludens---1-Index-Table-with-Search--Sort-Filters-v20-Ludens---Material-UI-Actions.js"></script>
<script src="../../assets/js/theme.js"></script>
<script type="text/javascript" src="../../assets/js/operacoes.js"></script>
<script src="../../assets/cdnjs/js/noty.min.js"></script>

<script src="../../assets/socket.io/client-dist/socket.io.js"></script>

<script>
    //Inicializa variavel do tempo de chamada
    var hh_tchamada = 0;
    var mm_tchamada = 0;
    var ss_tchamada = 0;
    let cron_tchamada;

    // exibe cronometro quando entra em pausa
    var hh = 0;
    var mm = 0;
    var ss = 0;

    var tempo = 1000;//1 milésimos valem 1 segundo
    var cron; 

    let tempoInicial;
    let tempoRestante;
    let contandoCrescente = false; // Indica se deve contar de forma crescente
    let startTime; // Armazena o tempo de inicio
    let blinkInterval; // Variável para armazenar o intervalo de piscar

    let stOcupado = false;  //para a pausa qdo for status ocupado somente 1 vez
    let deslogado = false;

    const url_padrao = <?= $url_sistema; ?>; 
    const url_socket = <?= $url_socket; ?>; 
    const url_status_ramal = <?= $url_status_ramal; ?>;

    $(document).ready(function() {
        
        if (<?= $_SESSION["nivel_acesso"] ?> == 9){
            $('#protocolo').prop('disabled',true);
            $('#telefone').prop('disabled',true);
            $('#datatabulacao').prop('disabled',true);
            $('#horatabulacao').prop('disabled',true);
        }

        console.log("efetua a conexão soquet com o servidor...");

        //efetua a conexão soquet com o servidor - local
        const socket_ip = url_socket;
        const ramal = <?= $_SESSION['ramal'] ?>;
            
        console.log("RAMALLL: ", ramal);
        //const socket = new io();
        const socket = io(socket_ip, {
            // withCredentials: true,
            extraHeaders: {
                ramal: <?= $_SESSION['ramal'] ?>
            }
        });

        socket.on('conectado', function(val) {
             console.log('########### LOG ########### RAMAL: ', val );
        })

        const controle = "SIP/" + <?= $_SESSION['ramal'] ?>;

        socket.on(ramal, function(val) {  
            // VERIFICAR SE JA FOI ENVIADO
            if(document.getElementById('telefone').value  !=  "")                
            {
                //CLICAR EM EVIAR  
                console.log("TRIGGER ENVIAR")
                $( "#enviaDados" ).trigger( "click" );
                console.log("TRIGGER ENVIADO")
            }

            console.log('########### LOG ########### LISTENER EXCLUSIVO DO RAMAL: ', val );

            if (controle == val.channel.substring(0, controle.length)) {

                cron_tchamada = setInterval(function() {
                    //console.log(hh_tchamada + ":" + mm_tchamada + ":" + ss_tchamada);
                    ss_tchamada++; //Incrementa +1 na variável ss

                    if (ss_tchamada == 60) { //Verifica se deu 59 segundos
                        ss_tchamada = 0; //Volta os segundos para 0
                        mm_tchamada++; //Adiciona +1 na variável mm

                        if (mm_tchamada == 60) { //Verifica se deu 59 minutos
                            mm_tchamada = 0;//Volta os minutos para 0
                            hh_tchamada++;//Adiciona +1 na variável hora
                        }
                    }

                    //Cria uma variável com o valor tratado HH:MM:SS
                    var format = (hh_tchamada < 10 ? '0' + hh_tchamada : hh_tchamada) + ':' + 
                                (mm_tchamada < 10 ? '0' + mm_tchamada : mm_tchamada) + ':' + 
                                (ss_tchamada < 10 ? '0' + ss_tchamada : ss_tchamada);

                    document.getElementById('tempochamada').value = format;
                }, 1000);        
            }

            document.getElementById('sip').value = ramal;
            document.getElementById('status').value = 'Ocupado';

            console.log('Evento: ' + val.event);
            console.log('Canal: ' + val.channel);
            console.log('Telefone: ' + val.calleridnum);
            console.log('Ramal: ' + val.calleridname);
            console.log('Protocolo+telefone: ' + val.connectedlinename);

            // Separa protocolo e telefone
            let protocolo = '';
            let telefone = '';

            if (val.connectedlinename && val.connectedlinename.includes('-')) {
                const partes = val.connectedlinename.split('-');
                telefone = partes[0];
                protocolo = partes[1];
            } else {
                // Caso venha somente o telefone
                telefone = val.connectedlinename;
            }

            console.log('Telefone: ' + telefone);
            // Exibe apenas o telefone
            document.getElementById('telefone').value = telefone;

            console.log('Protocolo: ' + protocolo);
            // Se tiver um campo para protocolo
            document.getElementById('protocolo').value = protocolo;

        })
        
        //LISTENER DO CLIC NO BOTAO ENVIAR
        $("#enviaDados").on("click", (e) => {
            e.preventDefault()
            gravarDados()
        })

        socket.on('connect_error', function(err) {
            $('#liveToast').find(".toast-body").text(" Não foi possível conectar ao IPBX");
            $('#liveToast').find(".toast-header").removeClass("bg-primary");
            $('#liveToast').find(".toast-header").removeClass("bg-warning");
            $('#liveToast').find(".toast-header").removeClass("bg-success");
            $('#liveToast').find(".toast-header").addClass("bg-danger");
            $('#liveToast').toast('show');
        });

        socket.on('connect', function(err) {
            $('#liveToast').find(".toast-body").text(" Conectado ao PABX!");
            $('#liveToast').find(".toast-header").removeClass("bg-primary");
            $('#liveToast').find(".toast-header").removeClass("bg-warning");
            $('#liveToast').find(".toast-header").removeClass("bg-danger");
            $('#liveToast').find(".toast-header").addClass("bg-success");
            $('#liveToast').toast('show');
        });

    })
    
    //GravaDados - fiz separado por causa da entrada da marcação da pausa, 
    function gravarDados() {

        url = url_padrao + "sistema/models/code.php"; // asternic
       // url = "https://192.168.10.250/sistema/models/code.php"; // asternic

        var date = new Date();
        //formatado para YYYY-mm-dd
        document.getElementById('datatabulacao').value = date.toLocaleDateString("en-CA");
        //formatado para HH:mm
        document.getElementById('horatabulacao').value = date.toLocaleTimeString("it-IT").substring(0, 5);

        var tabulacao = "1";
        var protocolo = $("#protocolo").val();
        var telefone = $("#telefone").val();
        var dataTabulacao = $("#datatabulacao").val();
        var horaTabulacao = $("#horatabulacao").val();
        var opcaoTabulacao = $("#inputtabulacao").val();
        var observacoes = $("#observacoes").val();
        var nome = '';
        var uniqueIdLig = '0';
        console.log("chamando ajax gravarDados()");

        $.ajax({
            url: url,
            type: 'POST',
            async: false,
            dataType: 'json',
            data: {
                'save_tabulacao': tabulacao,
                'Protocolo': protocolo,
                'Telefone': telefone,
                'DataTabulacao': dataTabulacao,
                'HoraTabulacao': horaTabulacao,
                'inputTabulacao': opcaoTabulacao,
                'Observacoes': observacoes,
                'Nome': nome,
                'UniqueId': uniqueIdLig,
            },
            success: function(data) {
                if (data.status === "erro") {

                    if (data.tipo === "protocolo_existente") {
                        alert(data.mensagem);

                        $("#protocolo").val("");
                        $("#telefone").val("");
                        $("inputtabulacao").focus();

                        return;
                    }

                    alert(data.mensagem);
                    return;
                }

                console.log("success - Tabulação gravada com sucesso!!!");
                console.log("Protocolo salvo", protocolo);

                if ( $("#telefone").val() != '' ){
                    if(typeof Noty === "function") {    
                        var n = new Noty({
                                layout: 'topRight',
                                theme: 'relax',
                                type: "success",
                                timeout: 3000,
                                closeWith: ['button'],
                                progressBar: true,
                                text: "<p><b>Aviso!</b></p><p>Tabulaçao gravado com sucesso</p>"
                        }).show();
                    }
                }

                ramall = document.querySelector("#sip");   
                tchamada = document.querySelector("#tempochamada");

                protocolo = document.querySelector("#protocolo");
                telefone = document.querySelector("#telefone");
                dataTabulacao = document.querySelector("#datatabulacao");
                horaTabulacao = document.querySelector("#horatabulacao");
                opcaoTabulacao = document.querySelector("#inputtabulacao");
                observacoes = document.querySelector("#observacoes");
                statusR = document.querySelector("#status");  
                
                // Limpa os campos da tela 
                clearInterval(cron_tchamada);
                hh_tchamada = 0;
                mm_tchamada = 0;
                ss_tchamada = 0;

                ramall.value  = "Atualizando...";
                tchamada.value = "00:00:00";

                protocolo.value  = "";
                telefone.value  = "";
                dataTabulacao.value  = "dd/mm/aaaa";
                horaTabulacao.value = "--:--";
                opcaoTabulacao.value = "1";
                observacoes.value  = "";
                statusR.value = "Disponível";

                //posiciona o cursor no tipo de tabulação    
                $("inputtabulacao").focus();
            },
            // erro de ajax
            error: function(erro) {
                console.log("não deu", erro);
            }
        })
        console.log("termino ajax gravarDados()");

    }

    //Inicia o temporizador
    function startPausa() {
        //busca situacao da chamada
        var ramal_aa = <?= $_SESSION['ramal'] ?>;

        //const urlStatus = url_status_ramal + ramal_aa //Producao
        const url_sr = url_padrao + "sistema/models/ramal_status_ami.php"; 
        console.log(url_sr);

        // Função para verificar a situação e agir
        function verificarStatus() {

            $.ajax({
                url: url_sr,
                type: 'POST',
                dataType: 'json',
                data: {
                    'ramal': ramal_aa,
                },

                success: function(response) {
                    console.log('Resposta ', response);
 
                    situacao = removeCaracteresEspeciais(response.status);

                    console.log(situacao);
                    
                    document.getElementById('status').value = situacao;

                    if(situacao === 'Deslogado' || situacao === 'offline' || situacao === 'DESLOGADO' || situacao === 'OFFLINE'){
                        alert("Voce não pode fazer pausa por estar deslogado!!!");
                        deslogado = true;

                    //verifica o status da ligacao, e vai começar a pausa depois que a ligacao em curso
                    //é finalizada, senão aguarda até o ramal estiver disponivel
                    }else if (situacao === 'Ocupado'||situacao === 'busy'||situacao === 'OCUPADO' || situacao === 'BUSY') {
                        //console.log("Situacao ocupado: "+stOcupado);
                        if (!stOcupado){
                            const tipo = $("#tipo_pausa").val();
                            console.log(tipo);
                                
                            url = url_padrao + "sistema/models/pausa_ocupado_ami.php"; 
                            $.ajax({
                                url: url,
                                type: 'POST',
                                data: {
                                    'tipo': tipo,
                                },
                                success: function(response) {
                                    console.log("success", response);
                                    if (response=='ok'){           
                                        stOcupado = true;
                                    }else{
                                        stOcupado = false;
                                    }
                                }    
                            });
                        }
                        
                        deslogado = false;
                        console.log("Ainda ocupado... aguardando");
                        setTimeout(verificarStatus, 100); // Executa em 100ms

                    } else {
                        // Quando NÃO estiver mais ocupado, executa o processo imediatamente
                        deslogado = false;
                        console.log("Ramal livre. Iniciando pausa...");                          

                        //grava os dados da tabulacao que esta na tela
                        if ( $("#telefone").val() != '' && $("#protocolo").val() != '' ){
                            gravarDados();
                        }

                        // Adicionar a hora atual ao h5
                        document.getElementById('modalBody').style.backgroundColor = 'rgb(7, 52, 88)';
                        document.getElementById('modal_mostra_pausa').style = 'background-color:rgb(241, 236, 236); display: block;';
                        
                        //aqui acessa php funcao function pausanafila($fila, $ramal, $booleanpausa, $stringmotivopausa)
                        console.log("Começando a pausa...");
                        var tipo = $("#tipo_pausa").val();
                        console.log(tipo);
                            
                        url = url_padrao + "sistema/models/busca_variavel_ami.php"; // asternic
                        $.ajax({
                            url: url,
                            type: 'POST',
                            data: {
                                'tipo': tipo,
                            },
                            success: function(response) {
                                console.log('Resposta do PHP: ', response);

                                if (!response.includes('***json====>')) {
                                    console.log('Retorno inválido do PHP:', response);
                                    return;
                                }                                

                                // 1. Dividir a resposta para pegar a parte JSON
                                let jsonString = response.split('***json====>')[1].trim();

                                // 2. Converter a string JSON em um objeto
                                let jsonData = JSON.parse(jsonString);
                                tempoInicial = jsonData[0].tempo;
                                pausadodia = jsonData[0].numero_pausa_dia;
                                descricaoPausa = jsonData[0].descricao;

                                document.getElementById('mostra_pausa_status').innerText = `<?php echo $_SESSION["nome_usuario"]; ?> | Pausa ${pausadodia} - ${descricaoPausa} | Início: ${obterHoraAtual()}`;
                                document.getElementById('tempo_pausa').innerText = '00:00:00';

                                startTime = Date.now();
                                
                                // Se o valor do tempo inicial for 0, usa a função de contagem crescente
                                if (tempoInicial === 0) {
                                    //tempoRestante = tempoInicial * 1000;  // Converte para milissegundos
                                    cron = setInterval(() => { 
                                        timer(); 
                                    }, 1000);
                                } else {
                                    tempoRestante = tempoInicial * 60;  // Converte para milissegundos
                                    cron = setInterval(() => { 
                                        timerRegressivo();
                                    }, 1000);
                                    contandoCrescente = false; // Indica se deve contar de forma crescente
                                }
                            
                            }    
                        });
                    }
                }    
            });  //termino do ajax
        } //Termino da funcao VerificarStatus
        
        // Inicia a verificação imediata
        verificarStatus();

    }

    //Para o temporizador mas não limpa as variáveis
    function pause() {
        clearInterval(cron);
    }

    //Para o temporizador e limpa as variáveis
    function stop() {
        var ramal_aa = <?= $_SESSION['ramal'] ?>;

        url = url_padrao + "sistema/models/code.php"; // asternic

        var pausaOperador = "1";
        var tipo = $("#tipo_pausa").val();
        console.log("Terminou a pausa:",tipo);

        let tempoFinal = document.getElementById('tempo_pausa').innerText;
        console.log('Tempo final:', tempoFinal);

        if (hh==0 && mm==0 && ss==0){
            hh = parseInt(tempoFinal.substr(0, 2), 10); // Pega os dois primeiros caracteres e converte para número
            ss = parseInt(tempoFinal.substr(6, 2), 10); // Pega os caracteres de 6 a 8 e converte para número
            if (tempoInicial==60 && hh==0){
                hh += 1;
            }
            if (tempoInicial<60 && tempoInicial>0 && mm==0){
                mm = tempoInicial;
            }
            mm += parseInt(tempoFinal.substr(3, 2), 10); // Pega os caracteres de 3 a 5 e converte para número
            if (mm>59){ 
                hh++;
                mm=60-mm;
            }
        }
        console.log("Hora: "+hh+" minutos: "+mm+" segundos: "+ss);

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                'save_user_pause': pausaOperador,
                'tipo': tipo,
                'hora': hh,
                'minutos': mm,
                'segundos': ss,
            },
            success: function() {
                clearInterval(cron);
                clearInterval(blinkInterval);
                hh = 0;
                mm = 0;
                ss = 0;

                stOcupado = false;

                document.getElementById('tempo_pausa').innerText = '00:00:00';
                console.log(ramal_aa);
                
                const url_sr = url_padrao + "sistema/models/ramal_status_ami.php"; 
                console.log(url_sr);

                $.ajax({
                    url: url_sr,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        'ramal': ramal_aa,
                    },
                    
                    success: function(response) {

                    const situacao = removeCaracteresEspeciais(response.status);
                        document.getElementById('status').value = situacao;

                        console.log(situacao);

                        if (situacao === 'Deslogado' || situacao === 'offline' || situacao === 'DESLOGADO' || situacao === 'OFFLINE' || deslogado ){
                            deslogado = false;
                            url = url_padrao + "sistema/models/code.php";
                            ligacao = '1';

                            $.ajax({
                                url: url,
                                type: 'POST',
                                data: {
                                    'logout_sistema': ligacao,
                                },
                                success: function(data) {
                                    console.log('success', data);
                                    const xdata = data.trim();

                                    if (xdata=='ok'){
                                        console.log('fazendo logout...');
                                        url = url_padrao + "sistema/logout.php";

                                        $.ajax({
                                            url: url,
                                            type: 'POST',
                                            data: {
                                                'logout_sistema': ligacao,
                                            },
                                            success: function() {
                                                // Redireciona o navegador para index.html após o logout
                                                window.location.href = url_padrao + "sistema/index.html";  //local
                                            },
                                            // erro de ajax
                                            error: function(erro) {
                                                console.log("não deu logout no its", erro);
                                            }
                                        })
                                    }
                                },
                                // erro de ajax
                                error: function(erro) {
                                    console.log("não deu logout_sistema", erro);
                                }
                            })
                        }
                    },
                    error: function(err) {
                        console.log("não deu status ramal", erro);
                    }
                });
            },    
            error: function(err) {
                console.log("não deu o save_user_pause", erro);
            }
        })
    }    

    //Usado para controle da pausa 
    // Função para obter a hora atual formatada
    function obterHoraAtual() {
        const agora = new Date();
        let hh = String(agora.getHours()).padStart(2, '0');
        let mm = String(agora.getMinutes()).padStart(2, '0');
        let ss = String(agora.getSeconds()).padStart(2, '0');
        return `${hh}:${mm}:${ss}`;
    }

    //Faz a contagem do tempo e exibição - cronômetro crescente
    function timer() {

        let elapsedTime = Date.now() - startTime; // Tempo que passou desde o início
        let totalSeconds = Math.floor(elapsedTime / 1000); // Converte para segundos
        
        let hh = Math.floor(totalSeconds / 3600); // Calcula as horas
        let mm = Math.floor((totalSeconds % 3600) / 60); // Calcula os minutos
        let ss = totalSeconds % 60; // Calcula os segundos

        //Cria uma variável com o valor tratado HH:MM:SS
        let format = (hh < 10 ? '0' + hh : hh) + ':' + (mm < 10 ? '0' + mm : mm) + ':' + (ss < 10 ? '0' + ss : ss);
        
        document.getElementById('tempo_pausa').innerText = format;

        //Retorna o valor tratado
        return format;
    }

    // Função do cronômetro decrescente
    function timerRegressivo() {

        let elapsedTime = Math.floor((Date.now() - startTime) / 1000); // Tempo decorrido em segundos
        let tempoAtual = tempoRestante - elapsedTime; // Calcula o tempo restante

        if (tempoAtual <= 0) {
            contandoCrescente = true;
            tempoAtual = Math.abs(tempoAtual); // Inicie a contagem a partir de zero
        }

        if (contandoCrescente) {
            tempoAtual = elapsedTime - tempoRestante; // Adiciona o tempo decorrido se estiver contando para cima
            document.getElementById('modalBody').style.backgroundColor = 'rgb(7, 52, 88)';

            // Mudar fundo da modal para vermelho e iniciar o piscar
            const modalPausa = document.getElementById('modal_mostra_pausa');
            modalPausa.style.backgroundColor = 'red';

            // Inicia o piscar se ainda não estiver em andamento
            if (!blinkInterval) {
                blinkInterval = setInterval(() => {
                    modalPausa.style.backgroundColor = modalPausa.style.backgroundColor === 'red' ? 'rgb(241, 236, 236)' : 'red';
                }, 500); // Troca a cor a cada 500ms
            }            
        }else{
            // Para o piscar se não estiver contando para cima
            clearInterval(blinkInterval);
            blinkInterval = null; // Reseta a variável
            document.getElementById('modal_mostra_pausa').style.backgroundColor = 'rgb(241, 236, 236)'; // Reseta para branco
        }

        let totalSeconds = tempoAtual;
        let hh = Math.floor(totalSeconds / 3600);
        let mm = Math.floor((totalSeconds % 3600) / 60);
        let ss = totalSeconds % 60;

        let format = (hh < 10 ? '0' + hh : hh) + ':' + (mm < 10 ? '0' + mm : mm) + ':' + (ss < 10 ? '0' + ss : ss);
        document.getElementById('tempo_pausa').innerText = format;

        //Retorna o valor tratado
        return format;

    }

    function removeAcentos(str) {
        return String(str ?? '')
            .normalize('NFD') // Decompõe os caracteres acentuados
            .replace(/[\u0300-\u036f]/g, ''); // Remove os acentos
    }

    function removeCaracteresEspeciais(str) {
        return removeAcentos(str) // Primeiro remove os acentos
            .replace(/[^a-zA-Z0-9 ]/g, ''); // Remove caracteres não alfanuméricos
    }

    // Modal Atualiza senha - Novo - Inicio
    function atualizarSenha() {
        const senha = document.getElementById('nova_senha').value;
        const confirma = document.getElementById('confirma_senha').value;
        const msg = document.getElementById('msgSenha');

        msg.innerHTML = '';

        if (senha.length < 8) {
            msg.innerHTML = 'A senha deve ter no mínimo 8 caracteres.';
            return;
        }

        if (senha !== confirma) {
            msg.innerHTML = 'As senhas não conferem.';
            return;
        }

        fetch('../../models/troca_senha_ajax.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ senha })
        })
        .then(r => r.json())
        .then(d => {
            if (d.status === 'ok') {
                alert('Senha atualizada com sucesso!');
                location.reload();
            } else {
                msg.innerHTML = d.msg;
            }
        });
    }

    function toggleSenhaModal(campoId, el) {
        const input = document.getElementById(campoId);
        const icon = el.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        }
    }
    // Modal Atualiza senha - Novo - Final

</script>