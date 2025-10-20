// variável global que irá armazenar a parte absoluta do caminho (que não muda)
// para endereçar os post via ajax 
// isso evita que o javascript pare de funcionar quando clicar no botão buscar
url = "/gessodoisirmaos/";


window.onload = function() 
{
	// esconde a grid com os dados preenchidos com jquery
	$('#dadosJQuery').hide();

	$("#modalCompra").hide();

	$("#msg-compra-cadastrada").hide();
	$("#msg-compra-alterada").hide();
	$("#msg-cancelar-compra").hide();
	$("#msg-valida-produto").hide();
	$("#msg-valida-qtde").hide();
	$("#msg-valida-produtoCompra").hide();
		
	// chama o metodo hoje com a data preencihda
	$("#dataCompra").val(hoje());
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
		$("#descricao").val(data[0].Nome);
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

	// carrega o date picker em português
    $("#dataInicial").datepicker({
        dateFormat: 'dd/mm/yy',
        dayNames: ['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'],
        dayNamesMin: ['D','S','T','Q','Q','S','S','D'],
        dayNamesShort: ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb','Dom'],
        monthNames: ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'],
        monthNamesShort: ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        nextText: 'Próximo',
        prevText: 'Anterior'
    });

    $("#dataFinal").datepicker({
        dateFormat: 'dd/mm/yy',
        dayNames: ['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'],
        dayNamesMin: ['D','S','T','Q','Q','S','S','D'],
        dayNamesShort: ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb','Dom'],
        monthNames: ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'],
        monthNamesShort: ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        nextText: 'Próximo',
        prevText: 'Anterior'
    });

	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todas as compras cadastradas
	$.post(url+'compra/getCompraLinhas',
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

	// carrega o date picker em português
    $("#dataCompra").datepicker({
        dateFormat: 'dd/mm/yy',
        dayNames: ['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'],
        dayNamesMin: ['D','S','T','Q','Q','S','S','D'],
        dayNamesShort: ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb','Dom'],
        monthNames: ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'],
        monthNamesShort: ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        nextText: 'Próximo',
        prevText: 'Anterior'
    });

	
	$(".btnAdicionar").click(function(){

		// valida para não abrir o formulário sem produtos cadastrados
		$.post(url+'compra/getProdutoValidaForm',
		{

		 },function(data)
		 {
		 	if (data == false)
		 	{
		 		$( "#msg-valida-produtoCompra" ).dialog({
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
		 		// abri o formulario de cadastro de compra
		 		$('#modalCompra').dialog({
					width :1000, 
		            height:400,
		            modal:true
		        });
		 	}	
		 });	
	});

	// metodo para salvar ou alterar a compra
	$(".btnSalvar").click(function(){

		// recupera dados do fomurlário
		var idCompra	= $("#codigo").val();
		var idProduto	= $("#idProduto").val();
		var qtde 		= $("#qtde").val();
		var total  		= $("#total").val();
		var dataCompra 	= $("#dataCompra").val();

		// valida o campo quantidade
		if (qtde == "")
		{
			$( "#msg-valida-qtde" ).dialog({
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

			// recupera o produto do campo descrição 
			var produto = $("#descProduto").val();

			// envia o produto para o validaProdutoAddGrid
			// para verificar se ele esta cadastrado no sistema
			$.post(url+'pedido/validaProdutoAddGrid',{
					  
				// envia o produto para o metodo validaProdutoAddGrid		 	
				produto : produto
			
			},function(data)
			{

				// valida se o produto esta cadastrado no sistema antes 
				// de realizar a compra
				if (data == false)
				{
					$( "#msg-valida-produto" ).dialog({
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
	        		$.post(url+'compra/dados_Compra',
			        {
	        			idCompra   :idCompra,   
	            		idProduto  :idProduto,    
	            		qtde  	   :qtde,
	            		total      :total,
	            		dataCompra :dataCompra                 
	                       
	        		},function(data)
	        		{
	                
	            		// se o retorno do idproduto for vazio mostra cadastrado
	            		// se não mostra alterado com sucesso
			            if((data == "") || (data == null))
			            {
			                $( "#msg-compra-cadastrada").dialog({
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
			                $( "#msg-compra-alterada" ).dialog({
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
	        			$("#modalCompra").dialog( "close" );

	        		})	
				}
			})	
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

	$(".btnCancelarCompra").click(function(){
		// executa esse metodo quando clicar no cancelar
	
		$( "#msg-cancelar-compra" ).dialog({
      		resizable: false,
      		height:140,
      		width:500,
      		modal: true,
      		buttons: {
        		"Cancelar Compra": function() 
        		{
          			$(this).dialog( "close" );
          			limpaInputs();
          			$('#modalCompra').dialog( "close" );
         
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


// metodo para pesquisar a compra de acordo com o que o usuário digita no input
function pesquisaCompra()
{
	// recebe os valores que o usuário está digitando	
	var compra = $("#pesCompra").val();
	
	// chama o metodo pesquisa_produto do controller 
	// passando os valores que o usuario esta digitando
	$.post(url+'compra/pesquisa_Compra',{
			compra :compra
		  
		},function(data){
			 
					
			// esconde a div de dados com o sql que pega todos da tabela
			$('#dadosSQL').hide();  

			// os ids se referem aos ids das colunas da tabela
			$("#id_compra").text(data[0].idCompras);
			$("#produto").text(data[0].Produto);
			$("#preco_compra").text(data[0].Preco_compra);
			$("#quantidade").text(data[0].Quantidade);
			$("#total_compra").text(data[0].Total_Compra);

			// pega o dia, mes e ano da compra para converter 
			// no formato brasileiro
			var ano_compra = data[0].Data_compra.substr(0,4);
			var mes_compra = data[0].Data_compra.substr(5,2);
			var dia_compra = data[0].Data_compra.substr(8,2);

			var data_compra = dia_compra+"/"+mes_compra+"/"+ano_compra;
			$("#data_compra").text(data_compra);
			
			// mostra a div de dados que foi alimentada com consulta sql
			// e preenchida com jquery
			$('#dadosJQuery').show(); 
			
			
		
		}
	)	
} 



// metodo para calcular o total da compra
function TotalCompra()
{
	var precoCompra = parseFloat($("#precoCompra").val());
	var qtde 		= parseFloat($("#qtde").val());
	
	var total = precoCompra * qtde;

	// formata com duas casas decimais
	total = total.toFixed(2);
	
	$('#total').val(total);
}


// metodo que busca dados e faz o autocomplete na descricao produto do formulario
function auto_produto()
{
	var descProduto = $('#descProduto').val();
	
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
			$('#descProduto').autocomplete({
				source:dados
			
			});

			
			// seleciona automatico o primeiro item da lista
			$( "#descProduto" ).autocomplete({
			  	autoFocus: true
			});
		}
	)		
}

// metodo que busca dados e faz o autocomplete no campo de busca 
function auto_produtoPes()
{
	var descProduto = $('#pesCompra').val();
	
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
			$('#pesCompra').autocomplete({
				source:dados
			
			});

			
			// seleciona automatico o primeiro item da lista
			$( "#pesCompra" ).autocomplete({
			  	autoFocus: true
			});
		}
	)		
}


function pegaCodigoTecla(event)
{
    if (event.keyCode)
        return event.keyCode;
    else if (event.which)
        return event.which;
    else
        return event.charCode;
}

// executa esse metodo quando der enter no campo de adicionar produto
function enter_event(campo, event)
{
	var codigoTecla = pegaCodigoTecla(event);

	// se clicou no enter pega o preco do produto selecionado
	// e mostra o valor no input preço
	if (codigoTecla == 13)
	{
		// recupera o nome do produto
		var produto = $("#descProduto").val();

		// chama o metodo para selecionar o preco
		$.post(url+'produto/pegarPrecoProduto',{
			produto :produto
		  
		},function(data){
			// verifica se o produto esta cadastrado no sistema
			if (data == false)
			{
				$( "#msg-valida-produto" ).dialog({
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
				// preenche o campo preco com o valor
				$("#precoCompra").val(data[0].Preco_compra);
				// preenche o id do produto no input hidden
				$("#idProduto").val(data[0].idProduto);

				// mostra os campos escondidos
				$('#dadosProduto').slideDown('slow');
			}	
			
		})	
	}
}


// metodo para pegar a data atual
function hoje()
{
	var today = new Date();
	var dd    = today.getDate();
	var mm    = today.getMonth()+1; 
	var yyyy  = today.getFullYear();

	if(dd<10) {
	    dd='0'+dd
	} 

	if(mm<10) {
	    mm='0'+mm
	} 

	today = dd+'/'+mm+'/'+yyyy;
	return today;
}


function limpaInputs()
{
	$("#codigo").val("");
	$("#descProduto").val("");
	$("#precoCompra").val("");
	$("#total").val("");
	$("#qtde").val("");
}	