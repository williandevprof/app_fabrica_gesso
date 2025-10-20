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
        <script type="text/javascript" src="<?php echo base_url('js/produto.js');?>"></script>
      
		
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
					 
					<?php echo form_open('produto/pesquisar'); ?>
					
					<div class="col-md-6 form-group">
						<?php
							echo form_label('Pesquisar Produto');

							echo "&nbsp;";echo "&nbsp;";

							
							$data = array(
								'name' => 'pesProduto',
								'id'   => 'pesProduto',
								'type' => 'text',
								'size' => '30',
								'class'=> 'form-control',
								'onkeyup'   => 'pesquisaProduto(this, event), auto_produtoPes(this, event)'
							);
												
							echo form_input($data); echo "&nbsp";

		 					
						?>
						
					</div>
					
					<div class="col-md-2 form-group">
						<br>
						<?php
    						$data = array(
								'name'  => 'btnPesProduto',
								'id'    => 'btnPesProduto',
								'value' => 'Buscar',
								'class' => 'btn btn-success btn-large'	
							);								
								
							echo form_submit($data);
						?>
					</div>
					<?php 	echo form_close(); ?>
				
				</div>		
			</header>
			

			<div class="row">
				<div class="col-md-1 form-group">
					<a class="btnAdicionar btn btn-success">Adicionar</a>
				</div>	
				<div class="col-md-1 form-group">
					<div class="relatorio">
						<a href="<?php echo base_url('form_relatorio_produto');?>" class="btn btn-info">Relatório</a>
					</div>
				</div>	
			</div>
			

			<br><br>
			<div id="wrapper">
		        		        
		        <div id="green-contents" class="contents" style="border: solid 1px #5f9000;">

					<div id="dadosSQL">
						<table id="mt" class="table table-hover table-bordered table-condensed">
						<caption> Lista de Produtos</caption>
							<thead>
								<tr>
									<th>Id Produto</th>
									<th>Descrição</th>
									<th>Preço de Compra</th>
									<th>Preço de Venda</th>
									<th>Editar</th>
								</tr>
							</thead>
							<tbody>
								<?php 
									//if(isset($_POST["pesquisar"]))
									//{
										// realiz o foreach somente se tiver 
										// dados na tabela
										if ($produtos != false)
										{
											
											foreach ($produtos as $produto) 
											{
												echo "<tr class='text-success'>";	
												echo "<td>";
												echo $produto->idProduto;
												echo "</td>";
												echo "<td>";
												echo $produto->Produto;
												echo "</td>";
												echo "<td>";
												echo $produto->Preco_compra;
												echo "</td>";
												echo "<td>";
												echo $produto->Preco_venda;
												echo "</td>";
												echo "<td>";
												echo "<a idProduto='".$produto->idProduto."' class='btn btn-warning btnEditarProduto'>Alterar</a>";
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
				<caption> Lista de Produtos</caption>
					<thead>
						<tr>
							<th>Id Produto</th>
							<th>Descrição</th>
							<th>Preço de Compra</th>
							<th>Preço de Venda</th>
							<th>Editar</th>
						</tr>
					</thead>
					<tbody>
						<?php 
							//if(isset($_POST["pesquisar"]))
							//{
								//foreach ($produtos as $produto) 
								//{

								// lista somente se tiver 
								// dados na tabela
								if ($produtos != false)
								{
									echo "<tr class='text-success'>";	
									echo "<td id='id_produto'>";
									
									echo "</td>";
									echo "<td id='nombre'>";
									
									echo "</td>";
									echo "<td id='preco_compra'>";
									
									echo "</td>";
									echo "<td id='preco_venda'>";
									
									echo "</td>";
									echo "<td>";
									echo "<a class='btn btn-warning btnEditarProdutoJQuery'>Alterar</a>";
									echo "</td>";
									echo "<tr>";
								}	
								//}
										
							//}							
																																			
						?>
					</tbody>
				</table>
				
			</div>
			
					
			<!-- modal -->		
			<div id="modalProduto">
				
				<h2>Cadastro de Produto</h2><hr>
		        
		        <div class="row">
		            <div class="col-md-2 form-group">
		                <label> Id Produto </label>
		                <?php 
							$data = array(
								'name'  => 'codigo',
								'id'    => 'codigo',
								'type'  => 'text',
								'class' => 'form-control',
								'readonly' => true
							);
							echo form_input($data);
																	
						?>
		            </div>

		            <div class="col-md-8 form-group">
		                <label> Descrição </label>
		                <?php 
							$data = array(
								'name'  => 'descricao',
								'id'    => 'descricao',
								'type'  => 'text',
								'class' => 'form-control'
							);
							echo form_input($data);
																
						?>
		                       
		            </div>
		        </div>

		        <div class="row">
		        	<div class="col-md-2 form-group">
			            <label> Preço de Compra </label>
		                <?php 
							$data = array(
								'name'  => 'precoCompra',
								'id'    => 'precoCompra',
								'type'  => 'text',
								'class' => 'form-control'

							);
			  				echo form_input($data);
																	
						?>
		                        
		            </div>
		            <div class="col-md-2 form-group">
			            <label> Preço de Venda </label>
		                <?php 
							$data = array(
								'name'  => 'precoVenda',
								'id'    => 'precoVenda',
								'type'  => 'text',
								'class' => 'form-control'
							);
			  				echo form_input($data);
																	
						?>
		                        
		            </div>
		        </div>

		        <div class="row">
		        	<div class="col-md-6 form-group">
			            <label> Observação </label>
		                <?php 
							$data = array(
								'name'  => 'obs',
								'id'    => 'obs',
								'type'  => 'text',
								'class' => 'form-control',
								'style' => 'height:90px;' 
							);	
			  				echo form_textarea($data);
																	
						?>
		                        
		            </div>
		        </div>

		        <div class="row pull-left">
		            <div class="col-md-12 form-group">
		                <a  class="btnCancelarProduto btn btn-danger"> Cancelar </a>
		                <a  class="btnSalvar btn btn-success">Salvar</a>
		            </div>
		        </div>	
			</div>
		</div>		
	</body>		


	<div id="msg-produto-cadastrado">
		Produto cadastrado com sucesso	
	</div>

	<div id="msg-produto-alterado">
		Produto alterado com sucesso
	</div>

	<div id="msg-cancelar-cadProduto">
		Tem certeza que deseja cancelar este cadastro de produto?
	</div>

	<div id="msg-validaDados">
		Os campos descrição, preço de compra e preço de venda
		são de preenchimento obrigatório
	</div>
	<div id="msg-validaPrecos">
		Você não pode cadastrar um produto com preço de venda
		menor ou igual ao preço de compra
	</div>
						