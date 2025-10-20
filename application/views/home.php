<noscript>
      <!-- Aqui verifica se o javascript está habilitado, se não estiver redireciona para a pagina
      que da instruções para habilitar -->
      <meta http-equiv="Refresh" content="1; url=http://enable-javascript.com/pt/#firefox">
    </noscript>
<?php 
  
  include_once("validasessao.php");
    

  // inclui o arquivo de links de arquivos
  include_once("cabecalho.php");

  // inclui o arquivo de endereço dos icones
  include_once("icones.php");

  // inclui o arquivo de menu
  include_once("menu.php");
  
  include_once("validasessao.php");
?>

    <div class="container">
      <div class="row row-offcanvas row-offcanvas-right">

        <div class="col-xs-12 col-sm-9">
          
          <div class="jumbotron" id="quadro">
            <h1><center>AUTO GESSO</center></h1>
            <p><b>O sistema Auto Gesso foi desenvolvido para automatizar os processos
                  de comercialização de produtos feito em gesso de uma empresa.</b></p>
          </div>
          <div class="row">
            <h3><p>Bem vindo ao sistema: <?php echo $_SESSION['usuario']; ?></p></h3>
          </div>
          <div class="row"><br>
            <br>
            <br>
            <br>
            <br>

                <?php
                  // verifica o tipo de usuário, somente se for administrador
                  // poderá cadastrar novos usuários
                  if ($_SESSION['tipo_user'] == "Administrador")
                  {
                    ?><a class="btn btn-success" href="<?php echo base_url('usuario');?>">Adicionar Usuário</a><?php
                  }
                
                ?>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
          </div>

      <hr>

      <footer>
       
        <h4><p>&copy; Desenvolvido por Willian dos Reis de Souza</p>
        <p>Todos os direitos reservados.</p></h4>

      </footer>

    </div>
    </body>
</html>        