// variável global que irá armazenar a parte absoluta do caminho (que não muda)
// para endereçar os post via ajax 
// isso evita que o javascript pare de funcionar quando clicar no botão buscar
url = "/gessodoisirmaos/";

window.onload = function()
{
	// inicia escondendo o input de pessoa juridica
	$('#pesClienteJuridica').hide();

    // inicia mostrando pessoas fisicas
	$('.pessoa_Juridica_Grid').hide();

	// esconde as grid até que selecione entre pesso fisica e juridica no radio button
	$('.pessoa_Juridica_Grid').hide();
	$('.pessoa_Fisica_Grid').hide();

	// esconde a div de dados que será alimentada 
	// com a consulta sql e preenchida com jquery
	$('#dadosJQuery').hide();
	$('#dadosJQueryJ').hide();

	// esconde o modal do formulario
	$(".modalCliente").hide();

	// esconde as divs de mnsagens
	$("#msg_cliente_cadastrado").hide();
	$("#msg_cliente_alterado").hide();
	$("#msg-cancelar-cadCliente").hide();

	$("#msg_valida_inputsForm").hide();
    $("#msg_valida_inputPessoa").hide();

    $("#msg_valida_bairro").hide();
    $("#msg_valida_cidade").hide();
     $("#msg_valida_qtde_telefones").hide();
		
}


	// metodo para preencher o formulario de pessoa fisica para alterar
	function preencherFormPessoaFisicaAlterar(idpessoa, tipoPessoa)
	{
		
		// chama o metodo pegarDadosPessoaFisica do controller cliente
		// passando via post o valor de idpessoa
		$.post('cliente/pegarDadosPessoaFisica',{
			pessoa :idpessoa
		  
		},function(data){

			
			// o parametro data recebe o retorno do json do metodo pegarDadosPessoaFisica
				
			// if para verificar se esta alterando uma pessoa fisica 
			// ou juridica para marcar o seu radio button 
			
			if (tipoPessoa == 'Pessoa Física')
			{
				
				$("#pessoaFisica").attr("checked",true);
				$('#pessoaFisica').get(0).checked=true;
			}
			else if (tipoPessoa == 'Pessoa Juridica')
			{
				$("#pessoaJuridica").attr("checked",true);
				$('#pessoaJuridica').get(0).checked=true;
			}

			// escondendo os radio button para impedir o usuário de alterar
			// uma pessoa fisica para juridica e vice e verda
			$("#pessoaFisica").hide();
			$("#pessoaJuridica").hide();

			// verifica o tipo de pessoa para mostrar ou esconder dados
			// detalhe essa estrutura também está no cadastroCliente.js
			// estudar uma maneira de executar isso sem repetir código 
			if ($('#pessoaFisica').prop('checked')) {
	            $('#pessoa_Fisica').show();
	            $('#pessoa_Juridica').hide();
	            

	            // esconde os dados do conjugue caso o cliente não seja casado
	            $('#conjugue').hide();
	            $('#dataNascConj').hide();
	            $('#conj_label').hide();
	            $('#dataConj_label').hide();
	           
	           
	        } else if ($('#pessoaJuridica').prop('checked')){
	            $('#pessoa_Fisica').hide();
	            $('#pessoa_Juridica').show();
	           
	        }


			// if para preencher o campo ativo 
			if (data[0].ativo == 'Ativo') 
			{
				
				$('#ativo').attr("checked",true);
				$('#ativo').get(0).checked=true;
			}
			else if(data[0].ativo == 'Não Ativo')
			{
				$('#naoAtivo').attr("checked",true);
				$('#naoAtivo').get(0).checked=true;
			}	

			// if para preencher o campo genero 
			
			if (data[0].genero == 'Masculino') 
			{
				$('#masculino').attr("checked",true);
				$('#masculino').get(0).checked=true;
			}
			else if(data[0].genero == 'Feminino')
			{
				$('#feminino').attr("checked",true);
				$('#feminino').get(0).checked=true;
			}

			

			// peenche o formulario com os dados do cliente
			$('#codigo').val(idpessoa);
			$('#cliente').val(data[0].nome);

			// pega o dia, mes e ano do cadastro para converter 
			// no formato brasileiro
			var ano_cadastro = data[0].data_cadastro.substr(0,4);
			var mes_cadastro = data[0].data_cadastro.substr(5,2);
			var dia_cadastro = data[0].data_cadastro.substr(8,2);

			var data_cadastro = dia_cadastro+"/"+mes_cadastro+"/"+ano_cadastro;

			$('#dataCad').val(data_cadastro);

			$('#CPF').val(data[0].cpf);
			$('#RG').val(data[0].rg);
			
			// pega o dia, mes e ano do nascimento para converter 
			// no formato brasileiro
			var ano_nascimento = data[0].data_nascimento.substr(0,4);
			var mes_nascimento = data[0].data_nascimento.substr(5,2);
			var dia_nascimento = data[0].data_nascimento.substr(8,2);

			var data_nascimento = dia_nascimento+"/"+mes_nascimento+"/"+ano_nascimento;

			$('#dataNasc').val(data_nascimento);

			$('#observacao').val(data[0].observacao);
			$('#telefone1').val(data[0].telefone1);
			$('#telefone2').val(data[0].telefone2);
			$('#telefone3').val(data[0].telefone3);
			$('#telefone4').val(data[0].telefone4);
			$('#telefone5').val(data[0].telefone5);
			$('#Contato1').val(data[0].contato1);
			$('#Contato2').val(data[0].contato2);
			$('#Contato3').val(data[0].contato3);
			$('#Contato4').val(data[0].contato4);
			$('#Contato5').val(data[0].contato5);
			$('#endereco').val(data[0].endereco);
			$('#complemento').val(data[0].complemento);
			$('#referencia').val(data[0].referencia);
			$('#cep').val(data[0].cep);	
			$('#email').val(data[0].email);
			$('#conjugue').val(data[0].conjugue);

			
			$('#estadoCivil').val(data[0].estado_civil).attr("selected", "selected");
			// verifica se é casado para mostrar os dados do conjugue
			if (data[0].estado_civil == "Casado")
			{
				// mostra os dados do conjugue caso o cliente não seja casado
            	$('#conjugue').show();
            	$('#conj_label').show();
			}
			else
			{
				// esconde os dados do conjugue caso o cliente não seja casado
            	$('#conjugue').hide();
            	$('#conj_label').hide();
			}
					 
		})

		// metodo para abrir o formulario
		$('.modalCliente').dialog({
			width : 1100, 
            height:700,
            modal:true
        });

	}

	// metodo para preencher o formulario de pessoa juridica para alterar
	function preencherFormPessoaJuridicaAlterar(idpessoaJuridica, tipoPessoa)
	{
		
		// chama o metodo pegarDadosPessoaJuridica do controller cliente
		// passando via post o valor de idpessoa
		$.post('cliente/pegarDadosPessoaJuridica',{
			pessoaJuridica :idpessoaJuridica
		  
		},function(data){
			
			// o parametro data recebe o retorno do json do metodo pegarDadosPessoaJuridica
				
			// if para verificar se esta alterando uma pessoa fisica 
			// ou juridica para marcar o seu radio button 
			if (tipoPessoa == 'Pessoa Física')
			{
				$("#pessoaFisica").attr("checked",true);
				$('#pessoaFisica').get(0).checked=true;
			}
			else if (tipoPessoa == 'Pessoa Juridica')
			{
				$("#pessoaJuridica").attr("checked",true);
				$('#pessoaJuridica').get(0).checked=true;
			}

			// escondendo os radio button para impedir o usuário de alterar
			// uma pessoa fisica para juridica e vice e verda
			$("#pessoaFisica").hide();
			$("#pessoaJuridica").hide();


			// verifica o tipo de pessoa para mostrar ou esconder dados
			// detalhe essa estrutura também está no cadastroCliente.js
			// estudar uma maneira de executar isso sem repetir código 
			if ($('#pessoaFisica').prop('checked')) {
	            $('#pessoa_Fisica').show();
	            $('#pessoa_Juridica').hide();
	            

	            // esconde os dados do conjugue caso o cliente não seja casado
	            $('#conjugue').hide();
	            $('#dataNascConj').hide();
	            $('#conj_label').hide();
	            $('#dataConj_label').hide();
	           
	           
	        } else if ($('#pessoaJuridica').prop('checked')){
	            $('#pessoa_Fisica').hide();
	            $('#pessoa_Juridica').show();
	           
	        }


			// if para preencher o campo ativo 
			
			if (data[0].ativo == 'Ativo') 
			{
				$('#ativo').attr("checked",true);
				$('#ativo').get(0).checked=true;
			}
			else if(data[0].ativo == 'Não Ativo')
			{
				$('#naoAtivo').attr("checked",true);
				$('#naoAtivo').get(0).checked=true;
			}	

			
			// peenche o formulario com os dados do cliente
			$('#codigo').val(idpessoaJuridica);
			$('#cliente').val(data[0].nome);
			
			// pega o dia, mes e ano do cadastro para converter 
			// no formato brasileiro
			var ano_cadastro = data[0].data_cadastro.substr(0,4);
			var mes_cadastro = data[0].data_cadastro.substr(5,2);
			var dia_cadastro = data[0].data_cadastro.substr(8,2);

			var data_cadastro = dia_cadastro+"/"+mes_cadastro+"/"+ano_cadastro;

			$('#dataCad').val(data_cadastro);

			$('#CNPJ').val(data[0].cnpj);
			$('#razaoSocial').val(data[0].razao_social);
			$('#inscricaoEstadual').val(data[0].inscricao_estadual);
			$('#observacao').val(data[0].observacao);
			$('#telefone1').val(data[0].telefone1);
			$('#telefone2').val(data[0].telefone2);
			$('#telefone3').val(data[0].telefone3);
			$('#telefone4').val(data[0].telefone4);
			$('#telefone5').val(data[0].telefone5);
			$('#Contato1').val(data[0].contato1);
			$('#Contato2').val(data[0].contato2);
			$('#Contato3').val(data[0].contato3);
			$('#Contato4').val(data[0].contato4);
			$('#Contato5').val(data[0].contato5);	
			$('#endereco').val(data[0].endereco);
			$('#complemento').val(data[0].complemento);
			$('#referencia').val(data[0].referencia);
			$('#cep').val(data[0].cep);	
			$('#email').val(data[0].email);
			
					 
		})

		// metodo para abrir o formulario
		$('.modalCliente').dialog({
			width : 1100, 
            height:700,
            modal:true
        });


	}

// metodo para pegar os bairros da cidade selecionada no dropdown
// e preencher no input de bairro
// é disparado no momento em que muda o valor do input cidade
function get_cidades_input()
{
	// limpa os dados do dropdown antes de inserir novos dados
	$("#bairro").html("<option value=''></option>");

	// recupera o id da cidade do dropdown
	var idcidade = $("#cidade").val();
	
	// chama o metodo que traz o nome e o id do bairro
	// passando o idcidade 
	$.post('bairro/getBairroFormCliente',
	{
		idcidade : idcidade
	},function(data)
	{
		// essa função é semelhante ao foreach do php
		// pega um array de objeto, passa para o parametro
		// obj, pelo obj você pode acessar os atributos de cada objeto
		$.each(data, function(i,obj)
        {
        	// adiciona os valores no dropdown 
            $("#bairro").append($('<option value="'+obj.idBairro+'">'+obj.Bairro+'</option>'));
        });
	});	
}


$(document).ready(function(){

	//Executar o metodo no momento que o usuário clicar em alterar
	$(".btnEditarPessoaFisica").click(function(){
		// cria o proprio elemento como object js
		var el = $(this);
		// recebe do elemento o atributo de idpessoa
		var idpessoa = el.attr("idpessoa");

		// recebe o tipo de pessoa 
		var el = $(this);
		var tipoPessoa = el.attr("pessoa");
		
		// chama o metodo que irá preencher o formulario da pessoa fisica
		preencherFormPessoaFisicaAlterar(idpessoa, tipoPessoa);
        
	});

	// executa o metodo no momento em que o usuário clicar em alterar
	// desde que a grid tenha sido preenchida com jquery
	// ou seja quando o usuário filtra os dados 
	$(".btnEditarPessoaFisicaJquery").click(function(){
		// recupera o id pessoa da coluna da grid
		var idpessoa = $("#idPersona").text();

		// recebe o tipo de pessoa 
		var el = $(this);
		var tipoPessoa = el.attr("pessoa");
		
		// chama o metodo que irá preencher o formulario da pessoa fisica
		preencherFormPessoaFisicaAlterar(idpessoa, tipoPessoa);
	});


    //Executar o metodo no momento que o usuário clicar em alterar
	$(".btnEditarPessoaJuridica").click(function(){
		// cria o proprio elemento como object js
		var el = $(this);
		// recebe do elemento o atributo de idpessoa
		var idpessoaJuridica = el.attr("idpessoaJuridica");

		// recebe o tipo de pessoa 
		var el = $(this);
		var tipoPessoa = el.attr("pessoaJuridica");

		// chama o metodo que irá preencher o formulario da pessoa juridica
		preencherFormPessoaJuridicaAlterar(idpessoaJuridica, tipoPessoa);
		        
	});

	// executa o metodo no momento em que o usuário clicar em alterar
	// desde que a grid tenha sido preenchida com jquery
	// ou seja quando o usuário filtra os dados 
	$(".btnEditarPessoaJuridicaJquery").click(function(){
		// recupera o id pessoa da coluna da grid
		var idpessoaJuridica = $("#idPersonaJuridica").text();

		// recebe o tipo de pessoa 
		var el = $(this);
		var tipoPessoa = el.attr("pessoaJuridica");
		
		// chama o metodo que irá preencher o formulario da pessoa juridica
		preencherFormPessoaJuridicaAlterar(idpessoaJuridica, tipoPessoa);
	});

	// executa esse método quando clica no botão adicionar
	$("#btnAdicionar").click(function()
	{
	
		// valida para não abrir o formulário sem bairros cadastrados
	    $.post('cliente/getBairroValidaForm',
	    {

	    },function(data)
	    {
	    	if (data == false)
	    	{
	    		$( "#msg_valida_bairro" ).dialog({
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
	    		 	 	// abre o modal do formulário quando o usuário clica em adicionar
						// desde que tenha cidades e bairros cadastrados
						$('.modalCliente').dialog({
							width : 1100, 
					        height:700,
					        modal:true
					    });

					    // mostra o input radio de pessoa fisica e juridica 
						// caso ele esteja escondido
						$("#pessoaFisica").show();
						$("#pessoaJuridica").show();
				
	    		 	}			

	    		});		
	    	}	
	    });	
	});
	
		
	// faz o efeito de aparecer dados de pessoa física ou juridica conforme o radio selecionado
	$('.pessoa_grid').change(function() {

	    if ($('#pessoaFisica_Grid').prop('checked')) {
	    	// limpa a paginação de pessoa juridica antes de colocar a de fisica
	    	$('#green2').hide();

	    	// esconde o input de pessoa juridica e mostra o de pessoa fisica
	    	$('#pesClienteFisica').show();
	    	$('#pesClienteJuridica').hide();
	    	
	    	// se clicar em pessoa fisica esconde pessoa juridica
	    	// e os dados populados pelo jquery	
	        
	        $('.pessoa_Fisica_Grid').show();
	        $('#dadosJQuery').hide();
	        $('.pessoa_Juridica_Grid').hide();
	        $('#dadosJQueryJ').hide();


	        // metodo para pegar o total de linhas na tabela pessoa fisica
			// para passar  para o totalrecords para listar todas pessoas fisicas cadastradas
			$.post('cliente/getPessoaFisicaLinhas',
			{

			},function(linhas)
			{
				if (linhas != false)
				{
					// faz aparecer o paginator se tiver escondido
					$('#green').show();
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
			    }        
			});	

	        
	    } else {
	    	// limpa a paginação de pessoa fisica antes de colocar a de juridica
	    	$('#green').hide();

	    	$('#pesClienteFisica').hide();
	    	$('#pesClienteJuridica').show();


	    	$('.pessoa_Juridica_Grid').show();
	    	$('#dadosJQuery').hide();
	        $('.pessoa_Fisica_Grid').hide();


	        // metodo para pegar o total de linhas na tabela pessoa fisica
			// para passar  para o totalrecords para listar todas pessoas juridicas cadastradas
			$.post('cliente/getPessoaJuridicaLinhas',
			{

			},function(linhas2)
			{
				if (linhas2 != false)
				{

					// faz aparecer o paginator se tiver escondido
					$('#green2').show();
					 // os parametros totalrecords e recorperpage tem que receber o dobro
					 // do valor desejado não sei porque
					 linhas2 = linhas2 * 2;
					// smartpaginator
					$('#red-contents').css('display', 'none');
			            $('#black-contents').css('display', 'none');
			            $('ul li').click(function () {
			                $('#red-contents').css('display', 'none');
			                $('#green-contents2').css('display', 'none');
			                $('#black-contents').css('display', 'none');
			                if ($(this).attr('id') == '1') $('#red-contents').css('display', '');
			                if ($(this).attr('id') == '2') $('#green-contents').css('display', '');
			                if ($(this).attr('id') == '3') $('#black-contents').css('display', '');
			            });
			            console.log(linhas2);
			            $('#green2').smartpaginator({ totalrecords: linhas2, recordsperpage: 20, length: 4,  datacontainer: 'mt2', dataelement: 'tr',  next: 'Next', prev: 'Prev', first: 'First', last: 'Last', theme: 'green' , controlsalways: true, onchange: function (newPage) {
			                $('#r').html('Page # ' + newPage);
			            }});

			            $('#black').smartpaginator({ totalrecords: 5, recordsperpage: 10, datacontainer: 'divs', dataelement: 'div', initval: 0, next: 'Next', prev: 'Prev', first: 'First', last: 'Last', theme: 'black' });

			            $('#red').smartpaginator({ totalrecords: 32, recordsperpage: 10, length: 4, next: 'Next', prev: 'Prev', first: 'First', last: 'Last', theme: 'red', controlsalways: true, onchange: function (newPage) {
			                $('#r').html('Page # ' + newPage);
			            }
			    	});
				}
			});	
	       
	    }
	});


	// executa esse metodo quando clicar no cancelar
	$('.cancelarCliente').click(function(){
		
		$( "#msg-cancelar-cadCliente" ).dialog({
      		resizable: false,
      		height:140,
      		width:500,
      		modal: true,
      		buttons: {
        		"Cancelar Cadastro de Cliente": function() 
        		{
          			$(this).dialog( "close" );
          			limpaInputs();
          			$('.modalCliente').dialog( "close" );
         
        		},
        		Continuar: function()
        		{
          			$( this ).dialog( "close" );
        		}
      		}
    	});
	
	});
	
});



function pesquisaCliente()
{
	
	// recebe os valores que o usuario digitar no campo de pesquisa
	var cliente = $("#pesClientes").val();

	// chama o metodo pesquisa_cliente do controller 
	// passando os valores que o usuario esta digitando
	$.post('cliente/pesquisa_Cliente',{
			cliente :cliente
		  
		},function(data){
			//$("#pessoa_Fisica_Grid").hide(); 
			
			
			// esconde a div de dados com o sql que pega todos da tabela
			$('#dadosSQL').hide();  

			// os ids se referem aos ids das colunas da tabela
			$("#idPersona").text(data[0].idPessoa);
			$("#nombre").text(data[0].nome);
			$("#telefones").text(data[0].telefone1+" "+data[0].contato1+" "+
			data[0].telefone2+" "+data[0].contato2+" "+data[0].telefone3+" "+data[0].contato3+" "+
			data[0].telefone4+" "+data[0].contato4+" "+data[0].telefone5+" "+data[0].contato5);
			
			$("#em").text(data[0].email);
			$("#situation").text(data[0].ativo);
			


			// mostra a div de dados que foi alimentada com consulta sql
			// e preenchida com jquery
			$('#dadosJQuery').show(); 
			
			
		
		}
	)		
		
}


function pesquisaClienteJuridica()
{
	// recebe os valores que o usuario digitar no campo de pesquisa
	var cliente = $("#pesClientesJuridica").val();

	// chama o metodo pesquisa_cliente do controller 
	// passando os valores que o usuario esta digitando
	$.post('cliente/pesquisa_Cliente_Juridica',{
			clienteJuridica :cliente
		  
		},function(data){
			
			// esconde a div de dados com o sql que pega todos da tabela
			$('#dadosSQL_J').hide(); 

			$("#idPersonaJuridica").text(data[0].idPessoa);
			$("#nombreJuridica").text(data[0].nome);
			$("#telefonesJ").text(data[0].telefone1+" "+data[0].contato1+" "+
			data[0].telefone2+" "+data[0].contato2+" "+data[0].telefone3+" "+data[0].contato3+" "+
			data[0].telefone4+" "+data[0].contato4+" "+data[0].telefone5+" "+data[0].contato5);
			$("#emJ").text(data[0].email);
			$("#situationJ").text(data[0].ativo);

			// mostra a div de dados que foi alimentada com consulta sql
			// e preenchida com jquery
			$('#dadosJQueryJ').show(); 
		
		}
	)		
}


// metodo que busca dados e faz o autocomplete do nome do cliente do campo de busca
function auto_cliente_pes(campo, evento)
{

	var cliente = $('#pesClientes').val();
	
	// envia dados do input para o php
	$.post(url+'cliente/pegarNomeCliente',{
		cliente :cliente
		  
	},function(data){
		// monta a estrutura para o autocomplete, passando o nome cliente 
			
		var dados = [
						data[0].Nome
					];

		// executa o autocomplete 			
		$('#pesClientes').autocomplete({
			source:dados
			
		});

		// seleciona automatico o primeiro item da lista
		$( "#pesClientes" ).autocomplete({
		  	autoFocus: true
		});
			
	})		
}


// metodo que busca dados e faz o autocomplete do nome do cliente do campo de busca
function auto_cliente_pesJ(campo, evento)
{

	var cliente = $('#pesClientesJuridica').val();
	
	// envia dados do input para o php
	$.post(url+'cliente/pegarNomeCliente',{
		cliente :cliente
		  
	},function(data){
		// monta a estrutura para o autocomplete, passando o nome cliente 
			
		var dados = [
						data[0].Nome
					];

		// executa o autocomplete 			
		$('#pesClientesJuridica').autocomplete({
			source:dados
			
		});

		// seleciona automatico o primeiro item da lista
		$( "#pesClientesJuridica" ).autocomplete({
		  	autoFocus: true
		});
			
	})		
}



function limpaInputs()
{
	$("#codigo").val("");
	$("#cliente").val("");
	$("#dataCad").val("");
	$("#dataNasc").val("");
	$("#CPF").val("");
	$("#RG").val("");
	$("#conjugue").val("");
	$("#CNPJ").val("");
	$("#razaoSocial").val("");
	$("#inscricaoEstadual").val("");
	$("#observacao").val("");
	$("#telefone1").val("");
    $("#telefone2").val("");
    $("#telefone3").val("");
    $("#telefone4").val("");
    $("#telefone5").val("");
    $("#tipoTelefone1").val("");
    $("#tipoTelefone2").val("");
    $("#tipoTelefone3").val("");
    $("#tipoTelefone4").val("");
    $("#tipoTelefone5").val("");
    $("#Contato1").val("");
    $("#Contato2").val("");
    $("#Contato3").val("");
    $("#Contato4").val("");
    $("#Contato5").val("");
	$("#endereco").val("");
	$("#cep").val("");
	$("#complemento").val("");
	$("#referencia").val("");
	$("#email").val("");

	$("#pessoaFisica").attr('checked', false);
	$("#pessoaJuridica").attr('checked', false);

	$("#ativo").attr('checked', false);
	$("#naoAtivo").attr('checked', false);

	$("#masculino").attr('checked', false);
	$("#feminino").attr('checked', false);
	
}


  

