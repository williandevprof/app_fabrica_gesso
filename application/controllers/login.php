<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// starta uma nova sessao
session_start();

	
class Login extends CI_Controller {

	

	public function index()
	{

		// verifica se tem alguma sessão aberta se tiver destroi antes de 
		// criar uma nova 
		if(isset($_SESSION))
		{
			session_destroy();
		}

		$this->load->view('login');
	}


	function verificaLogin()
	{
		$this->load->model('pesquisaLogin_mod');

		
		//recupera o login e senha digitado pelo usuario e manda os dados para o mod
		$data = array(
			'usuario' => $this->input->post('usuario'),
			'senha'   => md5($this->input->post('senha'))
			);

		$data = $this->pesquisaLogin_mod->pesquisa_usuario($data);

		//verifica se foi encontrado um usuario e senha no banco igual ao digitado 
		if($data != false)
		{

			foreach ($data as $user) {

				// guarda na sessao o usuario encontrado no banco que corresponde ao que logou no sistema
				$_SESSION['usuario'] = $user->Nome;
				// guarda na sessão o tipo de usuário que logou no sistema
				$_SESSION['tipo_user'] = $user->Nivel_Acesso;
				// redireciona para a pagina principal				
				redirect('home');
				
			}
		}
		// se nao foi encontrado nenhum usuario correspondente no banco de dados redireciona para a tela de login
		else if($data == false)
		{
												
			?>
	        <script>alert("Nenhum usuário encontrado");
	        	// redireciona para o login
	        	location.href="http://localhost/gessodoisirmaos/";
	        </script><?php
      	
		}	
	}
}
