<?php
   class Banco
   {
   		protected $objConexao;
   		protected $erro;
		protected $oBanco;
		protected $objTraduzMens;

    
   

		function __construct($id,&$status)
		{
			$status = true;
			$this->oBanco = $id;
			$this->objConexao = new Conexao($id,$status);
         	if($status)
			{
				$this->objTraduzMens = new TraduzMensagem;
			
					
			}else
			{
				$this->erro = $this->objConexao->getErro();
				$status = false;
			}
		}
		function getErro()
		{
			return $this->erro;
		}
		
		function setErro($erro)
		{
			$this->erro = $erro;
		}
		
		
		protected function getStringParaInsert($string)
		{
			$estruc='';
			$val='';
			$a=0;
			foreach ($string as $key => $value) 
			{
					if($a!=0)
					{
						$estruc.=',';
						$val.=',';
					}
					$estruc.=$key;
					$val.='"'.$value.'"';
					$a++;
			}
			$estruc='('.$estruc.')';
			$val='('.$val.')';
			
			return $estruc.'values'.$val;	
		}
		
		protected function getStringParaUpdate($string,$separador)
		{
			$cap='';
			$val='';
			$com='';
			$a=0;
			foreach ($string as $key => $value) 
			{
					if($a!=0)
					{
						$com.=$separador;
					}
					$cap=$key;
					$val='"'.$value.'"';
					$com.=$cap.'='.$val;
					
					$a++;
			}
			
			return $com;
		
		}
		function iniciar()
		{
			$retorno = true;
			if(!(@ $this->objConexao->getCone2($this->oBanco)->autocommit(false)))
			{
				$this->erro = $this->objTraduzMens->traduz(4,$this->objConexao->getCone2($this->oBanco)->error);
				$retorno = false;
			}		
			return $retorno;
		}
		
		function voltar()
		{
			$retorno = true;
			if(!($this->objConexao->getCone2($this->oBanco)->rollback()))
			{
				$this->erro = $this->objTraduzMens->traduz(5,$this->objConexao->getCone2($this->oBanco)->error);
				$retorno = false;
			}		
			return $retorno;
		}
		
		function finalizar()
		{
			$retorno = true;
			if(!($this->objConexao->getCone2($this->oBanco)->commit()))
			{
				$this->erro = $this->objTraduzMens->traduz(6,$this->objConexao->getCone2($this->oBanco)->error);
				$retorno = false;
			}		
			return $retorno;
		}
		
		
		function executar($sql,&$autoIncremento)
		{
			if(!($this->objConexao->getCone2($this->oBanco)->query($sql)))
			{
				$this->erro = $this->objTraduzMens->traduz(7,$this->objConexao->getCone2($this->oBanco)->error.'|'.$sql);
				return false;
			}		
			
			
		    $autoIncremento = @ $this->objConexao->getCone2($this->oBanco)->insert_id;
		
			return true; 			
		}
		
		function consultar($sql,&$numero,&$objConsulta)
		{
			if(!($resultado = $this->objConexao->getCone2($this->oBanco)->query($sql)))
			{
				$this->erro = $this->objTraduzMens->traduz(7,$this->objConexao->getCone2($this->oBanco)->error.'|'.$sql);
				return false;
			}		
			$numero = $this->objConexao->getCone2($this->oBanco)->affected_rows;
			$objConsulta = $resultado; 
			
			
			return true; 			
		}
		
		function consulta1Reg($objConsulta,&$campos)
		{
			$row = $objConsulta->fetch_array(MYSQLI_ASSOC);
			$aux_campo = $campos;
			foreach ($campos as $key => $value) 
			{		
					$aux_campo[$key] = $row[$key]; 
			}
			$campos = $aux_campo;
			return true;			
		}
		
		function consultaNReg($objConsulta,&$campos)
		{
			$aux_campo = $campos;
			$a = 0;
			while($row = $objConsulta->fetch_array(MYSQLI_ASSOC))
			{
				foreach ($campos as $key => $value) 
				{		
						$aux_campo[$key][$a] = $row[$key]; 
				}
				$a++;
			}
			
			$campos = $aux_campo;
			return true;			
		}
		
		
		function inserir($tabela,$campos,&$autoIncremento)
		{
			$sql='INSERT INTO '.$tabela.$this->getStringParaInsert($campos);
			
			if(!($this->executar($sql,$autoIncremento)))
			{
				return false;
			}
				
		    $autoIncremento = @ $this->objConexao->getCone2($this->oBanco)->insert_id;
		
			return true; 			
		}

		function alterar($tabela,$campos,$chave)
		{
			if(!($this->executar('SELECT * FROM '.$tabela.' WHERE '.$this->getStringParaUpdate($chave,' AND '),$autoIncremento)))
			{
				return false;
			}
			
			if($this->objConexao->getCone2($this->oBanco)->affected_rows==0)
			{
				$this->erro = $this->objTraduzMens->traduz(8,$this->getStringParaUpdate($chave,' AND '));		
				return false;
			}
			
			
			$sql='UPDATE '.$tabela.' SET '.$this->getStringParaUpdate($campos,',').' WHERE '.$this->getStringParaUpdate($chave,' AND ');
			if(!($this->executar($sql,$autoIncremento)))
			{
				return false;
			}
			return true; 			
		}
		
		function excluir($tabela,$chave)
		{
			$retorno = true;
			$sql='DELETE FROM '.$tabela.' WHERE '.$this->getStringParaUpdate($chave,' AND ');
			
			if(!($this->executar($sql,$autoIncremento)))
			{
				$retorno = false;
			}else
			{
				if($this->objConexao->getCone2($this->oBanco)->affected_rows==0)
				{
					$this->erro = $this->objTraduzMens->traduz(8,$this->getStringParaUpdate($chave,' AND '));
					$retorno = false;
				}
			}	
			
			return $retorno; 			
		}

	}
?>