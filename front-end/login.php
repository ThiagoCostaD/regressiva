<?php
	class Login{
		/* Atributos */
		protected $id;
		protected $usuario;
		protected $senha;
		
		/* Métodos Set */ 
		function setId($id){ 
			$this->id = $id; 
		} 
	
		function setUsuario($usuario){ 
			$this->usuario = $usuario; 
		} 
		
		function setSenha($senha){ 
			$this->senha = $senha; 
		} 
	
		/* Método que checa o usuário e senha no login */
		function logar(&$campos, &$numero)
		{
			$objBanco1 = new Banco('1',$status);  		// conecta com o banco 1 especificado no config 
			$objConverterTipos = new ConverterTipos();	// classe que faz as converções
			
			if($status)
			{	
				try{				
					$numero = 0;
				
					$sql = "SELECT id, usuario ";
					$sql .= "FROM login ";
					$sql .= "WHERE usuario = '" . $this->usuario . "' ";
					$sql .= "AND senha = md5('" . $this->senha . "')";
					
					if($objBanco1->consultar($sql,$numero,$objConsulta))
					{ 
						if($numero>0)
						{
							$campos["id"] = "";
							$campos["usuario"] = "";							
							if ($objBanco1->consulta1Reg($objConsulta,$campos))
							{	
								
							}
							else
							{
								throw new Exception(); // gera uma excessão
							}
						}
					}
										
					return true;
				}
				catch(Exception $e ){
					return false;
				}
			}
		}
	}
?>