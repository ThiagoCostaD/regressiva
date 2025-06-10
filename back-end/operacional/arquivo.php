<?php
class Arquivo{
	
 	function upload($nomeFile,$tipo,$diretorio,$extensao,$campoFile)
	/*
		$nomeFile-> nome que o arquivo tera apos o upload
		$tipo ->   'image/pjpeg' ou 'image/jpeg' ou 'application/pdf'
		$diretorio-> diretorio para o qual moverá o arquivo
		$extensao->  'jpg'  ou 'pdf'
		$campoFile-> campo do formulario que será postado
		
	*/
		//$stat = stat ( $diretorio ); 
	//	print_r ( posix_getpwuid ( $stat [ 'uid' ])); 

	{
		if(!(isset($_FILES[''.$campoFile.''])))
		{
			return false;  // variavel não carregada
		}
		
		if($_FILES[''.$campoFile.'']['name']=='')
		{
			return false; // não ha arquivo para carregamento
		}	
		
		
		
		$arqName = $_FILES[''.$campoFile.'']['name']; 
		$arqTemp = $_FILES[''.$campoFile.'']['tmp_name'];
		$size=$_FILES[''.$campoFile.'']['size'];
		$tipoA=$_FILES[$campoFile]['type'];
		
		if($size>=2000000)
		{
			return false; // arquivo grande
		}
	
		if(!(($tipoA==$tipo) or  (($tipo=='image/jpeg') and ($tipoA=='image/pjpeg'))))
		{
			return false; // tipo inválido
		}
		
		
		// estabelece  autenticacao com o servidor caso o $this->coneFtp[1]=1; seja '1'  para diretorios sem permissao
		$ftp=0;
		$objConexaoFTP= new ConexaoFTP(1,$status);
		if($status)
		{
			$cone= @$objConexaoFTP->retornoCone(1);
			$coneDir=$objConexaoFTP->retornoDir(1);
			$coneFtp=$objConexaoFTP->retornoConeFtp(1);
			if($cone==0)
			{
							
			}else
			{
				$ftp=1;
			}
		}else
		{
			$ftp=0;
		}
		
		
		// tratativa para caso use autenticacao ou não
		//----------------------
		if(($ftp==1)or($coneFtp==0))
		{
			// exclui o arquivo caso ele já exista
			if(file_exists($diretorio."/".$arqName))  
			{
				if($coneFtp==1)
				{
					@ftp_delete($cone,$coneDir."$diretorio/".$arqName);
				}else
				{
					@unlink("$diretorio/".$arqName);
				}	
			}
			
			// faz o carregamento para o diretorio
			$status =move_uploaded_file($arqTemp,"$diretorio/$arqName");
			
			// prepara o novo nome para o arquivo
			$novo=$nomeFile.".".$extensao;
			
			// exclui o arquivo com o novo nome caso ele já exista
			if(file_exists($diretorio."/".$novo))  
			{
				if($coneFtp==1)
				{
					@ftp_delete($cone,$coneDir."$diretorio/".$novo);
				}else
				{
					@unlink("$diretorio/".$novo);
				}	
			}	
			
			// renomeia o arquivo
			if($coneFtp==1)
			{
				@ftp_rename($cone,$coneDir."$diretorio/".$arqName,$coneDir."$diretorio/".$novo);
			}else
			{
				rename("$diretorio/".$arqName,"$diretorio/".$novo);
			}
			
						
			return true;
						
		
		
		}
		//---------------
		// fim ---tratativa para caso use autenticacao ou não
		
		
		return false;
		
		
	}// fim upload
	
	function copiarJPG($diretorioOriginal,$diretorioFinal,$img,$largura,$altura)
	{
	
		$imagem = $diretorioOriginal."/$img";
		$imagem_T_Orig = ImageCreateFromJPEG($imagem);
		$largura_img_orig=ImagesX($imagem_T_Orig);
		$altura_img_orig=ImagesY($imagem_T_Orig);
		if(($largura_img_orig==$largura)and($altura_img_orig==$altura)){
			ImageDestroy($imagem_T_Orig);
			return true;				
		}
		
		$imgOrig =$diretorioOriginal."/$img";
		$imgNova =$diretorioFinal."/$img";
		
		//NOME DO ARQUIVO DA MINIATURA
		$imagem_gerada = $imgNova; 
		//CRIA UMA NOVA IMAGEM
	    $imagem_orig = ImageCreateFromJPEG($imgOrig);
		//LARGURA
		$pontoX = ImagesX($imagem_orig);
		//ALTURA
		$pontoY = ImagesY($imagem_orig); 
		//CRIA O THUMBNAIL
		$imagem_fin = ImageCreateTrueColor($largura, $altura); 
		//COPIA A IMAGEM ORIGINAL PARA DENTRO
		ImageCopyResampled($imagem_fin, $imagem_orig, 0, 0, 0, 0, $largura+1, $altura+1, $pontoX, $pontoY); 
		
		//deleta se existir
		if(file_exists($imgNova)){
			@unlink($imgNova);
		}
		
		//SALVA A IMAGE com qualidade 100%	
		@ImageJPEG($imagem_fin,$imagem_gerada,100); 
		
		//LIBERA A MEMÓRIA
									
		ImageDestroy($imagem_orig);
		ImageDestroy($imagem_fin);
		
		return true;
	
	}
 
 
    function copiarArquivo($diretorioOriginal,$diretorioFinal,$nomeExt)
    {
      return @ copy("$diretorioOriginal/".$nomeExt,"$diretorioFinal/".$nomeExt);
    }	

	function moverArquivo($diretorioOriginal,$diretorioFinal,$nomeExt)
	{
		return @ rename("$diretorioOriginal/".$nomeExt,"$diretorioFinal/".$nomeExt);
	}
	
	function excluirArquivo($diretorio,$nomeExt)
	{
		 return  @ unlink("$diretorio/".$nomeExt);
	}
	
	function renomearArquivo($diretorio,$nomeExt,$nomeNovoExt)
	{
		return @ rename("$diretorio/".$nomeExt,"$diretorio/".$nomeNovoExt);
	
	}

	function lerArquivo($diretorio,$nomeNovoExt)
	{
	    if(!(file_exists($diretorio.'/'.$nomeNovoExt)))
		{
			return false;
		}
		
		$arq = fopen($diretorio.'/'.$nomeNovoExt,"r");
	    while (!feof($arq))
		{
			$texto[]=fgets($arq);
		}
		fclose($arq);
		
		if(!(isset($texto)))
		{
			$texto[0]='';
		}
		
		return $texto;
	}
	
	function escreverArquivo($diretorio,$nomeNovoExt,$texto)
	{
	
        if(!(is_array($texto)))
		{
			return false;
		}
		
		
		$arq = fopen($diretorio.'/'.$nomeNovoExt,"w");
		foreach($texto as $key => $value)
		{
			fwrite($arq,$value);
		}	
		fclose($arq);
	
		return true;
	}
}	



?>