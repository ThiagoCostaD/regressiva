<?php
// requisicoes.php – trata ações do front-end com base no cond

// Define IP e porta do servidor Python
$servidor_ip = '172.29.100.26';
$porta = 2001;

// Trata ações
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cond'])) {
    $cond = $_POST['cond'];

    switch ($cond) {

        // LOGIN
        case 2:
            if (!isset($_POST['usuario']) || !isset($_POST['senha'])) {
                echo -2;
                exit;
            }

            $usuario = $_POST['usuario'];
            $senha = $_POST['senha'];

            // Defina as senhas corretas
            if ($usuario == 'manutencao.sm' && $senha == 'senha123') {
                session_start();
                $_SESSION['usuario'] = $usuario;
                echo 1;
            } else if ($usuario == 'coordenacao.sm' && $senha == 'coordsm') {
                session_start();
                $_SESSION['usuario'] = $usuario;
                echo 1;
            } else {
                echo -3;
            }
            exit;

        // LOGOUT
        case 1:
            session_start();
            unset($_SESSION['usuario']);
            echo 1;
            exit;

        // ENVIAR EVENTO PARA O RELÓGIO
        case 4:
            if (!isset($_POST['horario']) || !isset($_POST['evento'])) {
                echo -2; // parâmetros faltando
                exit;
            }

            $horario = trim($_POST['horario']);
            $evento = trim($_POST['evento']);

            // Validação básica do horário
            if (!preg_match('/^[0-2][0-9]:[0-5][0-9]:[0-5][0-9]$/', $horario)) {
                echo -2;
                exit;
            }

            $mensagem = $horario . '|' . $evento . '$';

            // Socket
            $socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
            if (!$socket) {
                echo -1;
                exit;
            }

            $conexao = @socket_connect($socket, $servidor_ip, $porta);
            if (!$conexao) {
                $erro = socket_last_error($socket);
                $msg = socket_strerror($erro);
                error_log("Erro de socket: $msg");
                echo -1;
                socket_close($socket);
                exit;
            }

            socket_write($socket, $mensagem, strlen($mensagem));
            $resposta = socket_read($socket, 1024);
            socket_close($socket);

            if (trim($resposta) == '1') {
                echo 1;
            } else {
                echo -1;
            }
            exit;

        // CONFIGURAÇÕES
        case 5:
            if (!isset($_POST['ip']) || !isset($_POST['porta'])) {
                echo -2;
                exit;
            }
            // Aqui você pode salvar os dados em config.json ou sessão
            echo 1;
            exit;

        default:
            echo -2; // cond desconhecido
            exit;
    }
}

echo -2; // requisição malformada
exit;
