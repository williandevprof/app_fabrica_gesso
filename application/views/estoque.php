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
        <script type="text/javascript" src="<?php echo base_url('js/estoque.js');?>"></script>
      
		
    </head>
    <body>

    	<?php 
            // inclui o arquivo de endereço dos icones
            include_once("icones.php");

            // inclui o arquivo de menu
            include_once("menu.php");
        ?> 

    	<div class="container">
			
			<header class="page-header">
				
				<div class="row">
					<?php echo form_open('estoque/pesquisar'); ?>
					<div class="col-md-6 form-group">
						<?php
							echo form_label('Pesquisar Estoque');

							echo "&nbsp;";echo "&nbsp;";

							$data = array(
								'name' => 'pesEstoque',
								'id'   => 'pesEstoque',
								'type' => 'text',
								'size' => '30',
								'class'=> 'form-control',
								'onkeyup' => 'pesquisaEstoque(this, event), auto_produtoPes(this, event)'
							);
												
							echo form_input($data); echo "&nbsp";

		 					
						?>
						
					</div>
					
					<div class="col-md-2 form-group">
						<br>
						<?php
    						$data = array(
								'name'  => 'btnPesEstoque',
								'id'    => 'btnPesEstoque',
								'value' => 'Buscar',
								'class' => 'btn btn-success btn-large'	
							);								
								
							echo form_submit($data);
						?>
					</div>	
					<?php echo form_close(); ?>
				</div>		
			</header>
			
			<div class="relatorio">
				<a href="<?php echo base_url('form_relatorio_estoque');?>" class="btn btn-info">Relatório</a>
			</div>

			<br><br>
			<div id="wrapper">
		        		        
		        <div id="green-contents" class="contents" style="border: solid 1px #5f9000;">

					<div id="dadosSQL">
						<table id="mt" class="table table-hover table-bordered table-condensed">
						<caption> Lista de Produtos em Estoque</caption>
							<thead>
								<tr>
									<th>Id Estoque</th>
									<th>Produto</th>
									<th>Quantidade</th>
								</tr>
							</thead>
							<tbody>
								<?php 
									//if(isset($_POST["pesquisar"]))
									//{
										// realiza o foreach somente se tiver 
										// dados na tabela
										if ($estoque != false)
										{
											foreach ($estoque as $estoque) 
											{
												echo "<tr class='text-success'>";	
												echo "<td>";
												echo $estoque->idEstoque;
												echo "</td>";
												echo "<td>";
												echo $estoque->Produto;
												echo "</td>";
												echo "<td>";
												echo $estoque->Quantidade;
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

			
			<div id="dadosJQuery">
				<table class="table table-hover table-bordered table-condensed">
				<caption> Lista de Produtos em Estoque</caption>
					<thead>
						<tr>
							<th>Id Estoque</th>
							<th>Produto</th>
							<th>Quantidade</th>
						</tr>
					</thead>
					<tbody>
						<?php 

							// realiza a lista somente se tiver 
							// dados na tabela
							if ($estoque != false)
							{
							
								echo "<tr class='text-success'>";	
								echo "<td id='id_estoque'>";
									
								echo "</td>";
								echo "<td id='produto'>";
									
								echo "</td>";
								echo "<td id='qtde'>";
										
								echo "</td>";
								echo "<tr>";
							}	
																																									
						?>
					</tbody>
				</table>
				
			</div>

		</div>								
	</body>								            
