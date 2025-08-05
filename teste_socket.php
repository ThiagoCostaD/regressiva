<?php
/**
 * socket.php (compatível com PHP 5.3+)
 *
 * 1) Conecta-se ao servidor Python em 172.29.100.26:2001
 * 2) Recebe via POST os campos "horario" e "evento"
 * 3) Envia a string "HH:MM:SS|Evento$" para o Python
 * 4) Retorna o reply do Python em formato JSON
 */

// ENDEREÇO E PORTA do servidor Python
$host = '172.29.100.26'; // ou "127.0.0.1" se estiver na mesma máquina
$port = 2001;

// RECEBE via POST (application/x-www-form-urlencoded)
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

// Validação básica do horário: deve ter o formato "HH:MM:SS"
if (! preg_match('/^[0-2][0-9]:[0-5][0-9]:[0-5][0-9]$/', $horario)) {
    header('Content-Type: application/json', true, 400);
    $resp = array(
        'status'  => 'error',
        'message' => 'Formato de horário inválido. Use HH:MM:SS'
    );
    echo json_encode($resp);
    exit;
}

// MONTA a mensagem no formato "HH:MM:SS|Evento$"
$message = $horario . '|' . $evento . '$';

//  Cria o socket TCP
$sock = @socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if (! $sock) {
    $err = socket_strerror(socket_last_error());
    header('Content-Type: application/json', true, 500);
    $out = array(
        'status'  => 'error',
        'message' => 'Erro ao criar socket: ' . $err
    );
    echo json_encode($out);
    exit;
}

//  Tenta conectar ao Python (host:porta)
if (! @socket_connect($sock, $host, $port)) {
    $err = socket_strerror(socket_last_error($sock));
    header('Content-Type: application/json', true, 500);
    $out = array(
        'status'  => 'error',
        'message' => 'Não conectou: ' . $err
    );
    socket_close($sock);
    echo json_encode($out);
    exit;
}

//  Envia a mensagem completa
socket_write($sock, $message, strlen($message));

//  Aguarda resposta do Python (até 2048 bytes)
$reply = @socket_read($sock, 2048);

//  Fecha o socket
socket_close($sock);

//  Retorna JSON para o front-end
header('Content-Type: application/json', true, 200);
echo json_encode(array(
    'status' => 'ok',
    'reply'  => trim($reply)
));
