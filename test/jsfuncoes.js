/* 
Versão: 1.1
Data: 29/05/2013
----------------
JS
*/

$(function () {
	/* Máscaras */
    $('input:text').setMask();
	
	/* Função que exibe mensagem de alerta para validação de formulário */
    $.msgLog = function (msg, obj) {
		alert(msg);

		if(obj.hasClass('txtIp'))
		{
			$('#txtIp_octet_1').focus();
			obj.parent().css('background-position', '0 -56px');
		}
		else
			obj.focus();
			
		if(obj.hasClass('txtHorario'))
			obj.parent().css('background-position', '-438px -56px');
		else if(obj.hasClass('txtPorta'))
			obj.parent().css('background-position', '-438px -56px');
		else if(obj.hasClass('txtUsuario'))
			obj.parent().css('background-position', '0 -56px');
		else if(obj.hasClass('txtSenha'))
			obj.parent().css('background-position', '0 -56px');
	}
	
	/* Função de validação de formulário */
	$.validacao = function (form) {
		if (form == 'login')
		{
			if ($('.txtUsuario').val() == '' || $('.txtUsuario').val() == 'Usuário')																																								//campo nome
			{	
				$.msgLog('O campo Usuário é requerido.', $('.txtUsuario'));
				return false;
			}
			else if ($('.txtSenha').val() == '' || $('.txtSenha').val() == 'Senha')																																								//campo nome
			{	
				$.msgLog('O campo Senha é requerido.', $('.txtSenha'));
				return false;
			}
		}
		else if (form == 'evento')
		{
			// Regex validate horário
			var matchhora = new RegExp(/^([0-1][0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]$/gi);
			
			if ($('.txtHorario').val() == '')																																								//campo nome
			{	
				$.msgLog('O campo Horario é requerido.', $('.txtHorario'));
				return false;
			}
			else if (($('.txtHorario').val() != '') && (!$('.txtHorario').val().match(matchhora)))																																								//campo nome
			{	
				$.msgLog('Campo Horario inválido.', $('.txtHorario'));
				return false;
			}
		}
		else if (form == 'config')
		{
			if ($('.txtIp').val() == '')																																								//campo nome
			{	
				$.msgLog('Campo Ip inválido.', $('.txtIp'));
				return false;
			}
			else if ($('.txtPorta').val() == '')																																								//campo nome
			{	
				$.msgLog('O campo porta é requerido.', $('.txtPorta'));
				return false;
			}
		}
		return true;
	}
	
	/* Requisições AJAX - Configurações Gerais */	
	$.ajaxSetup({
		type: "POST",
		url: "requisicoes.php",
		dataType: "html",
		cache: false
	});
	
	/* Plugin máscara ip */
	$('.txtIp').ipaddress();
	
	/* Troca o fundo quando dá o foco no input do login */
    $('input', '.login').focus(function () {
		$(this).parent().css('background-position', '0 -28px');		
	});
	
	/* Troca o fundo quando dá o foco no input do evento */
    $('select', '.evento').focus(function () {
		$(this).parent().css('background-position', '-231px -28px');			
	});
	
	/* Troca o fundo quando dá o foco no input do evento */
    $('input', '.evento').focus(function () {
		$(this).parent().css('background-position', '-438px -28px');			
	});
	
	/* Troca o fundo quando dá o foco no input do config */
    $('input', '.config').focus(function () {
		$(this).parent().css('background-position', '-438px -28px');
		$('.textbox.tx2').css('background-position', '0 0');		
	});
	
	/* Troca o fundo quando o input do formulário perde o foco */
	$('select', '.evento').blur(function () {
		$(this).parent().css('background-position', '-231px 0');
	});
	
	/* Troca o fundo quando o input do formulário perde o foco */
	$('input', '.evento').blur(function () {
		$(this).parent().css('background-position', '-438px 0');
	});
	
	/* Troca o fundo quando o input do formulário perde o foco */
	$('input', '.login').blur(function () {
		$(this).parent().css('background-position', '0 0');
	});
	
	/* Troca o fundo quando o input do formulário perde o foco */
	$('input', '.config').blur(function () {
		$(this).parent().css('background-position', '0 0');
	});
	
	/* Troca o fundo quando o input do formulário perde o foco */
	$('#txtIp_octet_1', '.config').blur(function () {
		$('.textbox.tx2').css('background-position', '0 0');
	});
	
	/* Troca o fundo quando o input do formulário perde o foco */
	$('#txtIp_octet_2', '.config').blur(function () {
		$('.textbox.tx2').css('background-position', '0 0');
	});
	
	/* Troca o fundo quando o input do formulário perde o foco */
	$('#txtIp_octet_3', '.config').blur(function () {
		$('.textbox.tx2').css('background-position', '0 0');
	});
	
	/* Troca o fundo quando o input do formulário perde o foco */
	$('#txtIp_octet_4', '.config').blur(function () {
		$('.textbox.tx2').css('background-position', '0 0');
	});
	
	/* Troca o fundo quando o input do formulário perde o foco */
	$('.txtPorta', '.config').blur(function () {
		$(this).parent().css('background-position', '-438px 0');
	});
	
	/* Validação de formulário login (Quando é digitado a tecla enter no campo input do formulário) */
    $('input:text', '.login').keypress(function (e) {
		$(this).parent().css('background-position', '0 -28px');	
        if (e.keyCode == 13) { $('.btn.entrar').trigger('click'); }
    });
	
	/* Validação de formulário login (Quando é digitado a tecla enter no campo password do formulário) */
    $(':password', '.login').keypress(function (e) {
		$(this).parent().css('background-position', '0 -28px');	
        if (e.keyCode == 13) { $('.btn.entrar').trigger('click'); }
    });
	
	/* Validação de formulário evento (Quando é digitado a tecla enter no campo input do formulário) */
    $('input:text', '.evento').keypress(function (e) {	
		$(this).parent().css('background-position', '-438px -28px');	
        if (e.keyCode == 13) { $('.btn.salvar', '.evento').trigger('click'); }
    });
	
	/* Validação de formulário evento (Quando é digitado a tecla enter no campo select do formulário) */
    $('select', '.evento').keypress(function (e) {
        if (e.keyCode == 13) { $('.btn.salvar', '.evento').trigger('click'); }
    });
	
	/* Validação de formulário de configurações (Quando é digitado a tecla enter no campo input do formulário) */
    $('.txtPorta', '.config').keypress(function (e) {	
        $(this).parent().css('background-position', '-438px -28px');
		if (e.keyCode == 13) { $('.btn.salvar', '.config').trigger('click'); }
    });
	
	/* Validação de formulário de configurações (Quando é digitado a tecla enter no campo input do formulário) */
	$('#txtIp_octet_1', '.config').keypress(function (e) {
		$('.textbox.tx2').css('background-position', '0 -28px');
		if (e.keyCode == 13) { $('.btn.salvar', '.config').trigger('click'); }
	});
	
	/* Validação de formulário de configurações (Quando é digitado a tecla enter no campo input do formulário) */
	$('#txtIp_octet_2', '.config').keypress(function (e) {
		$('.textbox.tx2').css('background-position', '0 -28px');
		if (e.keyCode == 13) { $('.btn.salvar', '.config').trigger('click'); }
	});
	
	/* Validação de formulário de configurações (Quando é digitado a tecla enter no campo input do formulário) */
	$('#txtIp_octet_3', '.config').keypress(function (e) {
		$('.textbox.tx2').css('background-position', '0 -28px');
		if (e.keyCode == 13) { $('.btn.salvar', '.config').trigger('click'); }
	});
	
	/* Validação de formulário de configurações (Quando é digitado a tecla enter no campo input do formulário) */
	$('#txtIp_octet_4', '.config').keypress(function (e) {
		$('.textbox.tx2').css('background-position', '0 -28px');
		if (e.keyCode == 13) { $('.btn.salvar', '.config').trigger('click'); }
	});
	
	/* Dá o focu no input ip ao clicar no textbox */
	$('.textbox.tx2', '.config').click(function () {
		$('#txtIp_octet_1').focus();
		
		$(this).css('background-position', '0 -28px');
		$('.textbox.Porta').css('background-position', '-438px 0');
	});
	
	/* Botão Sair */
	$('.btn.sair').live('click', function () { 
		if(confirm("Deseja realmente sair?"))
		{
			var cond = 1;									//serviço logout do sistema
			
			$.ajax({
				data: {cond:cond},
				success: function (data){
					if(data == 1)
					{
						window.location = "index.php";	
					}
					else if(data == -2)
						alert("Erro ao enviar parâmetros.");
					else
						alert(data);
				},
				error: function(xhr,er){
					return false;
				}
			});
		}
		else 
			return false;
	});
	
	/* Botão Entrar */
	$('.btn.entrar').live('click', function (e) { 
		console.log('Botão entrar clicado');
		
		if (!$.validacao('login')){ 
			console.log('Validação falhou');
			e.preventDefault(); 
		}
		else
		{
			console.log('Validação OK, enviando AJAX');
			var cond = 2;									//serviço login do sistema
			var usuario = $('.txtUsuario').val();
			var senha = $('.txtSenha').val();
			
			console.log('Dados:', {cond: cond, usuario: usuario, senha: senha});
			
			$.ajax({
				data: {cond:cond, usuario:usuario, senha:senha},
				beforeSend: function() {
					console.log('Enviando requisição...');
				},
				success: function (data){
					console.log('Resposta recebida:', data);
					if(data == 1)
						window.location = "index.php";
					if(data == -1)
						alert("Erro ao logar.");
					else if(data == -2)
						alert("Erro ao enviar parâmetros.");
					else if(data == -3)
						alert("Usuário ou Senha inválido.");
				},
				error: function(xhr,er){
					console.log('Erro AJAX:', xhr, er);
					alert("Erro na comunicação com o servidor.");
					return false;
				}
			});
		}
	});
	
	/* Ao selecionar um estado no ddlEstado do formuláriio */	
    $('.ddlEvento', '.frm').live('change', function () { 	
		var cond = 3;										//serviço preencher ddlCidade ao selecionar um estado no ddlEstado 
		var id = $(this).val();
		
		$.ajax({
			data: {cond:cond, id:id},
			success: function (data){
				if(data != -1)
				{
					$("img", ".evento").attr("src", data);
				}
				else
					alert("erro");
			},
			error: function(xhr,er){
				
			}
		});		
	});
	
	//Botão Salvar formulário Evento
    $('.btn.salvar', '.evento').live('click', function (e) { 
		var cond = 4;										 
		var horario = $('.txtHorario').val();
		var evento =  $('.ddlEvento').val();
		
		if (!$.validacao('evento')){ 
			e.preventDefault(); 
		}
		else
		{
			$.ajax({
				data: {cond:cond, horario:horario, evento:evento},
				beforeSend:function(){
					$('.alt', '.evento').fadeIn();
				},
				success: function (data){
					$('.alt', '.evento').fadeOut();
					if(data == -1)
					{
						alert("Erro ao alterar evento no servidor.");
					}
					else if(data == -2)
					{
						alert("Erro ao enviar parâmetros.");
					}
					else if(data == 1)
					{
						alert("Horário e evento enviados com sucesso ao servidor.");
						
						$("img", ".evento").attr("src", "imgs/eptv.png");
						$('.ddlEvento').val('1');
						$('.txtHorario').val('');	
					}
					else
					{
						alert("Servidor não respondendo.");
					}
				},
				error: function(xhr,er){
					
				}
			});
		}		
	});
	
	//Botão Salvar formulário Configuração
    $('.btn.salvar', '.config').live('click', function (e) { 
		var cond = 5;										
		var ip = $('.txtIp').val();
		var porta = $('.txtPorta').val();
		
		if (!$.validacao('config')){ 
			e.preventDefault(); 
		}
		else
		{
			$.ajax({
				data: {cond:cond, ip:ip, porta:porta},
				success: function (data){
					if(data == -1)
					{
						alert("Erro ao alterar o ip do servidor.");
					}
					if(data == -2)
					{
						alert("Erro ao enviar parâmetros.");
					}
					else
						alert("Configurações alteradas com sucesso.");
				},
				error: function(xhr,er){
					
				}
			});	
		}		
	});
	
});