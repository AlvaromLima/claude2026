<?php include ('../partials/head.php'); ?>

<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }

    th, td {
        border: 1px solid #dcdcdc;
        padding: 8px;
        text-align: center;
    }

    /* Adiciona aqui a animação */
    @keyframes piscarVermelho {
        0% {
            background-color: #FF0000; /* vermelho */
            color: white;
        }
        50% {
            background-color: #000000; /* preto */
            color: white;
        }
        100% {
            background-color: #FF0000; /* vermelho */
            color: white;
        }
    }

    /* Classe que ativa o piscar */
    .piscando {
        animation-name: piscarVermelho;
        animation-duration: 1s;
        animation-iteration-count: infinite;
    }

</style>

<div id="layoutSidenav_content"></div>
<div class="container-fluid px-4">

    <div class="row">&nbsp;</div>
    <div class="row">&nbsp;</div>
    <h1 class="display-6 focus-ring focus-ring-primary mt-4">
        <!-- img class="img-fluid" src="../../assets/img/asternic_logo1.png" loading="auto" style="margin-top: 1px;padding-right: 0px;padding-top: 0px;margin-right: -28px;padding-left: 0px;margin-left: 46px;" width="200" height="100"-->
        &nbsp;&nbsp;&nbsp;&nbsp;Real Time
        <a style="position: fixed; color: black; font-size: 36px; margin-left: 700px;" id="horario"></a>
    </h1>

    <!-- Combobox para escolher a fila -->
    <div class="row mt-3 mb-3">
        <label for="filaSelect" class="form-label">Escolha a Fila:</label>
        <select id="filaSelect" class="form-select" style="width: 300px;">
            <?php
                $ativo = "S";
                
                // 1. Busca IP ativo
                $queryIp = "SELECT ip, mostra_ativo, campos_inserir_sq  FROM ips WHERE ativo = ? LIMIT 1;";
                $stmt = mysqli_prepare($con_d, $queryIp);
                mysqli_stmt_bind_param($stmt, "s", $ativo);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result(
                    $stmt,
                    $ip,
                    $mostra_ativo,
                    $campos_inserir_sq
                );
                mysqli_stmt_fetch($stmt);
                $ipAtivo = $ip;
                $mostraAtivo = $mostra_ativo;
                $camposInserirSQ = $campos_inserir_sq;                
                mysqli_stmt_close($stmt);

                // 2. Busca filas do IP ativo
                $query = "SELECT descricao, nome_operacao_a_exibir, ordem_fila FROM queue WHERE ip = ? ORDER BY ordem_fila ASC;";
                $stmt = mysqli_prepare($con_d, $query);
                mysqli_stmt_bind_param($stmt, "s", $ipAtivo);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_bind_result(
                    $stmt,
                    $id_fila,
                    $nome_fila,
                    $ordem_fila
                );
                
                $filaInicial = null;

                while (mysqli_stmt_fetch($stmt)) {

                    $selected = "";

                    if ($ordem_fila == 1) {
                        $selected = "selected";
                        $filaInicial = [
                            "id_fila" => $id_fila,
                            "nome_fila" => $nome_fila,
                            "ordem_fila" => $ordem_fila
                        ];
                    }
                
                    echo "<option value='{$id_fila}|{$nome_fila}|{$id_fila}' {$selected}>
                            {$nome_fila}
                          </option>";
                }

                mysqli_stmt_close($stmt);
            ?>
        </select>
    </div>

    <!-- div class="row">&nbsp;</div-->
    <!-- Monta tabela das operações e seus respectivos indicadores -->
    <table class="table geral table-striped" align="center" border=1 width="92%";>
        <thead>
            <tr>
                <th>OP</th>
                <th>FILA</th>
                <th>LOGADOS</th>
                <th>DISPONÍVEIS</th>
                <th>OCUPADOS</th>
                <th>PAUSA</th>
                <th>RECEBIDAS</th>
                <th>ATENDIDAS</th>
                <th>ABANDONADAS</th>
                <th>% ABANDONO</th>
                <th>TME</th>
                <th>TMA</th>
                <!--th>NS</th-->
                <!--th>URA</th-->
            </tr>
        </thead>    
        <tbody id="lista_operacao">
        </tbody>
    </table>

    <div class="row">&nbsp;</div>
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-table me-1"></i><span>Status Agentes</span>
            </div>
        </div>
        <div class="card-body">
            <table id="datatables" width="100%" border=1>
                <tbody id="lista">
                </tbody>
            </table>
        </div>
    </div>            
    <div class="row">&nbsp;</div>

    <?php include('../partials/footer.php'); ?>

    <script>

        // Passando os dados do PHP para o JS
        let ip = "<?= $ipAtivo ?>";
        let mostraAtivo = "<?= $mostraAtivo ?>";
        let camposInserirSQ = "<?= $camposInserirSQ ?>";

        // Definindo fila inicial (ordem 1)
        let filaAtualOp = "<?php echo $filaInicial['id_fila']; ?>";
        let descAtual = "<?php echo $filaInicial['nome_fila']; ?>";

        // timer global (garante apenas um interval ativo)
        let timerAtualizacao = null;

        let temposPausado = {}; // Objeto para armazenar os tempos de pausa por agente
        let temposDisponivel = {}; // Objeto para armazenar os tempos disponiveis por agente
        let temposOcupado = {}; // Objeto para armazenar os tempos disponiveis por agente

        // Variáveis globais para controle da ordenação
        let dadosOriginais = [];
        let ordemAtual = {};
        let dadosProcessados = []; // Cache dos dados processados
        let ultimaOrdenacao = null; // Para manter a ordenação após atualizações

        $(document).ready(function() {
            <?php
            if ($_SESSION["nivel_acesso"] != 9) {
            ?>
                // Troca de fila no select
                $('#filaSelect').on('change', function() {
                    const valores = $(this).val().split('|');
                    filaAtualOp = valores[1];
                    descAtual = valores[2];

                    // chama imediatamente para atualizar a tela com a fila escolhida
                    listaOperacoes(ip, filaAtualOp, descAtual);
                    listaAgentes(ip, filaAtualOp);
                });

                hora();
                listaOperacoes(ip, filaAtualOp, descAtual);
                listaAgentes(ip, filaAtualOp);
                setInterval(() => {
                    hora();
                    listaOperacoes(ip, filaAtualOp, descAtual);
                    listaAgentes(ip, filaAtualOp); 
                }, 1000);   // 1 segundos
            <?php
            }
            ?>
        })

        // LISTA: adicionamos 'requestedQueue' para detectar respostas desatualizadas
        async function listaOperacoes(ipArg, queue, desc) {
            let requestedQueue = ""; // fila escolhida no momento da chamada
            if (queue=='20000'){
                requestedQueue = "SANASA"; // fila escolhida no momento da chamada
                queue='SANASA';
            }else{
                requestedQueue = queue; // fila escolhida no momento da chamada
            } 

            const url = "http://192.168.10.183:8083/extract-asternic"; 

            console.log("Requisição (fila):", requestedQueue, "URL:", url);

            try {
                const response = await fetch(url);
                if (!response.ok) throw new Error("Erro na requisição");

                const obj = await response.json();
                console.log("Dados recebidos para", requestedQueue, obj);

                renderizaFila(queue, obj, desc, camposInserirSQ);

            } catch (error) {
                console.log("Erro ao buscar fila:", error);

                // Só renderiza a linha zerada se a fila ainda for a mesma
                if (requestedQueue === filaAtualOp) {
                    renderizaLinhaZerada(queue, desc);
                }
            }
        }

        function renderizaFila(queue, obj, desc, campos) {
            // "campos" vem do banco e é algo como:
            // "Waiting,Agents,Available,Busy,Paused,Received,Answered,Abandoned,Abandon Rate,Avg Wait,Avg Duration,Max Wait Time"
            // ou assim:
            // "Waiting,Agents,Logged Off,Busy,Paused,Answered,Unanswered,Abandoned,Abandon Rate,Avg Wait,Avg Duration,Max Wait Time"
            const camposArray = campos
                .split(',')
                .map(c => c.trim())
                .filter(campo => campo !== 'Max_Wait_Time'); // remove essa coluna
            
            // Verifica se o campo contém "Logged Off"
            const temLoggedOff = camposArray.includes('Logged_Off');
            
            // Limpa antes de renderizar
            $('#lista_operacao').html('');

            let rowId = "row_" + queue;
            const dadosFila = obj.summary.queue[queue];

            if (!dadosFila) {
                console.log("Fila não encontrada no JSON:", queue);
                return;
            }

            // Caso tenha "Logged Off", aplica as substituições
            if (temLoggedOff) {
                dadosFila.Answered = dadosFila.Received;   // Atendidas = recebidas 
                dadosFila.Available = 0;                   // Disponível = 0
                dadosFila.Received = 0;                    // Recebida = 0
            }    

            // Começa a linha com o identificador (primeira letra da descrição)
            let linha = '<tr id="' + rowId + '">';
            linha += `<td id="td${queue}Op" style="text-align:left; font-size:40px;">${desc.substring(0,1)}</td>`;

            // Waiting,Agents,Available,Busy,Paused,Received,Answered,Abandoned,Abandon_Rate,Avg_Wait,Avg_Duration,Max_Wait_Time           
            // Cria dinamicamente cada TD com base nos campos vindos do banco
            camposArray.forEach((campo, i) => {
                let valor = dadosFila[campo];
                
                // Conversões especiais (tempo e percentuais)
                if (campo === 'Avg_Wait' || campo === 'Avg_Duration') {
                    valor = convertSecondstoTimeMMSS(valor);
                } else if (campo === 'Abandon_Rate') {
                    valor = parseFloat(valor).toLocaleString('PT');
                }

                // Valor padrão caso venha null/undefined
                if (valor === undefined || valor === null || valor === 'NaN:NaN') valor = '-';

                linha += `<td id="td${queue}${i+1}" style="font-size:40px;">${valor ?? '-'}</td>`;
            });

            //linha += `<td id="tdsla" style="font-size:40px;">0</td>`;
            linha += '</tr>';
            $('#lista_operacao').append(linha);

            // ----------------------
            // LÓGICA DE CORES
            // ----------------------

            // Inicializa todas em verde
            camposArray.forEach((_, i) => {
                if (i<5) $(`#td${queue}${i+1}`).css('background-color', '#107b11');
            });

            // Aplica cores conforme regras conhecidas
            if (dadosFila.Waiting > 0) {
                const idx = camposArray.indexOf('Waiting');
                if (idx >= 0) {
                    let tdId = `#td${queue}${idx+1}`;
                    $(tdId).css('background-color', '#ffc113');
                    let vlogados = dadosFila.Agents * 0.5;
                    if (dadosFila.Waiting > vlogados) $(tdId).css('background-color', '#ed1c16');
                }
            }

            if (dadosFila.Agents == 0) {
                const idx = camposArray.indexOf('Agents');
                if (idx >= 0) $(`#td${queue}${idx+1}`).css('background-color', '#ed1c16');
            }

            if (dadosFila.Available > 0) {
                const idx = camposArray.indexOf('Available');
                if (idx >= 0) $(`#td${queue}${idx+1}`).css('background-color', '#ffc113');
            }
            if (dadosFila.Available == dadosFila.Agents) {
                const idx = camposArray.indexOf('Available');
                if (idx >= 0) $(`#td${queue}${idx+1}`).css('background-color', '#ed1c16');
            }

            if (dadosFila.Busy > 0) {
                const idx = camposArray.indexOf('Busy');
                if (idx >= 0) $(`#td${queue}${idx+1}`).css('background-color', '#ffc113');
            }
            if (dadosFila.Busy == dadosFila.Available) {
                const idx = camposArray.indexOf('Busy');
                if (idx >= 0) $(`#td${queue}${idx+1}`).css('background-color', '#ed1c16');
            }

            if (dadosFila.Paused > 0) {
                const idx = camposArray.indexOf('Paused');
                if (idx >= 0) $(`#td${queue}${idx+1}`).css('background-color', '#ffc113');
            }
            if (dadosFila.Paused == dadosFila.Agents) {
                const idx = camposArray.indexOf('Paused');
                if (idx >= 0) $(`#td${queue}${idx+1}`).css('background-color', '#ed1c16');
            }
        }

        function renderizaLinhaZerada(queue, desc) {
            // Substitui totalmente por uma linha zerada (apenas se ainda for a fila corrente)
            $('#lista_operacao').html(
                `<tr>
                    <td style="text-align:left; font-size:40px;">${desc.substring(0,1)}</td>
                    <td style="font-size:40px;">0</td>
                    <td style="font-size:40px;">0</td>
                    <td style="font-size:40px;">0</td>
                    <td style="font-size:40px;">0</td>
                    <td style="font-size:40px;">0</td>
                    <td style="font-size:40px;">0</td>
                    <td style="font-size:40px;">0</td>
                    <td style="font-size:40px;">0</td>
                    <td style="font-size:40px;">0</td>
                    <td style="font-size:40px;">0</td>
                    <td style="font-size:40px;">0</td>
                    <!--td style="font-size:40px;">0</td-->
                    <!--td style="font-size:40px;">0</td-->
                </tr>`
            );
        }

        // Converter Segundos para hh:mm:ss
        function convertSecondstoTimeHora(given_seconds) {
            const hours = Math.floor(given_seconds / 3600);
            const minutes = Math.floor((given_seconds % 3600) / 60);
            const seconds = given_seconds % 60;

            const timeString = hours.toString().padStart(2, '0')
                        + ':' + minutes.toString().padStart(2, '0')
                        + ':' + seconds.toString().padStart(2, '0');

            return timeString;        
        };

        // Converter Segundos para mm:ss
        function convertSecondstoTimeMMSS(given_seconds) {
            const minutes = Math.floor((given_seconds % 3600) / 60);
            const seconds = given_seconds % 60;

            const timeString =  minutes.toString().padStart(2, '0')
                        + ':' + seconds.toString().padStart(2, '0');

            return timeString;        
        };

        function listaAgentes(ipArg, queueFilter){
            let idusuario = '<?= $_SESSION["id_usuario"]; ?>';
            let supResp = '<?=$_SESSION["supervisor_responsavel"]; ?>';
            
            filaAtual = queueFilter;
            
            if (queueFilter == '20000') {
                queueFilter = 'SANASA';
            }

            const url = "http://192.168.10.183:8083/extract-asternic"; 

            fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error("Erro ao buscar os dados");
                }
                return response.json();
            })
            .then(obj => {

                if (!obj.agents || !obj.agents[queueFilter]) {
                    console.log("Nenhum agente encontrado para fila:", queueFilter);
                    document.getElementById("lista").innerHTML = `
                        <tr>
                            <td colspan="10" style="text-align:center;">
                                Nenhum agente encontrado para a fila ${queueFilter}
                            </td>
                        </tr>
                    `;
                    return;
                }

                const agentesFila = obj.agents[queueFilter];

                // Armazenar dados originais para ordenação
                dadosOriginais = Object.keys(agentesFila).map(nomeAgente => {
                    const ag = agentesFila[nomeAgente];

                    return {
                        Queue: queueFilter,
                        Name: nomeAgente,
                        Status: ag.status,
                        Location: ag.location,
                        LastCall: ag.lastCall || '',
                        Callerid: ag.callerid || '',
                        Duration: Number(ag.duration || 0),
                        TotalPausa: convertSecondstoTimeHora(Number(ag.auxSeconds || 0)),
                        THorarioPausa: convertSecondstoTimeHora(Number(ag.auxSeconds || 0)),
                        TotalAnswered: ag.lastCall ? ag.lastCall + ' seg atrás' : '',
                        TotalLigacoes: 0,
                        TotalDuracao: 0,
                        NomePausa: ag.auxType || '',
                        NomeSupervisorRespon: '',
                        SupervisorRespon: ''
                    };
                });

                // Processar dados uma única vez
                dadosProcessados = processarDados(dadosOriginais);
                
                // Aplicar ordenação anterior se existir
                if (ultimaOrdenacao) {
                    aplicarOrdenacao(ultimaOrdenacao.coluna, ultimaOrdenacao.direcao);
                } else {
                    // Renderizar tabela inicial
                    renderizarTabela(dadosProcessados);
                }
            })
            .catch(error => {
                console.error("Erro ao buscar dados com fetch:", error);
                
                const lista = document.getElementById("lista");
                lista.innerHTML = `
                    <tr>
                        <td colspan="10" style="color: red; text-align: center;">
                            Sistema offline ou indisponível. Tente novamente mais tarde.
                        </td>
                    </tr>
                `;
            });
        }

        function processarDados(dados) {
            return dados.map((row, index) => {
                // Processar status
                let nStatus = '';
                switch (row.Status) {
                    case 'busy': nStatus = 'Ocupado'; break;
                    case 'not in use': nStatus = 'Disponivel'; break;
                    case 'dialout': nStatus = 'Lig. Ativa'; break;
                    case 'unavailable': nStatus = 'Indisponível'; break;
                    case 'paused': nStatus = 'Pausado'; break;
                    case 'ringing':
                    case 'Desconhecido': 
                    case 'desconhecido': 
                        nStatus = 'Tocando'; 
                        break;
                    default: nStatus = row.Status;
                }
                
                // Processar duração
                let nDuracao = convertSecondstoTime(row.Duration);
                
                // Lógica especial para pausado e disponível
                const agentId = row.Name + '_' + row.Queue; // ID único do agente
                
                if (nStatus === 'Ocupado') {
                    if (!temposOcupado[agentId]) {
                        const tempoInicial = row.Duration * 60;
                        temposOcupado[agentId] = { tempo: tempoInicial };
                    } else {
                        temposOcupado[agentId].tempo += 1;
                    }

                    // Converte segundos atuais para minutos e segundos
                    let [minAtual, secAtual] = convertSecondstoTime(temposOcupado[agentId].tempo).split(':').map(Number);

                    // Extrai os minutos do campo "TotalAnswered" (ex: "03 min atrás" → 3)
                    let minutosTotalAnswered = 0;
                    if (row.TotalAnswered && row.TotalAnswered.includes('min')) {
                        minutosTotalAnswered = parseInt(row.TotalAnswered.split(' ')[0]) || 0;
                    }

                    // Se nDuracao for maior que o TotalAnswered → reinicia minutos, mantém segundos
                    if (minAtual > minutosTotalAnswered) {
                        temposOcupado[agentId].tempo = secAtual; // vira 00:SS

                    //  Regra 2: se for menor e diferença > 1 → ajusta para minuto de TotalAnswered
                    } else if (minAtual < minutosTotalAnswered && (minutosTotalAnswered - minAtual) > 1) {
                        temposOcupado[agentId].tempo = (minutosTotalAnswered * 60) + secAtual; // XX:SS
                    }
                    
                    // Atualiza o valor formatado
                    nDuracao = convertSecondstoTime(temposOcupado[agentId].tempo);

                } else {
                    if (temposOcupado[agentId]) delete temposOcupado[agentId];
                }
                    
                if (nStatus === 'Pausado') {
                    if (!temposPausado[agentId]) {
                        temposPausado[agentId] = { tempo: 0 };
                    } else {
                        temposPausado[agentId].tempo += 1;
                    }
                    nDuracao = convertSecondstoTime(temposPausado[agentId].tempo);
                } else {
                    if (temposPausado[agentId]) delete temposPausado[agentId];
                }

                if (nStatus === 'Disponível' || nStatus === 'Disponivel') {
                    if (!temposDisponivel[agentId]) {
                        temposDisponivel[agentId] = { tempo: 0 };
                    } else {
                        temposDisponivel[agentId].tempo += 1;
                    }
                    nDuracao = convertSecondstoTime(temposDisponivel[agentId].tempo);
                } else {
                    if (temposDisponivel[agentId]) delete temposDisponivel[agentId];
                }
                
                // Processar telefone
                let nTelefone = row.LastCall;
                if (nTelefone.length < 8) nTelefone = row.Callerid;
                if (nTelefone==99999999998) nTelefone = 'anonymous';
                if (nTelefone==99999999999) nTelefone = 'Restricted';
                
                // Processar TMA
                let nTma="00:00";
                if(row.TotalLigacoes>0) nTma = convertSecondstoTime(parseInt(row.TotalDuracao / row.TotalLigacoes));

                if (nTma=='NaN:NaN') nTma="00:00";
                
                // Processar nome da pausa
                let nomePausa = row.NomePausa;
                if (nomePausa=='') nomePausa = 'Pausado';

                // Processar nome do agente
                let nomeCompleto = row.Name;
                let partesDoNome = nomeCompleto.split(' ');
                let primeiroNome = partesDoNome[0];
                let ultimoNome = partesDoNome[partesDoNome.length - 1];
                
                // Processar nome do supervisor
                let nomeCompletoS = row.NomeSupervisorRespon;
                let partesDoNomeS = nomeCompletoS.split(' ');
                let primeiroNomeS = partesDoNomeS[0];
                let ultimoNomeS = partesDoNomeS[partesDoNomeS.length - 1];
                
                return {
                    ...row,
                    nStatus,
                    nDuracao,
                    nTelefone,
                    nTma,
                    nomePausa,
                    supervisorFormatado: `${primeiroNomeS} ${ultimoNomeS}`,
                    nomeAgente: `${primeiroNome} ${ultimoNome}`,
                    agentId,
                    originalIndex: index
                };
            });
        }

        function renderizarTabela(dados) {
            const lista = document.getElementById("lista");
            lista.innerHTML = "";
            
            let fila = '';
            
            dados.forEach((row, index) => {
                const logados = "logados_" + index;
                const duracao = "duracao_" + index;
                const tma = "tma_" + index;
                const thp = "thp_" + index;

                if (row.Queue != fila) {
                    fila = row.Queue;
                    lista.innerHTML += `
                        <tr style="background-color: rgba(2,117,216,0.2)">
                            <!--th onclick="ordenarTabela('supervisor')" style="cursor: pointer; user-select: none;">
                                Supervisor <span style="font-size: 12px;">${getSetaOrdenacao('supervisor')}</span>
                            </th-->
                            <th onclick="ordenarTabela('agente')" style="cursor: pointer; user-select: none;">
                                Agente <span style="font-size: 12px;">${getSetaOrdenacao('agente')}</span>
                            </th>
                            <th onclick="ordenarTabela('status')" style="cursor: pointer; user-select: none;">
                                Status <span style="font-size: 12px;">${getSetaOrdenacao('status')}</span>
                            </th>
                            <th onclick="ordenarTabela('duracao')" style="cursor: pointer; user-select: none;">
                                Duração <span style="font-size: 12px;">${getSetaOrdenacao('duracao')}</span>
                            </th>
                            <th onclick="ordenarTabela('telefone')" style="cursor: pointer; user-select: none;">
                                Telefone <span style="font-size: 12px;">${getSetaOrdenacao('telefone')}</span>
                            </th>
                            <th onclick="ordenarTabela('totalPausa')" style="cursor: pointer; user-select: none;">
                                T.P. <span style="font-size: 12px;">${getSetaOrdenacao('totalPausa')}</span>
                            </th>
                            <th onclick="ordenarTabela('tHorarioPausa')" style="cursor: pointer; user-select: none;">
                                T.H.P. <span style="font-size: 12px;">${getSetaOrdenacao('tHorarioPausa')}</span>
                            </th>
                            <th onclick="ordenarTabela('tma')" style="cursor: pointer; user-select: none;">
                                TMA <span style="font-size: 12px;">${getSetaOrdenacao('tma')}</span>
                            </th>
                            <th onclick="ordenarTabela('ultimaLig')" style="cursor: pointer; user-select: none;">
                                Última Lig. At. <span style="font-size: 12px;">${getSetaOrdenacao('ultimaLig')}</span>
                            </th>
                            <th onclick="ordenarTabela('ligacoes')" style="cursor: pointer; user-select: none;">
                                Ligações <span style="font-size: 12px;">${getSetaOrdenacao('ligacoes')}</span>
                            </th>
                        </tr>
                    `;
                }

                lista.innerHTML += `
                    <tr>
                        <!--td>${row.supervisorFormatado}</td-->
                        <td>${row.nomeAgente}</td>
                        <td id="${logados}">${row.nStatus == 'Pausado' ? row.nomePausa : row.nStatus}</td>
                        <td id="${duracao}">${row.nDuracao}</td>
                        <td>${row.nTelefone}</td>
                        <td>${row.TotalPausa}</td>
                        <td id="${thp}">${row.THorarioPausa}</td>
                        <td id="${tma}">${row.nTma}</td>
                        <td>${row.TotalAnswered}</td>
                        <td>${row.TotalLigacoes}</td>
                    </tr>
                `;
            });
            
            // Aplicar cores após renderizar
            aplicarCores(dados);
        }

        function aplicarCores(dados) {
            dados.forEach((row, index) => {
                const logados = "logados_" + index;
                const duracao = "duracao_" + index;
                const tma = "tma_" + index;
                const thp = "thp_" + index;
                
                const statusElem = document.getElementById(logados);
                if (statusElem) {
                    if (row.nStatus === 'Disponível' || row.nStatus === 'Disponivel') {
                        statusElem.style.backgroundColor = '#02FF00';
                        statusElem.style.color = '#000';
                    } else if (row.nStatus === 'Pausado') {
                        statusElem.style.backgroundColor = 'yellow';
                        statusElem.style.color = '#000';
                    } else {
                        statusElem.style.backgroundColor = '#D0303F';
                        statusElem.style.color = 'white';
                    }
                }

                const duracaoElem = document.getElementById(duracao);
                if (duracaoElem && row.nStatus !== 'Pausado' &&
                    row.nStatus !== 'Disponível' && 
                    row.nStatus !== 'Disponivel') {
                    // Remove classe de piscar antes de aplicar cor nova
                    duracaoElem.classList.remove('piscando');

                    if (row.nDuracao >= '20:00') {
                        duracaoElem.classList.add('piscando');
                    } else if (row.nDuracao > '05:00') {
                        duracaoElem.style.backgroundColor = '#FF2300';
                        duracaoElem.style.color = 'white';
                    } else if (row.nDuracao > '02:00') {
                        duracaoElem.style.backgroundColor = '#FF9200';
                        duracaoElem.style.color = 'white';
                    } else {
                        duracaoElem.style.backgroundColor = '';
                        duracaoElem.style.color = '';
                    }
                }

                const tmaElem = document.getElementById(tma);
                if (tmaElem) {
                    if (row.nTma >= '03:00') {
                        tmaElem.style.backgroundColor = '#FF2300';
                        tmaElem.style.color = 'white';
                    } else {
                        tmaElem.style.backgroundColor = '#02FF00';
                        tmaElem.style.color = '#000';
                    }
                }

                const thpElem = document.getElementById(thp);
                if (thpElem) {
                    if (row.THorarioPausa >= '01:10:00') {
                        thpElem.style.backgroundColor = '#FF2300';
                        thpElem.style.color = 'white';
                    }
                }
            });
        }

        function ordenarTabela(coluna) {
            // Determinar direção da ordenação
            let direcao = 'asc';
            if (ordemAtual[coluna] === 'asc') {
                direcao = 'desc';
            }
            
            aplicarOrdenacao(coluna, direcao);
        }

        function aplicarOrdenacao(coluna, direcao) {
            // Atualizar controle de ordenação
            ordemAtual = {};
            ordemAtual[coluna] = direcao;
            
            // Salvar última ordenação
            ultimaOrdenacao = { coluna, direcao };
            
            // Ordenar dados processados
            const dadosOrdenados = [...dadosProcessados].sort((a, b) => {
                let valorA, valorB;
                
                switch(coluna) {
                    case 'supervisor':
                        valorA = a.supervisorFormatado.toLowerCase();
                        valorB = b.supervisorFormatado.toLowerCase();
                        break;
                    case 'agente':
                        valorA = a.nomeAgente.toLowerCase();
                        valorB = b.nomeAgente.toLowerCase();
                        break;
                    case 'status':
                        valorA = a.nStatus.toLowerCase();
                        valorB = b.nStatus.toLowerCase();
                        break;
                    case 'duracao':
                        valorA = timeToSeconds(a.nDuracao);
                        valorB = timeToSeconds(b.nDuracao);
                        break;
                    case 'telefone':
                        valorA = a.nTelefone || '';
                        valorB = b.nTelefone || '';
                        break;
                    case 'totalPausa':
                        valorA = parseInt(a.TotalPausa) || 0;
                        valorB = parseInt(b.TotalPausa) || 0;
                        break;
                    case 'tHorarioPausa':
                        valorA = a.THorarioPausa || '';
                        valorB = b.THorarioPausa || '';
                        break;
                    case 'tma':
                        valorA = timeToSeconds(a.nTma);
                        valorB = timeToSeconds(b.nTma);
                        break;
                    case 'ultimaLig':
                        valorA = parseInt(a.TotalAnswered) || 0;
                        valorB = parseInt(b.TotalAnswered) || 0;
                        break;
                    case 'ligacoes':
                        valorA = parseInt(a.LastCall) || 0;
                        valorB = parseInt(b.LastCall) || 0;
                        break;
                    default:
                        return 0;
                }
                
                // Comparação
                if (typeof valorA === 'string') {
                    if (direcao === 'asc') {
                        return valorA.localeCompare(valorB);
                    } else {
                        return valorB.localeCompare(valorA);
                    }
                } else {
                    if (direcao === 'asc') {
                        return valorA - valorB;
                    } else {
                        return valorB - valorA;
                    }
                }
            });
            
            // Re-renderizar tabela
            renderizarTabela(dadosOrdenados);
        }

        function timeToSeconds(timeStr) {
            if (!timeStr || timeStr === '00:00' || timeStr === 'NaN:NaN') return 0;
            
            const parts = timeStr.split(':');
            if (parts.length === 2) {
                return parseInt(parts[0]) * 60 + parseInt(parts[1]);
            } else if (parts.length === 3) {
                return parseInt(parts[0]) * 3600 + parseInt(parts[1]) * 60 + parseInt(parts[2]);
            }
            return 0;
        }

        function getSetaOrdenacao(coluna) {
            if (!ordemAtual[coluna]) {
                return '↕️'; // Seta dupla (sem ordenação)
            } else if (ordemAtual[coluna] === 'asc') {
                return '↑'; // Seta para cima (ascendente)
            } else {
                return '↓'; // Seta para baixo (descendente)
            }
        }

    </script>

    <?php
        mysqli_close($con_asternic); // Fecho a conexão
        mysqli_close($con_d);
        mysqli_close($con);
    ?>


