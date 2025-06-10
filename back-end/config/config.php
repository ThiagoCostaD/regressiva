<?php
class Config
{
	protected $serv;
	protected $log_serv;
	protected $senha_serv;
	protected $banco;
	
	function carregarDados(){
		$this->serv[1]='localhost';
		$this->log_serv[1]='root';
		$this->senha_serv[1]='';
		$this->banco[1]='regressiva';
	}
}
?>