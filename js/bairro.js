// variável global que irá armazenar a parte absoluta do caminho (que não muda)
// para endereçar os post via ajax 
// isso evita que o javascript pare de funcionar quando clicar no botão buscar
url = "/gessodoisirmaos/";

window.onload = function() 
{
	// esconde a grid com os dados preenchidos com jquery
	$('#dadosJQuery').hide();

	$("#modalBairro").hide();

	$("#msg_valida_cidade").hide();
	$("#msg-bairro-cadastrado").hide();
	$("#msg-bairro-alterado").hide();
	$("#msg-cancelar-cadBairro").hide();
	$("#msg-valida-bairro").hide();
	
}

// metodo para preencher o formulario com dados para alterar
function preencherFormBairro(idBairro)
{
	// chama o metodo pegarDadosCidade do controller cidade
	// passando via post o valor de idCidade
	$.post('bairro/pegarDadosBairro',
	{
		idBairro :idBairro

	},function(data)
	{

		// preencha os dados no formulario para alterar
		$("#codigo").val(data[0].idBairro);
		$("#descricao").val(data[0].Bairro);

	});	

	// abre o modal do formulario
	$('#modalBairro').dialog({
		width : 1000, 
        height:500,
        modal:true
    });
}


$(document).ready(function()
{
	
	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todos os bairros cadastrados 
	$.post('bairro/getBairroLinhas',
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

	
	// executa este metodo quando clica no botão adicionar 
	$(".btnAdicionar").click(function()
	{

		// valida para não abrir o formulário sem cidades cadastradas
		$.post('cliente/getCidadeValidaForm',
		{

		 },function(data)
		 {

		    if (data == false)
		    {
		    	$( "#msg_valida_cidade" ).dialog({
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
		    	// abre o formulario de cadastro de bairro
		    	$('#modalBairro').dialog({
					width : 1000, 
	            	height:500,
	            	modal:true
	        	});	
		    } 

		});    	
	});

	
	$(".btnSalvarBairro").click(function(){
		var idBairro  = $("#codigo").val();
		var bairro    = $("#descricao").val();
		var idCidade  = $("#cidade").val();

		// valida o campo bairro
		if (bairro == "")
		{
			$( "#msg-valida-bairro").dialog({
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
	        $.post('bairro/dados_Bairro',
	        {
	        	idBairro  :idBairro,   
	            bairro    :bairro,    
	            idCidade  :idCidade
	                            
	                       
	        },function(data)
	        {
	        	
	        	// se o retorno do idCidade for vazio mostra cadastrado
	            // se não mostra alterado com sucesso
	            if((data == "") || (data == null))
	            {
	                $( "#msg-bairro-cadastrado").dialog({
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
	            else if((data != "") || (data != null))
	            {
	                $( "#msg-bairro-alterado" ).dialog({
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
	        	$("#modalBairro").dialog( "close" );
	        });		
		}	

		
	});


	// executa o metodo no momento do clique no botão alterar
	$(".btnEditarBairro").click(function(){
		// cria o proprio elemento como object js
		var el = $(this);
		// recebe do elemento o atributo de idProduto
		var idBairro = el.attr("idBairro");

		// chama o metodo que preenche os dados no formulario
		preencherFormBairro(idBairro);
				
	});

	// executa o metodo no momento do clique do botao alterar
	// desde que a grid tenha sido gerada com o jquery
	$(".btnEditarBairroJQuery").click(function(){
		
		// recupera o id cidade da coluna da grid
		var idBairro = $("#id_bairro").text();
		
		// chama o metodo que preenche os dados no formulario
		preencherFormBairro(idBairro);
	});
	

	$(".btnCancelarBairro").click(function(){
		// executa esse metodo quando clicar no cancelar
	
		$( "#msg-cancelar-cadBairro" ).dialog({
      		resizable: false,
      		height:140,
      		width:500,
      		modal: true,
      		buttons: {
        		"Cancelar Cadastro de Bairro": function() 
        		{
          			$(this).dialog( "close" );
          			limpaInputs();
          			$('#modalBairro').dialog( "close" );
         
        		},
        		Continuar: function()
        		{
          			$( this ).dialog( "close" );
        		}
      		}
    	});
		
	});

});	



// metodo para pesquisar o bairro de acordo com o que o usuário digita no input
function pesquisaBairro()
{
	// recebe os valores que o usuário está digitando	
	var bairro = $("#pesBairro").val();
	
	// chama o metodo pesquisa_Cidade do controller 
	// passando os valores que o usuario esta digitando
	$.post('bairro/pesquisa_Bairro',{
			bairro :bairro
		  
		},function(data){
			 
									
			// esconde a div de dados com o sql que pega todos da tabela
			$('#dadosSQL').hide();  

			// os ids se referem aos ids das colunas da tabela
			$("#id_bairro").text(data[0].idBairro);
			$("#jardim").text(data[0].Bairro);
			$("#city").text(data[0].Cidade);
			$("#state").text(data[0].Estado);
			
			// mostra a div de dados que foi alimentada com consulta sql
			// e preenchida com jquery
			$('#dadosJQuery').show(); 
				
		}
	)	

} 


// metodo que busca dados e faz o autocomplete o bairro no campo
function auto_bairro()
{
	var bairro = $('#pesBairro').val();
	
	// envia dados do input para o php
	$.post(url+'bairro/pegarBairro',
	{
			bairro :bairro
		  
		},function(data)
		{
			
			// monta a estrutura para o autocomplete, passando os dados 
			// do bairro

			var dados = [
							data[0].Bairro
						];

			// executa o autocomplete 			
			$('#pesBairro').autocomplete({
				source:dados
			
			});

			
			// seleciona automatico o primeiro item da lista
			$( "#pesBairro" ).autocomplete({
			  	autoFocus: true
			});
		}
	)		
}

function limpaInputs()
{
	$("#codigo").val("");
	$("#descricao").val("");
	
}	

