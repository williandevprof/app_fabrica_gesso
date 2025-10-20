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
        <script type="text/javascript" src="<?php echo base_url('js/pedido.js');?>"></script>
      
		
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
    					<label>Id Pedido</label>
    					<?php
    						$data  = array(
    							'name'   => 'pesIdPedido',
    							'id'     => 'pesIdPedido',
    							'type'   => 'text',
    							'class'  => 'form-control',
    							'onkeyup'=> 'auto_pedido_idPedido(this, event)'
    						);

    						echo form_input($data);
    					?>
    				</div>


					<?php echo form_open('pedido/pesquisar'); ?>

    				<div class="col-md-4 form-group">
    					<label>Cliente</label>
    					<?php


    						$data  = array(
    							'name'   => 'pesCliente',
    							'id'     => 'pesCliente',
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
								'name'  => 'btnPesPedidos',
								'id'    => 'btnPesPedidos',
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

    		<!-- modal -->
			<div id="cadPedidos" class="modalPedidos">		
				<h2>Cadastro de Pedidos</h2><hr>
	            <div class="row">
	                <div class="col-md-2 form-group">
	                    <label> Id Pedido </label>
	                   <?php 
	                        // campo de id do pedido	
	                   		$data = array(
								'name'   => 'codigo',
								'id'     => 'codigo',
								'type'   => 'text',
								'class'  => 'form-control',
								'readonly' => 'true'
							);
													
								echo form_input($data);

	                       // campo que pega o id do cliente para cadastrar na tabela pedido
							$data = array(
								'name'   => 'id_pessoa',
								'id'     => 'id_pessoa',
								'type'   => 'hidden',
								'class'  => 'form-control'
								
							);
													
								echo form_input($data);
						?>
	                </div>

	                <div class="col-md-8 form-group">
	                    <label> Cliente </label>
	                        <?php 
	                        	
	                       
								$data = array(
									'name'   => 'cliente',
									'id'     => 'cliente',
									'type'   => 'text',
									'class'  => 'form-control',
									'onkeyup'=> 'auto_cliente(this, event)'
																
								);
													
								echo form_input($data);
																									
							?>
	                       
	                </div>
	            </div>

	            <div class="row">
	            	<div class="col-md-2 form-group">
	                    <label> Data do Pedido</label>
	                         <?php 
								
								$data = array(
									'name'    => 'dataPedido',
									'id'	  => 'dataPedido',
									'class'   => 'form-control',
									'onchange'=> 'valida_dataPedido(this, event)'
								);
								echo form_input($data);
																
							?>
	                </div>

	                <div class="col-md-2 form-group">
	                       
	                    <label> Data de Entrega</label>
	                        <?php 
								
								$data = array(
									'name'    => 'dataEntrega',
									'id'	  => 'dataEntrega',
									'class'   => 'form-control',
									'onchange'=> 'valida_dataEntrega(this, event)'
								);
								echo form_input($data);
																
							?>
	                        
	                </div>
	            </div>
	                       
	            <br>

	            <div class="row">
	            	<div class="col-md-4 form-group">
	            		<label>Observação </label>
	                    <?php 
							$data = array(
								'name'  => 'obs',
								'id'    => 'obs',
								'class' => 'form-control',
								'style' => 'height: 90px'
																	
							);
							echo form_textarea($data);
															
						?>
	                        
	                
	            	</div>
	            </div>
				
				<br>
				
				<div class="row">
					<div class="col-md-10 form-group">
						<buton id="btn-itens-add" class="btn btn-info">Itens Adicionados</buton>	&nbsp;
						<buton id="addProduto" class="btn btn-primary">Adicionar Produto</buton>
					</div>
					
				</div>

				<div id="divAddProduto" class="row">
					<div class="col-md-4 form-group">
						<label>Descrição Produto </label>
						<?php
							$data = array(
								'id'   	  => 'descProduto',
								'name'    => 'descProduto',
								'type'    => 'text',
								'class'   => 'form-control',
								'onkeyup' => 'auto_produto(this, event) , enter_event(this, event)',
								/*'onclick' => 'click_event(this, event)'*/
							);

							echo form_input($data);


							// input hidden para colocar o id do produto
							$data = array(
								'id'   => 'id_produto',
								'name' => 'id_produto',
								'type' => 'hidden'
								
							);

							echo form_input($data);

						?>
					</div>
				</div>
				
				<br>
				
				<div id="dadosProduto">
					<div  class="row">
						<div class="col-md-2 form-group">
							<label>Quantidade</label>
							<?php
								$data = array(
									'id'    => 'qtde',
									'name'  => 'qtde',
									'type'  => 'number',
									'class' => 'form-control',
									'onblur'=> 'resSubTotal(this, event)'
								);

								echo form_input($data);
							?>
						</div>
						
						<div class="col-md-2 form-group">
							 <label>Preço </label>
							<?php
								$data = array(
									'id'   => 'preco',
									'name' => 'preco',
									'type' => 'text',
									'class'=> 'form-control',
									'readonly' => 'true'
								);

								echo form_input($data);
							?>
						</div>
						<div class="col-md-2 form-group">
							 <label>SubTotal </label>
							<?php
								$data = array(
									'id'   => 'subTotal',
									'name' => 'subTotal',
									'type' => 'text',
									'class'=> 'form-control',
									'readonly' => 'true'
								);

								echo form_input($data);
							?>
						</div>

					</div>

					<div class="row">
						<div class="col-md-3 form-group">
							<a id="addProdutoGrid"    class="btn btn-success">Adicionar Produto</a>
							<a id="updateProdutoGrid" class="btn btn-success">Alterar Produto</a>
						</div>
					</div>
				</div>	
				
				<br><br><br>				
				<div id="gridProdutos" class="row" style="width:1000px;">   
					<div class="alt_exc_prod">
						<button id="update_prod" class="btn btn-warning btn-min">Alterar</button>&nbsp;
					</div>

	        		<br>
	                <table id="tabProdutos" class="table table-hover table-bordered table-condensed">        
	        			<thead>
	        				<tr>
	                            <th style="width:40px;">Id Produto</th>
	                            <th style="width:400px;">Descrição</th>
	                            <th style="width:30px;">Quantidade</th>
	                            <th style="width:50px;">Preço</th>
	                            <th style="width:50px;">SubTotal</th>
	                            <!-- coluna para colocar o numero da posição 
	                            do array dos produtos para poderem ser alterados-->
	                            <th style="width:50px; display:none">Identificador</th>
	                               
	                        </tr>
	        			</thead> 
	        			<tbody>
	        					
	        			</tbody>   
	                </table>        
	                            
				</div>

				<br>
				<div class="row pull-left">
					<div class="col-md-4 form-group">
						<label for="">SubTotal</label>
						<?php
							$data = array(
								'id'   => 'subTotalFinal',
								'name' => 'subTotalFinal',
								'type' => 'text',
								'class'=> 'form-control',
								'readonly' => 'true'

							);

							echo form_input($data);
						?>
					</div>
					<div class="col-md-4 form-group">
						<label for="">Desconto</label>
						<?php
							$data = array(
								'id'    => 'desconto',
								'name'  => 'desconto',
								'type'  => 'text',
								'class' => 'form-control',
								'onblur'=> 'addDesconto(this, event)'

							);

							echo form_input($data);
						?>
					</div>	
					<div class="col-md-4 form-group">
						<label for="">Acréscimo</label>
						<?php
							$data = array(
								'id'   => 'acrescimo',
								'name' => 'acrescimo',
								'type' => 'text',
								'class'=> 'form-control',
								'onblur'=> 'addAcrescimo(this, event)'

							);

							echo form_input($data);
						?>
					</div>	
					<div class="col-md-4 form-group">
						<label for="">Total</label>
						<?php
							$data = array(
								'id'   => 'total',
								'name' => 'total',
								'type' => 'text',
								'class'=> 'form-control',
								'readonly' => 'true'

							);

							echo form_input($data);
						?>
					</div>		
				</div>	
				<br><br>
	            
	            <div class="row">
	                <div class="col-md-12 form-group">
	                    <a class="btn btn-danger cancelarPedido"> Cancelar</a>
	                       
	                    <a id="salvar" class="btn btn-success">Salvar</a>    
	                </div>
	            </div>
			</div>

			<div id="mensagem" title="Aviso" style="display:none">
				 <p>favor teclar enter para selecionar o produto</p> 
			</div>

			
	<!-- botoes -->
	 <div class="row">
        
        <a id="btnAddPedido"     class="btn btn-success">Adicionar</a>&nbsp;&nbsp;
        <a href="<?php echo base_url('form_relatorio_pedido');?>" id="btnPrintPedido"   class="btn btn-info">Relatório</a>&nbsp;&nbsp;
        <a class='btn btn-info btnVisualizarPedido'>Vizualizar Pedido</a>&nbsp;&nbsp;
        <a class='btn btn-info btnVisualizarPedidoJquery'>Vizualizar Pedido</a>&nbsp;&nbsp;
        <a id="btnAlterarStatus" class="btn btn-warning">Alterar Status</a>&nbsp;&nbsp;
        <a id="btnGerarVendas"   class="btn btn-primary">Gerar Venda</a>
    </div>   
    <br><br>
    <!-- lista de pedidos -->
    <div id="wrapper">
	    <div id="green-contents" class="contents" style="border: solid 1px #5f9000;">
		    <div id="dadosSQL">                    	
        		
	            <table id="mt" class="pessoa_Fisica_Grid table table-hover table-bordered table-condensed">        
	        	    <caption> Lista de Pedidos</caption>
	        			<thead>                
	                        <tr>
	                            <th>Id Pedido</th>
	                            <th>Cliente</th>
	                            <th>Data do Pedido</th>
	                            <th>Status</th>
	                            <th>Total Bruto</th>
	                            <th>Total Liquido</th>
	                            <th>Comprovante<br> de Entrega</th>
	                                
	                        </tr>
	                    </thead>
	                    <tbody>        
	                        <?php 
	                                                    
	                            //if(isset($_POST["pesquisar"]))
	                            //{
	                        		// realiza o foreach somente se tiver dados 
	                        		// na tabela 
	                        		if($pedidos != false)
	                        		{

	                        			foreach ($pedidos as $pedido)
	                        			{
	                                              
		                                    //$pessoa = "Pessoa Física";                  
		                                    echo "<tr class='text-success linhas_sql'>";   
		                                    echo "<td>";
		                                    echo $pedido->idPedido;
		                                    echo "</td>";
		                                    echo "<td>";
		                                    echo $pedido->Nome;
		                                    echo "</td>";
		                                    echo "<td>";
		                                    // metodo para converter a data do formato mysql para o brasileiro
											$pedido->Data_Pedido = implode("/",array_reverse(explode("-",$pedido->Data_Pedido )));
		                                    echo $pedido->Data_Pedido;
		                                    echo "</td>";
		                                    echo "<td class='situation'>";
		                                    echo $pedido->Situacao;
		                                    echo "</td>";
		                                    echo "<td>";
		                                    echo $pedido->Total_Bruto;
		                                    echo "</td>";
		                                    echo "<td>";
		                                    echo $pedido->Total_Liquido;
		                                    echo "</td>";
		                                    
		                                    echo "<td>";
		                                    	// mostra o botão somente se o status for igual a entregue ou faturado
		                                    	if (($pedido->Situacao == "Entregue") || ($pedido->Situacao == "Faturado"))
		                                    	{
		                                    		// abre o formulario para enviar para o metodo gerar_comprovanteEntrega
	                                                // passando o idPedido como argumento na url 
	                                                echo form_open('comprovante_entrega/gerar_comprovanteEntrega/'.$pedido->idPedido);
	                                                    // cria o input de imprimir
	                                                    $data = array(
	                                                        'name'  => 'comprovante-entrega',
	                                                        'id'    => 'comprovante-entrega',
	                                                        'class' => 'btn btn-info',
	                                                        'type'  => 'submit',
	                                                        'value' => 'Imprimir' 
	                                                        );
	                                                    
	                                                    echo form_input($data);
	                                                echo form_close();
		                                    	}
                                                
                                                
			                                    // input do tipo hidden para guardar o id do pedido para recuperar 
			                                    // no metodo de alterar status e gerar venda
			                                    echo "<input type='hidden' id='identificacaoPedido' value='".$pedido->idPedido."'>";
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
                            <th>Id Pedido</th>
	                        <th>Cliente</th>
	                        <th>Data do Pedido</th>
	                        <th>Status</th>
	                        <th>Total Bruto</th>
	                        <th>Total Liquido</th>
	                        <th>Comprovante<br> de Entrega</th>
                                
                        </tr>
                    </thead>
                    <tbody>        
                        <?php 
                                                    
                            //if(isset($_POST["pesquisar"]))
                            //{

                               // foreach ($pedidos as $pedido) {

                        		// realiza o foreach somente se tiver dados 
                        		// na tabela 
                        		if($pedidos != false)
                        		{
                                              
                                    //$pessoa = "Pessoa Física";                  
                                    echo "<tr class='text-success'>";   
                                    echo "<td id='idPed'>";
                                    
                                    echo "</td>";
                                    echo "<td id='cli'>";
                                    
                                    echo "</td>";
                                    echo "<td id='datePedido'>";
                                    
                                    echo "</td>";
                                    echo "<td id='state'>";
                                   
                                    echo "</td>";
                                    echo "<td id='totalBruto'>";
                                   
                                    echo "</td>";
                                    echo "<td id='totalLiquido'>";
                                    
                                    echo "</td>";
                                    echo "<td>";
                                    			
                                    		// abre o formulario para enviar para o metodo gerar_comprovanteEntrega
                                            // passando o idpedido como argumento na url 
                                           
                                            echo form_open('comprovante_entrega/gerar_comprovanteEntrega/');
                                            // cria o input de imprimir
                                                 $data = array(
                                                    'name'  => 'imprimir-pedido',
                                                    'id'    => 'imprimir-pedido',
                                                    'class' => 'btn btn-info',
                                                    'type'  => 'submit',
                                                    'value' => 'Imprimir' 
                                                );
                                                       
                                                echo form_input($data);

                                                // input hidden para armazenar o id do pedido 
                                                // para ser recuperada no controller
                                                 $data = array(
                                                    'name'  => 'input_idPedido',
                                                    'id'    => 'input_idPedido',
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

            <div id="modalUpdateStatusPedido">
            	<!-- modal altera status pedido -->
				<h2>Alterar Status do Pedido</h2><hr>
	            <div class="row">
	                <div class="col-md-2 form-group">
	                    <label> id Pedido </label>
	                   <?php 
	                        // campo de id do pedido	
	                   		$data = array(
								'name'     => 'ped',
								'id'       => 'ped',
								'type'     => 'text',
								'class'    => 'form-control',
								'readonly' => 'true'
							);
													
								echo form_input($data);
						?>
					</div>

					<div class="col-md-6 form-group">
	                    <label> Cliente </label>
	                   <?php 
	                        
	                   		$data = array(
								'name'     => 'clien',
								'id'       => 'clien',
								'type'     => 'text',
								'class'    => 'form-control',
								'readonly' => 'true'
							);
													
								echo form_input($data);
						?>
					</div>

					<div class="col-md-2 form-group">
						<label>Status Atual</label>
	    					<?php
	    						$data = array(
								'name'     => 'stAtual',
								'id'       => 'stAtual',
								'type'     => 'text',
								'class'    => 'form-control',
								'readonly' => 'true'
							);
													
								echo form_input($data);
	                        ?>  
	                </div>  
					
					<div class="col-md-2 form-group">
						<label>Alterar Status</label>
							<?php

								// monta o array para preencher o quarto parametro do dropdown
	                            $attributes = array(
	                                'id'       =>  'pesSituacao',
	                                'class'    =>  'form-control',
	                                'onChange' =>  'verifica_status_cancelado()'
	                            );  

	    						$options = array(
	                                'Aberto'     => 'Aberto',
	                                'Pronto'     => 'Pronto',
	                                'Entregue'   => 'Entregue',
	                                'Cancelado'  => 'Cancelado',
	                                
	                               
	                            );

	                            echo form_dropdown('pesSituacao', $options, '', $attributes );
	                        ?>  
	                </div>          
				</div>

				<div class="row">
					<div class="col-md-2 form-group">
						<label> Data do Pedido </label>
	                    <?php 
	                        // campo de id do pedido	
	                   		$data = array(
								'name'     => 'datePed',
								'id'       => 'datePed',
								'type'     => 'text',
								'class'    => 'form-control',
								'readonly' => 'true'
							);
													
							echo form_input($data);
						?>
					</div>

					<div class="col-md-2 form-group">
						<label> Valor do Pedido </label>
	                    <?php 
	                        // campo de id do pedido	
	                   		$data = array(
								'name'     => 'valorPed',
								'id'       => 'valorPed',
								'type'     => 'text',
								'class'    => 'form-control',
								'readonly' => 'true'
							);
													
							echo form_input($data);
						?>
					</div>
				
				</div>

				<div id="divMotivo">
					<div class="row">
					
						<div class="col-md-12 form-group">
							<label> Motivo do Cancelamento </label>
		                    <?php 
		                        // campo de id do pedido	
		                   		$data = array(
									'name'     => 'motivo',
									'id'       => 'motivo',
									'type'     => 'text',
									'class'    => 'form-control',
									
								);
														
								echo form_input($data);
							?>
					
						</div>
						
					</div>

					<div class="row">
						<div class="col-md-4 form-group">
							<label> Data do Cancelamento </label>
		                    <?php 
		                        // campo de id do pedido	
		                   		$data = array(
									'name'     => 'data_cancelamento',
									'id'       => 'data_cancelamento',
									'type'     => 'text',
									'class'    => 'form-control',
									
								);
														
								echo form_input($data);
							?>
					
						</div>
					</div>
				</div>

				<br>
				<div class="row">
					<div class="col-md-4 form-group">
						<a class="btn btn-danger"  id="btnCancelarUptadeStatus">Cancelar</a>&nbsp;
			 			<a class="btn btn-success" id="btn-uptadeStatus">Salvar</a>
					</div>
				</div>	
            </div>


            <div id="modalGerarVenda">
            	<!-- modal gerar venda -->
				<h2>Gerar Venda de Pedido</h2><hr>
	            <div class="row">
	                <div class="col-md-2 form-group">
	                    <label> id Pedido </label>
	                   <?php 
	                        // campo de id do pedido	
	                   		$data = array(
								'name'     => 'pedidoVenda',
								'id'       => 'pedidoVenda',
								'type'     => 'text',
								'class'    => 'form-control',
								'readonly' => 'true'
							);
													
								echo form_input($data);
						?>
					</div>

					<div class="col-md-6 form-group">
	                    <label> Cliente </label>
	                   <?php 
	                        
	                   		$data = array(
								'name'     => 'clienteVenda',
								'id'       => 'clienteVenda',
								'type'     => 'text',
								'class'    => 'form-control',
								'readonly' => 'true'
							);
													
								echo form_input($data);
						?>
					</div>

					<div class="col-md-2 form-group">
						<label>Status Atual</label>
	    					<?php
	    						$data = array(
								'name'     => 'stAtualVenda',
								'id'       => 'stAtualVenda',
								'type'     => 'text',
								'class'    => 'form-control',
								'readonly' => 'true'
							);
													
								echo form_input($data);
	                        ?>  
	                </div>  
					
					<div class="col-md-2 form-group">
						<label>Alterar Status</label>
	    					<?php
	    						$options = array(
	                                'Faturado'  => 'Faturado',
	                                
	                               
	                            );

	                            echo form_dropdown('pesSituacaoVenda', $options, '', 'class = "form-control" id="pesSituacaoVenda"');
	                        ?>  
	                </div>          
				</div>

				<div class="row">
					<div class="col-md-2 form-group">
						<label> Data da Venda </label>
	                    <?php 
	                        // data da venda	
	                   		$data = array(
								'name'     => 'dateVenda',
								'id'       => 'dateVenda',
								'type'     => 'text',
								'class'    => 'form-control',
								'readonly' => 'true'
							);
													
							echo form_input($data);
						?>
					</div>

					<div class="col-md-2 form-group">
						<label> Valor da Venda </label>
	                    <?php 
	                        // campo de id do pedido	
	                   		$data = array(
								'name'     => 'valorVenda',
								'id'       => 'valorVenda',
								'type'     => 'text',
								'class'    => 'form-control',
								'readonly' => 'true'
							);
													
							echo form_input($data);
						?>
					</div>
				</div>
				<br>
				<div class="row">
					<div class="col-md-4 form-group">
						<a class="btn btn-danger"  id="btnCancelarVenda">Cancelar</a>&nbsp;
			 			<a class="btn btn-success" id="btnGerarVenda">Salvar</a>
					</div>
				</div>	
            </div>
		
		</div> <!-- fechamento da div de conteudo -->

		<div id="msg_pedido_cadastrado">
			Pedido cadastrado com sucesso
		</div>
		<div id="msg_pedido_alterado">
			Pedido alterado com sucesso
		</div>
		<div id="msg-selecione-pedido-alterar">
			Por favor selecione um produto para ser editado
		</div>
		<div id="msg-cancelar-pedido">
			Tem certeza que deseja cancelar ou sair
			do cadastro desse pedido?
		</div>
		<div id="msg-validacao-desconto">
			Você não pode dar um desconto maior ou igual o valor total do pedido
		</div>
		<div id="msg-validacao-acrescimo">
			Você não pode dar um acrescimo menor do que zero
		</div>
		<div id="msg-valida-cliente">
			O cliente não está cadastrado, ou o cliente está inativo,
			ou o campo não está preenchido.
		</div>
		<div id="msg-valida-produto">
			Produto não cadastrado no sistema ou campo não preenchido
		</div>
		<div id="msg-valida-dataPedido">
			A data do pedido não pode ser anterior a data de hoje
		</div>
		<div id="msg-valida-dataEntrega">
			A data da entrega não pode ser inferior a data de pedido
		</div>
		<div id="msg-valida-updateStatus">
			Nenhum pedido selecionado na tabela
		</div>
		<div id="msg_status_alterado">
			Status do pedido alterado com sucesso
		</div>
		<div id="msg-valida-qtde">
			O campo quantidade não pode estar vazio
			ou ser igual ou menor do que zero 
		</div>
		<div id="msg-valida-produtoPedido">
			Você não pode cadastrar um pedido sem adicionar nenhum produto!
		</div>
		<div id="msg-cancelarUpdateStatus">
			Tem certeza que deseja cancelar a alteração de status do pedido?
		</div>
		<div id="msg-venda-gerada">
			Venda Realizada com sucesso
		</div>
		<div id="msg-valida-st-aberto">
			Você não pode realizar venda de pedidos em aberto.
			O faturamento só pode ser realizado com pedidos Entregue.
		</div>
		<div id="msg-valida-st-cancelado">
			Você não pode realizar venda de pedidos cancelado.
			O faturamento só pode ser realizado com pedidos Entregue.
		</div>
		<div id="msg-valida-st-faturado">
			Este pedido já está faturado.
			O faturamento só pode ser realizado com pedidos Entregue.
		</div>
		<div id="msg-valida-st-pronto">
			Você não pode realizar venda de pedidos pronto.
			O faturamento só pode ser realizado com pedidos Entregue.
		</div>
		
		<div id="msg-cancelar-gerar-venda">
			Tem certeza que deseja cancelar esta venda? 
		</div>
		<div id="msg-confirm-gerar-venda">
			Tem certeza que deseja gerar a venda desse produto?
		</div>
		<div id="msg-valida-produto-estoque">
			A quantidade desse produto no estoque é insuficiente
			para realizar o pedido
		</div>
		<div id="msg-valida-data-pedido">
			Você não pode cadastrar um pedido sem especificar uma data
		</div>
		<div id="msg-valida-update-st-faturado">
			Você não pode alterar o status desse pedido.
			O mesmo já foi faturado
		</div>
		<div id="msg-valida-update-st-cancelado">
			Você não pode alterar o status de pedidos cancelados
		</div>
		<div id="msg-valida-produtoCompra">
			Cadastre ao menos uma compra antes de realizar um pedido
		</div>
		<div id="msg-valida-produtoForm">
			Cadastre ao menos um produto antes de realizar um pedido
		</div>
		<div id="msg-valida-produtoGrid">
			Você só pode adicionar um produto por pedido
		</div>
		<div id="msg-avisa_quantidade_estoque">
			A quantidade de algum desses itens cadastrados
			é menor ou igual a 50. 
			Favor verificar o estoque e realizar novas compras.
		</div>
		<div id="msg_valida_motivo_data_cancelamento">
			Os campos motivo de cancelamento e data de cancelamento
			são de preenchimento obrigatório
		</div>
		<div id="msg-valida-produto-repetido">
			Este Produto já foi adicionado a grid
		</div>
		<div id="msg-valida-comprovanteEntrega">
			Somente pedidos com o status entregue, podem 
			gerar comprovantes de entrega
		</div>

		

