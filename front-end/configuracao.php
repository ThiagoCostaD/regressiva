<?php
	class Configuracao{
		/* Atributos */
		protected $ip;
		protected $porta;
		
		/* Métodos Set */ 
		function setIp($ip){ 
			$this->ip = $ip; 
		}
		
		function setPorta($porta){ 
			$this->porta = $porta; 
		}

		/* Método que altera o ip do servidor */
		function alterar()
		{	
			$objBanco1 = new Banco('1',$status);  		// conecta com o banco 1 especificado no config 
		
			if($status)
			{	
				try{
					$objBanco1->iniciar();   			// abre uma transação
		
					//update pessoa, fisica, cliente
					$sql = "UPDATE configuracoes ";
					$sql.= "SET servidor_ip='" . $this->ip . "', porta='" . $this->porta . "' ";
					$sql.= "WHERE id = 1";
					
					if(!$objBanco1->executar($sql,$autoIncremento)){
						throw new Exception(); 			// gera uma excessão
					}
									
					$objBanco1->finalizar(); 			// efetiva a transação
					return true;
				}
				catch(Exception $e ){
					$objBanco1->voltar();  				// desfaz a transação
					
					return false;
				}
			}else
			{
				echo $objBanco1->getErro() ;			//gera uma mensagem de erro	
			}
		}		
	
		/* Método que exibe o ip do servidor */
		function exibir(&$campos)
		{
			$objBanco1 = new Banco('1',$status);  		// conecta com o banco 1 especificado no config 
			$objConverterTipos = new ConverterTipos();	// classe que faz as converções
			
			if($status)
			{	
				try{				
					$numero = 0;
				
					$sql = "SELECT servidor_ip, porta ";
					$sql .= "FROM configuracoes ";
					$sql .= "WHERE id = 1";
					
					if($objBanco1->consultar($sql,$numero,$objConsulta))
					{ 
						if($numero>0)
						{
							$campos["servidor_ip"] = "";
							$campos["porta"] = "";							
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