<html>
  <head>
    <noscript>
      <!-- Aqui verifica se o javascript está habilitado, se não estiver redireciona para a pagina
      que da instruções para habilitar -->
      <meta http-equiv="Refresh" content="1; url=http://enable-javascript.com/pt/#firefox">
    </noscript>

    <link rel="stylesheet" href="<?php echo base_url('css/bootstrap.min.css');?>">
    <link rel="stylesheet" href="<?php echo base_url('css/theme.css');?>">
    <link rel="stylesheet" type="text/css" href="css/estilo_login.css">

    <script src="<?php echo base_url('jquery/jquery-1.11.3.min.js');?>" type="text/javascript"></script>
           
    <script type="text/javascript" src="<?php echo base_url('js/login.js');?>"></script>
    
    <script type="text/javascript" src="<?php echo base_url('css/jquery.min.js');?>"></script>
             
    <link rel="stylesheet" href="<?php echo base_url('jquery/ui-lightness/jquery-ui-1.10.3.custom.min.css');?>"/>
    <script src="<?php echo base_url('jquery/jquery-1.9.1.js');?>"></script>
    <script src="<?php echo base_url('jquery/jquery-ui-1.10.3.custom.min.js');?>"></script>
  
  </head>
  <body>
    <div class="container">
      <div class="row">
          <div class="col-sm-6 col-md-4 col-md-offset-4">
              <h1 class="text-center login-title"><b>Insira seu usuário e senha para acessar o sistema</b></h1>
              <div class="account-wall">
                  <center><p><h2>Auto Gesso</h2></p></center>
                  <img class="profile-img" src="https://cdn3.iconfinder.com/data/icons/3d-printing-icon-set/512/Unlock.png">
                  <?php

                    echo form_open('login/verificaLogin/');

                      // input usuario
                      $data = array(
                         'name'        => 'usuario', 
                         'id'          => 'usuario',
                         'class'       => 'btn-lg form-signin form-control',
                         'type'        => 'text',
                         'placeholder' => 'Usuário'
                      );

                      echo form_input($data);

                      echo "<br>";
                      // input senha
                      $data = array(
                         'name'        => 'senha', 
                         'id'          => 'senha',
                         'class'       => 'btn-lg form-signin form-control',
                         'type'        => 'password',
                         'placeholder' => 'Senha'
                      );

                      echo form_input($data);


                      echo "<br>";
                      echo "<center>";
                      // botão acessar
                      $data = array(
                         'name'  => 'acessar', 
                         'id'    => 'acessar',
                         'class' => 'btn btn-lg btn-primary',
                         'type'  => 'submit',
                         'value' => 'Acessar'
                      );

                      echo form_input($data);
                      echo "</center>";
                    
                    echo form_close();
                  ?>
                  
              </div>
             
          </div>
      </div>
    </div>  
  </body>
  <footer>
    <br><br>
    <center><b>Desenvolvido por Willian dos Reis de Souza.</b><br>
            <b>Todos os direitos reservados.</b></center>   
  </footer>
</html>

<!--<div id="msg-valida-login">
  Usuário ou senha incorreto
</div>-->