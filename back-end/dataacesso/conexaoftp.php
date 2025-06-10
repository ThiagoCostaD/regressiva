<?php
class ConexaoFTP extends ConfigFTP{
	protected $cone;
	protected $dire;	
	protected $coneFtp1;
	
	function __construct($id,&$status){
			$status=true;
			$this->carregarDadosF();
			
			if($this->coneFtp[$id]==1){
				$conn_id = ftp_connect($this->serv[$id]);
	
				@ftp_login($conn_id,$this->log_serv[$id],$this->senha_serv[$id]);
				
				$this->cone[$id]=$conn_id;
				if($this->cone[$id]==0){
						$status=false;
						return;
				}
						
			}
			$this->dire[$id]=$this->dir_serv[$id];
			$this->coneFtp1[$id]=$this->coneFtp[$id];
			
	}
	function retornoCone($id){
	 return $this->cone[$id];
	}
	function retornoDir($id){
	 return $this->dire[$id];
	}
	function retornoConeFtp($id){
	 return $this->coneFtp1[$id];
	}
}

?>