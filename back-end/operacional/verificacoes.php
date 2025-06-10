<?php 

class Verificacoes 
{
	
	function validarCpf($cpf) // pode ser formatado ou não
	{
 		 $cpf = str_replace(".","",$cpf);
		 $cpf = str_replace("-","",$cpf);
		 //VERIFICA SE O QUE FOI INFORMADO É NÚMERO
 		 if(!is_numeric($cpf))
		 {
  			return false;
 		 } 
		
		
		 // Verifiva se o número digitado contém todos os digitos
    	 $cpf = str_pad(preg_replace('[^0-9]', '', $cpf), 11, '0', STR_PAD_LEFT);
	
		// Verifica se nenhuma das sequências abaixo foi digitada, caso seja, retorna falso
    	if (strlen($cpf) != 11 || $cpf == '00000000000' || $cpf == '11111111111' || $cpf == '22222222222' || $cpf == '33333333333' || $cpf == '44444444444' || $cpf == '55555555555' || $cpf == '66666666666' || $cpf == '77777777777' || $cpf == '88888888888' || $cpf == '99999999999')
		{
			return false;
    	}	
		else
		{   // Calcula os números para verificar se o CPF é verdadeiro
        		for ($t = 9; $t < 11; $t++) 
			    {
            			for ($d = 0, $c = 0; $c < $t; $c++) 
						{
                			$d += $cpf{$c} * (($t + 1) - $c);
            			}

            			$d = ((10 * $d) % 11) % 10;

           		 	if ($cpf{$c} != $d) 
					{
                			return false;
            		}
        		}

        		return true;
    	}
	}


	function validarCnpj($cnpj)// pode ser formatado ou não
	{
		
		 $cnpj = str_replace(".","",$cnpj);
		 $cnpj = str_replace("-","",$cnpj);
		 $cnpj = str_replace("/","",$cnpj);
		 
		 //VERIFICA SE O QUE FOI INFORMADO É NÚMERO
 		 if(!is_numeric($cnpj))
		 {
  			return false;
 		 }
		 
		 $objDiversas = new Diversas;
		 
		 $cnpj =  $objDiversas->mask($cnpj,'##.###.###/####-##'); 
		
		if (strlen($cnpj) <> 18) return false; 
    		
		$soma1 =($cnpj[0] * 5) + 
			($cnpj[1] * 4) + 
    			($cnpj[3] * 3) + 
    			($cnpj[4] * 2) + 
    			($cnpj[5] * 9) + 
    			($cnpj[7] * 8) + 
    			($cnpj[8] * 7) + 
    			($cnpj[9] * 6) + 
    			($cnpj[11] * 5) + 
    			($cnpj[12] * 4) + 
    			($cnpj[13] * 3) + 
    			($cnpj[14] * 2); 
    		
		$resto = $soma1 % 11; 
		$digito1 = $resto < 2 ? 0 : 11 - $resto; 
    		
		$soma2 =($cnpj[0] * 6) + 
			($cnpj[1] * 5) + 
    			($cnpj[3] * 4) + 
    			($cnpj[4] * 3) + 
    			($cnpj[5] * 2) + 
    			($cnpj[7] * 9) + 
    			($cnpj[8] * 8) + 
    			($cnpj[9] * 7) + 
    			($cnpj[11] * 6) + 
    			($cnpj[12] * 5) + 
    			($cnpj[13] * 4) + 
    			($cnpj[14] * 3) + 
    			($cnpj[16] * 2); 
    			
			$resto = $soma2 % 11; 
    			$digito2 = $resto < 2 ? 0 : 11 - $resto; 
    		
		return (($cnpj[16] == $digito1) && ($cnpj[17] == $digito2)); 

	}

	function validarEmail($mail)
	{
		if(preg_match("/^([[:alnum:]_.-]){3,}@([[:lower:][:digit:]_.-]{3,})(\.[[:lower:]]{2,3})(\.[[:lower:]]{2})?$/", $mail)) 
		{
			return true;
		}else
		{
			return false;
		}
	}

	function validarIE($ie,$uf)
	{
		 if(strtoupper($uf)!='MG')
		 {
		 	return true;
		 }

	     // funcão para MG
		 if(strtoupper($uf)=='MG')
		 {
			 $ie = str_replace(".","",$ie);
			 $ie = str_replace("-","",$ie);
			 $ie = str_replace("/","",$ie);
			 
			 //VERIFICA SE O QUE FOI INFORMADO É NÚMERO
			 if(!is_numeric($ie))
			 {
				return false;
			 }
		     
			 // verifica tamanho a quantidade de caracteres
			 if(strlen($ie)!=13)
			 {
				return false;
			 }
			 
		     // DIG 1
		     $num[1]=substr($ie,0,1);
			 $num[2]=substr($ie,1,1);
			 $num[3]=substr($ie,2,1);
			 $num[4]=0;
			 $num[5]=substr($ie,3,1);
			 $num[6]=substr($ie,4,1);
			 $num[7]=substr($ie,5,1);
			 $num[8]=substr($ie,6,1);
			 $num[9]=substr($ie,7,1);
			 $num[10]=substr($ie,8,1);
			 $num[11]=substr($ie,9,1);
			 $num[12]=substr($ie,10,1);
		
			 $peso[1]=1;
			 $peso[2]=2;
			 $peso[3]=1;
			 $peso[4]=2;
			 $peso[5]=1;
			 $peso[6]=2;
			 $peso[7]=1;
			 $peso[8]=2;
			 $peso[9]=1;
			 $peso[10]=2;
			 $peso[11]=1;
			 $peso[12]=2;
			 
			 
			 for($a=1;$a<=12;$a++)
			 {
			 	$som[$a]=$num[$a] * $peso[$a];
			 }
			 
			 $stringUneSoma = '';
			 for($a=1;$a<=12;$a++)
			 {
			 	$stringUneSoma.= $som[$a];
			 }
			 
			 $arrayCaracteres= str_split($stringUneSoma);
			 $somaAlg=0;
			 for($a=0;$a<=sizeof($arrayCaracteres)-1;$a++)
			 {
				 $somaAlg += (int) $arrayCaracteres[$a];
			 }
			 
			 $AlgSub = $somaAlg;
			 $AlgSub = $AlgSub  /10 % 10;
			 $AlgSub = $AlgSub.'0';
			 $AlgSub = $AlgSub + 10;

			 $dig1 = $AlgSub - $somaAlg;		
			 // FIM DIG 1
		
			 // Dig2 
			 unset($num);
			 unset($peso);
			 unset($som);
			 
			 $num[1]=substr($ie,0,1);
			 $num[2]=substr($ie,1,1);
			 $num[3]=substr($ie,2,1);
			 $num[4]=substr($ie,3,1);
			 $num[5]=substr($ie,4,1);
			 $num[6]=substr($ie,5,1);
			 $num[7]=substr($ie,6,1);
			 $num[8]=substr($ie,7,1);
			 $num[9]=substr($ie,8,1);
			 $num[10]=substr($ie,9,1);
			 $num[11]=substr($ie,10,1);
			 $num[12]=$dig1;
			 
			 $peso[1]=3;
			 $peso[2]=2;
			 $peso[3]=11;
			 $peso[4]=10;
			 $peso[5]=9;
			 $peso[6]=8;
			 $peso[7]=7;
			 $peso[8]=6;
			 $peso[9]=5;
			 $peso[10]=4;
			 $peso[11]=3;
			 $peso[12]=2;
		
			 $somaProd = 0;
			 for($a=1;$a<=12;$a++)
			 {
			 	$som[$a]=$num[$a] * $peso[$a];
				
				$somaProd+= $som[$a];
			 }
			 
			 $result = $somaProd % 11;
			 
			 if(($result == 1)or($result == 0))
			 {
			 	$dig2 = 0;
			 }
			 else
			 {
			 	$dig2 = 11 - $result;
			 }
			 
			 // Fim DIG2		
		
		
			// comparação final dos digitos
			if(($dig1 == substr($ie,11,1))and ($dig2 == substr($ie,12,1)))
			{	
				return true;
			}
			
			return false;	
		
		
		
		}
		// fim função para MG
	
	
	
	}
	
	function validarRG($rg,$uf)
	{
	
		return true;
	}
	
	function getCEP($cep,&$dados)
	{
		$dados['TipoLogradouro'] = '';
		$dados['NomeLogradouro'] = '';
		$dados['Bairro'] = '';
		$dados['Localidade'] = '';
		$dados['UF'] = '';
		$dados['CEP'] = '';
		
		$action="http://www.buscacep.correios.com.br/servicos/dnec/consultaLogradouroAction.do" ;	
		$ch = curl_init($action);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true );
		
		curl_setopt($ch, CURLOPT_POST, true );
		curl_setopt($ch, CURLOPT_POSTFIELDS, "CEP=".$cep."&Metodo=listaLogradouro&TipoConsulta=cep&StartRow=1&EndRow=10");
		
		$r=curl_exec($ch);
		curl_close($ch);
			
		
		//EXTRAINDO VALORES
		if($pos   = strpos($r, '<table border="0" cellspacing="1" cellpadding="5" bgcolor="gray">'))
		{
			$table = substr($r,$pos,500);
			
			$vet =explode("    ",trim(strip_tags($table)));
			
			//echo sizeof($vet);
			if(sizeof($vet)==3)
			{
				list($logradouro,$bairro,$localidade,$uf,$cep) = explode("    ",'Rua Indefinida    Bairro    '.trim(strip_tags($table)));
				list($tipoLogr,$nomeLogr) = explode(" ",$logradouro,2);
			}
			else
			{
				list($logradouro,$bairro,$localidade,$uf,$cep) = explode("    ",trim(strip_tags($table)));
				list($tipoLogr,$nomeLogr) = explode(" ",$logradouro,2);
			}
			$dados['TipoLogradouro'] = $tipoLogr;
			$dados['NomeLogradouro'] = $nomeLogr;
			$dados['Bairro'] = $bairro;
			$dados['Localidade'] = $localidade;
			$dados['UF'] = $uf;
			$dados['CEP'] = $cep;
				
			return true;
		
		}else 
		{
			return false;
			//CEP Nao encontrado
		}
	
	
	}
	
	//strip_tags()
	//htmlspecialchars()
}

?>