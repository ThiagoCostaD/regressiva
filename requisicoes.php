<?php
	require_once("back-end/config/logger.php");
	$log = new Logger("acessos");
	$usuarioLogado = isset($campos['usuario']) ? $campos['usuario'] : 'desconhecido';
	$ipOrigem = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'CLI';
	$log->registrar("🔐 Login bem-sucedido: {$usuarioLogado} via IP {$ipOrigem}");


	//Inicia Sess�o
	session_start();
			
	if(isset($_POST['cond']))
	{
		$cond = $_POST['cond'];
		if($cond == 1)
		{
			unset($_SESSION['usuario']);
			echo 1;
		}
		else if($cond == 2)
		{
			/* Includes classes back-end */
			require_once("back-end/operacional/traduzmensagem.php");
			require_once("back-end/operacional/convertertipos.php");
			require_once("back-end/config/config.php");
			require_once("back-end/dataacesso/conexao.php");
			require_once("back-end/dataacesso/banco.php");
			require_once("back-end/config/configftp.php");
			
			/* Includes classes front-end */
			require_once("front-end/login.php");	
			
			if(isset($_POST['usuario']) && isset($_POST['senha']))
			{
				$usuario = $_POST['usuario'];
				$senha = $_POST['senha'];
				
				//Inst�ncias classes
				$objLogin = new Login();
				
				$objLogin->setUsuario($usuario);
				$objLogin->setSenha($senha);
					
				if($objLogin->logar($campos, $numero))
				{
					if($numero > 0)
					{
						$_SESSION['usuario'] = $campos['usuario'];	
						echo 1;
					}
					else
					{
						$_SESSION['usuario'] = "";
						echo -3;
					}							
				}
				else
					echo -1;
			}
			else
				echo -2;
		}
		else if($cond == 3)
		{
			if(isset($_POST['id']))
			{
				$id = $_POST['id'];
				if($id == 1)
					echo 'imgs/eptv.png';
				else if($id == 2)
					echo 'imgs/bomdiacidade.png';
				else if($id == 3)
					echo 'imgs/jornaleptv1.png';
				else if($id == 4)
					echo 'imgs/jornaleptv2.png';
				else if($id == 5)
					echo 'imgs/resumododia.png';
			}
			else
				echo -2;
		}
		else if($cond == 4)
		{
			if(isset($_POST['horario']) && isset($_POST['evento']))
			{
				/* Includes classes back-end */
				require_once("back-end/operacional/traduzmensagem.php");
				require_once("back-end/operacional/convertertipos.php");
				require_once("back-end/config/config.php");
				require_once("back-end/dataacesso/conexao.php");
				require_once("back-end/dataacesso/banco.php");
				require_once("back-end/config/configftp.php");
			
				/* Includes classes front-end */
				require_once("front-end/configuracao.php");	
				require_once("front-end/socket.php");
							
				$horario = $_POST['horario'];
				$evento = $_POST['evento'];

				//Inst�ncias classes
				$objConfiguracao = new Configuracao();
				$objSocket = new Socket();
				
				if(!$objConfiguracao->exibir($campos))
				{
					$campos["servidor_ip"]="127.0.0.1";
					$campos["porta"]="2001";
				}
				
				$objSocket->setIp($campos["servidor_ip"]);
				$objSocket->setPorta($campos["porta"]);
				$objSocket->setHorario($horario);
				$objSocket->setEvento($evento);
				
				if($objSocket->enviar())
				{
					echo 1;
				}
				else
					echo -1;
			}
			else
				echo -2;
		}
		else if($cond == 5)
		{
			if(isset($_POST['ip']) && isset($_POST['porta']))
			{
				/* Includes classes back-end */
				require_once("back-end/operacional/traduzmensagem.php");
				require_once("back-end/operacional/convertertipos.php");
				require_once("back-end/config/config.php");
				require_once("back-end/dataacesso/conexao.php");
				require_once("back-end/dataacesso/banco.php");
				require_once("back-end/config/configftp.php");
				
				/* Includes classes front-end */
				require_once("front-end/configuracao.php");			
			
				$ip = $_POST['ip'];
				$porta = $_POST['porta'];
							
				//Inst�ncias classes
				$objConfiguracao = new Configuracao();
				
				$objConfiguracao->setIp($ip);
				$objConfiguracao->setPorta($porta);
				
				if($objConfiguracao->alterar($campos))
				{
					echo 1;
				}
				else
					echo -1;
					
			}
			else
				echo -2;
		}
		else
		{
			echo -1;
		}
	}
	else
	{
		echo -2;
	}
?>