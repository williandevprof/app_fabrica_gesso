// variável global que irá armazenar a parte absoluta do caminho (que não muda)
// para endereçar os post via ajax 
// isso evita que o javascript pare de funcionar quando clicar no botão buscar
url = "/gessodoisirmaos/";

window.onload = function() 
{
	// esconde a grid com os dados preenchidos com jquery
	$('#dadosJQuery').hide();

	$("#modalCidade").hide();

	$("#msg-cidade-cadastrada").hide();
	$("#msg-cidade-alterada").hide();
	$("#msg-cancelar-cadCidade").hide();
	$("#msg-valida-cidade").hide();

}

// metodo para preencher o formulario com dados para alterar
function preencherFormCidade(idCidade)
{
	// chama o metodo pegarDadosCidade do controller cidade
	// passando via post o valor de idCidade
	$.post('cidade/pegarDadosCidade',
	{
		idCidade :idCidade
		  
	},function(data)
	{
		// preencha os dados no formulario para alterar
		$("#codigo").val(data[0].idCidade);
		$("#descricao").val(data[0].Cidade);

	});	

	// abre o modal do formulario
	$('#modalCidade').dialog({
		width : 1000, 
        height:500,
        modal:true
    });
}


$(document).ready(function()
{
	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todos as cidades cadastradas 
	$.post('cidade/getCidadeLinhas',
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



	// abri o formulario de cadastro de cidade
	$(".btnAdicionar").click(function(){
		$('#modalCidade').dialog({
			width : 1000, 
            height:500,
            modal:true
        });

	});

	$(".btnSalvarCidade").click(function(){
		var idCidade  = $("#codigo").val();
		var cidade    = $("#descricao").val();
		var idEstado  = $("#estado").val();

		// valida o campo cidade
		if (cidade == "")
		{
			$( "#msg-valida-cidade").dialog({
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
	        $.post('cidade/dados_Cidade',
	        {
	        	idCidade  :idCidade,   
	            cidade    :cidade,    
	            idEstado  :idEstado
	                            
	                       
	        },function(data)
	        {
	        	// se o retorno do idCidade for vazio mostra cadastrado
	            // se não mostra alterado com sucesso
	            if((data == "") || (data == null))
	            {
	                $( "#msg-cidade-cadastrada").dialog({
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
	                $( "#msg-cidade-alterada" ).dialog({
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
	        	$("#modalCidade").dialog( "close" );
	        });		
		}	
	});


	// executa o metodo no momento do clique no botão alterar
	$(".btnEditarCidade").click(function(){
		// cria o proprio elemento como object js
		var el = $(this);
		// recebe do elemento o atributo de idProduto
		var idCidade = el.attr("idCidade");

		// chama o metodo que preenche os dados no formulario
		preencherFormCidade(idCidade);
				
	});

	// executa o metodo no momento do clique do botao alterar
	// desde que a grid tenha sido gerada com o jquery
	$(".btnEditarCidadeJQuery").click(function(){
		
		// recupera o id cidade da coluna da grid
		var idCidade = $("#id_cidade").text();
		
		// chama o metodo que preenche os dados no formulario
		preencherFormCidade(idCidade);
	});
	

	$(".btnCancelarCidade").click(function(){
		// executa esse metodo quando clicar no cancelar
	
		$( "#msg-cancelar-cadCidade" ).dialog({
      		resizable: false,
      		height:140,
      		width:500,
      		modal: true,
      		buttons: {
        		"Cancelar Cadastro de Cidade": function() 
        		{
          			$(this).dialog( "close" );
          			limpaInputs();
          			$('#modalCidade').dialog( "close" );
         
        		},
        		Continuar: function()
        		{
          			$( this ).dialog( "close" );
        		}
      		}
    	});
		
	});

});	



// metodo para pesquisar a cidade de acordo com o que o usuário digita no input
function pesquisaCidade()
{
	// recebe os valores que o usuário está digitando	
	var cidade = $("#pesCidade").val();
	
	// chama o metodo pesquisa_Cidade do controller 
	// passando os valores que o usuario esta digitando
	$.post('cidade/pesquisa_Cidade',{
			cidade :cidade
		  
		},function(data){
			 
							
			// esconde a div de dados com o sql que pega todos da tabela
			$('#dadosSQL').hide();  

			// os ids se referem aos ids das colunas da tabela
			$("#id_cidade").text(data[0].idCidade);
			$("#city").text(data[0].Cidade);
			$("#state").text(data[0].Estado);
						
			// mostra a div de dados que foi alimentada com consulta sql
			// e preenchida com jquery
			$('#dadosJQuery').show(); 
				
		}
	)	

} 

// metodo que busca dados e faz o autocomplete na descricao produto do formulario
function auto_cidade()
{
	var cidade = $('#pesCidade').val();
	
	// envia dados do input para o php
	$.post(url+'cidade/pegarCidade',
	{
			cidade :cidade
		  
		},function(data)
		{
			
			// monta a estrutura para o autocomplete, passando os dados 
			// da descricao do produto

			var dados = [
							data[0].Cidade
						];

			// executa o autocomplete 			
			$('#pesCidade').autocomplete({
				source:dados
			
			});

			
			// seleciona automatico o primeiro item da lista
			$( "#pesCidade" ).autocomplete({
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

