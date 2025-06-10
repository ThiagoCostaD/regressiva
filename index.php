<?php
	//Inicia Sessão
	session_start();
	
	if(isset($_GET['pg']))
	{
		$pagina = $_GET['pg'];
	}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 	"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta name="keywords" content="" />
		<meta name="Interato" content="Regressiva Jornalismo" />
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Regressiva Jornalismo</title>
		<link href="css/csspadrao.css" rel="stylesheet" type="text/css" />	
		<link href="css/jquery.ipaddress.css" type="text/css" rel="stylesheet" />
		<script language="javascript" type="text/javascript" src="js/jquery-1.6.2.min.js"></script>
		<script language="javascript" type="text/javascript" src="js/jsMascaras.js"></script>
		<script src="js/caret.js" type="text/javascript"></script>
		<script src="js/jquery.ipaddress.js" type="text/javascript"></script>
		<script language="javascript" type="text/javascript" src="js/jsfuncoes.js"></script>
	</head>
	<body>
		<div id="cab">
			<img alt="Logo" class="logo" src="imgs/cab-logo.png" style="width: 100px; height: auto;"/>
			<img alt="Regressiva Jornalismo" class="reg" src="imgs/cab-regressiva.jpg" style="width: 280px; height: auto;"/>
			<?php 
				
				if(isset($_SESSION['usuario']) && ($_SESSION['usuario']=='manutencao.sm' || $_SESSION['usuario']=='coordenacao.sm'))
				{ 
					echo'<div class="btn sair"></div>';
					
					if($_SESSION['usuario']=='manutencao.sm')
					{
						echo'<span class="separador">|</span>
						<a href="?pg=configuracao">Configuração</a>
						<span class="separador">|</span>
						<a href="?pg=evento">Evento</a>';
					}
				} 
			?>
		</div>
		<div id="crp">
			<?php
				if(isset($_SESSION['usuario']) && ($_SESSION['usuario']=='manutencao.sm' || $_SESSION['usuario']=='coordenacao.sm'))
				{
					if($_SESSION['usuario']=='manutencao.sm')
					{
						if($pagina == 'configuracao')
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
							
							//Instâncias classes
							$objConfiguracao = new Configuracao();
							
							if(!$objConfiguracao->exibir($campos))
							{
								$campos["servidor_ip"]="127.0.0.1";
								$campos["porta"]="2001";
							}
																
							echo' <div class="cnt-login">
								<div class="config">
									<div class="cab"></div>
									<div class="crp">
										<span class="lbl">Ip do Servidor</span>
										<div class="textbox tx2">';
											echo'<input class="txtIp" type="text" name="txtIp" value="' . $campos["servidor_ip"] . '" />
										</div>
										<span class="lbl porta">Porta</span>
										<div class="textbox Porta">';
											echo '<input alt="Numero" class="txtPorta" type="text" name="txtPorta" value="' . $campos["porta"] . '" />
										</div>
									</div>
									<div class="rod">
										<div class="btn salvar"></div>
									</div>
								</div>
							</div>';
						}
						else
						{
							echo' <div class="cnt-evento">
								<div class="evento">
									<div class="cab"></div>
									<div class="crp">
										<div class="img">
											<img src="imgs/eptv.png"/>
										</div>
										<div class="frm">
											<span>Evento</span>
											<div class="textbox cmbEvento">
												<select class="ddlEvento" name="ddlEvento">
													<option value="EPTV">EPTV</option>
													<option value="Bom Dia Cidade">Bom Dia Cidade</option>
													<option value="Jornal da EPTV 1">Jornal da EPTV 1</option>
													<option value="Jornal da EPTV 2">Jornal da EPTV 2</option>
													<option value="Resumo do Dia">Resumo do Dia</option>
												</select>
											</div>
											<span>Horário</span>
											<div class="textbox Horario">
												<input alt="Horario" class="txtHorario" type="text" name="txtSenha" value="" />
											</div>
										</div>
									</div>
									<div class="rod">
										<div class="btn salvar"></div>
										<span class="alt">Enviando informações...</span>
									</div>
								</div>
							</div>';
						}
					}
					else
					{
						echo' <div class="cnt-evento">
								<div class="evento">
									<div class="cab"></div>
									<div class="crp">
										<div class="img">
											<img src="imgs/eptv.png" style="width: 120px; height: auto;" />
										</div>
										<div class="frm">
											<span>Evento</span>
											<div class="textbox cmbEvento">
												<select class="ddlEvento" name="ddlEvento">
													<option value="EPTV">EPTV</option>
													<option value="Bom Dia Cidade">Bom Dia Cidade</option>
													<option value="Jornal da EPTV 1">Jornal da EPTV 1</option>
													<option value="Jornal da EPTV 2">Jornal da EPTV 2</option>
													<option value="Resumo do Dia">Resumo do Dia</option>
												</select>
											</div>
											<span>Horário</span>
											<div class="textbox Horario">
												<input alt="Horario" class="txtHorario" type="text" name="txtSenha" value="" />
											</div>
										</div>
									</div>
									<div class="rod">
										<div class="btn salvar"></div>
										<span class="alt">Enviando informações...</span>
									</div>
								</div>
							</div>';
					}
				}
				else
				{
					echo' <div class="cnt-login">
							<div class="login">
								<div class="cab"></div>
								<div class="crp">
									<span class="lbl">Usuário</span>
									<div class="textbox">
										<input class="txtUsuario" type="text" name="txtUsuario" value="coordenacao.sm" />
									</div>
									<span class="lbl">Senha</span>
									<div class="textbox tx1">
										<input class="txtSenha" type="password" name="txtSenha" value="" />
									</div>
								</div>
								<div class="rod">
									<div class="btn entrar"></div>
								</div>
							</div>
						</div>';
				}
				
			?>
		</div>
	</body>
</html>
