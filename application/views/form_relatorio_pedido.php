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
        <script type="text/javascript" src="<?php echo base_url('js/form_relatorio_pedido.js');?>"></script>
      
		
    </head>
    <body>

    	     
    <!-- Fixed navbar -->
        <nav class="navbar navbar-inverse navbar-fixed-top">
          
            <div class="navbar-header">
              <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
              </button>
              <a class="navbar-brand" href="#">AUTO GESSO</a>
            </div>
            <div id="navbar" class="navbar-collapse collapse">
              <ul class="nav navbar-nav">
                
                <li><img src="./assets/icon/home.png"/></li>
                <li class="active"><a href="<?php echo base_url('home');?>">Home</a></li>
                
                <li><img src="./assets/icon/cliente.png"/></li>
                <li><a href="<?php echo base_url('cliente');?>">Cliente</a></li>
                
                <li><img src="./assets/icon/produto.png"/></li>
                <li><a href="<?php echo base_url('produto');?>">Produto</a></li>
                
                <li><img src="./assets/icon/pedido.png" style="position: relative; top:15px;"/></li>
                <li><a href="<?php echo base_url('pedido');?>">Pedido</a></li>
                
                <li><img src="./assets/icon/venda.png"/></li>
                <li><a href="<?php echo base_url('venda');?>">Venda</a></li>

                <li><img src="./assets/icon/compra.png"/></li>
                <li><a href="<?php echo base_url('compra');?>">Compra</a></li>

                <li><img src="./assets/icon/estoque.png"/></li>
                <li><a href="<?php echo base_url('estoque');?>">Estoque</a></li>

                <li><img src="./assets/icon/financeiro.png"/></li>
                <li><a href="<?php echo base_url('form_relatorio_financeiro');?>">Financeiro</a></li>
                
                <li><img src="./assets/icon/cidade.png"/></li>
                <li><a href="<?php echo base_url('cidade');?>">Cidade</a></li>

                <li><img src="./assets/icon/bairro.png"/></li>
                <li><a href="<?php echo base_url('bairro');?>">Bairro</a></li>

                <li><img src="./assets/icon/sair.png"/></li>
                <li><a href="<?php echo base_url('login');?>">Sair</a></li>
              
              </ul>
            </div><!--/.nav-collapse -->
          
        </nav>

    	<div class="container">
    		<p><h2> Gerar relatório de Pedidos</h2></p>
			<br>
			<br>
			<br>
    		<div id="searchPedidos">
    			<div class="row">
    				
					<?php echo form_open('form_relatorio_pedido/pesquisar'); ?>

    				<div class="col-md-4 form-group">
    					<label>Cliente</label>
    					<?php


    						$data  = array(
    							'name'   => 'pesCliente',
    							'id'     => 'pesIdCliente',
    							'type'   => 'text',
    							'class'  => 'form-control',
    							'onkeyup'=> 'auto_cliente_pes(this, event)'
    							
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

					    				
    				<div class="col-md-2 form-group">
    					<label>Situação</label>
    					<?php
    						$options = array(
                                'Todos'      => 'Todos',
                                'Aberto'     => 'Aberto',
                                'Pronto'     => 'Pronto',
                                'Entregue'   => 'Entregue',
                                'Faturado'   => 'Faturado',
                                'Cancelado'  => 'Cancelado'
                            );

                            echo form_dropdown('pesquisaSituacao', $options, '', 'class = "form-control" id="pesquisaSituacao"');

    						
    					?>
    				</div>

    				<div class="col-md-1 form-group">
    					<label></label>
    					<?php
    						$data = array(
								'name'  => 'btnGerarRelatorio',
								'id'    => 'btnGerarRelatorio',
								'value' => 'Gerar Relatório',
								'class' => 'btn btn-success btn-large btn-small'	
							);								
								
							echo form_submit($data);
						?>		
    					
    				    					
    				</div>
					<?php echo form_close(); ?>
    				
    			</div>
    		</div>

    		

    		

