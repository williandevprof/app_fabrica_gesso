$( document ).ready(function()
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

});

// metodo que busca dados e faz o autocomplete do nome do cliente do campo de busca
// do relatório
function auto_cliente(campo, evento)
{

    var cliente = $('#pesCliente').val();
    
    // envia dados do input para o php
    $.post('cliente/pegarNomeCliente',
    {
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
function auto_produto_financeiro()
{
	var descProduto = $('#pesProduto').val();
	
	// envia dados do input para o php
	$.post('pedido/pegarProdutos',
	{
		produto :descProduto
		  
	},function(data){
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

	})		
}