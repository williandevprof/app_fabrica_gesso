<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuario extends CI_Controller {

	public function index()
	{
		
		$this->load->model('pesquisaUsuario_mod');

		$data['usuarios'] = $this->pesquisaUsuario_mod->get_users();
		
		$this->load->view('usuario', $data);
	}


	// cadastra ou altera o usuário no banco de dados
	public function dados_Usuario()
	{
		
		$this->load->model('cadastroUsuario_mod');

		header('Content-Type: application/json');


		// recupera os dados via post 
		$idUsuario = $_POST['idUsuario'];
		$nome      = $_POST['nome'];
		$usuario   = $_POST['usuario'];
		$email     = $_POST['email'];
		// converte a senha em md5
		$senha     = md5($_POST['senha']);

		// monta o array para inserir na tabela usuario
		$data = array(
			'idUsuario'    => $idUsuario,
			'Nome'         => $nome,
			'Usuario'      => $usuario,
			'Senha'        => $senha,
			'Email'        => $email,
			'Nivel_Acesso' => 'Usuario_Comun'    

		);

		if (($idUsuario == "") || ($idUsuario == null))
		{
			// chama o metodo para adicionar na tabela usuario
			$this->cadastroUsuario_mod->add_usuario($data);	

		}	
		else if (($idUsuario != "") || ($idUsuario != null))
		{
			// chama o metodo para alterar na tabela usuario
			$this->cadastroUsuario_mod->update_usuario($data, $idUsuario);	
		}

				
		print json_encode($idUsuario);
		// retorna o json do idUsuario para o metodo dados_Usuario
		// para mostrar mensagem para usuário de cadastrado ou alterado com sucesso

	}

	// executa o metodo sempre que clicar no buscar
	public function pesquisar()
	{
		$this->load->model('pesquisaUsuario_mod');

		// recupera os dados de busca
		$usuario = $this->input->post('pesUsuario');
							
		$data['usuarios'] = $this->pesquisaUsuario_mod->pesquisar($usuario);
		
		$this->load->view('usuario', $data);
	}

	// metodo para pegar os dados e preencher no formulário para alterar
	public function pegarDadosUsuario()
	{
		$this->load->model('pesquisaUsuario_mod');

		header('Content-Type: application/json');

		// recupera o produto via post 
		$idUsuario = $_POST['idUsuario'];

		// chama o metodo getUsuario para pegar o usuario
		// e preencher no formulario
		$usuario = $this->pesquisaUsuario_mod->getUsuario($idUsuario);
		
		// retorna json para o metodo btnEditarUsuario
		print json_encode($usuario);
	}

	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todos os usuários cadastrados
	public function getUsuarioLinhas()
	{
		$this->load->model('pesquisaUsuario_mod');

		header('Content-Type: application/json');

		
		// chama o metodo getUsuarioLinhas para pegar as linhas
		$linhas = $this->pesquisaUsuario_mod->getUsuarioLinhas();
		
		// retorna json para o metodo getUsuarioLinhas
		print json_encode($linhas);
	}
}