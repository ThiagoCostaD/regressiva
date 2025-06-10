<?php
class Logger {
    private $arquivo;

    public function __construct($nome = "geral") {
        $pasta = __DIR__ . "/../../logs";
        if (!is_dir($pasta)) {
            mkdir($pasta, 0777, true);
        }

        $this->arquivo = $pasta . "/" . $nome . "_" . date("Y-m-d") . ".log";
    }

    public function registrar($mensagem) {
        $hora = date("H:i:s");
        $linha = "[$hora] $mensagem" . PHP_EOL;
        file_put_contents($this->arquivo, $linha, FILE_APPEND);
    }
}
?>
