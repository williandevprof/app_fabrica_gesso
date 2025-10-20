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
        <script type="text/javascript" src="<?php echo base_url('js/cidade.js');?>"></script>
      
		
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
					<div class="col-md-6 form-group">
						<?php
							echo form_label('Pesquisar Cidade');

							echo "&nbsp;";echo "&nbsp;";

							echo form_open();

							$data = array(
								'name' => 'pesCidade',
								'id'   => 'pesCidade',
								'type' => 'text',
								'size' => '30',
								'class'=> 'form-control',
								'placeholder'=> 'Digite o nome da cidade para realizar a busca',
								'onkeyup'   => 'pesquisaCidade(this, event), auto_cidade(this, event)'
							);
												
							echo form_input($data); echo "&nbsp";

		 					echo form_close();
						?>
						
					</div>
											
				</div>		
			</header>
			

			<div class="row">
				<a class="btnAdicionar btn btn-success">Adicionar</a>
			</div>

			<br><br>
			<div id="wrapper">
		        		        
		        <div id="green-contents" class="contents" style="border: solid 1px #5f9000;">

					<div id="dadosSQL">
						<table id="mt" class="table table-hover table-bordered table-condensed">
						<caption> Lista de Cidades</caption>
							<thead>
								<tr>
									<th>Id Cidade</th>
									<th>Cidade</th>
									<th>Estado</th>
									<th>Editar</th>
								</tr>
							</thead>
							<tbody>
								<?php 
									//if(isset($_POST["pesquisar"]))
									//{
										// realiza o foreach somente se tiver 
										// dados na tabela
										if ($cidade != false)
										{

											foreach ($cidade as $cidade) 
											{
												echo "<tr class='text-success'>";	
												echo "<td>";
												echo $cidade->idCidade;
												echo "</td>";
												echo "<td>";
												echo $cidade->Cidade;
												echo "</td>";
												echo "<td>";
												echo $cidade->Estado;
												echo "</td>";
												echo "<td>";
												echo "<a idCidade='".$cidade->idCidade."' class='btn btn-warning btnEditarCidade'>Alterar</a>";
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
				<caption> Lista de Cidades</caption>
					<thead>
						<tr>
							<th>Id Cidade</th>
							<th>Cidade</th>
							<th>Estado</th>
							<th>Editar</th>
						</tr>
					</thead>
					<tbody>
						<?php 
							//if(isset($_POST["pesquisar"]))
							//{
								// realiza a lista somente se tiver 
								// dados na tabela
								if ($cidade != false)
								{
									echo "<tr class='text-success'>";	
									echo "<td id='id_cidade'>";
									
									echo "</td>";
									echo "<td id='city'>";
									
									echo "</td>";
									echo "<td id='state'>";
									
									echo "</td>";
									
									echo "<td>";
									echo "<a class='btn btn-warning btnEditarCidadeJQuery'>Alterar</a>";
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
			<div id="modalCidade">
				
				<h2>Cadastro de Cidade</h2><hr>

				<div class="row">
					<div class="col-md-2 form-group">
		                <label> Id Cidade </label>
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
				</div>
		        
		        <div class="row">
		            
		            <div class="col-md-6 form-group">
		                <label> Cidade </label>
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
		        			            
		            <div class="col-md-6 form-group">
		                <label> Estado </label>
		                <?php 
							
                            $i = 1;
                            foreach ($estado as $estado) {
                                $valor[$i] = $estado->Estado;
                                           
                                $i++;
                            }

                            echo form_dropdown('estado', $valor, '', 'class = "form-control" id="estado"');

															
						?>
		                       
		            </div>
		        </div>

		        
		        <div class="row pull-left">
		            <div class="col-md-12 form-group">
		                <a  class="btnCancelarCidade btn btn-danger"> Cancelar </a>
		                <a  class="btnSalvarCidade btn btn-success">Salvar</a>
		            </div>
		        </div>	
			</div>
		</div>		
	</body>	


	<div id="msg-cidade-cadastrada">
		Cidade cadastrada com sucesso
	</div>	

	<div id="msg-cidade-alterada">
		Cidade alterada com sucesso
	</div>

	<div id="msg-cancelar-cadCidade">
		Tem certeza que deseja cancelar o cadastro de cidade?
	</div>
	<div id="msg-valida-cidade">
		O campo cidade é de preenchimento obrigatório 
	</div>
