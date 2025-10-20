<?php 
    include_once("validasessao.php");
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Início</title>
        <meta charset="UTF-8">


        <script src="<?php echo base_url('jquery/jquery-1.11.3.min.js');?>" type="text/javascript"></script>
        <script src="<?php echo base_url('smart/smartpaginator.js');?>"   type="text/javascript"></script>
        <link href="<?php  echo base_url('smart/smartpaginator.css');?> "  rel="stylesheet" type="text/css" />
        
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('css/estilo.css');?>">
        <link rel="stylesheet" href="<?php echo base_url('css/bootstrap.min.css');?>">
        <link rel="stylesheet" href="<?php echo base_url('css/theme.css');?>">

        <link rel="stylesheet" href="<?php echo base_url('jquery/ui-lightness/jquery-ui-1.10.3.custom.min.css');?>"/>
       
        
        <script src="<?php echo base_url('jquery/jquery-ui-1.10.3.custom.min.js');?>"></script>
        <script src="<?php echo base_url('jquery/jquery.maskMoney.js');?>"></script>
    
        <script type="text/javascript" src="<?php echo base_url('js/menu.js');?>"></script>
        <script type="text/javascript" src="<?php echo base_url('js/venda.js');?>"></script>
      
        
    </head>
    <body>
        <?php 
            // inclui o arquivo de endereço dos icones
            include_once("icones.php");

            // inclui o arquivo de menu
            include_once("menu.php");
        ?> 
             

        <div class="container">

            <div id="searchPedidos">
                <div class="row">
                    <div class="col-md-1 form-group">
                        <label>Id Venda</label>
                        <?php
                            $data  = array(
                                'name'   => 'pesIdVenda',
                                'id'     => 'pesIdVenda',
                                'type'   => 'text',
                                'class'  => 'form-control',
                                'onkeyup'=> 'auto_venda_idVenda(this, event)'
                            );

                            echo form_input($data);
                        ?>
                    </div>

                    <div class="col-md-1 form-group">
                        <label>Id Pedido</label>
                        <?php
                            $data  = array(
                                'name'   => 'pesIdPedido',
                                'id'     => 'pesIdPedido',
                                'type'   => 'text',
                                'class'  => 'form-control',
                                'onkeyup'=> 'auto_venda_idPedido(this, event)'
                            );

                            echo form_input($data);
                        ?>
                    </div>


                    <?php echo form_open('venda/pesquisar'); ?>

                    <div class="col-md-4 form-group">
                        <label>Cliente</label>
                        <?php


                            $data  = array(
                                'name'   => 'pesCliente',
                                'id'     => 'pesCliente',
                                'type'   => 'text',
                                'class'  => 'form-control',
                                'onkeyup'=> 'auto_cliente_pes_venda(this, event)'
                                
                            );

                            echo form_input($data);
                        ?>
                    </div>

                    <div class="col-md-2 form-group">
                        <label>Data Inicial</label>
                        <?php
                            $data  = array(
                                'name' => 'dataInicial',
                                'id'   => 'dataInicial',
                                'type' => 'text',
                                'class'=> 'form-control'
                            );

                            echo form_input($data);
                        ?>
                    </div>

                    <div class="col-md-2 form-group">
                        <label>Data Final</label>
                        <?php
                            $data  = array(
                                'name' => 'dataFinal',
                                'id'   => 'dataFinal',
                                'type' => 'text',
                                'class'=> 'form-control'
                            );

                            echo form_input($data);
                        ?>
                    </div>

                    
                    <div class="col-md-1 form-group">
                        <label></label>
                        <?php
                            $data = array(
                                'name'  => 'btnPesVendas',
                                'id'    => 'btnPesVendas',
                                'value' => 'Buscar',
                                'class' => 'btn btn-success btn-large btn-small'    
                            );                              
                                
                            echo form_submit($data);
                        ?>      
                        
                                            
                    </div>
                    <?php echo form_close(); ?>
                    
                </div>
            </div>

            <br><br>
  
    <!-- lista de vendas -->
    <div id="wrapper">
        <div id="green-contents" class="contents" style="border: solid 1px #5f9000;">
            <div id="dadosSQL">     
                                
                <table id="mt" class="pessoa_Fisica_Grid table table-hover table-bordered table-condensed">        
                    <caption> Lista de Vendas</caption>
                        <thead>                
                            <tr>
                                <th>Id Venda</th>
                                <th>Id Pedido</th>
                                <th>Cliente</th>
                                <th>Data do Pedido</th>
                                <th>Data da Venda</th>
                                <th>Status</th>
                                <th>Total Bruto</th>
                                <th>Total Liquido</th>
                                <th>Imprimir</th>
                                                       
                            </tr>
                        </thead>
                        <tbody>        
                            <?php 
                                                        
                                //if(isset($_POST["pesquisar"]))
                                //{
                                    // realiza o foreach somente se tiver 
                                    // dados na tabela
                                    if ($vendas != false)
                                    {

                                        foreach ($vendas as $venda) 
                                        {
                                                      
                                            //$pessoa = "Pessoa Física";                  
                                            echo "<tr class='text-success'>";  
                                            echo "<td>";
                                            echo $venda->idVenda;
                                            echo "</td>"; 
                                            echo "<td>";
                                            echo $venda->idPedido;
                                            echo "</td>";
                                            echo "<td>";
                                            echo $venda->Nome;
                                            echo "</td>";
                                            echo "<td>";
                                            // metodo para converter a data do formato mysql para o brasileiro
                                            $venda->Data_Pedido = implode("/",array_reverse(explode("-",$venda->Data_Pedido )));
                                            echo $venda->Data_Pedido;
                                            echo "</td>";
                                            echo "<td>";
                                            // metodo para converter a data do formato mysql para o brasileiro
                                            $venda->Data_Venda = implode("/",array_reverse(explode("-",$venda->Data_Venda )));
                                            echo $venda->Data_Venda;
                                            echo "</td>";
                                            echo "<td>";
                                            echo $venda->Situacao;
                                            echo "</td>";
                                            echo "<td>";
                                            echo $venda->Total_Bruto;
                                            echo "</td>";
                                            echo "<td>";
                                            echo $venda->Total_Liquido;
                                            echo "</td>";
                                            echo "<td>";
                                                // abre o formulario para enviar para o metodo imprimir_venda
                                                // passando o idvenda como argumento na url 
                                                echo form_open('venda/imprimir_venda/'.$venda->idVenda);
                                                    // cria o input de imprimir
                                                    $data = array(
                                                        'name'  => 'imprimir-venda',
                                                        'id'    => 'imprimir-venda',
                                                        'class' => 'btn btn-info',
                                                        'type'  => 'submit',
                                                        'value' => 'Imprimir' 
                                                        );
                                                    
                                                    echo form_input($data);
                                                echo form_close();
                                            echo "</td>";
                                                                             
                                            echo "<tr>";
                                        }   
                                    } 
                              //}     
                                                                                                                
                            ?>
                        </tbody>     
                </table>
                <!-- div dos botões do paginator -->
                <div id="green" style="margin: auto;">
                
                </div>
            </div>
        </div>        
    </div>

            <table id="dadosJquery" class="pessoa_Fisica_Grid table table-hover table-bordered table-condensed">        
                <caption> Lista de Pedidos</caption>
                    <thead>                
                        <tr>
                            <th>Id Venda</th>
                            <th>Id Pedido</th>
                            <th>Cliente</th>
                            <th>Data do Pedido</th>
                            <th>Data da Venda</th>
                            <th>Status</th>
                            <th>Total Bruto</th>
                            <th>Total Liquido</th>
                            <th>Imprimir</th>
                                
                        </tr>
                    </thead>
                    <tbody>        
                        <?php 
                                                    
                            //if(isset($_POST["pesquisar"]))
                            //{

                               // foreach ($pedidos as $pedido) {
                                              
                                    //$pessoa = "Pessoa Física"; 

                                 // lista somente se tiver 
                                // dados na tabela
                                if ($vendas != false)
                                {

                                    echo "<tr class='text-success'>"; 
                                    echo "<td id='idVen'>";
                                    
                                    echo "</td>";  
                                    echo "<td id='idPed'>";
                                    
                                    echo "</td>";
                                    echo "<td id='cli'>";
                                    
                                    echo "</td>";
                                    echo "<td id='datePedido'>";
                                    
                                    echo "</td>";
                                    echo "<td id='dateVenda'>";
                                    
                                    echo "</td>";
                                    echo "<td id='state'>";
                                   
                                    echo "</td>";
                                    echo "<td id='totalBruto'>";
                                   
                                    echo "</td>";
                                    echo "<td id='totalLiquido'>";
                                    
                                    echo "</td>";
                                        echo "<td id='btn-imprimir'>";
                                            // abre o formulario para enviar para o metodo imprimir_venda
                                            // passando o idvenda como argumento na url 
                                           
                                            echo form_open('venda/imprimir_venda/');
                                            // cria o input de imprimir
                                                 $data = array(
                                                    'name'  => 'imprimir-venda',
                                                    'id'    => 'imprimir-venda',
                                                    'class' => 'btn btn-info',
                                                    'type'  => 'submit',
                                                    'value' => 'Imprimir' 
                                                );
                                                       
                                                echo form_input($data);

                                                // input hidden para armazenar o id da venda
                                                // para ser recuperada no controller
                                                 $data = array(
                                                    'name'  => 'input_idVenda',
                                                    'id'    => 'input_idVenda',
                                                    'class' => 'btn btn-info',
                                                    'type'  => 'hidden',
                                                    'value' => '' 
                                                );
                                                       
                                                echo form_input($data);
                                            echo form_close();
                                        echo "</td>";
                                    echo "<tr>";
                                }    
                               // }   
                          //}     
                                                                                                            
                        ?>
                    </tbody>     
            </table>

            
        
        </div> <!-- fechamento da div de conteudo -->

        