<?php
class ConverterTipos
{
	function getData(){
		$retorno='';
		$retorno= @ date("d/m/Y");
		return $retorno;
	}
	function getDataHora(){
		$retorno='';
		$retorno= @ date("d/m/Y H:i:s");
		return $retorno;
	}
	function getHora(){
		$retorno='';
		$retorno= @ date("H:i:00");
		return $retorno;
	}
	function getDiaSemanaExt(){
		$retorno='';
		$sem = date("l");
		switch($sem){
			case "Sunday" : $sem = "Domingo"; 
			break;
			case "Monday" : $sem = "Segunda-Feira"; 
			break;
			case "Tuesday" : $sem = "Terça-Feira"; 
			break;
			case "Wednesday" : $sem = "Quarta-Feira"; 
			break;
			case "Thursday" : $sem = "Quinta-Feira"; 
			break;
			case "Friday" : $sem = "Sexta-Feira"; 
			break;
			case "Saturday" : $sem = "Sábado"; 
			break;
		}
		$retorno=$sem;
		return $retorno;
	}
	
	function getMesExt(){
		$retorno='';
		$mes = date("F");
		switch($mes){
			case "January" : $mes = "Janeiro"; 
			break;
			case "February" : $mes = "Fevereiro"; 
			break;
			case "March" : $mes = "Março"; 
			break;
			case "April" : $mes = "Abril"; 
			break;
			case "May" : $mes = "Maio"; 
			break;
			case "June" : $mes = "Junho"; 
			break;
			case "July" : $mes = "Julho"; 
			break;
			case "August" : $mes = "Agosto"; 
			break;
			case "September" : $mes = "Setembro"; 
			break;
			case "October" : $mes = "Outubro"; 
			break;
			case "November" : $mes = "Novembro"; 
			break;
			case "December" : $mes = "Dezembro"; 
			break;
		}
		$retorno=$mes;
		return $retorno;
	}
	function getDataStr($date){
		$dia=substr($date,8,2);
		$mes=substr($date,5,2);
		$ano=substr($date,0,4);
		$retorno=$dia.'/'.$mes.'/'.$ano;
		return $retorno;	
	}
	function getDataHoraStr($date){
		$dia=substr($date,8,2);
		$mes=substr($date,5,2);
		$ano=substr($date,0,4);
		$hora=substr($date,11,8);
		$retorno=$dia.'/'.$mes.'/'.$ano.' '.$hora;
		return $retorno;	
	}
	function getStrData($date){
		$dia=substr($date,0,2);
		$mes=substr($date,3,2);
		$ano=substr($date,6,4);
		$retorno=$ano.'-'.$mes.'-'.$dia;
		return $retorno;	
	}
	
	function getStrDataHora($date){
		$dia=substr($date,0,2);
		$mes=substr($date,3,2);
		$ano=substr($date,6,4);
		$hora=substr($date,11,8);
		
		$retorno=$ano.'-'.$mes.'-'.$dia.' '.$hora;
		return $retorno;	
	}
	function convertHoraSegundo($tempo){	/* Função converte horário em segundos */
		$array_horario = explode(":",$tempo);
		$minuto = (int)($array_horario[0] * 60);
		$minuto = $minuto + (int)($array_horario[1]);
		$segundo = ($minuto * 60) + (int)($array_horario[2]);
		
		return $segundo;
	}
	function convertSegundoHora($valor){	/* Função converte horário em segundos */
		$tempo = (float)($valor);
		$min = $tempo / 60;
		$segundo = (int)($tempo % 60); 	//segundo
		$hora = (int)($min / 60);		//hora
		$minuto = (int)($min % 60);		//minuto
		
		//Converte de int para string e checa e o número possui apena um digito, caso possua apenas um digito acrescenta o 0 na frente do número
		if($hora < 10){$horas = "0" . (string)$hora;}else{$horas = (string)$hora;}
		if($minuto < 10){$minutos = "0" . (string)$minuto;}else{$minutos = (string)$minuto;}
		if($segundo < 10){$segundos = "0" . (string)$segundo;}else{$segundos = (string)$segundo;}

		return ($horas . ':' . $minutos . ':' . $segundos);
	}
	function somaHora($inicio, $tempo1, $tempo2, $tempo3){	/* Função que soma os horários */
		$inicio_s = $this->convertHoraSegundo($inicio);
		$tempo1_s = $this->convertHoraSegundo($tempo1);
		$tempo2_s = $this->convertHoraSegundo($tempo2);
		$tempo3_s = $this->convertHoraSegundo($tempo3);
		
		$soma = $inicio_s + $tempo1_s + $tempo2_s + $tempo3_s;
		
		return $this->convertSegundoHora($soma);
	}
	function subtraiHora($tempo2, $tempo1){	/* Função que subtrai dois horários */
		$tempo2_s = $this->convertHoraSegundo($tempo2);
		$tempo1_s = $this->convertHoraSegundo($tempo1);
		
		$resultado = $tempo2_s - $tempo1_s;
		
		return $this->convertSegundoHora($resultado);
	}
	function getStrToDouble($str)
	{
		if($str=='')
		{
			$str='0';
		}
		$retorno=str_replace(".","",$str);
		$retorno=str_replace(",",".",$retorno);
		$retorno = (float) $retorno;
		$retorno =''.$retorno;
		
		return $retorno;
	}
	function getDoubleToStr($Doub,$casas)
	{
		$casas=(int)$casas;
		$retorno=number_format($Doub,$casas, ',', '.');
		$retorno = ''.$retorno;
		return $retorno;
	}
	function getStrToMonetario($str)
	{
		$retorno=str_replace(".","",$str);	
		$retorno=str_replace(",",".",$retorno);
		return $retorno;
	}
	function getMonetarioToStr($valor)
	{
		$valor = number_format($valor, 2, ',', '.');
		$valor = ''.$valor;
		return $valor;
	}
	function getFormatNome($nome)
	{
		$nome = trim($nome);	
	 	$array_n = explode(" ",$nome);
		if(count($array_n)>1)
		{
			return $array_n[0].' '.$array_n[count($array_n)-1];
		}
		else
		{
			return $array_n[0];
		}
	}
	
	function getDataDMA(&$dia,&$mes,&$ano)
	{
		$date = @ date("d/m/Y");
		$dia=substr($date,0,2);
		$mes=substr($date,3,2);
		$ano=substr($date,6,4);
		
		$retorno=$dia.'/'.$mes.'/'.$ano;
		return $retorno;	
		
	}
	
	function getDataDMADT($date,&$dia,&$mes,&$ano)
	{
		
		$dia=substr($date,0,2);
		$mes=substr($date,3,2);
		$ano=substr($date,6,4);
		
		$retorno=$dia.'/'.$mes.'/'.$ano;
		return $retorno;	
		
	}
	
}
?>