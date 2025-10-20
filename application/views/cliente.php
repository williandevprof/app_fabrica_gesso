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
        <script type="text/javascript" src="<?php echo base_url('js/cadastroCliente.js');?>"></script>
        <script type="text/javascript" src="<?php echo base_url('js/cliente.js');?>"></script>
      
        
    </head>
    <body>

        <?php 
            // inclui o arquivo de endereço dos icones
            include_once("icones.php");

            // inclui o arquivo de menu
            include_once("menu.php");
        ?> 
    <div class="container">

    <div class="row">
         <div class="col-md-6 form-group">

            <div id="pesClienteFisica">
                <?php

                    echo form_label('Cliente Pessoa Física');
                                  
                    echo "&nbsp;";echo "&nbsp;";

                    $data = array(
                        'id'         => 'pesClientes',
                        'name'       => 'pesClientes',
                        'size'       => '30',
                        'class'      => 'form-control',
                        'placeholder'=> 'Digite o nome do cliente para realizar a busca',
                        'onkeyup'    => 'pesquisaCliente(this, event), auto_cliente_pes(this, event)'

                    );
                    echo form_input($data); echo "&nbsp";
                ?>  
            </div>

            <div id="pesClienteJuridica">
                <?php

                    echo form_label('Cliente Pessoa Juridica');
                                  
                    echo "&nbsp;";echo "&nbsp;";

                    $data = array(
                        'id'        => 'pesClientesJuridica',
                        'name'      => 'pesClientesJuridica',
                        'size'      => '30',
                        'class'     => 'form-control',
                        'placeholder'=> 'Digite o nome do cliente para realizar a busca',
                        'onkeyup'   => 'pesquisaClienteJuridica(this, event), auto_cliente_pesJ(this, event)'

                    );
                    echo form_input($data); echo "&nbsp";
                ?>  
            </div>
    		
        </div>
        <br>
           	
    </div>
    <br>
    <div class="row">
        <div class="col-md-4 form-group">
            <?php 
                // input pessoa física 
                   
                echo form_label('Pessoa Física');
                              
                echo "&nbsp;";echo "&nbsp;";

                $data = array(
                    'class' => 'pessoa_grid',
                    'id'    => 'pessoaFisica_Grid',
                    'value' => 'Pessoa Física',
                    'name'  => 'pessoa',
                    'type'  => 'radio',
                    'value' => 'fisica'

                );

                echo form_radio($data);

                //____________________________________//
                //input pessoa jurídica

                echo form_label('Pessoa Juridica');

                echo "&nbsp;";echo "&nbsp;";

                $data = array(
                    'class' => 'pessoa_grid',
                    'value' => 'Pessoa Juridica',
                    'name'  => 'pessoa',
                    'type'  => 'radio', 
                    'value' => 'juridica'
                );

                echo form_radio($data);

            ?>
        </div>
    </div> 

    <div class="row">
        
        <a id="btnAdicionar" class="btn btn-success">Adicionar</a>
        <a href="<?php echo base_url('form_relatorio_cliente');?>" class="btnAdicionar btn btn-info">Relatório</a>
    </div>   

    <br><br>
    <div id="wrapper">
                                
        <div id="green-contents" class="contents" style="border: solid 1px #5f9000;">
            
            <div id="dadosSQL">                	
        		
                <table id="mt" class="pessoa_Fisica_Grid table table-hover table-bordered table-condensed">        
            	    <caption> Lista de Clientes Pessoa Fisica</caption>
                            
                    <tr>
                        <th>Id Pessoa</th>
                        <th>Cliente</th>
                        <th>Telefones</th>
                        <th>Email</th>
                        <th>Situação</th>
                        <th>Editar</th>
                        
                    </tr>
                                
                    <?php 
                                                        
                        //if(isset($_POST["pesquisar"]))
                        //{
                            // realiza o foreach somente se tiver dados
                            // na tabela
                            if ($pessoaFisica != false)
                            {
                                
                                foreach ($pessoaFisica as $cliente) 
                                {
                                                    
                                    $pessoa = "Pessoa Física";           
                                    echo "<tr class='text-success'>";   
                                    echo "<td>";
                                    echo $cliente->idPessoa;
                                    echo "</td>";
                                    echo "<td>";
                                    echo $cliente->nome;
                                    echo "</td>";
                                    echo "<td>";
                                    echo $cliente->telefone1." - ".$cliente->contato1." ".$cliente->telefone2." - ".$cliente->contato2."<br>".
                                         $cliente->telefone3." - ".$cliente->contato3." ".$cliente->telefone4." - ".$cliente->contato4."<br>".   
                                         $cliente->telefone5." - ".$cliente->contato5;
                                    echo "</td>";
                                    echo "<td>";
                                    echo $cliente->email;
                                    echo "</td>";
                                    echo "<td>";
                                    echo $cliente->ativo;
                                    echo "</td>";
                                    echo "<td>";
                                    // cria no button o atributo  idpessoa para receber o id no jquery
                                    // e o atributo pessoa para saber o tipo de pessoa
                                    echo "<a idpessoa='".$cliente->idPessoa."' pessoa='".$pessoa."' class='btn btn-warning btnEditarPessoaFisica'>Alterar</a>";
                                    echo "</td>";
                                    echo "<tr>";
                                } 
                            }

                              
                        //}     
                                                                                                                
                    ?>
                             
                </table>
                <!-- div dos botões do paginator -->
                <div id="green" style="margin: auto;">
                
                </div>
            </div>
        </div>
     </div>    

            <table id="dadosJQuery" class="table table-hover table-bordered table-condensed">
                <caption> Lista de Clientes Pessoa Fisica</caption>
                       
                <tr>
                    <th>Id Pessoa</th>
                    <th>Cliente</th>
                    <th>Telefones</th>
                    <th>Email</th>
                    <th>Situação</th>
                    <th>Editar</th>
                </tr>
            
                <?php 

                    // lista somente se tiver dados
                    // na tabela
                    if ($pessoaFisica != false)
                    {

                        $pessoa = "Pessoa Física";                  
                        echo "<tr class='text-success'>";   
                        echo "<td id='idPersona'>";
                        
                        echo "</td>";
                        echo "<td id='nombre'>";
                                               
                        echo "</td>";
                        echo "<td id='telefones'>";
                                               
                        echo "</td>";
                                                                        
                        echo "<td id='em'>";
                                                
                        echo "</td>";
                        echo "<td id='situation'>";
                                                
                        echo "</td>";
                        echo "<td>";
                        // cria no button o atributo  idpessoa para receber o id no jquery
                        // e o atributo pessoa para saber o tipo de pessoa
                        echo "<button pessoa='".$pessoa."' class='btn btn-warning btnEditarPessoaFisicaJquery' type='submit'>Alterar</button>";
                        echo "</td>";
                        echo "<tr>";
                    }                      
                ?>
                            
        	</table>
    
    <div id="wrapper">
        <div id="green-contents2" class="contents" style="border: solid 1px #5f9000;">
                
            <div id="dadosSQL_J">          

            	<table id="mt2" class="pessoa_Juridica_Grid table table-hover table-bordered table-condensed"> 
                    <caption> Lista de Clientes Pessoa Juridica</caption>
                            
                    <thead>
                        <tr>
                            <th>Id Pessoa</th>
                            <th>Cliente</th>
                            <th>Telefones</th>
                            <th>Email</th>
                            <th>Situação</th>
                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>    
                        <?php   

                            // realiza o foreach somente se tiver dados
                            // na tabela
                            if ($pessoaJuridica != false)
                            {                  
            				
                                foreach ($pessoaJuridica as $cliente) 
                                {
                					$pessoa = "Pessoa Juridica";
                					echo "<tr class='text-success'>";	
                					echo "<td>";
                					echo $cliente->idPessoa;
                					echo "</td>";
                					echo "<td>";
                					echo $cliente->nome;
                					echo "</td>";
                					echo "<td>";
                					echo $cliente->telefone1." - ".$cliente->contato1." ".$cliente->telefone2." - ".$cliente->contato2."<br>".
                                         $cliente->telefone3." - ".$cliente->contato3." ".$cliente->telefone4." - ".$cliente->contato4."<br>".   
                                         $cliente->telefone5." - ".$cliente->contato5;
                					echo "</td>";
                					echo "<td>";
                					echo $cliente->email;
                					echo "</td>";
                                    echo "<td>";
                                    echo $cliente->ativo;
                                    echo "</td>";
                					echo "<td>";
                					echo "<a idpessoaJuridica='".$cliente->idPessoa."' pessoaJuridica='".$pessoa."' class='btn btn-warning btnEditarPessoaJuridica' >Alterar</a>";
                					echo "</td>";
                					echo "<tr>";
                				}	
            				}					
            			?>
            		</tbody>
            	</table>
                <!-- div dos botões do paginator -->
                <div id="green2" style="margin: auto;">
                    
                </div>
            </div>
        </div> 
    </div>           
            <table id="dadosJQueryJ" class="table table-hover table-bordered table-condensed">
                <caption> Lista de Clientes Pessoa Juridica </caption>
                    <thead>
                        <tr>
                            <th>Id Pessoa</th>
                            <th>Cliente</th>
                            <th>Telefones</th>
                            <th>Email</th>
                            <th>Situação</th>
                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                            // lista somente se tiver dados
                            // na tabela
                            if ($pessoaJuridica != false)
                            {  

                                $pessoa = "Pessoa Juridica";                   
                                echo "<tr class='text-success'>";   
                                echo "<td id='idPersonaJuridica'>";
                                               
                                echo "</td>";
                                echo "<td id='nombreJuridica'>";
                                               
                                echo "</td>";
                                echo "<td id='telefonesJ'>";
                                               
                                echo "</td>";
                                
                                echo "<td id='emJ'>";
                                                
                                echo "</td>";
                                echo "<td id='situationJ'>";
                                                
                                echo "</td>";
                                echo "<td>";
                                // cria no button o atributo  idpessoa para receber o id no jquery
                                // e o atributo pessoa para saber o tipo de pessoa
                                echo "<button pessoaJuridica='".$pessoa."' class='btn btn-warning btnEditarPessoaJuridicaJquery' type='submit'>Alterar</button>";
                                echo "</td>";
                                echo "<tr>";
                            }    
                        ?>
                    </tbody>            
            </table>   
        </div>
	

          

	<!-- modal -->  
            
    <div id="wrapper" class="modalCliente">
                    
        <div id="cadCliente-conteudo" class="contents">
                    
            <h2>Cadastro de Cliente</h2>
            <div class="row">
                <div class="col-md-2 form-group">
                    <?php 

                        // input codigo
                                
                        echo form_label('Código');

                        echo "&nbsp;";echo "&nbsp;";
                                    
                        $data = array(
                            'name'     => 'codigo',
                            'id'       => 'codigo',
                            'size'     => '25',
                            'class'    => 'form-control',
                            'readonly' => 'true'
                        );

                        echo form_input($data);
                             
                    ?>
                        
                </div>

                <div class="col-md-8 form-group">
                    <?php 

                        // input cliente
                                
                        echo form_label('Cliente  *');


                        echo "&nbsp;";echo "&nbsp;";
                                    
                        $data = array(
                            'name'  => 'cliente',
                            'id'    => 'cliente',
                            'size'  => '25',
                            'class' => 'form-control',

                       );

                        echo form_input($data);
                             
                    ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 form-group">
                    <?php 
                        // input pessoa física 
                                    
                        echo form_label('Pessoa Física');
                                    
                        echo "&nbsp;";echo "&nbsp;";

                        $data = array(
                            'id'    => 'pessoaFisica',
                            'class' => 'pessoa',
                            'value' => 'fisica',
                            'name'  => 'pessoa',
                            'type'  => 'radio'
                                        
                        );

                        echo form_radio($data);

                        //____________________________________//
                        //input pessoa jurídica

                        echo form_label('Pessoa Juridica  *');
                        echo "&nbsp;";echo "&nbsp;";

                        $data = array(
                            'id'    => 'pessoaJuridica',
                            'class' => 'pessoa',
                            'value' => 'juridica',
                            'name'  => 'pessoa',
                            'type'  => 'radio' 
                                       
                        );

                        echo form_radio($data);

                                                      
                    ?>
                </div>

                <div class="col-md-3 form-group">
                    <?php 
                        // input ativo 
                                   
                        echo form_label('Ativo');
                                    
                        echo "&nbsp;";echo "&nbsp;";

                        $data = array(
                            'id'    => 'ativo',
                            'name'  => 'ativo',
                            'type'  => 'radio',
                            'value' =>  'Ativo'
                                       
                        );

                        echo form_radio($data);

                        //____________________________________//
                        //input não ativo

                        echo form_label('Não Ativo  *');
          
                        echo "&nbsp;";echo "&nbsp;";

                        $data = array(
                            'id'    => 'naoAtivo',
                            'name'  => 'ativo',
                            'type'  => 'radio',
                            'value' =>  'Não Ativo'
                                        
                        );

                        echo form_radio($data);

                                                     
                    ?>
                </div>

                <div class="col-md-3 form-group">
                    <?php
                        //_______________________________________//
                            // input Data do cadastro 
                                  
                            echo form_label('Data do Cadastro  *');

                            echo "&nbsp;";echo "&nbsp;";
                            $data = array(
                                'name' => 'dataCad',
                                'id'   => 'dataCad',
                                'size' => '20',
                                'class'=> 'form-control'
                            );

                            echo form_input($data);

                    ?>
                </div>    
            </div>  
                        
                        
            <div id="pessoa_Fisica">  
                <div class="row" >
                    <div class="col-md-2 form-group">
                        <?php    
                            //____________________________________//
                            //input CPF
                                     
                            echo form_label('CPF  *');

                            echo "&nbsp;";echo "&nbsp;";
  
                            $data = array(
                                'name' => 'CPF',
                                'id'   => 'CPF', 
                                'size' => '25',
                                'class'=> 'form-control',
                                'onkeypress'=>'mascaraCPF(this, event)'
                            );

                            echo form_input($data);

                                     
                        ?>
                    </div>
                    <div class="col-md-4 form-group">
                        <?php 
    
                            //____________________________________//
                            //input RG
                                        

                            echo form_label('RG  *');

                            echo "&nbsp;";echo "&nbsp;";

                            $data = array(
                                'name'      => 'RG',
                                'id'        => 'RG',
                                'size'      => '20',
                                'class'     => 'form-control',
                                'onkeypress'=>'mascaraRG(this, event)'
                                            
                            );

                            echo form_input($data);
                                                    
                        ?>
                    </div>
                    
                    <div class="col-md-1 form-group">

                    </div>    

                    <div class="col-md-3 form-group">
                        <?php 
                            //_______________________________________//
                            // input Data de nacimento 
                                  
                            echo form_label('Data de nacimento  *');

                            echo "&nbsp;";echo "&nbsp;";
                            $data = array(
                                'name' => 'dataNasc',
                                'id'   => 'dataNasc',
                                'size' => '20',
                                'class'=> 'form-control'
                            );

                            echo form_input($data);
                                  
                        ?>       
                    </div>   
                </div>
 
                <div class="row" >
                          
                    <div class="col-md-2 form-group">
                        <?php 
                            //_______________________________________//
                            // input Estado Civil 
                                    
                            echo form_label('Estado Civil');
                            echo "&nbsp;";echo "&nbsp;";

                            $options = array(
                                'Solteiro'  => 'Solteiro',
                                'Casado'    => 'Casado',
                                'Divorciado'=> 'Divorciado',
                                'Viuvo'     => 'Viuvo',
                            );

                            echo form_dropdown('estadoCivil', $options, '', 'class = "form-control" id="estadoCivil"');

                                   
                        ?>       
                    </div>
                    <div class="col-md-4 form-group">
                        <?php    
                            //____________________________________//
                            //Conjugue
                                      
                            $attributes = array(
                                'id'    =>  'conj_label'
                            );
                            echo form_label('Conjugue','', $attributes);
                            echo "&nbsp;";echo "&nbsp;";
                                    
                            $data = array(
                                'name' => 'conjugue',
                                'id'   => 'conjugue', 
                                'size' => '50',
                                'class'=> 'form-control'
                            );

                            echo form_input($data);

                        ?>
                    </div>
                            
                </div>
                <div class="row">
                    <div class="col-md-4 form-group">
                        <?php   
                            echo form_label('Masculino');
                                
                            echo "&nbsp;";echo "&nbsp;";

                            $data = array(
                                'id'    => 'masculino',
                                'name'  => 'genero',
                                'type'  => 'radio',
                                'value' =>  'Masculino'
                                        
                            );

                            echo form_radio($data);

                            //____________________________________//
                            //input pessoa genero

                                      
                            echo form_label('Feminino  *');
                                    
                            echo "&nbsp;";echo "&nbsp;";

                            $data = array(
                                'id'    => 'feminino',
                                'name'  => 'genero',
                                'type'  => 'radio',
                                'value' =>  'Feminino'
                                        
                            );
                            echo form_radio($data);

                        ?>
                    </div>    
                </div>
                            
            </div> 
                       
            <div id="pessoa_Juridica">
                <div class="row" >
                    <div class="col-md-2 form-group">
                        <?php
                            //____________________________________//
                            //input CNPJ

                                     
                            echo form_label('CNPJ  *');

                            echo "&nbsp;";echo "&nbsp;";

                            $data = array(
                                'name' => 'CNPJ',
                                'id'   => 'CNPJ',
                                'size' => '20',
                                'class'=> 'form-control',
                                'onkeypress'=>'mascaraCNPJ(this, event)',
                                'onkeydown' =>'mudaCampoComEnter(this, event)'
                            );

                            echo form_input($data);

                        ?>
                    </div> 
                    
                    <div class="col-md-4 form-group">               
                        <?php  
                            //_______________________________________//
                            // input Razao social

                            echo form_label('Razao Social  *');

                            echo "&nbsp;";echo "&nbsp;";

                            $data = array(
                                'name' => 'razaoSocial',
                                'id'   => 'razaoSocial',
                                'size' => '20',
                                'class'=> 'form-control'
                            );

                            echo form_input($data);

                        ?>    
                    </div>
                    
                    <div class="col-md-1 form-group">

                    </div>     

                    <div class="col-md-3 form-group">
                        <?php
                            //_______________________________________//
                            // input Inscrição estadual 

                            echo form_label('Inscricao Estadual  *');

                            echo "&nbsp;";echo "&nbsp;";

                            $data = array(
                                'name' => 'inscricaoEstadual',
                                'id'   => 'inscricaoEstadual',
                                'size' => '20',
                                'class'=> 'form-control'
                            );

                            echo form_input($data);
                        ?> 
                    </div> 
                </div>  
                         
            </div>

            <div class="row">
                <div class="col-md-4 form-group">
                    <?php
                        //____________________________________//
                        //input observação

                                 
                        echo form_label('Observação');

                        echo "&nbsp;";echo "&nbsp;";

                        $data = array(
                            'name' => 'observacao',
                            'id'   => 'observacao',
                            'style'=> 'height:50px;', 
                            'class'=> 'form-control'
                        );

                        echo form_textarea($data);

                    ?>
                </div>
            </div>
                                  
            <div class="row">
                <div class="col-md-2 form-group">
                    <a class="btn btn-info" id="contato">contatos +</a>
                </div>
                <div class="col-md-2 form-group">
                    <a class="btn btn-success" id="add_Telefone">Telefone +</a>
                </div>
             
            </div>
                        
            <div id="contatos">
                <div class="row">
                    <div class="col-md-3 form-group">
                        <?php
                                        
                            echo form_label('Telefone');

                            echo "&nbsp;";echo "&nbsp;";

                            $data = array(
                                'name' => 'telefone1',
                                'id'   => 'telefone1', 
                                'size' => '20',
                                'type' => 'tel',
                                'class'=> 'form-control',
                                'onkeypress'=>'mascaraTelefone(this, event)',
                            );
                            echo form_input($data);

                        ?>
                    </div>

                       

                    <div class="col-md-2 form-group">
                        <?php
                            echo form_label('Tipo');

                            echo "&nbsp;";echo "&nbsp;";

                            $attributes = array(
                                'id'   => 'tipoTelefone1',
                                'class'=> 'form-control',
                                'onkeypress'=> 'mascaraTelefone(this, event)'
                            );

                            $tipoTelefone = array(
                                'Residencial' => 'Residencial',
                                'Comercial'   => 'Comercial', 
                                'Celular'     => 'Celular',
                                'Fax'         => 'Fax'
                            );
                            echo form_dropdown('tipoTelefone1', $tipoTelefone, '',  $attributes);

                        ?>
                    </div>
                                
                    <div class="col-md-5 form-group">
                        <?php
                                        
         
                            echo form_label('Contato');

                            $data = array(
                                'name' => 'Contato1',
                                'id'   => 'Contato1', 
                                'size' => '20',
                                'type' => 'tel',
                                'class'=> 'form-control'
                                
                            );
                            echo form_input($data);

                                    
                        ?>
                    </div>
                </div>

                <!-- Div de Telefones Adicionais -->

                <div id="telefone_adicional2">
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <?php
                                            
                                echo form_label('Telefone');

                                echo "&nbsp;";echo "&nbsp;";

                                $data = array(
                                    'name' => 'telefone2',
                                    'id'   => 'telefone2', 
                                    'size' => '20',
                                    'type' => 'tel',
                                    'class'=> 'form-control',
                                    'onkeypress'=>'mascaraTelefone(this, event)',
                                );
                                echo form_input($data);

                            ?>
                        </div>

                           

                        <div class="col-md-2 form-group">
                            <?php
                                echo form_label('Tipo');

                                echo "&nbsp;";echo "&nbsp;";

                                $attributes = array(
                                    'id'   => 'tipoTelefone2',
                                    'class'=> 'form-control',
                                    'onkeypress'=> 'mascaraTelefone(this, event)'
                                );

                                $tipoTelefone = array(
                                    'Residencial' => 'Residencial',
                                    'Comercial'   => 'Comercial', 
                                    'Celular'     => 'Celular',
                                    'Fax'         => 'Fax'
                                );
                                echo form_dropdown('tipoTelefone2', $tipoTelefone, '',  $attributes);

                            ?>
                        </div>
                                    
                        <div class="col-md-5 form-group">
                            <?php
                                            
             
                                echo form_label('Contato');

                                $data = array(
                                    'name' => 'Contato2',
                                    'id'   => 'Contato2', 
                                    'size' => '20',
                                    'type' => 'tel',
                                    'class'=> 'form-control'
                                    
                                );
                                echo form_input($data);

                                        
                            ?>
                        </div>
                    </div>
                </div>

                <div id="telefone_adicional3">
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <?php
                                            
                                echo form_label('Telefone');

                                echo "&nbsp;";echo "&nbsp;";

                                $data = array(
                                    'name' => 'telefone3',
                                    'id'   => 'telefone3', 
                                    'size' => '20',
                                    'type' => 'tel',
                                    'class'=> 'form-control',
                                    'onkeypress'=>'mascaraTelefone(this, event)',
                                );
                                echo form_input($data);

                            ?>
                        </div>

                           

                        <div class="col-md-2 form-group">
                            <?php
                                echo form_label('Tipo');

                                echo "&nbsp;";echo "&nbsp;";

                                $attributes = array(
                                    'id'   => 'tipoTelefone3',
                                    'class'=> 'form-control',
                                    'onkeypress'=> 'mascaraTelefone(this, event)'
                                );

                                $tipoTelefone = array(
                                    'Residencial' => 'Residencial',
                                    'Comercial'   => 'Comercial', 
                                    'Celular'     => 'Celular',
                                    'Fax'         => 'Fax'
                                );
                                echo form_dropdown('tipoTelefone3', $tipoTelefone, '',  $attributes);

                            ?>
                        </div>
                                    
                        <div class="col-md-5 form-group">
                            <?php
                                            
             
                                echo form_label('Contato');

                                $data = array(
                                    'name' => 'Contato3',
                                    'id'   => 'Contato3', 
                                    'size' => '20',
                                    'type' => 'tel',
                                    'class'=> 'form-control'
                                    
                                );
                                echo form_input($data);

                                        
                            ?>
                        </div>
                    </div>
                </div>


                <div id="telefone_adicional4">
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <?php
                                            
                                echo form_label('Telefone');

                                echo "&nbsp;";echo "&nbsp;";

                                $data = array(
                                    'name' => 'telefone4',
                                    'id'   => 'telefone4', 
                                    'size' => '20',
                                    'type' => 'tel',
                                    'class'=> 'form-control',
                                    'onkeypress'=>'mascaraTelefone(this, event)',
                                );
                                echo form_input($data);

                            ?>
                        </div>

                           

                        <div class="col-md-2 form-group">
                            <?php
                                echo form_label('Tipo');

                                echo "&nbsp;";echo "&nbsp;";

                                $attributes = array(
                                    'id'   => 'tipoTelefone4',
                                    'class'=> 'form-control',
                                    'onkeypress'=> 'mascaraTelefone(this, event)'
                                );

                                $tipoTelefone = array(
                                    'Residencial' => 'Residencial',
                                    'Comercial'   => 'Comercial', 
                                    'Celular'     => 'Celular',
                                    'Fax'         => 'Fax'
                                );
                                echo form_dropdown('tipoTelefone4', $tipoTelefone, '',  $attributes);

                            ?>
                        </div>
                                    
                        <div class="col-md-5 form-group">
                            <?php
                                            
             
                                echo form_label('Contato');

                                $data = array(
                                    'name' => 'Contato4',
                                    'id'   => 'Contato4', 
                                    'size' => '20',
                                    'type' => 'tel',
                                    'class'=> 'form-control'
                                    
                                );
                                echo form_input($data);

                                        
                            ?>
                        </div>
                    </div>
                </div>

                <div id="telefone_adicional5">
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <?php
                                            
                                echo form_label('Telefone');

                                echo "&nbsp;";echo "&nbsp;";

                                $data = array(
                                    'name' => 'telefone5',
                                    'id'   => 'telefone5', 
                                    'size' => '20',
                                    'type' => 'tel',
                                    'class'=> 'form-control',
                                    'onkeypress'=>'mascaraTelefone(this, event)',
                                );
                                echo form_input($data);

                            ?>
                        </div>

                           

                        <div class="col-md-2 form-group">
                            <?php
                                echo form_label('Tipo');

                                echo "&nbsp;";echo "&nbsp;";

                                $attributes = array(
                                    'id'   => 'tipoTelefone5',
                                    'class'=> 'form-control',
                                    'onkeypress'=> 'mascaraTelefone(this, event)'
                                );

                                $tipoTelefone = array(
                                    'Residencial' => 'Residencial',
                                    'Comercial'   => 'Comercial', 
                                    'Celular'     => 'Celular',
                                    'Fax'         => 'Fax'
                                );
                                echo form_dropdown('tipoTelefone5', $tipoTelefone, '',  $attributes);

                            ?>
                        </div>
                                    
                        <div class="col-md-5 form-group">
                            <?php
                                            
             
                                echo form_label('Contato');

                                $data = array(
                                    'name' => 'Contato5',
                                    'id'   => 'Contato5', 
                                    'size' => '20',
                                    'type' => 'tel',
                                    'class'=> 'form-control'
                                    
                                );
                                echo form_input($data);

                                        
                            ?>
                        </div>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-5">
                                  
                        <?php
                                            
                                                           
                            echo form_label('Email');

                            echo "&nbsp;";echo "&nbsp;";

                            $data = array(
                                'name' => 'email',
                                'id'   => 'email', 
                                'size' => '30',
                                'type' => 'email',
                                'class'=> 'form-control'
                            );

                            echo form_input($data);

                                       
                        ?>
                                    
                    </div>
                </div>
            </div>
            <br>
                <div class="row">
                    <div class="col-md-2 form-group">
                        <a class="btn btn-info" id="btn-endereco">Endereço +</a>
                    </div>
                </div>
                
            
            <div id="dados_endereco">
                <div class="row">

                    <div class="col-md-5 form-group">
                        <?php
                                        
                                                             
                            echo form_label('Estado  *');

                            echo "&nbsp;";echo "&nbsp;";

                            $i = 1;
                            foreach ($estado as $estado) {
                                $estadoValor[$i] = $estado->Estado;
                                           
                                $i++;
                            }

                            echo form_dropdown('estado', $estadoValor, '', 'class = "form-control" id="estado"');

                                    
                        ?>
                    </div>

                    <div class="col-md-5 form-group">
                        <?php
                            // monta o array para preencher o quarto parametro do dropdown
                            $attributes = array(
                                'id'       =>  'cidade',
                                'class'    =>  'form-control',
                                'onChange' =>  'get_cidades_input()'
                            );    
                         
                            echo form_label('Cidade  *');

                            echo "&nbsp;";echo "&nbsp;";

                            $i = 1;
                            foreach ($cidade as $cidade) 
                            {
                                $cidadeValor[$i] = $cidade->Cidade;
                                     
                                $i++;
                            }

                            echo form_dropdown('cidade', $cidadeValor, '',  $attributes);
                                                                                     
                        ?>
                    </div>

                </div>

                <div class="row">
                    <div class="col-md-5 form-group">
                        <?php
                                        
                            echo form_label('Bairro  *');

                            echo "&nbsp;";echo "&nbsp;";

                                                       
                            // carrega o dropdown vazio para ser preenchido com jquery
                            echo form_dropdown('bairro', '', '', 'class = "form-control" id="bairro"');   
                                                                              
                        ?>
                    </div>

                    <div class="col-md-5 form-group">
                        <?php
                                        
                            echo form_label('Endereco  *');

                            echo "&nbsp;";echo "&nbsp;";

                            $data = array(
                                'name' => 'endereco',
                                'id'   => 'endereco', 
                                'size' => '20',
                                'type' => 'text',
                                'class'=> 'form-control'
                            );

                            echo form_input($data);

                        ?>
                    </div>
                                
                </div>
  
                <div class="row">
                    <div class="col-md-2">
                                  
                        <?php
                                            
                                                                   
                            echo form_label('Cep');

                            echo "&nbsp;";echo "&nbsp;";

                            $data = array(
                                'name' => 'cep',
                                'id'   => 'cep', 
                                'size' => '30',
                                'class'=> 'form-control',
                                'onkeypress'=>'mascaraCEP(this, event)'
                            );

                            echo form_input($data);

                                        
                            ?>
                                    
                    </div>
    
                    <div class="col-md-3">
                                   
                        <?php
                                            
                                                                    
                            echo form_label('Complemento');

                            echo "&nbsp;";echo "&nbsp;";

                            $data = array(
                                'name' => 'complemento',
                                'id'   => 'complemento', 
                                'size' => '30',
                                'class'=> 'form-control'
                            );

                            echo form_input($data);

                                 
                        ?>
                                    
                    </div>

                    <div class="col-md-5">
                                   
                        <?php
                                            
                                                                   
                            echo form_label('Referência');

                            echo "&nbsp;";echo "&nbsp;";

                            $data = array(
                                'name' => 'referencia',
                                'id'   => 'referencia', 
                                'size' => '30',
                                'class'=> 'form-control'
                            );

                            echo form_input($data);

                        ?>
                                    
                    </div>
                </div>
            </div>    
            
            <br>           
            
            <div class="row pull-left">
                <div class="col-md-12 form-group">
                    <a class="cancelarCliente btn btn-danger">Cancelar</a>
                    <a class="salvarCliente btn btn-success">Salvar</a>
                </div>
            </div>
                                               
        </div>
               
    </div>

    <div id="msg_cliente_cadastrado">
         Cliente cadastrado com sucesso
    </div>

    <div id="msg_cliente_alterado">
        Cliente alterado com sucesso
    </div>

    <div id="msg-cancelar-cadCliente">
        Tem certeza que deseja cancelar o cadastro de cliente?
    </div>
    <div id="msg_valida_inputPessoa">
        Selecione entre pessoa física e pessoa jurídica 
        para efetuar o cadastro
    </div>
    <div id="msg_valida_inputsForm">
        Todos os campos marcados com asterisco 
        são de preenchimento obrigatório.
         
    </div>
    <div id="msg_valida_bairro">
        Cadastre ao menos um bairro antes de cadastrar um cliente
    </div>
    <div id="msg_valida_cidade">
        Cadastre ao menos uma cidade antes de cadastrar um cliente
    </div>
     <div id="msg_valida_qtde_telefones">
        O máximo de quantidade de telefones permitida por cliente é 5
    </div>
           
		