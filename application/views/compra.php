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
        <script type="text/javascript" src="<?php echo base_url('js/compra.js');?>"></script>
      
		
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
					<?php echo form_open('compra/pesquisar'); ?>

    				<div class="col-md-4 form-group">
    					<label>Pesquisar Compras</label>
    					<?php
    					$data = array(
								'name' => 'pesCompra',
								'id'   => 'pesCompra',
								'type' => 'text',
								'size' => '30',
								'class'=> 'form-control',
								'onkeyup' => 'pesquisaCompra(this, event), auto_produtoPes(this, event)'
							);
												
							echo form_input($data); echo "&nbsp";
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
								'name'  => 'btnPesCompra',
								'id'    => 'btnPesCompra',
								'value' => 'Buscar',
								'class' => 'btn btn-success btn-large'	
							);								
								
							echo form_submit($data);
						?>		
    					
    				    					
    				</div>
					<?php echo form_close(); ?>
					
				
				</div>		
			</header>
			

			<div class="row">
				<a class="btnAdicionar btn btn-success">Adicionar</a>
				<a href="<?php echo base_url('form_relatorio_compra');?>" class="btnAdicionar btn btn-info">Relatório</a>
			</div>

			<br><br>
			<div id="wrapper">
		        		        
		        <div id="green-contents" class="contents" style="border: solid 1px #5f9000;">

					<div id="dadosSQL">
						<table id="mt" class="table table-hover table-bordered table-condensed">
						<caption> Lista de Compras</caption>
							<thead>
								<tr>
									<th>Id Compras</th>
									<th>Produto</th>
									<th>Preço de Compra</th>
									<th>Quantidade</th>
									<th>Total da Compra</th>
									<th>Data da Compra</th>
									
								</tr>
							</thead>
							<tbody>
								<?php 
									//if(isset($_POST["pesquisar"]))
									//{
										// realiza o foreach somente se tiver 
										// dados na tabela
										if ($compras != false)
										{

											foreach ($compras as $compra) 
											{
												echo "<tr class='text-success'>";	
												echo "<td>";
												echo $compra->idCompras;
												echo "</td>";
												echo "<td>";
												echo $compra->Produto;
												echo "</td>";
												echo "<td>";
												echo $compra->Preco_compra;
												echo "</td>";
												echo "<td>";
												echo $compra->Quantidade;
												echo "</td>";
												echo "<td>";
												echo $compra->Total_Compra;
												echo "</td>";
												echo "<td>";
												// metodo para converter a data do formato mysql para o brasileiro
												$compra->Data_compra = implode("/",array_reverse(explode("-",$compra->Data_compra )));
												echo $compra->Data_compra;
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
				<caption> Lista de Compras</caption>
					<thead>
						<tr>
							<th>Id Compras</th>
							<th>Produto</th>
							<th>Preço de Compra</th>
							<th>Quantidade</th>
							<th>Total da Compra</th>
							<th>Data da Compra</th>
							
						</tr>
					</thead>
					<tbody>
						<?php 
							//if(isset($_POST["pesquisar"]))
							//{
								//foreach ($produtos as $produto) 
								//{
								// realiza a lista somente se tiver 
								// dados na tabela
								if ($compras != false)
								{

									echo "<tr class='text-success'>";	
									echo "<td id='id_compra'>";
									
									echo "</td>";
									echo "<td id='produto'>";
									
									echo "</td>";
									echo "<td id='preco_compra'>";
									
									echo "</td>";
									echo "<td id='quantidade'>";
									
									echo "</td>";
									echo "<td id='total_compra'>";
									
									echo "</td>";
									echo "<td id='data_compra'>";
									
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
			<div id="modalCompra">
				
				<h2>Cadastro de Compra de Produtos</h2><hr>
		        
		        <div class="row">
		            <div class="col-md-2 form-group">
		                <label> Id Compra </label>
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
								'name'  => 'descProduto',
								'id'    => 'descProduto',
								'type'  => 'text',
								'class' => 'form-control',
								'onkeyup' => 'auto_produto(this, event), enter_event(this, event)'
							);
							echo form_input($data);
							// input do tipo hidden para armazenar o id do produto
							$data = array(
								'name'  => 'idProduto',
								'id'    => 'idProduto',
								'type'  => 'hidden',
								'class' => 'form-control',
								'readonly' => 'true'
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
								'class' => 'form-control',
								'readonly' => 'true'

							);
			  				echo form_input($data);
																	
						?>
		                        
		            </div>
		            <div class="col-md-2 form-group">
			            <label> Quantidade </label>
		                <?php 
							$data = array(
								'name'  => 'qtde',
								'id'    => 'qtde',
								'type'  => 'number',
								'class' => 'form-control',
								'onblur'=> 'TotalCompra(this, event)'								
							);
			  				echo form_input($data);
																	
						?>
		                        
		            </div>

		            <div class="col-md-2 form-group">
			            <label> Total </label>
		                <?php 
							$data = array(
								'name'  => 'total',
								'id'    => 'total',
								'type'  => 'text',
								'class' => 'form-control',
								'readonly' => 'true'
								 
							);	
			  				echo form_input($data);
																	
						?>
		                        
		            </div>

		            <div class="col-md-2 form-group">
			            <label> Data da Compra </label>
		                <?php 
							$data = array(
								'name'  => 'dataCompra',
								'id'    => 'dataCompra',
								'type'  => 'text',
								'class' => 'form-control'
																 
							);	
			  				echo form_input($data);
																	
						?>
		                        
		            </div>
		        </div>
				<br><br>
		        <div class="row pull-left">
		            <div class="col-md-12 form-group">
		                <a  class="btnCancelarCompra btn btn-danger"> Cancelar </a>
		                <a  class="btnSalvar btn btn-success">Salvar</a>
		            </div>
		        </div>	
			</div>
		</div>		
	</body>		


	<div id="msg-compra-cadastrada">
		Compra cadastrada com sucesso	
	</div>

	<div id="msg-compra-alterada">
		Compra alterada com sucesso
	</div>

	<div id="msg-cancelar-compra">
		Tem certeza que deseja cancelar esta compra?
	</div>
	<div id="msg-valida-produto">
  		Produto não cadastrado no sistema ou campo não preenchido
    </div>
    <div id="msg-valida-qtde">
		O campo quantidade não pode estar vazio 
	</div>
	<div id="msg-valida-produtoCompra">
		Cadastre ao menos um produto antes de realizar uma compra
	</div>
						