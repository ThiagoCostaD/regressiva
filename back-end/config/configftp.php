<?php
class ConfigFTP
{
	protected $serv;
	protected $log_serv;
	protected $senha_serv;
	protected $dir_serv;
	protected $coneFtp;
	
	function carregarDadosF(){
		$this->serv[1]='localhost';
		$this->log_serv[1]='root';
		$this->senha_serv[1]='';
		$this->dir_serv[1]='/classes/';
		$this->coneFtp[1]=0;
	}
}
?>
