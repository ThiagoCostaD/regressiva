<?php
$cliente = socket_accept($socket);
file_put_contents("log_server.txt", "[" . date("H:i:s") . "] Cliente conectado\n", FILE_APPEND);

$ip = '0.0.0.0';
$porta = 2001;

$sock = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
socket_bind($sock, $ip, $porta) or die("❌ Não foi possível fazer bind na porta.\n");
socket_listen($sock);

echo "🟢 Servidor escutando em $ip:$porta...\n";

while (true) {
    $cliente = socket_accept($sock);
    if ($cliente) {
        $input = socket_read($cliente, 1024);
        echo "📥 Mensagem recebida: $input\n";

        // Simula resposta "1"
        socket_write($cliente, "1");
        socket_close($cliente);
    }
}
