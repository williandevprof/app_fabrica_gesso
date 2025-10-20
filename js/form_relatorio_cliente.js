$( document ).ready(function()
{
    
    
   
});   

// metodo que busca dados e faz o autocomplete do nome do cliente do campo de busca
// do relatório
function auto_cliente_relatorio(campo, evento)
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