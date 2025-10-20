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
        <script type="text/javascript" src="<?php echo base_url('js/usuario.js');?>"></script>
      
		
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
			
			<header class="page-header">
				
				<div class="row">

					<?php echo form_open('usuario/pesquisar'); ?>
					
					<div class="col-md-6 form-group">
						<?php
							echo form_label('Pesquisar Usuário');

							echo "&nbsp;";echo "&nbsp;";

							
							$data = array(
								'name' => 'pesUsuario',
								'id'   => 'pesUsuario',
								'type' => 'text',
								'size' => '30',
								'class'=> 'form-control',
								//'onkeyup'   => 'pesquisaProduto(this, event)'
							);
												
							echo form_input($data); echo "&nbsp";

		 					
						?>
						
					</div>
					
					<div class="col-md-2 form-group">
						<br>
						<?php
    						$data = array(
								'name'  => 'btnPesUsuario',
								'id'    => 'btnPesUsuario',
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
				<a class="btnAdicionar btn btn-success">Adicionar</a>
			</div>

			<br><br>
			<div id="wrapper">
		        		        
		        <div id="green-contents" class="contents" style="border: solid 1px #5f9000;">

					<div id="dadosSQL">
						<table id="mt" class="table table-hover table-bordered table-condensed">
						<caption> Lista de Usuários</caption>
							<thead>
								<tr>
									<th>Nome</th>
									<th>Usuário</th>
									<th>Email</th>
									<th>Nível de Acesso</th>
									<th>Editar</th>
									
								</tr>
							</thead>
							<tbody>
								<?php 
									//if(isset($_POST["pesquisar"]))
									//{
										// realiz o foreach somente se tiver 
										// dados na tabela
										if ($usuarios != false)
										{
											
											foreach ($usuarios as $usuario) 
											{
												echo "<tr class='text-success'>";	
												echo "<td>";
												echo $usuario->Nome;
												echo "</td>";
												echo "<td>";
												echo $usuario->Usuario;
												echo "</td>";
												echo "<td>";
												echo $usuario->Email;
												echo "</td>";
												echo "<td>";
												echo $usuario->Nivel_Acesso;
												echo "</td>";
												echo "<td>";
												echo "<a idUsuario='".$usuario->idUsuario."' class='btn btn-warning btnEditarUsuario'>Alterar</a>";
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
								if ($usuarios != false)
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
			<div id="modalUsuario">
				
				<h2>Cadastro de Usuário</h2><hr>
		        
		        <div class="row">
		            <div class="col-md-2 form-group">
		                <label> Id Usuário </label>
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
		            <div class="col-md-8 form-group">
		                <label> Nome </label>
		                <?php 
							$data = array(
								'name'  => 'nome',
								'id'    => 'nome',
								'type'  => 'text',
								'class' => 'form-control'
							);
							echo form_input($data);
																
						?>
		                       
		            </div>
		        </div>

		        <div class="row">
		        	
		        	<div class="col-md-4 form-group">
			            <label> Usuário </label>
		                <?php 
							$data = array(
								'name'  => 'usuario',
								'id'    => 'usuario',
								'type'  => 'text',
								'class' => 'form-control'

							);
			  				echo form_input($data);
																	
						?>
		                        
		            </div>

		            <div class="col-md-4 form-group">
			            <label> Email </label>
		                <?php 
							$data = array(
								'name'  => 'email',
								'id'    => 'email',
								'type'  => 'text',
								'class' => 'form-control'

							);
			  				echo form_input($data);
																	
						?>
		                        
		            </div>
		        </div>

		        <div class="row">
		        		
		        	<div class="col-md-4 form-group">
			            <label> Senha </label>
		                <?php 
							$data = array(
								'name'  => 'senha',
								'id'    => 'senha',
								'type'  => 'password',
								'class' => 'form-control'
							);
			  				echo form_input($data);
																	
						?>
		                        
		            </div>

		            <div class="col-md-4 form-group">
			            <label> Confirmar Senha </label>
		                <?php 
							$data = array(
								'name'  => 'confSenha',
								'id'    => 'confSenha',
								'type'  => 'password',
								'class' => 'form-control'
							);
			  				echo form_input($data);
																	
						?>
		                        
		            </div>
		        </div>


		        <div class="row pull-left">
		            <div class="col-md-12 form-group">
		                <a  class="btnCancelarUsuario btn btn-danger"> Cancelar </a>
		                <a  class="btnSalvar btn btn-success">Salvar</a>
		            </div>
		        </div>	
			</div>
		</div>		
	</body>	

<div id="msg-valida-inputs">
	Todos os campos são de preenchimento obrigatório
</div>
<div id="msg-valida-confSenha">
	Senha não confirmada
</div>
<div id="msg-valida-sizeSenha">
	A senha deve ter pelo menos 8 caracteres
</div>	
<div id="msg-usuario-cadastrado">
	Usuário cadastrado com sucesso
</div>	
<div id="msg-usuario-alterado">
	Usuário alterado com sucesso
</div>
<div id="msg-cancelar-cadUsuario">
	Tem certeza que deseja cancelar o cadastro de usuário?
</div>
