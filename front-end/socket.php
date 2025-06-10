<?php
/**
 * socket.php  (compatível com PHP 5.3+)
 *
 * 1) Recebe via POST os campos "horario" e "evento"
 * 2) Monta a string "HH:MM:SS|Evento$"
 * 3) Abre socket TCP para o servidor Python em HOST:PORT
 * 4) Envia a mensagem e aguarda até 2048 bytes de resposta
 * 5) Fecha o socket e retorna ao front-end um JSON com 'status' e 'reply'
 */

// 1) CONFIGURAÇÃO de HOST e PORTA do servidor Python
$host = '10.32.16.21';   // ou "127.0.0.1" se estiver na mesma máquina do Python
$port = 2001;            // porta que o Python está escutando

// 2) RECEBE via POST (application/x-www-form-urlencoded) as variáveis "horario" e "evento"
if (isset($_POST['horario'])) {
    $horario = trim($_POST['horario']);
} else {
    $horario = '';
}
if (isset($_POST['evento'])) {
    $evento = trim($_POST['evento']);
} else {
    $evento = 'Nenhum Evento';
}

// 3) Validação simples do horário: deve obedecer ao formato "HH:MM:SS"
if (! preg_match('/^[0-2][0-9]:[0-5][0-9]:[0-5][0-9]$/', $horario)) {
    header('Content-Type: application/json', true, 400);
    echo json_encode(array(
        'status'  => 'error',
        'message' => 'Formato de horário inválido. Use HH:MM:SS'
    ));
    exit;
}

// 4) Monta a mensagem para enviar ao servidor Python (exemplo: "15:15:00|EPTV$")
$message = $horario . '|' . $evento . '$';

// 5) Cria um socket TCP
$sock = @socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if (! $sock) {
    $err = socket_strerror(socket_last_error());
    header('Content-Type: application/json', true, 500);
    echo json_encode(array(
        'status'  => 'error',
        'message' => 'Erro ao criar socket: ' . $err
    ));
    exit;
}

// 6) Tenta conectar ao Python (host:porta)
if (! @socket_connect($sock, $host, $port)) {
    $err = socket_strerror(socket_last_error($sock));
    socket_close($sock);
    header('Content-Type: application/json', true, 500);
    echo json_encode(array(
        'status'  => 'error',
        'message' => 'Não conectou: ' . $err
    ));
    exit;
}

// 7) Escreve a mensagem completa no socket
@socket_write($sock, $message, strlen($message));

// 8) Lê até 2048 bytes de resposta do servidor Python
$reply = @socket_read($sock, 2048);

// 9) Fecha o socket
socket_close($sock);

// 10) Retorna ao front-end um JSON com status e reply
header('Content-Type: application/json', true, 200);
echo json_encode(array(
    'status' => 'ok',
    'reply'  => trim($reply)
));
exit;
