<?php
    // Monta csv qdo é clicado no botão na tela 
    // If form is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){

        require '../../models/dbcon.php';
        
        // Vem da tela distr-detail-data
        if(isset($_GET['DataInicio']))
        {
             $dtaInicio = $_GET['DataInicio'];
             $dtaFinal =  $_GET['DataFim'];
             $horaInicio = substr($_GET['DataInicio'],11,05);
             $horaFinal = substr($_GET['DataFim'],19,05);
             $fila = $_GET['Fila'];
             $agente = $_GET['Agente'];
             $telefone = $_GET['Telefone'];
             $protocolo = $_GET['Protocolo'];
        }

        // Vem das telas btday e byhour
        if(isset($_GET['Data']))
        {
             $dtaInicio = substr($_GET['Data'],0,10);
             $dtaFinal = substr($_GET['Data'],0,10);
             $horaInicio = substr($_GET['DataInicio'],11,05);
             $horaFinal = substr($_GET['DataFim'],19,05);
             $fila = '';
             $agente = '';
             $telefone = '';
             $protocolo = '';
        }

        // CRIA UMA VARIAVEL E ARMAZENA A HORA ATUAL DO FUSO-HORÀRIO DEFINIDO (BRASÍLIA)
        $agora = date('Ymd_His', time());

        $sql = "
            SELECT datahora,
                   agent,
                   callerid,
                   event,
                   waittime,
                   calltime,
                   uniqueid,
                   protocolo,
                   nome_fila_a_exibir
            FROM distribution_detail dd
            JOIN queue q ON q.descricao = dd.queue
            WHERE callerid <> ''
            AND DATE(datahora) >= ?
            AND DATE(datahora) <= ?
        ";

        //filtros
        $sql .= ($horaInicio && $horaFinal) ? " AND TIME(datahora) BETWEEN ? AND ?" : '';
        $sql .= ($fila == 0 || $fila == '') ? " AND dd.queue > ?" : " AND dd.queue = ?"; 
        $sql .= ($agente) ? " AND agentname = ?" : '';
        $sql .= ($telefone) ? " AND callerid = ?" : '';
        $sql .= ($protocolo) ? " AND protocolo = ?" : '';
        
        //Restante do sql
        $sql .= " order by datahora;";

        $stmt = mysqli_prepare($con_d, $sql);

        if ($horaInicio && $horaFinal) {
            $horaInicio .= ":00";
            $horaFinal .= ":59";
            if ($fila == 0 || $fila == '') $fila = 0;
            if ($agente && $telefone && $protocolo) {
                mysqli_stmt_bind_param($stmt,"ssssssss",
                    $dtaInicio,$dtaFinal,$horaInicio,$horaFinal,$fila,$agente,$telefone,$protocolo);
        
            } elseif ($agente && $telefone) {
                mysqli_stmt_bind_param($stmt,"sssssss",
                    $dtaInicio,$dtaFinal,$horaInicio,$horaFinal,$fila,$agente,$telefone);
        
            } elseif ($agente) {
                mysqli_stmt_bind_param($stmt,"ssssss",
                    $dtaInicio,$dtaFinal,$horaInicio,$horaFinal,$fila,$agente);
        
            } else {
                mysqli_stmt_bind_param($stmt,"sssss",
                    $dtaInicio,$dtaFinal,$horaInicio,$horaFinal,$fila);
            }
            
        } else {
            if ($fila == 0 || $fila == '') $fila = 0;
            if ($agente && $telefone && $protocolo) {
                mysqli_stmt_bind_param($stmt,"ssssss",
                    $dtaInicio,$dtaFinal,$fila,$agente,$telefone,$protocolo);
        
            } elseif ($agente && $telefone) {
                mysqli_stmt_bind_param($stmt,"sssss",
                    $dtaInicio,$dtaFinal,$fila,$agente,$telefone);
        
            } elseif ($agente) {
                mysqli_stmt_bind_param($stmt,"ssss",
                    $dtaInicio,$dtaFinal,$fila,$agente);
        
            } else {
                mysqli_stmt_bind_param($stmt,"sss",
                    $dtaInicio,$dtaFinal,$fila);
            }
        }

        mysqli_stmt_execute($stmt);

        /* bind dos campos retornados */
        mysqli_stmt_bind_result(
            $stmt,
            $datahora,
            $agent,
            $callerid,
            $event,
            $waittime,
            $calltime,
            $uniqueid,
            $protocolo,
            $nome_fila_a_exibir
        );

        header( 'Content-type: application/csv' );   
        header( 'Content-Disposition: attachment; filename=distribution_detail_'.$agora.'.csv' );   
        header( 'Content-Transfer-Encoding: binary' );
        header( 'Pragma: no-cache');

        $out = fopen( 'php://output', 'w' );
        $fields = array('Agente', 'Data', 'UniqueId', 'Fila', 'Numero', 'Evento', 'Ring Time', 'Tempo de Espera', 'Tempo Conversado', 'Protocolo'); // CSV column headings
        fputcsv($out, $fields, ';');

        //Imprime os dados do select no csv
        $campo = array();
        while (mysqli_stmt_fetch($stmt))
        {

            $date_aux = date( 'd/m/Y' , strtotime( $datahora ) );
            $hora_aux = substr($datahora,10,9);

            $evento = '';
            switch ( $event ){
                case 'ABANDON':
                    $evento = 'CLIENTE ABANDONOU';
                    break;
                case 'COMPLETECALLER':
                    $evento = 'CLIENTE DESLIGOU';
                    break;
                case 'COMPLETEAGENT':
                    $evento = 'OPERADOR DESLIGOU';
                    break;
                default:
                    $evento = $event;
                    break;
            }
            $campo = array(
                $agent, 
                $date_aux.' '.$hora_aux, 
                $uniqueid, 
                $nome_fila_a_exibir, 
                $callerid, 
                $evento,
                '00:00:00', 
                gmdate("H:i:s",$waittime), 
                gmdate("H:i:s",$calltime), 
                $protocolo);
            fputcsv($out, $campo, ';');
        }
        
        fclose( $out );
       	mysqli_stmt_close($stmt);
        mysqli_close($con_d);
        mysqli_close($con);

        exit();
    }
?>

<?php include ('../partials/head.php'); ?>

<style>

    .button {
        background-color: #008CBA; 
        border: none;
        color: white; 
        text-align: left;
        text-decoration: none;
        display: inline-block;
        font-size: 10px;
        width: 15px;
        cursor: pointer;
    }

</style>

    <div id="layoutSidenav_content"></div>
    <div class="container-fluid px-4">

        <?php
           if(isset($_GET['DataInicio']))
           {
                $dtaInicio = $_GET['DataInicio'];
                $dtaFinal =  $_GET['DataFim'];
                $horaInicio = substr($_GET['DataInicio'],11,05);
                $horaFinal = substr($_GET['DataFim'],19,05);
                $fila = $_GET['Fila'];
                $agente = $_GET['Agente'];
                $telefone = $_GET['Telefone'];
                $protocolo = $_GET['Protocolo'];
           }
           if(isset($_GET['Data']))
           {
                $dtaInicio = substr($_GET['Data'],0,10);
                $dtaFinal = substr($_GET['Data'],0,10);
                $horaInicio = substr($_GET['Data'],11,05);
                $horaFinal = substr($_GET['Data'],19,05);
                $fila = '';
                $agente = '';
                $telefone = '';
                $protocolo = '';
           }
        ?>

        <div class="row">&nbsp;</div>
        <div class="row">&nbsp;</div>
        <form action="" method="post">
            <h4 style="text-align: center;" class="display-6 focus-ring focus-ring-primary mt-4">Detalhes das Ligações
                <input type="submit" value="CSV" class="btn btn-primary float-end">
            </h4>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr></tr>
                    </thead>
                    <tbody>
                        <tr>&nbsp;</tr>
                        <tr>
                            <td style="text-align: left;"><label class="form-label">Fila:&nbsp;</label><input type="text" id="filtro_fila" placeholder="Filtrar por fila"></td>
                            <td style="text-align: left;"><label class="form-label">Agente:&nbsp;</label><input type="text" id="filtro_nome" placeholder="Filtrar por nome"></td>
                            <td style="text-align: left;"><label class="form-label">Telefone:&nbsp;</label><input type="text" name="Telefone" id="filtro_fone">&nbsp;</td>
                            <td style="text-align: left;"><label class="form-label">Protocolo:&nbsp;</label><input type="text" name="Protocolo" id="filtro_protocolo">&nbsp;</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </form>

        <div class="row">
            <!--?php include('message.php'); ?-->
            <!--?php include('../../models/datatable_distr_detail.php');?-->

            <div class="col-md-12">
                <div class="card">
                    <input type="hidden" name="dtaInicial" id="dtaInicial" value="<?php echo $dtaInicio; ?>">
                    <input type="hidden" name="dtaFinal" id="dtaFinal" value="<?php echo $dtaFinal; ?>">
                    <input type="hidden" name="HoraInicial" id="hraInicial" value="<?php echo $horaInicio; ?>">
                    <input type="hidden" name="HoraFinal" id="hraFinal" value="<?php echo $horaFinal; ?>">
                    <input type="hidden" name="Fila" id="Fila" value="<?php echo $fila; ?>">
                    <input type="hidden" name="Agente" id="Agente" value="<?php echo $agente; ?>">
                    <input type="hidden" name="Telefone" id="Telefone" value="<?php echo $telefone; ?>">
                    <input type="hidden" name="Protocolo" id="Protocolo" value="<?php echo $protocolo; ?>">

                    <div class="card-body">
                        <table class="table table-bordered table-striped" id="tabela_detail">
                            <thead>
                                <tr>
                                    <th>Agente</th>
                                    <th>Data</th>
                                    <th>Fila</th>
                                    <th>Numero</th>
                                    <th>Evento</th>
                                    <th>Ring Time</th>
                                    <th>Tempo de Espera</th>
                                    <th>Tempo Conversado</th>
                                    <th>Protocolo</th>
                                    <th style="display: none;">Uniqueid</th>
                                    <th>Ação</th>
                                    <th style="display: none;">Uniqueid</th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    if(isset($_GET['Data']))
                                    {
                                        $dtaInicio = substr(mysqli_escape_string($con, $_GET['Data']),0,10);
                                        $dtaFinal = substr(mysqli_escape_string($con, $_GET['Data']),0,10);
                                        $horaInicio = substr(mysqli_escape_string($con, $_GET['Data']),11,05);
                                        $horaFinal = substr(mysqli_escape_string($con, $_GET['Data']),19,05);
                                        $fila = '';
                                        $agente = '';
                                        $telefone = '';
                                        $protocolo = '';
                                    } 

                                    if(isset($_POST['relatorio']))
                                    {
                                        $dtaInicio = mysqli_escape_string($con, $_POST['DataInicio']);
                                        $dtaFinal = mysqli_escape_string($con, $_POST['DataFim']);
                                        $horaInicio = '';
                                        $fila = mysqli_escape_string($con, $_POST['Fila']);
                                        $agente = mysqli_escape_string($con, $_POST['Agente']);
                                        $telefone = mysqli_escape_string($con, $_POST['Telefone']);
                                        $protocolo = mysqli_escape_string($con, $_POST['Protocolo']);
                                    }                                    

                                    $sql = "
                                        SELECT datahora,
                                                agent,
                                                callerid,
                                                event,
                                                waittime,
                                                calltime,
                                                uniqueid,
                                                protocolo,
                                                nome_fila_a_exibir
                                        FROM distribution_detail dd
                                        JOIN queue q ON q.descricao = dd.queue
                                        WHERE callerid <> ''
                                        AND DATE(datahora) >= ?
                                        AND DATE(datahora) <= ?
                                    ";
                        
                                    //filtros
                                    $sql .= ($horaInicio && $horaFinal) ? " AND TIME(datahora) BETWEEN ? AND ?" : '';
                                    $sql .= ($fila == 0 || $fila == '') ? " AND dd.queue > ?" : " AND dd.queue = ?"; 
                                    $sql .= ($agente) ? " AND agentname = ?" : '';
                                    $sql .= ($telefone) ? " AND callerid = ?" : '';
                                    $sql .= ($protocolo) ? " AND protocolo = ?" : '';
                                    
                                    //Restante do sql
                                    $sql .= " order by datahora;";
                            
                                    $stmt = mysqli_prepare($con_d, $sql);
                        
                                    if ($horaInicio && $horaFinal) {
                                        $horaInicio .= ":00";
                                        $horaFinal .= ":59";
                                        if ($fila == 0 || $fila == '') $fila = 0;
                                        if ($agente && $telefone && $protocolo) {
                                            mysqli_stmt_bind_param($stmt,"ssssssss",
                                                $dtaInicio,$dtaFinal,$horaInicio,$horaFinal,$fila,$agente,$telefone,$protocolo);
                                    
                                        } elseif ($agente && $telefone) {
                                            mysqli_stmt_bind_param($stmt,"sssssss",
                                                $dtaInicio,$dtaFinal,$horaInicio,$horaFinal,$fila,$agente,$telefone);
                                    
                                        } elseif ($agente) {
                                            mysqli_stmt_bind_param($stmt,"ssssss",
                                                $dtaInicio,$dtaFinal,$horaInicio,$horaFinal,$fila,$agente);
                                    
                                        } else {
                                            mysqli_stmt_bind_param($stmt,"sssss",
                                                $dtaInicio,$dtaFinal,$horaInicio,$horaFinal,$fila);
                                        }
                                        
                                    } else {
                                        if ($fila == 0 || $fila == '') $fila = 0;
                                        if ($agente && $telefone && $protocolo) {
                                            mysqli_stmt_bind_param($stmt,"ssssss",
                                                $dtaInicio,$dtaFinal,$fila,$agente,$telefone,$protocolo);
                                    
                                        } elseif ($agente && $telefone) {
                                            mysqli_stmt_bind_param($stmt,"sssss",
                                                $dtaInicio,$dtaFinal,$fila,$agente,$telefone);
                                    
                                        } elseif ($agente) {
                                            mysqli_stmt_bind_param($stmt,"ssss",
                                                $dtaInicio,$dtaFinal,$fila,$agente);
                                    
                                        } else {
                                            mysqli_stmt_bind_param($stmt,"sss",
                                                $dtaInicio,$dtaFinal,$fila);
                                        }
                                    }
                            
                                    mysqli_stmt_execute($stmt);
                            
                                    /* bind dos campos retornados */
                                    mysqli_stmt_bind_result(
                                        $stmt,
                                        $datahora,
                                        $agent,
                                        $callerid,
                                        $event,
                                        $waittime,
                                        $calltime,
                                        $uniqueid,
                                        $protocolo,
                                        $nome_fila_a_exibir
                                    );

                                    $existe = false;
                                    while (mysqli_stmt_fetch($stmt))
                                    {
                                        $existe = true;

                                        $date_aux = date( 'd/m/Y' , strtotime( $datahora ) );
                                        $hora_aux = substr($datahora,10,9);

                                        $evento = '';
                                        switch ( $event ){
                                            case 'ABANDON':
                                                $evento = 'CLIENTE ABANDONOU';
                                                break;
                                            case 'COMPLETECALLER':
                                                $evento = 'CLIENTE DESLIGOU';
                                                break;
                                            case 'COMPLETEAGENT':
                                                $evento = 'OPERADOR DESLIGOU';
                                                break;
                                            default:
                                                $evento = $event;
                                                break;
                                        }

                                        ?>
                                        <tr>
                                            <td class="celula"><?= $agent; ?></td>
                                            <td class="celula"><?= $date_aux.' '.$hora_aux; ?></td>
                                            <td class="celula"><?= $nome_fila_a_exibir; ?></td>
                                            <td class="celula"><?= $callerid; ?></td>
                                            <?php
                                            if ($event=='ABANDON'){
                                                ?>
                                                    <td class="celula" style="color: #ffc113;"><?= $evento; ?></td>
                                                <?php
                                            }else if ($event=='COMPLETECALLER'){
                                                ?>
                                                    <td class="celula" style="color: #CC0000;"><?= $evento; ?></td>
                                                <?php
                                            }else{
                                                ?>
                                                    <td class="celula" style="color: #669900;"><?= $evento; ?></td>
                                                <?php
                                            } 
                                            ?>
                                            <td class="celula">00:00:00</td>
                                            <td class="celula"><?= gmdate("H:i:s",$waittime); ?></td>
                                            <td class="celula"><?= gmdate("H:i:s",$calltime); ?></td>
                                            <td class="celula"><?= $protocolo; ?></td>
                                            <td class="celula" style="display: none;"><?= $uniqueid; ?></td>
                                            <td class="celula" style="padding: 8px; width: 5px;">
                                                <button id="ModalBtn" type="button" style="width: 5px; border: none;" data-toggle="modal" data-target="#modal_callflow"><i class="fa fa-plus-square" style="color: #008CBA;" aria-hidden="true"></i></button>
                                            </td>
                                            <td class="celula" style="display: none;">#<?= $uniqueid; ?></td>
                                            <td class="celula" style="padding: 8px; width: 5px;">
                                                <button id="DownloadBtn" type="button" style="width: 5px; border: none;"><i class="fa fa-download" style="color: #008CBA;" aria-hidden="true"></i></button>
                                            </td>
                                            <td class="celula" style="display: none;">&<?= $uniqueid; ?></td>
                                            <td class="celula" style="padding: 8px; width: 5px;">
                                                <button id="playButton" type="button" style="width: 5px; border: none;"><i class="fa fa-play" style="color: #008CBA;" aria-hidden="true"></i></button>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    if (!$existe) {
                                        echo "<h5> Nenhum Detalhes da Ligação encontrada para esse dia!!!</h5>";
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        <div class="modal fade bd-example-modal-xl" style="left: 180px; top: 100px; width: 80%; height: 80%;" id="modal_callflow" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="ModalLabel">Detalhes das Ligações
                            <!--p id="modalContent"></p-->
                        </h5>
                        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    
                    <div class="modal-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Fila</th>
                                    <th>Evento</th>
                                    <th>Agente</th>
                                    <th>Info1</th>
                                    <th>Info2</th>
                                    <th>Segundos</th>
                                    <th>Protocolo</th>
                                </tr>
                            </thead>
                            <tbody id="lista_callflow">
                            </tbody>
                        </table>
                    </div>

                </div>                
            <div>
        </div>

        <script>
            
            const url_padrao = <?= $url_sistema; ?>; 

            function atualizarTabela() {
                var filtroNome = document.getElementById('filtro_nome').value.toUpperCase();
                var filtroFone = document.getElementById('filtro_fone').value;
                var filtroProtocolo = document.getElementById('filtro_protocolo').value;
                var filtroFila = document.getElementById('filtro_fila').value.toUpperCase();
                var tabela = document.getElementById('tabela_detail');
                var linhas = tabela.getElementsByTagName('tr');
                for (var i = 1; i < linhas.length; i++) {
                    var nome = linhas[i].getElementsByTagName('td')[0].innerText.toUpperCase();
                    var wfila = linhas[i].getElementsByTagName('td')[2].innerText.toUpperCase();
                    var fone = linhas[i].getElementsByTagName('td')[3].innerText.toUpperCase();
                    var protocolo = linhas[i].getElementsByTagName('td')[8].innerText.toUpperCase();
                    if (nome.includes(filtroNome) && fone.includes(filtroFone) && protocolo.includes(filtroProtocolo) && wfila.includes(filtroFila) ) {
                        linhas[i].style.display = '';
                    } else {
                        linhas[i].style.display = 'none';
                    }
                }
            }

            document.getElementById('filtro_nome').addEventListener('keyup', atualizarTabela);
            document.getElementById('filtro_fone').addEventListener('keyup', atualizarTabela);
            document.getElementById('filtro_protocolo').addEventListener('keyup', atualizarTabela);
            document.getElementById('filtro_fila').addEventListener('keyup', atualizarTabela);

            // Obtém referências aos elementos do DOM
            var modal = document.getElementById("modal_callflow");
            var openModalBtn = document.getElementById("openModalBtn");
            var closeBtn = document.getElementsByClassName("close")[0];
            var cells = document.querySelectorAll('.celula');

            // Adiciona um evento de clique a cada célula da tabela
            cells.forEach(function(cell, index) {
                cell.addEventListener('click', function() {
                    previousCellContent = getPreviousCellContent(this); // Obtém o conteúdo da célula anterior

                    if (previousCellContent.substr(0,1)!='#' && previousCellContent.substr(0,1)!='&'){
                        openModal(previousCellContent); // Abre a modal e passa o conteúdo da célula anterior
                    }else{
                        if (previousCellContent.substr(0,1)=='#'){
                         //   downloadFile(previousCellContent);
                            downloadFileConvertMP3(previousCellContent);
                        }else{
                            playFile(previousCellContent);
                        }    
                    }
                });
            });

            // Função para obter o conteúdo da célula anterior
            function getPreviousCellContent(cell) {
                var previousCell = cell.previousElementSibling;
                if (previousCell !== null) {
                    return previousCell.textContent;
                }
                return null; // Retorna null se não houver célula anterior
            }

            // Função para abrir a modal com o conteúdo da célula anterior
            function openModal(previousCellContent) {
                modal.style.display = "block";
                console.log(" Valor da UniqueId js",previousCellContent);

                $.ajax({
                    type: 'POST',
                    url: '../../models/php_busca_variavel.php',
                    data: {'variable': previousCellContent},
                    success: function(retorno) {
                        console.log("JSON:",retorno);
                        if (retorno.length==0){
                            $('#lista_callflow').empty();
                        }else{
                            num=0;
                            if (retorno.substr(2,1) == '-'){
                                let tamanho = retorno.substr(0,2);
                                num=3;
                            }else{
                                let tamanho = retorno.substr(0);
                                num=2;
                            }    
                            
                            m=0;
                            let obj = JSON.parse(retorno.substr(num));

                            $('#lista_callflow').empty();
                            obj.forEach(function(row) {
                                let evento = "evento_"+m; 

                                $("#lista_callflow").append(
                                    '<tr>'
                                    + '<td>'+row.Data+'</td>'
                                    + '<td>'+row.QueueName+'</td>'
                                    + '<td id="'+evento+'">'+row.Event+'</td>'
                                    + '<td>'+row.AgentName+'</td>'
                                    + '<td>'+row.Info1+'</td>'
                                    + '<td>'+row.Info2+'</td>'
                                    + '<td>'+row.Seconds+'</td>'
                                    + '<td>'+row.Protocolo+'</td>'
                                    +'</tr>'
                                )

                                if ( row.Event == 'FILA' ){
                                    $('#'+evento).css('color', '#DAA520');
                                }else if ( row.Event == 'CLIENTE DESLIGOU' ){
                                    $('#'+evento).css('color', '#CC0000');
                                }else if ( row.Event == 'OPERADOR DESLIGOU' ){
                                    $('#'+evento).css('color', '#669900'); 
                                }else if ( row.Event == 'CLIENTE ABANDONOU' ){       
                                    $('#'+evento).css('color', '#ffc113'); 
                                }
                                m++;

                            })
                        }

                    },
                    // erro de ajax
                    error: function(erro) {
                        console.log("não deu php_busca_variavel.php");
                    }    
                });

            }

            function downloadFileConvertMP3(previousCellContent) {
                console.log("UniqueId para download",previousCellContent);

                $.ajax({
                    type: 'POST',
                    url: '../../models/php_busca_download.php',
                    data: {'variable': previousCellContent.substr(1,50)},
                    success: function(retorno) {
                        console.log("JSON:",retorno);
                        console.log(retorno.length);
                        
                        if (retorno.length<3){
                            alert("Essa consulta não tem audio para download!!!");
                        }else if (retorno.length>200){
                                alert("Problema de conexao com o banco asteriskcdrdb!!!");
                        }else{
                            let obj = JSON.parse(retorno);
                            const url_gravacoes = <?= $url_gravacoes; ?>;

                            let caminho = url_gravacoes +  obj[0]['CallDate'] + "/"; 
                            let arquivo = obj[0]['RecordingFile'];

                            // URL do arquivo de áudio no servidor
                            var caminhott = caminho+arquivo;
                            console.log(caminhott);

                            //converter arquivo gsm para mp3
                            $.ajax({
                                type: 'POST',
                                url: '../../models/converter_gsm_mp3.php',
                                data: {'arquivogsm': caminhott,
                                       'caminho' : caminho,
                                       'arquivo': arquivo},
                                success: function(data) {
                                    console.log(data);
                                    var arq = data;

                                    // Criar um elemento de link
                                    var linkDownload = document.createElement('a');

                                    // Definir o nome do arquivo para download
                                    var arquivo_rep = arquivo.replace(".gsm",".mp3");
                                    linkDownload.href = url_padrao+caminho.substr(14,29)+arquivo_rep; //localhost

                                    console.log(linkDownload.href);
                                    linkDownload.download = arquivo_rep;

                                    // Ocultar o link
                                    linkDownload.style.display = 'none';

                                    // Adicionar o link ao corpo do documento
                                    document.body.appendChild(linkDownload);

                                    // Simular o clique no link
                                    linkDownload.click();

                                    // Remover o link do corpo do documento
                                    document.body.removeChild(linkDownload);                                                       

                                    // EXCLUINDO DA PASTA /TEMP O ARQUIVO APOS FEITO O DOWNLOAD
                                    $.ajax({
                                        type: 'POST',
                                        url: '../../models/excluir_mp3.php',
                                        data: {'arquivo': arq},
                                        success: function(data) {
                                            console.log(data+"==> Excluido arquivo mp3 com sucesso!!! ");
                                        },
                                        // erro de ajax
                                        error: function(erro) {
                                            console.log("não deu para excluir o mp3!!!");
                                        }    
                                    });
                                },
                                // erro de ajax
                                error: function(erro) {
                                        console.log("não deu a conversão gsm para mp3!!!");
                                }    
                            });
                        }    
                    },
                    // erro de ajax
                    error: function(erro) {
                        console.log("não deu php_busca_download.php!!!");
                    }    
                });

            }

            function playFile(previousCellContent) {
                console.log("UniqueId para play",previousCellContent);

                $.ajax({
                    type: 'POST',
                    url: '../../models/php_busca_download.php',
                    data: {'variable': previousCellContent.substr(1,50)},
                    success: function(retorno) {
                        console.log("JSON:",retorno);
                        console.log(retorno.length);
                        
                        if (retorno.length<3){
                            alert("Essa consulta não tem audio para escutar!!!");
                        }else if (retorno.length>200){
                                    alert("Problema de conexao com o banco asterisk!!!");
                        }else{
                            let obj = JSON.parse(retorno);
                            const url_gravacoes = <?= $url_gravacoes; ?>;

                            let caminho = url_gravacoes + obj[0]['CallDate'] + "/"; 
                            let arquivo = obj[0]['RecordingFile'];

                            let caminhott = caminho+arquivo;
                            console.log(caminhott);

                            //converter arquivo gsm para mp3
                            $.ajax({
                                type: 'POST',
                                url: '../../models/converter_gsm_mp3.php',
                                data: {'arquivogsm': caminhott,
                                       'caminho' : caminho,
                                       'arquivo': arquivo},
                                success: function(data) {
                                    console.log(data);
                                    var arq = data;

                                    // Cria a modal
                                    var modal = document.createElement("div");
                                    modal.classList.add("modal");
                                    // modal.style.display = "flex";
                                    modal.style.justifyContent = "center";
                                    modal.style.alignItems = "center";
                                    modal.style.width = "300px";
                                    modal.style.top = "150px";
                                    modal.style.left = "600px";
                                    
                                    // Conteúdo da modal
                                    var modalContent = document.createElement("div");
                                    modalContent.classList.add("modal-content");
                                    modalContent.style.backgroundColor = "#008CBA";
                                    modalContent.style.height = "80px";
                                    modalContent.style.textAlign = "center";

                                    // Botão de fechar
                                    var closeBtn = document.createElement("span");
                                    closeBtn.classList.add("close");
                                    closeBtn.style.backgroundColor = "white";
                                    closeBtn.innerHTML = "&times;";
                                    closeBtn.onclick = function() {
                                        document.body.removeChild(modal);
                                        $.ajax({
                                            type: 'POST',
                                            url: '../../models/excluir_mp3.php',
                                            data: {'arquivo': arq},
                                            success: function(data) {
                                                console.log(data+"==> Excluido arquivo mp3 com sucesso!!! ");
                                            },
                                            // erro de ajax
                                            error: function(erro) {
                                                console.log("não deu para excluir o mp3!!!");
                                            }    
                                        });
                                    };
                                
                                    // Áudio
                                    var audioM = document.createElement("audio");
                                    audioM.controls = true;
                                    //console.log(data.substr(14,100));
                                    audioM.src = url_padrao+data.substr(14,100);
                                    
                                    // Adiciona os elementos ao DOM
                                    modalContent.appendChild(closeBtn);
                                    modalContent.appendChild(audioM);
                                    modal.appendChild(modalContent);
                                    document.body.appendChild(modal);
                                
                                    // Exibe a modal
                                    modal.style.display = "block";

                                },
                                // erro de ajax
                                error: function(erro) {
                                        console.log("não deu a conversão gsm para mp3!!!");
                                }    
                            });
                        }    
                    },
                    // erro de ajax
                    error: function(erro) {
                            console.log("não deu php_busca_download.php!!!");
                    }    
                });

            }

            // Adiciona um evento de clique ao botão de abrir o modal
            openModalBtn.onclick = function() {
                modal.style.display = "block";
            }

            // Adiciona um evento de clique ao botão de fechar o modal
            closeBtn.onclick = function() {
                modal.style.display = "none";
            }

            // Fecha o modal se o usuário clicar fora da área do modal
            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = "none";
                }
            }

        </script>

        <?php include('../partials/footer.php'); ?>
        <?php
           	mysqli_stmt_close($stmt);
            mysqli_close($con_asternic); // Fecho a conexão
            mysqli_close($con_d);
            mysqli_close($con);
        ?>
