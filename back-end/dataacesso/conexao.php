<?php
class Conexao extends Config
{
	protected $cone;
	protected $cone2; // mysqli -> 5
	protected $erro;	
	
	function __construct($id,&$status)
	{
		    $status = true;
			$this->carregarDados();
			$banco=$this->banco[$id];
			$objTraduzMens = new TraduzMensagem;
			
			$this->cone[$id] = @ mysql_connect($this->serv[$id],$this->log_serv[$id],$this->senha_serv[$id]);
			
			
			
			
			if($this->cone[$id]==0)
			{
					$this->erro = $objTraduzMens->traduz(1,$banco); //mes = 'Não foi possível conectar ao banco!'
					$status = false;
					return;
			}
			mysql_query("SET NAMES 'utf8'",$this->cone[$id]);         
			mysql_query('SET character_set_connection=utf8',$this->cone[$id]);        
			mysql_query('SET character_set_client=utf8',$this->cone[$id]);         
			mysql_query('SET character_set_results=utf8',$this->cone[$id]);
			
			
			$resultado= @ mysql_select_db("$banco",$this->cone[$id]);
			if($resultado==0)
			{
				$this->erro = $objTraduzMens->traduz(2,$banco); //mes = 'Não foi possível conectar ao banco!'
				$status = false;
				return;
			}
			$this->cone2[$id] = @ new  mysqli($this->serv[$id],$this->log_serv[$id],$this->senha_serv[$id],$this->banco[$id]);
					
			if(mysqli_connect_errno())
			{
				$this->erro = $objTraduzMens->traduz(3,$banco); //mes = 'Não foi possível conectar ao banco!'
				$status = false;
				return;
			}
	
	
			
			$this->cone2[$id]->set_charset('utf8');

			
			
			
	}
	
	function getCone($id)
	{
		return $this->cone[$id];
	}
	
	function getCone2($id)
	{
		return $this->cone2[$id];
	}
	function getErro()
	{
		return $this->erro;
	}


}
?>