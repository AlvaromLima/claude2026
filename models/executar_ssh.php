<?php
require 'ssh.php';

if (isset($_POST['comando'])) {
    // Recuperar o comando enviado via POST
    $comando = escapeshellcmd($_POST['comando']); // Escapar o comando para segurança
    // Remove todos os backslashes da string
    $comando = str_replace('\\', '', $comando);

    // Definir detalhes da conexão SSH
    $usuario = $usuario_ssh;
    $ip_servidor = $ip_servidor_ssh; 
    $senha = $senha_ssh;

    // Usar sshpass para passar a senha e executar o comando via SSH
    $command = "sshpass -p '$senha' ssh -o StrictHostKeyChecking=no -o UserKnownHostsFile=/dev/null $usuario@$ip_servidor '$comando'";

    // Executar o comando
    $output = shell_exec($command);

    // Retornar o resultado
    echo $output;
}

if (isset($_POST['killDialer'])) {
    // Defina o comando a ser executado
    $comando = "pkill -9 dialer; while pgrep -x 'dialer' > /dev/null; do sleep 1; done; echo 'Processo finalizado.'";

    // Definir detalhes da conexão SSH
    $usuario = $usuario_ssh;
    $ip_servidor = $ip_servidor_ssh; 
    $senha = $senha_ssh;

    // Usar sshpass para passar a senha e executar o comando via SSH
    $command = "sshpass -p '$senha' ssh -o StrictHostKeyChecking=no -o UserKnownHostsFile=/dev/null $usuario@$ip_servidor '$comando'";
    
    // Executa o comando e registra o tempo de execução
    $start_time = time();
    
    // Executa o comando (não bloqueante)
    exec($command, $output, $return_var);
    
    // Calcula o tempo de execução
    $end_time = time();
    $execution_time = $end_time - $start_time; // tempo em segundos
    
    // Retorna o tempo de execução ou algum status
    echo json_encode(['status' => 'success', 'execution_time' => $execution_time]);
}
?>

