<?php
class Diversas{
	
	function popMensagem($msg){
		echo'<script language="JavaScript" type="text/JavaScript">';
		echo'alert('.'"'.$msg.'"'.');';
		echo'</script>';
	}
	function retornoLink(){
		echo'<script language="JavaScript" type="text/JavaScript">';
		echo'window.history.go(-1)';
		echo'</script>';
	}
	
	function linkando($target,$pagina){
		if($target!=''){
			echo'<script language="JavaScript" type="text/JavaScript">
			parent.'.$target.'.location.href="'.$pagina.'";
			</script>';
		}else{
			echo'<script language="JavaScript" type="text/JavaScript">
			parent.location.href="'.$pagina.'";
			</script>';
		}
	}
	function getEnviarEmail($email_destino,$assunto,$mensagem,$mail_header){
		$retorno=false;
		$headers = "MIME-Version: 1.1\n";
		$headers .= "Content-type: text/plain; charset=utf-8\n";
		$headers .= "From: $mail_header\n"; // remetente
		$headers .= "Return-Path: $mail_header\n"; // return-path
		
		if (@ mail ($email_destino,$assunto,$mensagem,$headers)){
			$retorno=true;
		}else{
			$retorno=false; //falha de envio do email
		}
		return $retorno;
		
	}
	
	function getEnviarEmailExtilo2($email_from,$mensagem,$assunto,$email,$arquivos,$comAnexo,$copia,$copiaOculta,&$resultado)
	{
			if(PHP_OS == "Linux") 
			{
				$quebra_linha = "\n"; //Se for Linux
			}
			else if(PHP_OS == "WINNT") 
			{
				$quebra_linha = "\r\n"; // Se for Windows
			}
			else 
			{
				$resultado="Este script não esta preparado para funcionar com o sistema operacional de seu servidor";
				return false;
			}
			//define os dados do remetente (deve ser um e-mail do seu domínio conforme determina a RFC 822)
			 
			//formato o campo da mensagem
			$mensagem = wordwrap( $mensagem, 50, "<br>", 1);
			 
			//valido os emails
			if (!ereg("^([0-9,a-z,A-Z]+)([.,_]([0-9,a-z,A-Z]+))*[@]([0-9,a-z,A-Z]+)([.,_,-]([0-9,a-z,A-Z]+))*[.]([0-9,a-z,A-Z]){2}([0-9,a-z,A-Z])?$", $email)){
			 
			$resultado = 'E-mail inválido';
			return false;
			
			}
			 
			 
			if( (!empty($arquivos)) and($comAnexo))
			{
				$contador=0;
				foreach($arquivos as $arq)
				{
					if(file_exists($arq))
					{ 
						$contador++;
						$fp = fopen($arq,"rb");
						$anexo_auxiliar = fread($fp,filesize($arq));
						$anexo_auxiliar = base64_encode($anexo_auxiliar);
						
						$anexo_tipo =filetype($arq);
						
						fclose($fp);
						
						$anexo_auxiliar = chunk_split($anexo_auxiliar);
						
						$anexo[$contador] = $anexo_auxiliar;
						
						$tipo[$contador] = $anexo_tipo;
						$name[$contador] = $arq;
					}else
					{
						$resultado = 'Arquivo Não encontrado';
						return false;
					}	
				} 
			 
			
					 
			$boundary = 'XYZ-' . date("dmYis") . '-ZYX';
			$mens = '--' . $boundary . $quebra_linha;
			$mens .= 'Content-Transfer-Encoding: 8bits' . $quebra_linha;
			$mens .= 'Content-Type: text/html; charset="utf-8"' . $quebra_linha . $quebra_linha;
			$mens .= $mensagem . $quebra_linha;
			$mens .= '--' . $boundary . $quebra_linha;
			
			
			for($a=1;$a<=$contador;$a++)
			{
				$mens .= 'Content-Type: ' . $tipo[$a] . $quebra_linha;
				$mens .= 'Content-Disposition: attachment; filename="'.$name[$a] .'"' . $quebra_linha;
				$mens .= 'Content-Transfer-Encoding: base64' . $quebra_linha . $quebra_linha;
				$mens .= $anexo[$a] . $quebra_linha;
				/*if($a==$contador)
				{
                        $mens.= '--'. $boundary.'--';  
                }
				else
				{ */ 
                        $mens.= '--' .$boundary . $quebra_linha; 
				//}		
			}
            
				 
			$headers = 'MIME-Version: 1.1' . $quebra_linha;
			$headers .= 'From: ' . $email_from . $quebra_linha;
			$headers .= 'Return-Path: ' . $email_from . $quebra_linha;
			if($copia!='')
			{
				$headers .= 'Cc: '.$copia.$quebra_linha;  
			}
			if($copiaOculta!='')
			{
				$headers .= 'Bcc: '.$copiaOculta.$quebra_linha;  
			}
			$headers .= 'Content-type: multipart/mixed; boundary="' . $boundary . '"' . $quebra_linha;
			$headers .= $boundary . $quebra_linha;
			 
			//envio o email com o anexo
			 if(@ mail($email,$assunto,$mens,$headers))
			 {
				return true;
			 }else
			 {
			 	$resultado="Falha ao eviar";
			 	return false;
			 }
			}
			 
			//se nao tiver anexo
			else{
			 
			$headers  = 'MIME-Version: 1.1' . $quebra_linha;
			$headers .= 'Content-type: text/html; charset=utf-8' . $quebra_linha;
			$headers .= 'From: ' . $email_from . $quebra_linha;
			$headers .= 'Return-Path: ' . $email_from . $quebra_linha;
			 
			//envia o email sem anexo
			if (@ mail($email,$assunto,$mensagem, $headers))
			{
			 	return true;
			}	
			else
			{
			 	$resultado="Falha ao eviar";
			 	return false;
			}
		}

	
	}

	function mask($val, $mask)  
	{  
		$maskared = '';  
		$k = 0;  
		for($i = 0; $i<=strlen($mask)-1; $i++)  
		{  
			if($mask[$i] == '#')  
			{  
				if(isset($val[$k]))  
					$maskared .= $val[$k++];  
			}  
			else 
			{  
				if(isset($mask[$i]))  
					$maskared .= $mask[$i];  
			}  
		}  
		return $maskared;  
	}
 	
}	
?>