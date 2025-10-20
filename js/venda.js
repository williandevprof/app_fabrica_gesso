// variável global que irá armazenar a parte absoluta do caminho (que não muda)
// para endereçar os post via ajax 
// isso evita que o javascript pare de funcionar quando clicar no botão buscar
url = "/gessodoisirmaos/";

window.onload = function ()
{
	$("#dadosJquery").hide();	
}

$(document).ready(function(){

    // metodo para pegar o total de linhas na tabela
    // para passar  para o totalrecords para listar todos as vendas cadastrados 
    $.post(url+'venda/getVendaLinhas',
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
// de venda
function auto_cliente_pes_venda(campo, evento)
{

    var cliente = $('#pesCliente').val();
    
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
        $('#pesCliente').autocomplete({
            source:dados
            
        });

        // seleciona automatico o primeiro item da lista
        $( "#pesCliente" ).autocomplete({
            autoFocus: true
        });
    })      
} 

// metodo para buscar as vendas de acordo com o id do pedido digitado
function auto_venda_idPedido(campo, evento)
{
    var idPedido = $("#pesIdPedido").val();

    // metodo para pegar a venda de acordo com o que o usuario digitar
    $.post(url+'venda/getVenda_IdPedido',
    {
        idPedido :idPedido
          
    },function(dataVenda)
    {
                
        // os ids se referem aos ids das colunas da tabela
        $("#idVen").text(dataVenda[0].idVenda);
        $("#idPed").text(dataVenda[0].idPedido);
        $("#cli").text(dataVenda[0].Nome);

        // pega o dia, mes e ano da compra para converter 
        // no formato brasileiro
        var ano_pedido = dataVenda[0].Data_Pedido.substr(0,4);
        var mes_pedido = dataVenda[0].Data_Pedido.substr(5,2);
        var dia_pedido = dataVenda[0].Data_Pedido.substr(8,2);

        var data_pedido = dia_pedido+"/"+mes_pedido+"/"+ano_pedido;
        $("#datePedido").text(data_pedido);

        // pega o dia, mes e ano da compra para converter 
        // no formato brasileiro
        var ano_venda = dataVenda[0].Data_Venda.substr(0,4);
        var mes_venda = dataVenda[0].Data_Venda.substr(5,2);
        var dia_venda = dataVenda[0].Data_Venda.substr(8,2);

        var data_venda = dia_venda+"/"+mes_venda+"/"+ano_venda;
        
        $("#dateVenda").text(data_venda);
        $("#state").text(dataVenda[0].Situacao);
        $("#totalBruto").text(dataVenda[0].Total_Bruto);
        $("#totalLiquido").text(dataVenda[0].Total_Liquido);
        // preenche o id da venda no input hidden da view
        $("#input_idVenda").val(dataVenda[0].idVenda);
                    
    }); 

        // esconde a lista de vendas SQL
        $("#dadosSQL").hide();

        // mostra a lista preenchida com jquery 
        $("#dadosJquery").show();   
}


// metodo para buscar as vendas de acordo com o id da venda digitado
function auto_venda_idVenda(campo, evento)
{
    var idVenda = $("#pesIdVenda").val();

    // metodo para pegar a venda de acordo com o que o usuario digitar
    $.post(url+'venda/getVenda_idVenda',
    {
        idVenda :idVenda
          
    },function(dataVenda)
    {
                
        // os ids se referem aos ids das colunas da tabela
        $("#idVen").text(dataVenda[0].idVenda);
        $("#idPed").text(dataVenda[0].idPedido);
        $("#cli").text(dataVenda[0].Nome);
        // pega o dia, mes e ano da compra para converter 
        // no formato brasileiro
        var ano_pedido = dataVenda[0].Data_Pedido.substr(0,4);
        var mes_pedido = dataVenda[0].Data_Pedido.substr(5,2);
        var dia_pedido = dataVenda[0].Data_Pedido.substr(8,2);

        var data_pedido = dia_pedido+"/"+mes_pedido+"/"+ano_pedido;
        $("#datePedido").text(data_pedido);

        // pega o dia, mes e ano da compra para converter 
        // no formato brasileiro
        var ano_venda = dataVenda[0].Data_Venda.substr(0,4);
        var mes_venda = dataVenda[0].Data_Venda.substr(5,2);
        var dia_venda = dataVenda[0].Data_Venda.substr(8,2);

        var data_venda = dia_venda+"/"+mes_venda+"/"+ano_venda;
        
        $("#dateVenda").text(data_venda);
        $("#state").text(dataVenda[0].Situacao);
        $("#totalBruto").text(dataVenda[0].Total_Bruto);
        $("#totalLiquido").text(dataVenda[0].Total_Liquido);
         // preenche o id da venda no input hidden da view
        $("#input_idVenda").val(dataVenda[0].idVenda);
                    
    }); 

        // esconde a lista de vendas SQL
        $("#dadosSQL").hide();

        // mostra a lista preenchida com jquery 
        $("#dadosJquery").show();   
}



	


	
