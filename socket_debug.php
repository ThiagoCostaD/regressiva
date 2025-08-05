<?php
$host = '172.29.100.26'; // Altere se necessário
$porta = 2001;
$mensagem = "EVT;15:00:00\n"; // Ajuste de acordo com o que o servidor espera

echo "Tentando conectar em $host:$porta...\n";

// Cria o socket
$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($socket === false) {
    $erro = socket_strerror(socket_last_error());
    die("Erro ao criar socket: $erro\n");
}

// Tenta conectar
$conectado = @socket_connect($socket, $host, $porta);
if ($conectado === false) {
    $erro = socket_strerror(socket_last_error($socket));
    die("Erro ao conectar: $erro\n");
}

echo "Conectado com sucesso!\n";

// Envia a mensagem
socket_write($socket, $mensagem, strlen($mensagem));
echo "Mensagem enviada: $mensagem\n";

// Lê resposta (se houver)
$resposta = socket_read($socket, 1024);
if ($resposta === false) {
    $erro = socket_strerror(socket_last_error($socket));
    echo "Erro ao ler resposta: $erro\n";
} else {
    echo "Resposta recebida: $resposta\n";
}

// Encerra conexão
socket_close($socket);
echo "Conexão encerrada.\n";
?>
