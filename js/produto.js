// variável global que irá armazenar a parte absoluta do caminho (que não muda)
// para endereçar os post via ajax 
// isso evita que o javascript pare de funcionar quando clicar no botão buscar
url = "/gessodoisirmaos/";


window.onload = function() 
{
	// esconde a grid com os dados preenchidos com jquery
	$('#dadosJQuery').hide();

	$("#modalProduto").hide();

	$("#msg-produto-cadastrado").hide();
	$("#msg-produto-alterado").hide();
	$("#msg-cancelar-cadProduto").hide();
	$("#msg-validaDados").hide();
	$("#msg-validaPrecos").hide();
	
}


// metodo para preencher o formulario com dados para alterar
function preencherFormProduto(idProduto)
{
	// chama o metodo pegarDadosProduto do controller cliente
	// passando via post o valor de idProduto
	$.post(url+'produto/pegarDadosProduto',
	{
		idProduto :idProduto
		  
	},function(data)
	{
		// preencha os dados no formulario para alterar
		$("#codigo").val(data[0].idProduto);
		$("#descricao").val(data[0].Produto);
		$("#precoCompra").val(data[0].Preco_compra);
		$("#precoVenda").val(data[0].Preco_venda);
		$("#obs").val(data[0].Observacao);
	});	

	// abre o modal do formulario
	$('#modalProduto').dialog({
		width : 1000, 
        height:500,
        modal:true
    });
}

$(document).ready(function()
{
	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todos os produtos cadastrados 
	$.post(url+'produto/getProdutoLinhas',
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



	// abri o formulario de cadastro de produto
	$(".btnAdicionar").click(function(){
		$('#modalProduto').dialog({
			width : 1000, 
            height:500,
            modal:true
        });

	});

	$(".btnSalvar").click(function(){

		// recupera dados do fomurlário
		var idProduto	= $("#codigo").val();
		var nome 		= $("#descricao").val();
		var precoCompra = $("#precoCompra").val(); 
		var precoVenda  = $("#precoVenda").val();
		var obs 		= $("#obs").val();

		// valida os campos do formulário 
		if ((nome == "") || ( precoCompra == "") || (precoVenda == ""))
		{
			
			$( "#msg-validaDados").dialog({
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

			var precoCompra = parseFloat(precoCompra); 
			var precoVenda  = parseFloat(precoVenda);

			// valida para não cadastrar preço de venda menor ou igual ao preço de compra
			if (precoVenda <= precoCompra) 
			{
				$( "#msg-validaPrecos").dialog({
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
		        $.post(url+'produto/dados_Produto',
		        {
		        	idProduto    :idProduto,   
		            nome         :nome,    
		            precoCompra  :precoCompra,
		            precoVenda   :precoVenda,
		            obs          :obs                 
		                       
		        },function(data)
		        {

		            // se o retorno do idproduto for vazio mostra cadastrado
		            // se não mostra alterado com sucesso
		            if((data == "") || (data == null))
		            {
		                $( "#msg-produto-cadastrado").dialog({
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
		                $( "#msg-produto-alterado" ).dialog({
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
		        	$("#modalProduto").dialog( "close" );

		        })
			}	
			
		}	
    });

	// executa o metodo no momento do clique no botão alterar
	$(".btnEditarProduto").click(function(){
		// cria o proprio elemento como object js
		var el = $(this);
		// recebe do elemento o atributo de idProduto
		var idProduto = el.attr("idProduto");

		// chama o metodo que preenche os dados no formulario
		preencherFormProduto(idProduto);
				
	});

	// executa o metodo no momento do clique do botao alterar
	// desde que a grid tenha sido gerada com o jquery
	$(".btnEditarProdutoJQuery").click(function(){
		
		// recupera o id produto da coluna da grid
		var idProduto = $("#id_produto").text();
		
		// chama o metodo que preenche os dados no formulario
		preencherFormProduto(idProduto);
	});

	$(".btnCancelarProduto").click(function(){
		// executa esse metodo quando clicar no cancelar
	
		$( "#msg-cancelar-cadProduto" ).dialog({
      		resizable: false,
      		height:140,
      		width:500,
      		modal: true,
      		buttons: {
        		"Cancelar Cadastro de Produto": function() 
        		{
          			$(this).dialog( "close" );
          			limpaInputs();
          			$('#modalProduto').dialog( "close" );
         
        		},
        		Continuar: function()
        		{
          			$( this ).dialog( "close" );
        		}
      		}
    	});
		
	});


	// coloca as mascaras de dinheiro nos campos de preço de compra e de venda
	$("#precoCompra").maskMoney({decimal:"."});
	$("#precoVenda").maskMoney({decimal:"."});

});


// metodo para pesquisar o produto de acordo com o que o usuário digita no input
function pesquisaProduto()
{
	// recebe os valores que o usuário está digitando	
	var produto = $("#pesProduto").val();
	
	// chama o metodo pesquisa_produto do controller 
	// passando os valores que o usuario esta digitando
	$.post(url+'produto/pesquisa_Produto',{
			produto :produto
		  
		},function(data){
			 
						
			// esconde a div de dados com o sql que pega todos da tabela
			$('#dadosSQL').hide();  

			// os ids se referem aos ids das colunas da tabela
			$("#id_produto").text(data[0].idProduto);
			$("#nombre").text(data[0].Produto);
			$("#preco_compra").text(data[0].Preco_compra);
			$("#preco_venda").text(data[0].Preco_venda);
			
			// mostra a div de dados que foi alimentada com consulta sql
			// e preenchida com jquery
			$('#dadosJQuery').show(); 
			
			
		
		}
	)	

} 

// metodo que busca dados e faz o autocomplete no campo de busca 
function auto_produtoPes()
{
	var descProduto = $('#pesProduto').val();
	
	// envia dados do input para o php
	$.post(url+'pedido/pegarProdutos',
	{
			produto :descProduto
		  
		},function(data)
		{
			// monta a estrutura para o autocomplete, passando os dados 
			// da descricao do produto

			var dados = [
							data[0].Produto
						];

			// executa o autocomplete 			
			$('#pesProduto').autocomplete({
				source:dados
			
			});

			
			// seleciona automatico o primeiro item da lista
			$( "#pesProduto" ).autocomplete({
			  	autoFocus: true
			});
		}
	)		
}

function limpaInputs()
{
	$("#codigo").val("");
	$("#descricao").val("");
	$("#precoCompra").val("");
	$("#precoVenda").val("");
	$("#obs").val("");
}	

