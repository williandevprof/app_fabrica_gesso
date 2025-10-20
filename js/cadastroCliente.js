
$( document ).ready(function()
{
    // incialização da variavel de contagem de telefone 
    var addTelefone = 0;
    // carrega o date picker em português
    $("#dataNasc").datepicker({
        dateFormat: 'dd/mm/yy',
        dayNames: ['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'],
        dayNamesMin: ['D','S','T','Q','Q','S','S','D'],
        dayNamesShort: ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb','Dom'],
        monthNames: ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'],
        monthNamesShort: ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        nextText: 'Próximo',
        prevText: 'Anterior'
    });

    $("#dataNascConj").datepicker({
        dateFormat: 'dd/mm/yy',
        dayNames: ['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'],
        dayNamesMin: ['D','S','T','Q','Q','S','S','D'],
        dayNamesShort: ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb','Dom'],
        monthNames: ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'],
        monthNamesShort: ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        nextText: 'Próximo',
        prevText: 'Anterior'
    });

    $("#dataCad").datepicker({
        dateFormat: 'dd/mm/yy',
        dayNames: ['Domingo','Segunda','Terça','Quarta','Quinta','Sexta','Sábado'],
        dayNamesMin: ['D','S','T','Q','Q','S','S','D'],
        dayNamesShort: ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb','Dom'],
        monthNames: ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'],
        monthNamesShort: ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'],
        nextText: 'Próximo',
        prevText: 'Anterior'
    });

    // preenche a data de hoje no campo data de cadastro
    $("#dataCad").val(hoje());
       
    
    // esconde as div 
    $('#pessoa_Juridica').hide();
    $('#pessoa_Fisica').hide();
    $('#contatos').hide();
    $('#dados_endereco').hide();

    $('#telefone_adicional2').hide();
    $('#telefone_adicional3').hide();
    $('#telefone_adicional4').hide();
    $('#telefone_adicional5').hide();
        
        
    // faz o efeito de aparecer dados de pessoa física ou juridica conforme o radio selecionado
    $('.pessoa').change(function() {
       
        if ($('#pessoaFisica').prop('checked')) {
            $('#pessoa_Fisica').show();
            $('#pessoa_Juridica').hide();
            
            // esconde os dados do conjugue caso o cliente não seja casado
            $('#conjugue').hide();
            $('#conj_label').hide();
       
           
        } else {
            $('#pessoa_Fisica').hide();
            $('#pessoa_Juridica').show();
           
        }
    });

    $('.salvarCliente').click(function()
    {
        // declara as variaveis vazias para dar certo as validações
        var pessoa = "";
        
        var bairro = "";
        // pega o tipo de pessoa conforme o radio selecionado

        if ($('#pessoaFisica').prop('checked')) {
            pessoa = "fisica";
        }
        else if ($('#pessoaJuridica').prop('checked'))
        {
            pessoa = "juridica";
        } 

        // verifica se o cliente está marcado como ativo ou não ativo

        if ($('#ativo').prop('checked')) {
            var ativo = $("#ativo").val();
        }
        else if ($('#naoAtivo').prop('checked'))
        {
            var ativo = $("#naoAtivo").val();
        }
        else
        {
            var ativo = "false";
        }    


        // verifica se o cliente é do genero feminino ou masculino

        if ($('#masculino').prop('checked')) {
            var genero = $("#masculino").val();
        }
        else if ($('#feminino').prop('checked'))
        {
            var genero = $("#feminino").val();
        } 
        else
        {
            var genero = "false";
        }     
        
        // dados da tabela pessoa
        
        var observacao   = $('#observacao').val();
        var nome         = $('#cliente').val(); 
        var dataCad      = $('#dataCad').val(); 
        
               
        // dados da tabela pessoa_fisica
        var id_pessoa       = $('#codigo').val();  
       
        var rg              = $('#RG').val();  
        var cpf             = $('#CPF').val();  
        var data_nascimento = $('#dataNasc').val(); 

        var estado_civil    = $('#estadoCivil').val(); 
        var conjugue        = $('#conjugue').val(); 
        
        // dados da tabela telefone
        var telefone1     = $("#telefone1").val();
        var tipoTelefone1 = $("#tipoTelefone1").val();
        var contato1      = $("#Contato1").val(); 

        var telefone2     = $("#telefone2").val();
        var tipoTelefone2 = $("#tipoTelefone2").val();
        var contato2      = $("#Contato2").val();

        var telefone3     = $("#telefone3").val();
        var tipoTelefone3 = $("#tipoTelefone3").val();
        var contato3      = $("#Contato3").val();

        var telefone4     = $("#telefone4").val();
        var tipoTelefone4 = $("#tipoTelefone4").val();
        var contato4      = $("#Contato4").val();

        var telefone5     = $("#telefone5").val();
        var tipoTelefone5 = $("#tipoTelefone5").val();
        var contato5      = $("#Contato5").val();

       

        // dados da tabela endereço 
        var bairro      = $('#bairro').val();
        var endereco    = $('#endereco').val(); 
        var complemento = $('#complemento').val(); 
        var referencia  = $('#referencia').val(); 
        var cep         = $('#cep').val(); 


        // dados da tabela email 
        var email = $('#email').val();  
        

        // dados da tabela pessoa juridica 

        var cnpj              = $("#CNPJ").val();
        var razaoSocial       = $("#razaoSocial").val();
        var inscricaoEstadual = $("#inscricaoEstadual").val();
        
        
        // valida o input pessoa
        if (pessoa == "")
        {

            $( "#msg_valida_inputPessoa" ).dialog({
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
        else if (pessoa == "fisica")
        {

            // valida os dados do formulario de pessoa fisica
            if ((nome == "") || (ativo == "false") || (rg == "") ||
                (cpf == "") || (dataCad == "") || (data_nascimento == "") ||
                (genero == "false") || (endereco == "") || (bairro == "") || (bairro == 0))
            {

                $( "#msg_valida_inputsForm" ).dialog({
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
                // se os dados estiverem preenchidos 
                // chama o metodo que cadastra o cliente
                cadastraCliente();
            }    
        }
        else if (pessoa == "juridica")
        {
            
            // valida os dados do formulario de pessoa juridica
            if ((nome == "") || (ativo == "false") || (cnpj == "") ||
                (razaoSocial == "") || (dataCad == "") || 
                (inscricaoEstadual == "") || (endereco == "") || (bairro == "") || (bairro == 0))
            {
                $( "#msg_valida_inputsForm" ).dialog({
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
                // se os dados estiverem preenchidos 
                // chama o metodo que cadastra o cliente
                cadastraCliente();

            }    

        }
        
        // metodo que cadastra o cliente no banco de dados
        function cadastraCliente()
        {

            // envia dados para o php
            $.post('cliente/dados_Cliente',
            {
                pessoa : pessoa,

                nome            :nome,    
                observacao      :observacao,
                ativo           :ativo,
                dataCad         :dataCad,                  
                        
                id_pessoa       :id_pessoa,
                genero          :genero,
                rg              :rg,
                cpf             :cpf,
                data_nascimento :data_nascimento,
                estado_civil    :estado_civil,
                conjugue        :conjugue,
                        

                telefone1     :telefone1,
                tipoTelefone1 :tipoTelefone1,
                contato1      :contato1,

                telefone2     :telefone2,
                tipoTelefone2 :tipoTelefone2,
                contato2      :contato2,

                telefone3     :telefone3,
                tipoTelefone3 :tipoTelefone3,
                contato3      :contato3,

                telefone4     :telefone4,
                tipoTelefone4 :tipoTelefone4,
                contato4      :contato4,

                telefone5     :telefone5,
                tipoTelefone5 :tipoTelefone5,
                contato5      :contato5,

                    
                bairro     :bairro,
                endereco   :endereco,
                complemento:complemento,
                referencia :referencia,
                cep        :cep,

                email   :email,

                // pessoa juridica 

                cnpj              : cnpj,
                razaoSocial       : razaoSocial,
                inscricaoEstadual : inscricaoEstadual
                              
                      
            },function(data)
            {
                       
                // se o retorno do idpessoa for vazio mostra cadastrado
                // se não mostra alterado com sucesso
                if((data == "") || (data == null))
                {
                    $( "#msg_cliente_cadastrado" ).dialog({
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
                    $( "#msg_cliente_alterado" ).dialog({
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

            })
            limpaInputs();                                
            // fecha o modal após o cadastro 
            $(".modalCliente").dialog( "close" );
        }
            
    });


    // quando clica no botão contato abre e fecha a div de contatos  
    $('#contato').click(function(){

        // recupera o texto do botao contato
        var contato = $('#contato').text();

        // verifica se o botão contato está com o sinal de mais
        // se sim abre a div de contatos, se estiver com o sinal de menos fecha a div
        if (contato == 'contatos +')
        {
            $('#contatos').slideDown('slow');
            $('#contato').text('contatos -');
            $('#contato').removeClass('btn btn-info');
            $('#contato').addClass('btn btn-success');
            
        }else if (contato == 'contatos -') 
        {
            $('#contatos').slideUp('slow');
            $('#contato').text('contatos +');
            $('#contato').removeClass('btn btn-success');
            $('#contato').addClass('btn btn-info');
        }
                  
    });

    // adiciona telefones adicionais quando clica no botão de adicionar telefone
    $('#add_Telefone').click(function(){
        
        addTelefone += 1;
        
        if (addTelefone == 1)
        {
            $('#telefone_adicional2').slideDown();
        }
        else if (addTelefone == 2)
        {
            $('#telefone_adicional3').slideDown();
        }
        else if (addTelefone == 3)
        {
            $('#telefone_adicional4').slideDown();
        }
        else if (addTelefone == 4)
        {
            $('#telefone_adicional5').slideDown();
        }
        else if (addTelefone >= 5)
        {
            $( "#msg_valida_qtde_telefones" ).dialog({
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

     // quando clica no botão endereco abre e fecha a div de dados do endereço  
    $('#btn-endereco').click(function(){

        // recupera o texto do botao endereco
        var endereco = $('#btn-endereco').text();

        // verifica se o botão endereco está com o sinal de mais
        // se sim abre a div de dados de endereço, se estiver com o sinal de menos fecha a div
        if (endereco == 'Endereço +')
        {
            $('#dados_endereco').slideDown('slow');
            $('#btn-endereco').text('Endereço -');
            $('#btn-endereco').removeClass('btn btn-info');
            $('#btn-endereco').addClass('btn btn-success');
            
        }else if (endereco == 'Endereço -') 
        {
            $('#dados_endereco').slideUp('slow');
            $('#btn-endereco').text('Endereço +');
            $('#btn-endereco').removeClass('btn btn-success');
            $('#btn-endereco').addClass('btn btn-info');
        }
                  
    });


    // esconde e mostra os dados do conjugue 
    $('#estadoCivil').change(function() {
        var estadoCivil  = $( "#estadoCivil" ).val(); 
        if(estadoCivil == 'Casado')
        {
            $('#conjugue').show();
            $('#dataNascConj').show();
            $('#conj_label').show();
            $('#dataConj_label').show();

        }
        else
        {
            $('#conjugue').hide();
            $('#dataNascConj').hide();
            $('#conj_label').hide();
            $('#dataConj_label').hide();
        }    
    }); 



});



    function pegaCodigoTecla(event)
    {
        if (event.keyCode)
            return event.keyCode;
        else if (event.which)
            return event.which;
        else
        return event.charCode;
    }

    function proximoCampo(campo)
    {
        for (var i = 0; i < campo.form.elements.length; i++)
            if (campo == campo.form.elements[i])
                break;
            if (i < campo.form.elements.length)
                i++;
            return campo.form.elements[i];
    }

    function mudaCampoComEnter (campo, event)
    {
        var codigoTecla = pegaCodigoTecla(event);
        if (codigoTecla == 13)
        {
            proximo = proximoCampo(campo);
            proximo.focus();
        }
    }

    function somenteNumero (event)
    {
        var codigoTecla = pegaCodigoTecla(event);
        var tecla = String.fromCharCode(codigoTecla);
        if (codigoTecla == 0 ) return false;
        if (codigoTecla == 8 ) return false; //backspace
        if (codigoTecla == 9 ) return false; //tab
        if ("0123456789".indexOf(tecla) == -1)
        if (document.all)
            event.returnValue = false
        else
            event.preventDefault()
    }

    function mascaraRG(campo, event){
        var tamanho = campo.value.length;
        if (somenteNumero(event) == false)
            return false;

        if (tamanho == 1)
            campo.value += ".";
        
        if (tamanho == 5)
            campo.value += ".";
        
        if (tamanho == 9)
            campo.value += " ";

    }

    function mascaraCPF(campo, event){
        var tamanho = campo.value.length;
        if (somenteNumero(event) == false)
            return false;

        if (tamanho == 3)
            campo.value += ".";
        
        if (tamanho == 7)
            campo.value += ".";
        
        if (tamanho == 11)
            campo.value += "-";

    }

    function mascaraTelefone(campo, event){
        var tamanho = campo.value.length;
        if (somenteNumero(event) == false)
            return false;

        if (tamanho == 0)
            campo.value += "(";
        
        if (tamanho == 3)
            campo.value += ")";
        
        if (tamanho == 8)
            campo.value += "-";

    }

    function mascaraCEP (campo, event)
    {
        var tamanho = campo.value.length;
        if (somenteNumero(event) == false)
            return false;
        if (tamanho == 5)
            campo.value += "-";
    }

    function mascaraCNPJ (campo, event)
    {
        var tamanho = campo.value.length;
        if (somenteNumero(event) == false)
            return false;

        if (tamanho == 2 || tamanho == 6)
            campo.value += ".";
        
        if (tamanho == 10)
            campo.value += "/";
        
        if (tamanho == 14)
            campo.value += "-";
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

