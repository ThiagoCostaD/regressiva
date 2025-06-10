<?php
class TraduzMensagem
{
     protected $linguagem;
	 protected $pt;
	 protected $ing;
	 protected $esp;
	 
	 function mes1($param)
	 {	
	 		$mes='NO';
		    switch ($this->linguagem)
			{
				
					case $this->pt : $mes = 'Não foi possível conectar o banco '.$param.'!';
					break;
					case $this->ing : $mes = 'Unable to connect to the database '.$param.'!';
					break;
					case $this->esp : $mes = 'No se puede conectar a la base de datos '.$param.'!';
					break;
			}
			return $mes;
	
	 }
	 
	 function mes2($param)
	 {	
	 		$mes='NO';
		    switch ($this->linguagem)
			{
					case $this->pt : $mes = 'Não foi possível selecionar o banco '.$param.'!';
					break;
					case $this->ing : $mes = 'Could not select database '.$param.'!';
					break;
					case $this->esp : $mes = 'No se pudo seleccionar la base de datos '.$param.'!';
					break;
			}
			return $mes;
	
	 }
	
	 function mes3($param)
	 {	
	 		$mes='NO';
		    switch ($this->linguagem)
			{
					case $this->pt : $mes = 'Não foi possível conectar e selecionar o banco '.$param.' para executar transações!';
					break;
					case $this->ing : $mes = 'Unable to connect and select the bank '.$param.' to perform transactions!';
					break;
					case $this->esp : $mes = 'No se puede conectar y seleccionar el banco '.$param.' para realizar transacciones!';
					break;
			}
			return $mes;
	
	 }
	
	 function mes4($param)
	 {	
	 		$mes='NO';
		    switch ($this->linguagem)
			{
					case $this->pt : $mes = 'Erro ao abrir transação  ' . $param;
					break;
					case $this->ing : $mes = 'Erro ao abrir transação ' . $param;
					break;
					case $this->esp : $mes = 'Erro ao abrir transação ' . $param;
					break;
			}
			return $mes;
	
	 }
	 function mes5($param)
	 {	
	 		$mes='NO';
		    switch ($this->linguagem)
			{
					case $this->pt  : $mes  = 'Erro ao desfazer transação ' . $param;
					break;
					case $this->ing : $mes  = 'Erro ao desfazer transação ' . $param;
					break;
					case $this->esp : $mes  = 'Erro ao desfazer transação ' . $param;
					break;
			}
			return $mes;
	
	 }
	 
	 function mes6($param)
	 {	
	 		$mes='NO';
		    switch ($this->linguagem)
			{
					case $this->pt  : $mes  = 'Erro ao efetivar transação ' . $param;
					break;
					case $this->ing : $mes  = 'Erro ao efetivar transação ' . $param;
					break;
					case $this->esp : $mes  = 'Erro ao efetivar transação ' . $param;
					break;
			}
			return $mes;
	
	 }
	 
	 function mes7($param)
	 {	
	 		$mes='NO';
		    switch ($this->linguagem)
			{
					case $this->pt  : $mes  = 'Falha ao executar comando sql ' . $param;
					break;
					case $this->ing : $mes  = 'Falha ao executar comando sql ' . $param;
					break;
					case $this->esp : $mes  = 'Falha ao executar comando sql ' . $param;
					break;
			}
			return $mes;
	
	 }
	
	 function mes8($param)
	 {	
	 		$mes='NO';
		    switch ($this->linguagem)
			{
					case $this->pt  : $mes  = 'Registro não encotrado ' . $param;
					break;
					case $this->ing : $mes  = 'Registro não encotrado ' . $param;
					break;
					case $this->esp : $mes  = 'Registro não encotrado ' . $param;
					break;
			}
			return $mes;
	
	 }
	
	 function mes9($param)
	 {	
	 		$mes='NO';
		    switch ($this->linguagem)
			{
					case $this->pt  : $mes  = 'Recurso não encotrado ' . $param;
					break;
					case $this->ing : $mes  = 'Recurso não encotrado ' . $param;
					break;
					case $this->esp : $mes  = 'Recurso não encotrado ' . $param;
					break;
			}
			return $mes;
	
	 }
	
	
	 function traduz($id,$param)
     {
			$mensagem='NO';
			$par='';
			if(isset($_SESSION['class_debug_libs']))
			{
				if($_SESSION['class_debug_libs']=='sim')
				{
					$par= '('.$param.')';
				}
			}
			$param = $par;
			$this->linguagem = $_SESSION['class_linguagem_libs'];
			$this->pt  = 'pt';
			$this->ing = 'ing';
			$this->esp = 'esp';
			
			
			$chama = '$mensagem = $this->mes'.$id.'($param);';
			eval($chama);


		return $mensagem;
	}

}
?>