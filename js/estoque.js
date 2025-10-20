// variável global que irá armazenar a parte absoluta do caminho (que não muda)
// para endereçar os post via ajax 
// isso evita que o javascript pare de funcionar quando clicar no botão buscar
url = "/gessodoisirmaos/";


window.onload = function() 
{
	// esconde a grid com os dados preenchidos com jquery
	$('#dadosJQuery').hide();
}


// metodo para pesquisar o estoque de acordo com o que o usuário digita no input
function pesquisaEstoque()
{
	// recebe os valores que o usuário está digitando	
	var estoque = $("#pesEstoque").val();
	
	// chama o metodo pesquisa_Estoque do controller 
	// passando os valores que o usuario esta digitando
	$.post(url+'estoque/pesquisa_Estoque',{
			estoque :estoque
		  
		},function(data){
			
			// esconde a div de dados com o sql que pega todos da tabela
			$('#dadosSQL').hide();  

			// os ids se referem aos ids das colunas da tabela
			$("#id_estoque").text(data[0].idEstoque);
			$("#produto").text(data[0].Produto);
			$("#qtde").text(data[0].Quantidade);
						
			// mostra a div de dados que foi alimentada com consulta sql
			// e preenchida com jquery
			$('#dadosJQuery').show(); 
		
		}
	)	
} 

// metodo que busca dados e faz o autocomplete no campo de busca 
function auto_produtoPes()
{
	var descProduto = $('#pesEstoque').val();
	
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
			$('#pesEstoque').autocomplete({
				source:dados
			
			});

			
			// seleciona automatico o primeiro item da lista
			$( "#pesEstoque" ).autocomplete({
			  	autoFocus: true
			});
		}
	)		
}

$(document).ready(function()
{
	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todos os produtos cadastrados no estoque
	$.post(url+'estoque/getProdutoEstoqueLinhas',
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
});



