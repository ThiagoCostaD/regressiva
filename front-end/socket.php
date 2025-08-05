<?php
// socket.php – compatível com PHP 5.3+

// 1) CONFIGURAÇÃO DO HOST E PORTA do servidor Python
$host = '172.29.100.26';  // IP do servidor onde o Python está rodando
$port = 2001;           // Porta que o servidor Python escuta

// 2) RECEBE via POST os dados enviados
$horario = isset($_POST['horario']) ? trim($_POST['horario']) : '';
$evento = isset($_POST['evento']) ? trim($_POST['evento']) : '';

if ($horario == '' || $evento == '') {
    echo json_encode(array('status' => 'erro', 'mensagem' => 'Dados incompletos.'));
    exit;
}

// 3) Validação simples do horário (formato HH:MM:SS)
if (!preg_match('/^[0-2][0-9]:[0-5][0-9]:[0-5][0-9]$/', $horario)) {
    echo json_encode(array('status' => 'erro', 'mensagem' => 'Formato de horário inválido.'));
    exit;
}

// 4) Monta a mensagem para o socket
$mensagem = $horario . '|' . $evento . '$';

// 5) Cria socket e conecta
$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if (!$socket) {
    echo json_encode(array('status' => 'erro', 'mensagem' => 'Falha ao criar socket.'));
    exit;
}

$conexao = socket_connect($socket, $host, $port);
if (!$conexao) {
    $erro = socket_last_error($socket);
    $msg = socket_strerror($erro);
    echo json_encode(array('status' => 'erro', 'mensagem' => "Erro $erro: $msg"));
    socket_close($socket);
    exit;
}

// 6) Envia mensagem e lê resposta
socket_write($socket, $mensagem, strlen($mensagem));
$resposta = socket_read($socket, 2048);
socket_close($socket);

// 7) Retorna resposta para o front-end
echo json_encode(array('status' => 'ok', 'resposta' => trim($resposta)));
