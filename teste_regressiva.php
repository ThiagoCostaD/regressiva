<?php
// === Teste 1: Terminador '' ===
$mensagem = "15:00:00|1";
echo "Enviando mensagem: '$mensagem'\n";

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($socket === false) { echo "Erro ao criar socket\n"; continue; }

$result = socket_connect($socket, "127.0.0.1", 2001);
if ($result === false) { echo "Erro ao conectar\n"; socket_close($socket); continue; }

socket_write($socket, $mensagem, strlen($mensagem));
$resposta = socket_read($socket, 1024);
echo "Resposta: '$resposta'\n";
socket_close($socket);
echo str_repeat("-", 50) . "\n";

// === Teste 2: Terminador '\n' ===
$mensagem = "15:00:00|1
";
echo "Enviando mensagem: '$mensagem'\n";

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($socket === false) { echo "Erro ao criar socket\n"; continue; }

$result = socket_connect($socket, "127.0.0.1", 2001);
if ($result === false) { echo "Erro ao conectar\n"; socket_close($socket); continue; }

socket_write($socket, $mensagem, strlen($mensagem));
$resposta = socket_read($socket, 1024);
echo "Resposta: '$resposta'\n";
socket_close($socket);
echo str_repeat("-", 50) . "\n";

// === Teste 3: Terminador '\r' ===
$mensagem = "15:00:00|1";
echo "Enviando mensagem: '$mensagem'\n";

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($socket === false) { echo "Erro ao criar socket\n"; continue; }

$result = socket_connect($socket, "127.0.0.1", 2001);
if ($result === false) { echo "Erro ao conectar\n"; socket_close($socket); continue; }

socket_write($socket, $mensagem, strlen($mensagem));
$resposta = socket_read($socket, 1024);
echo "Resposta: '$resposta'\n";
socket_close($socket);
echo str_repeat("-", 50) . "\n";

// === Teste 4: Terminador '\r\n' ===
$mensagem = "15:00:00|1
";
echo "Enviando mensagem: '$mensagem'\n";

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($socket === false) { echo "Erro ao criar socket\n"; continue; }

$result = socket_connect($socket, "127.0.0.1", 2001);
if ($result === false) { echo "Erro ao conectar\n"; socket_close($socket); continue; }

socket_write($socket, $mensagem, strlen($mensagem));
$resposta = socket_read($socket, 1024);
echo "Resposta: '$resposta'\n";
socket_close($socket);
echo str_repeat("-", 50) . "\n";

// === Teste 5: Terminador '$' ===
$mensagem = "15:00:00|1$";
echo "Enviando mensagem: '$mensagem'\n";

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($socket === false) { echo "Erro ao criar socket\n"; continue; }

$result = socket_connect($socket, "127.0.0.1", 2001);
if ($result === false) { echo "Erro ao conectar\n"; socket_close($socket); continue; }

socket_write($socket, $mensagem, strlen($mensagem));
$resposta = socket_read($socket, 1024);
echo "Resposta: '$resposta'\n";
socket_close($socket);
echo str_repeat("-", 50) . "\n";

// === Teste 6: Terminador '\n$' ===
$mensagem = "15:00:00|1
$";
echo "Enviando mensagem: '$mensagem'\n";

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($socket === false) { echo "Erro ao criar socket\n"; continue; }

$result = socket_connect($socket, "127.0.0.1", 2001);
if ($result === false) { echo "Erro ao conectar\n"; socket_close($socket); continue; }

socket_write($socket, $mensagem, strlen($mensagem));
$resposta = socket_read($socket, 1024);
echo "Resposta: '$resposta'\n";
socket_close($socket);
echo str_repeat("-", 50) . "\n";

// === Teste 7: Terminador '\r\n$' ===
$mensagem = "15:00:00|1
$";
echo "Enviando mensagem: '$mensagem'\n";

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($socket === false) { echo "Erro ao criar socket\n"; continue; }

$result = socket_connect($socket, "127.0.0.1", 2001);
if ($result === false) { echo "Erro ao conectar\n"; socket_close($socket); continue; }

socket_write($socket, $mensagem, strlen($mensagem));
$resposta = socket_read($socket, 1024);
echo "Resposta: '$resposta'\n";
socket_close($socket);
echo str_repeat("-", 50) . "\n";

// === Teste 8: Terminador '$\n' ===
$mensagem = "15:00:00|1$
";
echo "Enviando mensagem: '$mensagem'\n";

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($socket === false) { echo "Erro ao criar socket\n"; continue; }

$result = socket_connect($socket, "127.0.0.1", 2001);
if ($result === false) { echo "Erro ao conectar\n"; socket_close($socket); continue; }

socket_write($socket, $mensagem, strlen($mensagem));
$resposta = socket_read($socket, 1024);
echo "Resposta: '$resposta'\n";
socket_close($socket);
echo str_repeat("-", 50) . "\n";

// === Teste 9: Terminador '$\r\n' ===
$mensagem = "15:00:00|1$
";
echo "Enviando mensagem: '$mensagem'\n";

$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
if ($socket === false) { echo "Erro ao criar socket\n"; continue; }

$result = socket_connect($socket, "127.0.0.1", 2001);
if ($result === false) { echo "Erro ao conectar\n"; socket_close($socket); continue; }

socket_write($socket, $mensagem, strlen($mensagem));
$resposta = socket_read($socket, 1024);
echo "Resposta: '$resposta'\n";
socket_close($socket);
echo str_repeat("-", 50) . "\n";

?>