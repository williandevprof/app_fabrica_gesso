// variável global que irá armazenar a parte absoluta do caminho (que não muda)
// para endereçar os post via ajax 
// isso evita que o javascript pare de funcionar quando clicar no botão buscar
url = "/gessodoisirmaos/";

window.onload = function () 
{

	$(".btnVisualizarPedido").show();
	$(".btnVisualizarPedidoJquery").hide();

	// esconde o modal do formulario de pedidos
	$('.modalPedidos').hide();

	// esconde a lista de pedidos jquery
	$("#dadosJquery").hide();

	// esconde a div de adicionar produto
	$('#divAddProduto').hide();

	// esconde a div dos dados do produto
	$('#dadosProduto').hide();


	// esconde a div da grid de produtos
	$('#gridProdutos').hide();

	// esconde o botao de editar produto da grid
	$("#updateProdutoGrid").hide();

	// esconde o modal de editar status do pedido
	$("#modalUpdateStatusPedido").hide();

	// esconde o modal de gerar vendas
	$("#modalGerarVenda").hide();

	// esconde a div de motivo de cancelamento 
	$("#divMotivo").hide();



	// declaração da variavel subTotal como global
	subTotal = 0;

	

	// chama os metodos hoje e hojeMaisSemana para carregar a pagina
	// com as datas preencihdas
	$("#dataPedido").val(hoje());

	// preenche a data de cancelamento com a data de hoje
	$("#data_cancelamento").val(hoje());
	

	// esconde as divs de mensagens
	$('#msg_pedido_cadastrado').hide();
	$('#msg_pedido_alterado').hide();
	$('#msg-selecione-pedido-alterar').hide();
	$('#msg-cancelar-pedido').hide();
	$('#msg-validacao-desconto').hide();
	$("#msg-validacao-acrescimo").hide();
	$("#msg-valida-cliente").hide();
	$("#msg-valida-produto").hide();
	$("#msg-valida-dataPedido").hide();
	$("#msg-valida-dataEntrega").hide();
	$("#msg-valida-updateStatus").hide();
	$("#msg_status_alterado").hide();
	$("#msg-valida-qtde").hide();
	$("#msg-valida-produtoPedido").hide();
	$("#msg-cancelarUpdateStatus").hide();
	$("#msg-venda-gerada").hide();
	$("#msg-valida-st-aberto").hide();
	$("#msg-valida-st-cancelado").hide();
	$("#msg-valida-st-faturado").hide();
	$("#msg-valida-st-pronto").hide();
	$("#msg-valida-update-st-faturado").hide();
	$("#msg-valida-update-st-cancelado").hide();
	$("#msg-cancelar-gerar-venda").hide();
	$("#msg-confirm-gerar-venda").hide();
	$("#msg-valida-produto-estoque").hide();
	$("#msg-valida-data-pedido").hide();
	$("#msg-valida-produtoCompra").hide();
	$("#msg-valida-produtoForm").hide();
	$("#msg-valida-produtoGrid").hide();
	$("#msg-avisa_quantidade_estoque").hide();
	$("#msg_valida_motivo_data_cancelamento").hide();
	$("#msg-valida-produto-repetido").hide();
	$("#msg-valida-comprovanteEntrega").hide();
	
}

// metodo para preencher o formulario para viasualizar
function preencherFormPedidoVisualizar(idpedido)
{
	$.post(url+'pedido/pegarDados',
	{
			idpedido :idpedido
		  	
	},function(data)
	{
		
		$("#codigo").val(data[0].idPedido);
		$("#cliente").val(data[0].Nome);
		$("#obs").val(data[0].Observacao);

		// pega o dia, mes e ano do pedido para converter 
		// no formato brasileiro
		var ano_pedido = data[0].Data_Pedido.substr(0,4);
		var mes_pedido = data[0].Data_Pedido.substr(5,2);
		var dia_pedido = data[0].Data_Pedido.substr(8,2);

		var data_pedido = dia_pedido+"/"+mes_pedido+"/"+ano_pedido;
		$("#dataPedido").val(data_pedido);
		

		// pega o dia, mes e ano da entrega para converter 
		// no formato brasileiro
		var ano_entrega = data[0].Data_Entrega.substr(0,4);
		var mes_entrega = data[0].Data_Entrega.substr(5,2);
		var dia_entrega = data[0].Data_Entrega.substr(8,2);

		var data_entrega = dia_entrega+"/"+mes_entrega+"/"+ano_entrega;

		$("#dataEntrega").val(data_entrega);

		$("#subTotalFinal").val(data[0].Total_Bruto);
		$("#desconto").val(data[0].Desconto);
		$("#acrescimo").val(data[0].Acrescimo);
		$("#total").val(data[0].Total_Liquido);

		// metodo para pegar o numero de linhas do pedido_produto
		// para preencher a grid
		$.post(url+'pedido/getLinhas_Pedido_Produto',
		{
			idpedido :idpedido

		},function(qtde_linhas)
		{	
			// laço para criar todas as linhas da grid 
			for (var i = 0; i < qtde_linhas; i++)
			{
				// Captura a referência da tabela com id “minhaTabela”
				var table = document.getElementById("tabProdutos");
				// Captura a quantidade de linhas já existentes na tabela
				var numOfRows = table.rows.length;
				// Captura a quantidade de colunas da última linha da tabela
				var numOfCols = table.rows[numOfRows-1].cells.length;

			    // Insere uma linha no fim da tabela.
			    var newRow = table.insertRow(numOfRows);
				
				// adiciona uma classe as linhas de dados 
				// para poderem serem removidas quando cancelar
				// o cadastro de pedido
				$(newRow).addClass("linha_dados");      
			    
			    // Faz um loop para criar as colunas
				for (var j = 0; j < numOfCols; j++) {
				    // Insere uma coluna na nova linha 
				    newCell = newRow.insertCell(j);
				    // verifica o numero da coluna para inserir o valor
				    if (j == 0)
				    {
				       	// Insere um conteúdo na coluna
				      	newCell.innerHTML =  data[i].idProduto;
				       	// adiciona uma classe id para a coluna
				        $(newCell).addClass("id_produto");

				                	
				    }
				    else
				    if (j == 1)
				    {
				       	// Insere um conteúdo na coluna
				       	newCell.innerHTML = data[i].Produto;
				        // adiciona uma classe descProduto para a coluna
				        $(newCell).addClass("descProduto");
				    }
				    else
				    if (j == 2)
				    {
				       	// Insere um conteúdo na coluna
				       	newCell.innerHTML = data[i].Quantidade;
				      	// adiciona uma classe qtde para a coluna
				       	$(newCell).addClass("qtde");
				    }
				    else
				    if (j == 3)
				    {
				       	// Insere um conteúdo na coluna
				       	newCell.innerHTML =  data[i].Preco_venda;
				        // adiciona uma classe preco para a coluna
				        $(newCell).addClass("preco");
				    }
				    else
				    if (j == 4)
				    {
				       	// Insere um conteúdo na coluna
				       	newCell.innerHTML =  data[i].SubTotal;
				       	// adiciona uma classe subTotal para a coluna
				       	$(newCell).addClass("subTotal");
				    }
				                              
				}	
			}
		});	
			
	});	

	// esconde o botão salvar para o usuário não poder editar o pedido
	$("#salvar").hide();
	$(".cancelarPedido").text("Sair");

	
	$("#addProduto").hide();
	$("#update_prod").hide();

	$('.modalPedidos').dialog({
		width : 1100, 
        height:700,
        modal:true
    });
}


$(document).ready(function(){

	// declaração da variavel subTotalFinal como global
	subTotalFinal = 0;

	// variável de contator para adicionar produtos na grid
	// essa váriavel vai como classe na grid para identificarmos
	// os valores únicos de cada linha
    var contProdutoGrid  = 0;

    // váriavel de contador que auto incrementara a cada linha criada
    // e passara o seu valor por ajax para o php
    // no php ela será usada para montar os arrais da tabela pedido_produto
    var contProdutoGridValue = 0;

    // declaração dos arrays para pegar os dados da grid e passar 
    // para as variáveis para cadastrar
    var array_id_produto = [];
	var array_qtde 	     = [];
	var array_preco 	 = [];
	var array_subTotal   = [];



	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todos os pedidos cadastrados 
	$.post(url+'pedido/getPedidoLinhas',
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

	
	// executa esse metodo quando clica no botão adicionar
	$('#btnAddPedido').click(function(){
		
		$("#addProduto").show();		
		
		// valida para não abrir o formulário sem produtos cadastrados
		$.post(url+'compra/getProdutoValidaForm',
		{

		},function(data)
		{
		 	if (data == false)
		 	{
		 		$( "#msg-valida-produtoForm").dialog({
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
		 		// valida para não abrir o formulário sem compras cadastradas
		 		$.post(url+'compra/getCompraValidaForm',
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
				 		// mostra o botão salvar caso ele esteja escondido
						$("#salvar").show();
				 		// abre o modal de adicionar pedido 
						$('.modalPedidos').dialog({
							width : 1100, 
				            height:700,
				            modal:true
				        });	
				 	}	

				});	
			}
		});		
	});	

	// manipula a div do input de adicionar produto
	$('#addProduto').click(function(){
		
		$('#divAddProduto').slideDown('slow');

		// esconde a div da grid de produtos
		$('#gridProdutos').hide();

		// esconde a div dos dados do produto
		$('#dadosProduto').hide();

		// limpa os campos de adicionar produto
		$('#descProduto').val("");
		$('#qtde').val("");
		$('#preco').val("");
		$('#subTotal').val("");

		// esconde o botao de alterar produto e mostra o de adicionar
		$("#updateProdutoGrid").hide();
		$("#addProdutoGrid").show();
		
	});

	
	
	// adiciona os dados do produto na grid  
	$('#addProdutoGrid').click(function()
	{

		// Captura a referência da tabela com id “minhaTabela”
		var table = document.getElementById("tabProdutos");
		// Captura a quantidade de linhas já existentes na tabela
		var numOfRows = table.rows.length;

		
		var qtde = parseFloat($('#qtde').val());

		// valida para não inserir produtos sem a quantidade e subtotal
		if ((qtde == "") || (qtde <= 0) || ($("#subTotal").val() == "")||
		($("#subTotal").val() <= 0.00))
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
				// de inserir na grid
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

					// recupera o id do produto do input hidden
					var id_do_produto = $("#id_produto").val();
					// Valida para não cadastrar pedido com produto 
					// que não tem em estoque 
					$.post(url+'pedido/valida_ProdutoEstoque',
					{
						// passa o id do produto para pegar a quantidade
						// do produto em estoque
						id_produto :id_do_produto
					
							
					},function(data)
					{

						// verifica se a quantidade do produto do pedido 
						// é superior a quantidade em estoque
						var quantidade_estoque = parseFloat($("#qtde").val()); 
						
						if (quantidade_estoque > data[0].Quantidade)
						{
							$( "#msg-valida-produto-estoque" ).dialog({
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
							// essa variável irá ser utilizada para não cadastrar produtos repetidos na grid
							// não se pode cadastrar produtos repetidos na grid porque se não fura a validação
							// de estoque dos produtos
							// aqui ela recebe o id do produto que estão tentando
							// cadastrar na grid, ele está no input hidden id_produto
							var validaProdutos_Repetidos = $("#id_produto").val();
							
							// verificaProdutos_Repetidos por default recebe falso
							var verificaProdutos_Repetidos = false; 

							// o laço de repetição irá repetir até que tenha comparado
							// todos os produtos já adicionados na grid
							for (var i = 0; i < contProdutoGrid; i++)
							{
							 	// verifica se os ids dos produtos cadastrados na grid 
							 	// é igual ao id do produto que estão tentando cadastrar na grid
							 	// para evitar de adicionar produtos repetidos na grid
							 	if (array_id_produto[i] == validaProdutos_Repetidos)
							 	{
							 		// caso tenha algum produto igual o que estão 
							 		// tentando cadastrar já cadastrado na grid
							 		// a variavel recebe verdadeiro 
							 		verificaProdutos_Repetidos = true;
							 	}
							}

							// se o produto que estiverem tentando cadastrar na grid
							// já estiver cadastrado na mesma da a mensagem
							// para evitar produtos repetidos
							if (verificaProdutos_Repetidos == true)
							{
								$( "#msg-valida-produto-repetido" ).dialog({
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
								// Captura a referência da tabela com id “minhaTabela”
					            var table = document.getElementById("tabProdutos");
					            // Captura a quantidade de linhas já existentes na tabela
					            var numOfRows = table.rows.length;
					            // Captura a quantidade de colunas da última linha da tabela
					            var numOfCols = table.rows[numOfRows-1].cells.length;

					            // Insere uma linha no fim da tabela.
					            var newRow = table.insertRow(numOfRows);
				           
	           
					            // adiciona uma classe as linhas de dados 
					            // para poderem serem removidas quando cancelar
					            // o cadastro de pedido e também adiciona uma 
					            //classe única a cada linha gerada utilizando
							    // o contador
					            $(newRow).addClass("linha_dados"+" "+contProdutoGrid);

					            					           
						           
					            // Faz um loop para criar as colunas
					            for (var j = 0; j < numOfCols; j++) 
					            {
					                // Insere uma coluna na nova linha 
					                newCell = newRow.insertCell(j);
					                // verifica o numero da coluna para inserir o valor
						            if (j == 0)
						            {
						               	// Insere um conteúdo na coluna
						               	newCell.innerHTML =  $('#id_produto').val();
						               	// adiciona uma classe id para a coluna
						               	$(newCell).addClass("id_produto");
						            
						            }
						            else
						            if (j == 1)
						            {
						              	// Insere um conteúdo na coluna
						               	newCell.innerHTML =  $('#descProduto').val();
						               	// adiciona uma classe descProduto para a coluna
						               	$(newCell).addClass("descProduto");
						                	
						            }
						            else
						            if (j == 2)
						            {
						              	// Insere um conteúdo na coluna
						               	newCell.innerHTML = $('#qtde').val();
						               	// adiciona uma classe qtde para a coluna
						               	$(newCell).addClass("qtde");
						                	
						            }
						            else
						            if (j == 3)
						            {
						               	// Insere um conteúdo na coluna
						               	newCell.innerHTML =  $('#preco').val();
						               	// adiciona uma classe preco para a coluna
						               	$(newCell).addClass("preco");
						                	
						            }
						            else
						            if (j == 4)
						            {
						               	// Insere um conteúdo na coluna
						               	newCell.innerHTML =  $('#subTotal').val();
						               	// adiciona uma classe subTotal para a coluna
						               	$(newCell).addClass("subTotal");
						                	
						            }
						            else
						            if (j == 5)
						            {
						            	// essa coluna serve para colocarmos o numero
						            	// da posicao do array do produto
						            	// para depois recuperarmos para poder editar 
						            	// o produto 
						            	newCell.innerHTML = contProdutoGrid;
						            	// adiciona uma classe na coluna para 
						            	// podermos recuperar o seu valor
						               	$(newCell).addClass("identificador");
						            }	
						                              
						        }   
						        
						        $(".identificador").hide();

								// passa os valores da grid para os arrays
								array_id_produto[contProdutoGrid] = $('#tabProdutos .'+contProdutoGrid+' .id_produto').text();
								array_qtde[contProdutoGrid] 	  = parseFloat($('#tabProdutos .'+contProdutoGrid+' .qtde').text());
								array_preco[contProdutoGrid] 	  = $('#tabProdutos .'+contProdutoGrid+' .preco').text();
								array_subTotal[contProdutoGrid]   = $('#tabProdutos .'+contProdutoGrid+' .subTotal').text();
									
								// auto incrementa o contador para os arrays 
								contProdutoGrid  += 1;

								// auto incrementa o contador que irá ser utilizado no php
								contProdutoGridValue += 1; 
							       
							    // subTotal recebe o valor do campo subTotal e acrescenta ao valor já existente
							    // caso tiver 
							    subTotal += parseFloat($('#subTotal').val());  

							    							    
							    // este campo recebe a soma de todos os subtotais de produtos
							    $("#subTotalFinal").val(subTotal.toFixed(2));
							        	
							    // adiciona o valor do subTotal também ao campo total
							    $("#total").val(subTotal.toFixed(2));


								// limpa o campo descricao do produto
								$('#descProduto').val("");

								// esconde a div com os campos de adicionar produto 
								$('#dadosProduto').hide();

								// limpa os campos de adicionar produto
								$('#qtde').val("");
								$('#preco').val("");
								$('#subTotal').val("");
							}	
						}	
					});
				}	
			});	
		}
	});


	// executa o metodo no momento que clica no botão salvar pedido
	$("#salvar").on('click', function()
	{
		// recebe o cliente do campo
		var cliente = $("#cliente").val();


		$.post(url+'pedido/validaCliente',{
			// envia o cliente para o valida cliente		 	
			cliente : cliente
		},function(data)
		{
			
			// se o cliente não existe no banco ou está inativo da a mensagem
			// se o cliente existe no banco cai no else para inserir o pedido
			// esse if também verifica se o campo cliente esta vazio
			if ((data == false) || (data[0].Nome == ""))
			{
				$( "#msg-valida-cliente" ).dialog({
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
			else if ((data != false) && (data[0].Nome != ""))
			{
				// recupera os valores dos input do fomulario
				var id_pedido         = $("#codigo").val();
				var id_pessoa         = $('#id_pessoa').val();
				var dataPedido        = $('#dataPedido').val();
				var dataEntrega       = $('#dataEntrega').val();
				var obs               = $('#obs').val();
				var desconto          = $('#desconto').val();
				var acrescimo         = $('#acrescimo').val();
				var total_bruto       = $('#subTotalFinal').val();
				var total             = $('#total').val();		
					
				
				// valida para não cadastrar pedido sem produto
				if ((id_produto == "") ||(id_produto == null))
				{
					$( "#msg-valida-produtoPedido" ).dialog(
					{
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
					// valida a data do pedido	
					if (dataPedido == "")
					{

						$( "#msg-valida-data-pedido" ).dialog({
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

						// envia dados para o php para cadastrar o pedido
						$.post(url+'pedido/dados_Pedido',
						{
						
							id_pedido  :id_pedido,

							contProdutoGridValue : contProdutoGridValue,	
							id_produto :array_id_produto,
							qtde       :array_qtde,
							preco      :array_preco,
							subTotal   :array_subTotal,
									 
							id_pessoa    :id_pessoa,        
							dataPedido   :dataPedido,
							dataEntrega  :dataEntrega,
							obs          :obs,
							desconto     :desconto,
							acrescimo    :acrescimo,
							total_bruto  :total_bruto,
							total        :total	 	
									  
						},function(data)
						{
									
							// verifica se foi alterado ou cadastrado para dar a mensagem
							if ((data == "") || (data == null)) 
							{
								$( "#msg_pedido_cadastrado" ).dialog({
							        modal: true,
							        buttons: 
							        {
								        Ok: function()
								        {
								        	$( this ).dialog( "close" );
								        }
								    }
								});

								// Depois de cadastrar o pedido, da a mensagem 
								// que o produto no estoque está acabando
								// a quantidade maxima para esse aviso é de 50
								$.post(url+'pedido/avisa_quantidade_estoque',
								{
									// passa o id dos produtos para pegar a quantidade
									// dos produtos em estoque e o contador para 
									// buscar tos os produtos cadastrados
									contProdutoGridValue : contProdutoGridValue,	
									id_produto :array_id_produto
											
								},function(data)
								{
									// percorre todas as quantidades para ver se tem algum produto
									// com menos de 50 unidades para dar a mensagem
									for (var i=0; i < contProdutoGridValue; i++) 
									{ 
										// se a quantidade do produto em estoque é menor ou igual a 50
										// da a mensagem
										console.log(data[i].Quantidade); 
										if (data[i].Quantidade <= 50)
										{
											$( "#msg-avisa_quantidade_estoque" ).dialog({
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
									}	
								});	
							}
							else if ((data != "") || (data != null))
							{
								$( "#msg_pedido_alterado" ).dialog({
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

							// fecha o modal após o cadastro 
						    $(".modalPedidos").dialog( "close" );
						        
						    // remove as linhas adicionadas na grid
          					$("#tabProdutos .linha_dados").remove();
						        
						    // limpa os campos
						    limpaInputs();
						        
						    // zera os contadores
						    contProdutoGrid = 0;
						    contProdutoGridValue = 0;	
						        
						})	
					}	
				}
			}
		});	
	});

	// executa o evento quando clica na linha da grid
	$('.pessoa_Fisica_Grid').on('click', 'tr', function (event) {
		
		//  remove o backgrownd na linha selecionada
		$(this).siblings().removeClass("LinhaSelecionadaGridProdutosPedidos");
		// coloca backgrownd na linha selecionada
	   	$(this).toggleClass("LinhaSelecionadaGridProdutosPedidos");
		
				
	});


	// abre  formulario para gerar a venda
	// metodo disparado no momento do click gerar vendas
	$('#btnGerarVendas').click(function()
	{
		// verifica se a linha está selecionada	
		if ($('.pessoa_Fisica_Grid tr').hasClass('LinhaSelecionadaGridProdutosPedidos')) 
		{
			
			// recupera o id do pedido da linha selecionada para preencher 
			// o formulario de alterar status sem filtração por jquery
			var idpedido = $(".LinhaSelecionadaGridProdutosPedidos #identificacaoPedido").val();

			// chama o metodo pegarDados para preencher o formulario
			// com os dados do id selecionado
			$.post(url+'pedido/pegarDados',{
				idpedido :idpedido
		  	
			},function(data){
				// preenche o formulario com o retorno do metodo pegarDados
				$("#pedidoVenda").val(data[0].idPedido);
				$("#clienteVenda").val(data[0].Nome);
				$('#stAtualVenda').val(data[0].Situacao);
				// a data da venda é sempre a data de hoje
				$("#dateVenda").val(hoje());
				$("#valorVenda").val(data[0].Total_Liquido);
		
			});	

			
			// recupera os valores da grid para preencher o formulário de venda
			// desde que tenha sido filtrado com o id via jquery
			$('#pedidoVenda').val($('.LinhaSelecionadaGridProdutosPedidos #idPed').text());
			$('#clienteVenda').val($('.LinhaSelecionadaGridProdutosPedidos #cli').text());
			$('#stAtualVenda').val($('.LinhaSelecionadaGridProdutosPedidos #state').text());
			$('#dateVenda').val($('.LinhaSelecionadaGridProdutosPedidos #datePedido').text());
			$('#valorVenda').val($('.LinhaSelecionadaGridProdutosPedidos #totalLiquido').text());

						
			// abre o modal de gerar venda			
			$('#modalGerarVenda').dialog({
				width : 900, 
	            height: 400,
	            modal:true
        	});
		}
		else
		{
			$( "#msg-valida-updateStatus" ).dialog({
				modal: true,
				buttons: 
				{
				    Ok: function() {
				       	$( this ).dialog( "close" );
				    }
				}
			});
			
		}	
	});
	

	// executa o metodo no momento do click do salvar venda do formulário
	$("#btnGerarVenda").click(function(){

		// recupera os valores
		var idPedido  = $("#pedidoVenda").val();
		var situacao  = $("#pesSituacaoVenda").val();
		var dataVenda = $("#dateVenda").val();

		// recupera o status atual da venda
		var stAtualVenda = $("#stAtualVenda").val();

		// valida situação atual da venda
		if (stAtualVenda == 'Cancelado')
		{

			$( "#msg-valida-st-cancelado" ).dialog({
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
		if (stAtualVenda == 'Aberto')
		{
			$( "#msg-valida-st-aberto" ).dialog({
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
		if (stAtualVenda == 'Faturado')
		{
			$( "#msg-valida-st-faturado" ).dialog({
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
		if (stAtualVenda == 'Pronto')
		{
			$( "#msg-valida-st-pronto" ).dialog({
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
			// pede confirmação para gerar venda de produto
			$( "#msg-confirm-gerar-venda" ).dialog({
	      		resizable: false,
	      		height:190,
	      		width:500,
	      		modal: true,
	      		buttons:
	      		{
	        		"Continuar": function() 
	        		{
	        			
	          		
	        			$.post(url+'pedido/gerarVenda',
						{
						  // envia os dados para o alterarStatus		 	
						  idPedido  : idPedido,
						  situacao  : situacao,
						  dataVenda : dataVenda
						},function(data)
						{
							$( "#msg-venda-gerada" ).dialog({
								modal: true,
								buttons: 
								{
							    	Ok: function()
							    	{
							       		$( this ).dialog( "close" );
							       		$('#msg-confirm-gerar-venda').dialog( "close" );
							       		$('#modalGerarVenda').dialog( "close" );
							       		
							    	}
								}
							});
						});


	        		},
	        		Cancelar : function()
	        		{
	          			$(this).dialog( "close" );
	          			$('#modalGerarVenda').dialog( "close" );
	         
	        		}
      			}
 			});	
 		}	
	});


	// metodo que é executado no momento em que clica no cancelar
	// no formulario de gerar venda
	$("#btnCancelarVenda").click(function(){

		$( "#msg-cancelar-gerar-venda" ).dialog({
      		resizable: false,
      		height:190,
      		width:500,
      		modal: true,
      		buttons: {
        		"Cancelar Venda": function() 
        		{
          			$(this).dialog( "close" );
          			$('#modalGerarVenda').dialog( "close" );
         
        		},
        		Continuar: function()
        		{
          			$( this ).dialog( "close" );
        		}
      		}
    	});
	});

	// executa o metodo no momento em que clica no botao de visualizar pedido
	$(".btnVisualizarPedido").click(function()
	{

		// verifica se a linha está selecionada	
		if ($('.pessoa_Fisica_Grid tr').hasClass('LinhaSelecionadaGridProdutosPedidos')) 
		{

			// recupera o id do pedido da linha selecionada 
			var idpedido = $(".LinhaSelecionadaGridProdutosPedidos #identificacaoPedido").val();
			
			// chama o metodo para preencher o formulario
			preencherFormPedidoVisualizar(idpedido);			
						
		}
		else
		{
			// da a mensagem de que nenhum pedido esta selecionado na grid
			// a mensagem é a mesma do update status por isso copiei o modal
			$( "#msg-valida-updateStatus" ).dialog({
				modal: true,
				buttons: 
				{
				    Ok: function() {
				       	$( this ).dialog( "close" );
				    }
				}
			});
			
		}
	});	


	// executa o metodo no momento em que clica no botao de visualizar pedido 
	// quando os dados foram preenchidos com jquery
	$(".btnVisualizarPedidoJquery").click(function()
	{

		// verifica se a linha está selecionada	
		if ($('.pessoa_Fisica_Grid tr').hasClass('LinhaSelecionadaGridProdutosPedidos')) 
		{

			// recupera o id da coluna da grid
			var idpedido = $("#idPed").text();
			
			// chama o metodo para preencher o formulario
			preencherFormPedidoVisualizar(idpedido);			
						
		}
		else
		{
			// da a mensagem de que nenhum pedido esta selecionado na grid
			// a mensagem é a mesma do update status por isso copiei o modal
			$( "#msg-valida-updateStatus" ).dialog({
				modal: true,
				buttons: 
				{
				    Ok: function() {
				       	$( this ).dialog( "close" );
				    }
				}
			});
			
		}
	});	

	

	// executa o metodo no momento em que clica no botao alterar status
	$("#btnAlterarStatus").click(function()
	{
		// verifica se a linha está selecionada	
		if ($('.pessoa_Fisica_Grid tr').hasClass('LinhaSelecionadaGridProdutosPedidos')) 
		{
			
			// recupera o id do pedido da linha selecionada para preencher 
			// o formulario de alterar status sem filtração por jquery
			var idpedido = $(".LinhaSelecionadaGridProdutosPedidos #identificacaoPedido").val();

			// chama o metodo pegarDados para preencher o formulario
			// com os dados do id selecionado
			$.post(url+'pedido/pegarDados',{
				idpedido :idpedido
		  	
			},function(data){
				// preenche o formulario com o retorno do metodo pegarDados
				$("#ped").val(data[0].idPedido);
				$("#clien").val(data[0].Nome);
				$('#stAtual').val(data[0].Situacao);

				// pega o dia, mes e ano do pedido para converter 
				// no formato brasileiro
				var ano_pedido = data[0].Data_Pedido.substr(0,4);
				var mes_pedido = data[0].Data_Pedido.substr(5,2);
				var dia_pedido = data[0].Data_Pedido.substr(8,2);

				var data_pedido = dia_pedido+"/"+mes_pedido+"/"+ano_pedido;

				$("#datePed").val(data_pedido);
				$("#valorPed").val(data[0].Total_Liquido);
		
			});	

			
			// recupera os valores da grid para preencher o formulário de alterar status
			// desde que tenha sido filtrado com o id via jquery
			$('#ped').val($('.LinhaSelecionadaGridProdutosPedidos #idPed').text());
			$('#clien').val($('.LinhaSelecionadaGridProdutosPedidos #cli').text());
			$('#stAtual').val($('.LinhaSelecionadaGridProdutosPedidos #state').text());
			$('#datePed').val($('.LinhaSelecionadaGridProdutosPedidos #datePedido').text());
			$('#valorPed').val($('.LinhaSelecionadaGridProdutosPedidos #totalLiquido').text());

						
			// abre o modal de alterar status			
			$('#modalUpdateStatusPedido').dialog({
				width : 900, 
	            height: 600,
	            modal:true
        	});
		}
		else
		{
			$( "#msg-valida-updateStatus" ).dialog({
				modal: true,
				buttons: 
				{
				    Ok: function() {
				       	$( this ).dialog( "close" );
				    }
				}
			});
			
		}	
	});

	// executa o metodo no momento do click do alterar status do formulário
	$("#btn-uptadeStatus").click(function(){
		var idPedido = $("#ped").val();
		var situacao = $("#pesSituacao").val();
		var motivo   = $("#motivo").val();
		var data_cancelamento = $("#data_cancelamento").val();

		// recupera o status atual
		var stAtual  = $("#stAtual").val();

		// valida para não modificar pedidos já faturados
		if (stAtual == "Faturado")
		{
			$( "#msg-valida-update-st-faturado" ).dialog({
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
		// valida para não modificar pedidos cancelados
		else if (stAtual == "Cancelado")
		{
			$( "#msg-valida-update-st-cancelado" ).dialog({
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

			// verifica se o status está sendo alterado para cancelado
			// para validar o campo motivo do cancelamento e data do cancelamento 
			if ((situacao == "Cancelado") && (motivo == "") || (data_cancelamento == ""))
			{
				$( "#msg_valida_motivo_data_cancelamento" ).dialog({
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
				$.post(url+'pedido/alteraStatus',
				{
					  // envia os dados para o alterarStatus		 	
					  idPedido : idPedido,
					  situacao : situacao,
					  motivo   : motivo,
					  data_cancelamento : data_cancelamento
				},function(data)
				{
					$( "#msg_status_alterado" ).dialog({
						modal: true,
						buttons: 
						{
						    Ok: function() 
						    {
						       	$( this ).dialog( "close" );
						       	$( '#modalUpdateStatusPedido' ).dialog( "close" );
						       	
							}
						}
					});
				})	
			}	
		}	
	});


	// metodo que é executado no momento em que clica no cancelar
	// no formulario de alterar status
	$("#btnCancelarUptadeStatus").click(function(){

		$( "#msg-cancelarUpdateStatus" ).dialog({
      		resizable: false,
      		height:190,
      		width:500,
      		modal: true,
      		buttons: {
        		"Cancelar Alteração de Status": function() 
        		{
          			$(this).dialog( "close" );
          			$('#modalUpdateStatusPedido').dialog( "close" );
         
        		},
        		Continuar: function()
        		{
          			$( this ).dialog( "close" );
        		}
      		}
    	});
	});
	

	

	


	// executa a função no momento em que se clica na linha da grid
	$('#tabProdutos').on('click', 'tr', function (event) {
		
		//  remove o backgrownd na linha sem seleção
		$(this).siblings().removeClass("LinhaSelecionadaGridProdutosPedidos");
		// coloca backgrownd na linha selecionada
    	$(this).toggleClass("LinhaSelecionadaGridProdutosPedidos");
			
	});

	// executa o metodo quando clicar no botão de alterar os produtos da grid
	$("#update_prod").on('click', function (event){

		// mostra o botao de editar produto
		$("#updateProdutoGrid").show();

		// esconde o botao de adicionar produto
		$("#addProdutoGrid").hide();

		// verifica se a linha clicada tem a classe de selecao
		if ($('#tabProdutos tr').hasClass('LinhaSelecionadaGridProdutosPedidos')) 
		{
			$("#id_posicao_array").val($(".LinhaSelecionadaGridProdutosPedidos "+contProdutoGrid).text());

			// preenche o campo id_produto para fazer a alteração
			$("#id_produto").val($(".LinhaSelecionadaGridProdutosPedidos .id_produto").text());  
						
			// preenche o campo de descrição do produto
			$('#descProduto').val($('.LinhaSelecionadaGridProdutosPedidos .descProduto').text());

			// recupera o valor da linha clicada e preenche os campos de adicionar produto
			$('#qtde').val($('.LinhaSelecionadaGridProdutosPedidos .qtde').text());
			$('#preco').val($('.LinhaSelecionadaGridProdutosPedidos .preco').text());
			$('#subTotal').val($('.LinhaSelecionadaGridProdutosPedidos .subTotal').text());
			
			// mostra a div com os campos de adicionar produto 
			$('#dadosProduto').show();
		}
		else
		{
			$( "#msg-selecione-pedido-alterar" ).dialog({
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
			
	});

	// executa o metodo no momento em que clica no botao alterar os produtos da grid
	$("#updateProdutoGrid").click(function()
	{


		// Captura a referência da tabela com id “minhaTabela”
		var table = document.getElementById("tabProdutos");
		// Captura a quantidade de linhas já existentes na tabela
		var numOfRows = table.rows.length;

		var qtde = parseFloat($('#qtde').val());
		// valida para não inserir produtos sem a quantidade e subtotal
		if ((qtde == "") || (qtde <= 0) || ($("#subTotal").val() == "") ||
		($("#subTotal").val() <= 0.00))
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
				// de inserir na grid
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

					// recupera o id do produto do input hidden
					var id_do_produto = $("#id_produto").val();
					// Valida para não cadastrar pedido com produto 
					// que não tem em estoque 
					$.post(url+'pedido/valida_ProdutoEstoque',
					{
						// passa o id do produto para pegar a quantidade
						// do produto em estoque
						id_produto :id_do_produto
					
							
					},function(data)
					{

						// verifica se a quantidade do produto do pedido 
						// é superior a quantidade em estoque
						var quantidade_estoque = parseFloat($("#qtde").val()); 
						
						if (quantidade_estoque > data[0].Quantidade)
						{
							$( "#msg-valida-produto-estoque" ).dialog({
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
							// essa variável irá ser utilizada para não cadastrar produtos repetidos na grid
							// não se pode cadastrar produtos repetidos na grid porque se não fura a validação
							// de estoque dos produtos
							// aqui ela recebe o id do produto que estão tentando
							// cadastrar na grid, ele está no input hidden id_produto
							var validaProdutos_Repetidos = $("#id_produto").val();

							// pega o id do produto selecionado na grid
							var idProdutoSelecionado = $(".LinhaSelecionadaGridProdutosPedidos .id_produto").text();
							

							// verificaProdutos_Repetidos por default recebe falso
							var verificaProdutos_Repetidos = false; 
							
														
							// para alterar produto da grid, o produto do input deve ser o mesmo do produto
							// selecionado na grid ou diferente de todos já adicionados a grid
							// ou seja para dar a mensagem de validação
							// o id do produto do input deve ser diferente de todos já adicionados a grid
							// com excessão do produto selecionado

							// esse laço percorre todos os produtos já adicionados
							// verificando se algum deles é igual o produto do input
							for (var i = 0; i < contProdutoGrid; i++)
							{
								// só irá entrar nesse if se o produto do input for igual a algum
								// produto já adicionado na grid
								if (validaProdutos_Repetidos == array_id_produto[i])
								{
									// se algum produto adicionado na grid for igual 
									// ao produto do input, ele verifica se o mesmo é diferente
									// do produto selecionado, se for irá ser produto repetido na grid
									// neste caso o verificaProdutos_Repetidos se torna verdadeiro 
									if (validaProdutos_Repetidos != idProdutoSelecionado)
									{
										
										verificaProdutos_Repetidos = true; 
									}
								}
								
							}
							if (verificaProdutos_Repetidos == true)
							{
								$( "#msg-valida-produto-repetido" ).dialog({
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
								// essa variavel pega o subTotal da linha selecionada antes de alterar os valores
								// da grid, ou seja ela pega o valor do subTotal antes de alterar os valores
								// ela servira para fazer a diferença quando o usuário alterar os valores da grid
								// a diferença sera utilizada para aumentar ou diminuir a variavel subTotal
								var subTotalPreco_Anterior_Update  = $('.LinhaSelecionadaGridProdutosPedidos .subTotal').text();


								// recupera os valores dos input e altera nos valores da grid produto
								$('.LinhaSelecionadaGridProdutosPedidos .id_produto').text($("#id_produto").val());
								$('.LinhaSelecionadaGridProdutosPedidos .descProduto').text($('#descProduto').val());
								$('.LinhaSelecionadaGridProdutosPedidos .qtde').text($('#qtde').val());
								$('.LinhaSelecionadaGridProdutosPedidos .preco').text($('#preco').val());
								$('.LinhaSelecionadaGridProdutosPedidos .subTotal').text($('#subTotal').val());


								// recupera a posição do array do produto para poder ser alterado
								var posicao_array_produto = $('.LinhaSelecionadaGridProdutosPedidos .identificador').text();
								
								// passa os valores dos input para o array do produto 
								// na posição correta /selecionada na grid
								array_id_produto[posicao_array_produto] = $('#id_produto').val();
								array_qtde[posicao_array_produto] 	    = parseFloat($('#qtde').val());
								array_preco[posicao_array_produto] 	    = $('#preco').val();
								array_subTotal[posicao_array_produto]   = $('#subTotal').val();

								// essa variavel pega o valor do subTotal do campo update
								// ou seja ela irá pegar o novo valor que sera alterado na grid
								// também tem o proposito de obter a diferença na alteração
								var subTotalCampoUpdate = parseFloat($('#subTotal').val());

								// caso o usuário altere o valor do subTotal para mais
								// a variavel subTotal que preenche o campo subTotal
								// recebera o acréscimo da diferença da alteração
								if (subTotalPreco_Anterior_Update < subTotalCampoUpdate) 
								{
									var diferenca =  subTotalCampoUpdate - subTotalPreco_Anterior_Update;
									subTotal += diferenca;
								}
								// caso o usuário altere o valor do subTotal para menos
								// a variavel subTotal que preenche o campo subTotal
								// recebera a subtração da diferença da alteração 
								else if (subTotalPreco_Anterior_Update > subTotalCampoUpdate)
								{
									var diferenca =  subTotalPreco_Anterior_Update - subTotalCampoUpdate;
									subTotal -= diferenca;
								}	
								
								
								/// declaração da variavel que vai auto incrementar o subtotal
								// para alterar o input subTotal
								var subTotalUpdate = 0;
								// para cada linha da tabela o subTotalUpdate recebe a 
								// soma de todos os subTotais atualizados da grid
								$('#tabProdutos .linha_dados .subTotal').each(function()
								{
								  	subTotalUpdate += parseFloat($(this).html());
								});
								
								subTotalUpdate.toFixed(2);
								
								// passo para subTotalFinal pois a subTotalUpdate é zerada
								// toda vez que clica em alterar
								subTotalFinal = subTotalUpdate;
								subTotalFinal.toFixed(2);						
								// passa o valor da soma de todos os subTotal da tabela
								// para o campo subtotalFinal  
								$('#subTotalFinal').val(subTotalFinal); 

								// passa o valor de subTotalFinal para o campo total
								$('#total').val($('#subTotalFinal').val());

								// limpa os campos de adicionar produto
								$('#descProduto').val("");
								$('#qtde').val("");
								$('#preco').val("");
								$('#subTotal').val("");

								// esconde a div de dados do produto
								$("#dadosProduto").hide();

								// esconde o botao de alterar produto 
								$("#updateProdutoGrid").hide();

								// mostra o botão de adicionar produto
								$("#addProdutoGrid").show();
	
							}	
						}	
					});
				}	
			});	
		}
	});								



		


	// mostra a grid de dados dos produtos quando clica no botão itens adicionados
	$('#btn-itens-add').click(function(){
		$('#gridProdutos').slideDown('');
	});

	// executa esse metodo quando clicar no cancelar
	$('.cancelarPedido').click(function(){
		
		$( "#msg-cancelar-pedido" ).dialog({
      		resizable: false,
      		height:200,
      		width:500,
      		modal: true,
      		buttons: {
        		"Cancelar ou Sair do Pedido": function() 
        		{
          			$(this).dialog( "close" );
          			// fecha o modal após o cadastro 
					$(".modalPedidos").dialog( "close" );

					$(".cancelarPedido").text("Cancelar");
					
						        
					// remove as linhas adicionadas na grid
          			$("#tabProdutos .linha_dados").remove();
						        
					// limpa os campos
					limpaInputs();

					
					// mostra os campos escondidos
					$('#dadosProduto').slideUp('slow');

					// esconde o botao de editar produto
					$("#updateProdutoGrid").hide();

					// mostra o botao de adicionar produto
					$("#addProdutoGrid").show();

					// esconde a grid de produtos
					$('#gridProdutos').slideUp('');
						        
					// zera os contadores
					contProdutoGrid = 0;
					contProdutoGridValue = 0;	

					         
        		},
        		Continuar: function()
        		{
          			$( this ).dialog( "close" );
        		}
      		}
    	});
	
	});

	// coloca as mascaras de dinheiro nos campos de desconto e acrscimo 
    $("#desconto").maskMoney({decimal:"."});
    $("#acrescimo").maskMoney({decimal:"."});
	

	// carrega o date picker em português
    $("#dataPedido").datepicker({
        dateFormat: 'dd/mm/yy',
        dayNames: ['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'],
        dayNamesMin: ['D','S','T','Q','Q','S','S','D'],
        dayNamesShort: ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb','Dom'],
        monthNames: ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'],
        monthNamesShort: ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        nextText: 'Próximo',
        prevText: 'Anterior'
    });

    $("#dataEntrega").datepicker({
        dateFormat: 'dd/mm/yy',
        dayNames: ['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'],
        dayNamesMin: ['D','S','T','Q','Q','S','S','D'],
        dayNamesShort: ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb','Dom'],
        monthNames: ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'],
        monthNamesShort: ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        nextText: 'Próximo',
        prevText: 'Anterior'
    });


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

    $("#data_cancelamento").datepicker({
        dateFormat: 'dd/mm/yy',
        dayNames: ['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'],
        dayNamesMin: ['D','S','T','Q','Q','S','S','D'],
        dayNamesShort: ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb','Dom'],
        monthNames: ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'],
        monthNamesShort: ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        nextText: 'Próximo',
        prevText: 'Anterior'
    });

});




// metodo que busca dados e faz o autocomplete do nome do cliente do formulario
function auto_cliente(campo, evento)
{

	var cliente = $('#cliente').val();
	
	// envia dados do input para o php
	$.post(url+'cliente/pegarNomeCliente',
	{
	    cliente :cliente
		  
	},function(data){
		// monta a estrutura para o autocomplete, passando o nome cliente 
			
		var dados = [
						data[0].Nome
					];

		// executa o autocomplete 			
		$('#cliente').autocomplete({
			source:dados
			
		});

		// seleciona automatico o primeiro item da lista
		$( "#cliente" ).autocomplete({
		  	autoFocus: true
		});

		// preencher o id da pessoa no formulário 
		$("#id_pessoa").val(data[0].idPessoa);

	})		
}

// metodo que busca dados e faz o autocomplete do nome do cliente do campo de busca
function auto_cliente_pes(campo, evento)
{

	var cliente = $('#pesCliente').val();
	
	// envia dados do input para o php
	$.post(url+'cliente/pegarNomeCliente',{
		cliente :cliente
		  
	},function(data){
		// monta a estrutura para o autocomplete, passando o nome cliente 
			
		var dados = [
						data[0].Nome
					];

		// executa o autocomplete 			
		$('#pesCliente').autocomplete({
			source:dados
			
		});

		// seleciona automatico o primeiro item da lista
		$( "#pesCliente" ).autocomplete({
		  	autoFocus: true
		});
			
	})		
}


// metodo que busca dados e faz o autocomplete na descricao produto
function auto_produto()
{
	var descProduto = $('#descProduto').val();
	
	// envia dados do input para o php
	$.post(url+'pedido/pegarProdutos',
	{
		produto :descProduto
		  
	},function(data){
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

	})		
}

// metodo para buscar os pedidos de acordo com o id digitado
function auto_pedido_idPedido(campo, evento)
{
	var idPedido = $("#pesIdPedido").val();

	// metodo para pegar o pedido de acordo com o que o usuario digitar
	$.post(url+'pedido/getPedidoId',{
		idPedido :idPedido
		  
	},function(dataPedido)
	{
				
    	// os ids se referem aos ids das colunas da tabela
    	
    	$("#idPed").text(dataPedido[0].idPedido);
		$("#cli").text(dataPedido[0].Nome);

		// pega o dia, mes e ano do pedido para converter 
		// no formato brasileiro
		var ano_pedido = dataPedido[0].Data_Pedido.substr(0,4);
		var mes_pedido = dataPedido[0].Data_Pedido.substr(5,2);
		var dia_pedido = dataPedido[0].Data_Pedido.substr(8,2);

		var data_pedido = dia_pedido+"/"+mes_pedido+"/"+ano_pedido;
		
		$("#datePedido").text(data_pedido);
		$("#state").text(dataPedido[0].Situacao);
		$("#totalBruto").text(dataPedido[0].Total_Bruto);
		$("#totalLiquido").text(dataPedido[0].Total_Liquido);

		 // preenche o id do pedido no input hidden da view
        $("#input_idPedido").val(dataPedido[0].idPedido);
		
					
	});	
		// esconde o botão de visualizar pedido sql e mostra o jquery
		$(".btnVisualizarPedido").hide();
		$(".btnVisualizarPedidoJquery").show();

		// esconde a lista de pedidos SQL
		$("#dadosSQL").hide();

		// mostra a lista preenchida com jquery	
		$("#dadosJquery").show();	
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
				$("#preco").val(data[0].Preco_venda);
				// preenche o id do produto no input hidden
				$("#id_produto").val(data[0].idProduto);

				// mostra os campos escondidos
				$('#dadosProduto').slideDown('slow');
			}	
			
		})	
	}
}

/*function click_event(campo, event)
{
	// se clicar no input e estive vazaio gera mensagem 
	if($('#descProduto').val() != "")
	{
		$("#mensagem").dialog();
	}	
}*/


// faz o calculo do sub Total 
function resSubTotal()
{
	var quantidade = $("#qtde").val();
	var preco      = $("#preco").val();

	var subTotal   = quantidade *  preco;

	// formata com duas casas decimais
	subTotal = subTotal.toFixed(2);

	$("#subTotal").val(subTotal);
}

// adiciona o desconto para o campo total
function addDesconto(campo, event)
{
	
	var desconto = parseFloat($('#desconto').val()) ;
	var total    = parseFloat($('#total').val());
	
	// valida para o usuario nao colocar mais desconto do que o valor total do pedido
	if (desconto >= total) 
	{
		$("#msg-validacao-desconto").dialog({
			modal: true,
			buttons: 
			{
			    Ok: function() 
			    {
			        $( this ).dialog( "close" );
			    }
			}
		});
		$('#desconto').focus();
		$('#desconto').val(0);
		
	}
	else if (desconto < total)
	{
		total = total - desconto;
        total = total.toFixed(2);
		$("#total").val(total);
	}	

	
}

// adiciona acrescimo para o campo total
function addAcrescimo(campo, event)
{

	var acrescimo = parseFloat($('#acrescimo').val());
	var total     = parseFloat($('#total').val());


	// valida para o usuario nao colocar um acrescimo negativo
	if (acrescimo < 0) 
	{
		$("#msg-validacao-acrescimo").dialog({
			modal: true,
			buttons: 
			{
			    Ok: function() 
			    {
			        $(this).dialog("close");
			    }
			}
		});
		$('#acrescimo').focus();
		$('#acrescimo').val(0);
		
	}
	else 
	{
		total = total + acrescimo;
		total = total.toFixed(2);
		$("#total").val(total);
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


// valida a data do pedido para não ser inferior a data atual
function valida_dataPedido()
{
	
	var data_pedido = $("#dataPedido").val();
	
	if (data_pedido < hoje()) 
	{
		$("#msg-valida-dataPedido").dialog({
			modal: true,
			buttons: 
			{
		    	Ok: function() 
		    	{
		        	$(this).dialog("close");
		    	}
			}
		});
	
		$('#dataPedido').focus();
		$("#dataPedido").val("");

	}
}


// valida a data de entrega para não ser inferior a data do pedido
function valida_dataEntrega()
{

	/* função comentada pois quando coloco data do mes seguinte 
	mas com dia menor do que o da data atual ele valida incorretamente
	var data_pedido  = $("#dataPedido").val();
	var data_entrega = $("#dataEntrega").val();

	console.log(data_entrega);
	if (data_entrega < data_pedido)
	{
		$("#msg-valida-dataEntrega").dialog({
			modal: true,
			buttons: 
			{
		    	Ok: function() 
		    	{
		        	$(this).dialog("close");
		    	}
			}
		});
	
		$('#dataEntrega').focus();
		$("#dataEntrega").val("");


	}*/
}

// executa a função quando altera o valor do status no dropdown alterar status
function verifica_status_cancelado()
{
	// recupera o valor do dropdown
	var status = $("#pesSituacao").val();
	// verifica se o status está como cancelado para mostrar a div de motivo de
	// cancelamento
	if (status == "Cancelado")
	{
		$("#divMotivo").show();
	}
	else
	{
		$("#divMotivo").hide();
	}	
}


function limpaInputs()
{
	$("#codigo").val("");
	$("#cliente").val("");
	$("#dataPedido").val("");
	$("#dataEntrega").val("");
	$("#obs").val("");
	$("#descProduto").val("");
	$("#qtde").val("");
	$("#preco").val("");
	$("#subTotal").val("");
	$("#subTotalFinal").val("");
	$("#desconto").val("");
	$("#acrescimo").val("");
	$("#total").val("");

	// remove os valores das colunas da tabela
	$('#tabProdutos .id_produto').text("");
	$('#tabProdutos .descProduto').text("");
	$('#tabProdutos .qtde').text("");
	$('#tabProdutos .preco').text("");
	$('#tabProdutos .subTotal').text("");
	 
}



