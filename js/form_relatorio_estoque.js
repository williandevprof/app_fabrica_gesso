// variável global que irá armazenar a parte absoluta do caminho (que não muda)
// para endereçar os post via ajax 
// isso evita que o javascript pare de funcionar quando clicar no botão buscar
url = "/gessodoisirmaos/";

// metodo que busca dados e faz o autocomplete no campo de busca 
function auto_produto()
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