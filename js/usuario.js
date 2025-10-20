// variável global que irá armazenar a parte absoluta do caminho (que não muda)
// para endereçar os post via ajax 
// isso evita que o javascript pare de funcionar quando clicar no botão buscar
url = "/gessodoisirmaos/";


window.onload = function ()
{
	$("#dadosJQuery").hide();
	$("#modalUsuario").hide();

	$("#msg-valida-inputs").hide();

	$("#msg-valida-confSenha").hide();
	$("#msg-valida-sizeSenha").hide();
	$("#msg-usuario-cadastrado").hide();
	$("#msg-usuario-alterado").hide();
	$("#msg-cancelar-cadUsuario").hide();

}

$(document).ready(function()
{
	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todos os usuários cadastrados 
	$.post(url+'usuario/getUsuarioLinhas',
	{

	},function(linhas)
	{
		 // os parametros totalrecords e recorperpage tem que receber o dobro
		 // do valor desejado não sei porque
		 linhas = linhas * 2;
		// smartpaginator
		$('#red-contents').css('display', 'none');
            $('#black-contents').css('display', 'none');
            $('ul li').click(function () {
                $('#red-contents').css('display', 'none');
                $('#green-contents').css('display', 'none');
                $('#black-contents').css('display', 'none');
                if ($(this).attr('id') == '1') $('#red-contents').css('display', '');
                if ($(this).attr('id') == '2') $('#green-contents').css('display', '');
                if ($(this).attr('id') == '3') $('#black-contents').css('display', '');
            });

            $('#green').smartpaginator({ totalrecords: linhas, recordsperpage: 20, length: 4,  datacontainer: 'mt', dataelement: 'tr',  next: 'Next', prev: 'Prev', first: 'First', last: 'Last', theme: 'green' , controlsalways: true, onchange: function (newPage) {
                $('#r').html('Page # ' + newPage);
            }});

            $('#black').smartpaginator({ totalrecords: 5, recordsperpage: 10, datacontainer: 'divs', dataelement: 'div', initval: 0, next: 'Next', prev: 'Prev', first: 'First', last: 'Last', theme: 'black' });

            $('#red').smartpaginator({ totalrecords: 32, recordsperpage: 10, length: 4, next: 'Next', prev: 'Prev', first: 'First', last: 'Last', theme: 'red', controlsalways: true, onchange: function (newPage) {
                $('#r').html('Page # ' + newPage);
            }
    	});

	});

	// abri o formulario de cadastro de usuário
	$(".btnAdicionar").click(function(){
		$('#modalUsuario').dialog({
			width : 1000, 
            height:500,
            modal:true
        });

	});	

	$(".btnSalvar").click(function(){
		// recupera os valores dos input
		var idUsuario = $("#codigo").val();
		var nome      = $("#nome").val();
		var usuario   = $("#usuario").val();
		var email     = $("#email").val();
		var senha     = $("#senha").val();
		var confSenha = $("#confSenha").val();

		if ((nome == "") || (usuario == "") || (email == "") ||
		(senha == "") || (confSenha == ""))
		{
			$( "#msg-valida-inputs" ).dialog({
				modal: true,
				buttons: 
				{
				    Ok: function() 
				    {
				        $( this ).dialog( "close" );
				    }
				}
			});
		}
		else
		{
			// valida o confirmar senha
			if (senha != confSenha)
			{
				$( "#msg-valida-confSenha" ).dialog({
					modal: true,
					buttons: 
					{
					    Ok: function() 
					    {
					        $( this ).dialog( "close" );
					    }
					}
				});	
			}
			else
			{
				// valida para não cadastrar senha com menos de 8 caracteres
				if (senha.length < 8)
				{
					$( "#msg-valida-sizeSenha" ).dialog({
						modal: true,
						buttons: 
						{
						    Ok: function() 
						    {
						        $( this ).dialog( "close" );
						    }
						}
					});	
				}
				else
				{
					// envia dados para o php
			        $.post(url+'usuario/dados_Usuario',
			        {
			        	idUsuario :idUsuario,
			        	nome      :nome,   
			            usuario   :usuario,    
			            email     :email,
			            senha     :senha
			                            
			                       
			        },function(data)
			        {
			        	if ((data == null) || (data == ""))
			        	{
			        		$( "#msg-usuario-cadastrado" ).dialog({
								modal: true,
								buttons: 
								{
								    Ok: function() 
								    {
								        $( this ).dialog( "close" );
								    }
								}
							});	
			        	}
			        	else
			        	if ((data != null) || (data != ""))
			        	{
			        		$( "#msg-usuario-alterado" ).dialog({
								modal: true,
								buttons: 
								{
								    Ok: function() 
								    {
								        $( this ).dialog( "close" );
								    }
								}
							});	
			        	}
			        	limpaInputs();
			            // fecha o modal após o cadastro 
			        	$("#modalUsuario").dialog( "close" );
				    });	
				}	
			}	
		}	

	});

	// executa o metodo no momento do clique no botão alterar
	$(".btnEditarUsuario").click(function(){
		// cria o proprio elemento como object js
		var el = $(this);
		// recebe do elemento o atributo de idUsuario
		var idUsuario = el.attr("idUsuario");

		// chama o metodo que preenche os dados no formulario
		preencherFormUsuario(idUsuario);
				
	});

	$(".btnCancelarUsuario").click(function(){
		// executa esse metodo quando clicar no cancelar
	
		$( "#msg-cancelar-cadUsuario" ).dialog({
      		resizable: false,
      		height:140,
      		width:500,
      		modal: true,
      		buttons: {
        		"Cancelar Cadastro de Usuario": function() 
        		{
          			$(this).dialog( "close" );
          			limpaInputs();
          			$('#modalUsuario').dialog( "close" );
          			limpaInputs();
         
        		},
        		Continuar: function()
        		{
          			$( this ).dialog( "close" );
        		}
      		}
    	});
		
	});

});

// metodo para preencher o formulario com dados para alterar
function preencherFormUsuario(idUsuario)
{
	// chama o metodo pegarDadosUsuario do controller usuario
	// passando via post o valor de idUsuario
	$.post(url+'usuario/pegarDadosUsuario',
	{
		idUsuario :idUsuario
		  
	},function(data)
	{
		// preencha os dados no formulario para alterar
		$("#codigo").val(data[0].idUsuario);
		$("#nome").val(data[0].Nome);
		$("#usuario").val(data[0].Usuario);
		$("#email").val(data[0].Email);
		

	});	

	// abre o modal do formulario
	$('#modalUsuario').dialog({
		width : 1000, 
        height:500,
        modal:true
    });
}

function limpaInputs()
{
	$("#codigo").val("");
	$("#nome").val("");
	$("#usuario").val("");
	$("#email").val("");
	$("#senha").val("");
	$("#confSenha").val("");
}