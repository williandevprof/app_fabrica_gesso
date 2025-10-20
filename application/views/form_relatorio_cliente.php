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
        <script type="text/javascript" src="<?php echo base_url('js/form_relatorio_cliente.js');?>"></script>
      
		
    </head>
    <body>

    	<?php 
            // inclui o arquivo de endereço dos icones
            include_once("icones.php");

            // inclui o arquivo de menu
            include_once("menu.php");
        ?> 


    	<div class="container">
    		<p><h2>Gerar relatório de Cliente</h2></p>
			<br>
            <p><h4>Os relatórios de cliente devem ser gerados apenas um por vez</h4></p>
			<br>
			<br>
    		<div id="searchPedidos">
    			<div class="row">
    				
					<?php echo form_open('form_relatorio_cliente/pesquisar'); ?>

    				<div class="col-md-6 form-group">
    					<label>Cliente</label>
    					<?php


    						$data  = array(
    							'name'   => 'pesCliente',
    							'id'     => 'pesCliente',
    							'type'   => 'text',
    							'class'  => 'form-control',
                                'onkeyup'=> 'auto_cliente_relatorio(this, event)'
    							    							
    						);

    						echo form_input($data);
    					?>
    				</div>

                    <div class="col-md-2 form-group">
                        <label>Tipo de Pessoa</label>
                        <?php
                            
                            $attributes = array(
                                'id'       =>  'pessoa',
                                'class'    =>  'form-control'
                               
                            ); 

                            $pessoa =  array(
                                'Fisica'   => 'Fisica',
                                'Juridica' => 'Juridica'
                            );
                            
                            echo form_dropdown('pessoa', $pessoa, '',  $attributes);

                           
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

    		

    		

