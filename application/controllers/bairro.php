<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bairro extends CI_Controller {

	
	public function index()
	{
		
		$this->load->model('PesquisaBairro_mod');

		$this->load->model('pesquisaCidade_mod');

		$this->load->model('cadastroCliente_mod');

		
		$data['bairro'] = $this->PesquisaBairro_mod->get_bairros();

		$data['cidade'] = $this->cadastroCliente_mod->get_cidade();

		$data['estado'] = $this->cadastroCliente_mod->get_estado();
		
		$this->load->view('bairro', $data);
	}

	// cadastra ou altera o bairro no banco de dados
	public function dados_Bairro()
	{
		
		$this->load->model('CadastroBairro_mod');

		header('Content-Type: application/json');

		// recupera os dados via post 
		$idBairro  = $_POST['idBairro'];
		$bairro    = $_POST['bairro'];
		$idCidade  = $_POST['idCidade'];
		

		$data = array(
			'Bairro' 		  => $bairro,
			'Cidade_idCidade' => $idCidade

		);
		
		if (($idBairro == "") || ($idBairro == null))
		{
			// chama o metodo para adicionar na tabela bairro
			$this->CadastroBairro_mod->add_bairro($data);	
		}	
		else if (($idBairro != "") || ($idBairro != null))
		{
			// chama o metodo para alterar na tabela bairro
			$this->CadastroBairro_mod->update_bairro($data, $idBairro);	
		}

		
		print json_encode($idBairro);
		// retorna o json do idBairro para o metodo dados_Bairro
		// para mostrar mensagem para usuário de cadastrado ou alterado com sucesso

	}

	// faz a pesquisa filtando pelo que o usuário está digitando
	public function pesquisa_Bairro()
	{
		$this->load->model('pesquisaBairro_mod');

		header('Content-Type: application/json');

		// pega o valor que o usuario esta digitando no campo pesquisar vindo do jquey 
		$bairro = $_POST['bairro'];

		// chama o metodo pesquisa_Bairro para carregar a grid com a cidade procurada
		$resultBairro = $this->pesquisaBairro_mod->pesquisa_Bairro($bairro);
		
		// retorna json para o metodo pesquisa_Bairro
		print json_encode($resultBairro);
	}

	// metodo paga pegar os valores para preencher o formulario para alterar
	public function pegarDadosBairro()
	{
		$this->load->model('pesquisaBairro_mod');

		header('Content-Type: application/json');

		// recupera o id da bairro via post 
		$idBairro = $_POST['idBairro'];

		// chama o metodo getBairro para pegar a cidade
		// e preencher no formulario
		$bairro = $this->pesquisaBairro_mod->getBairro($idBairro);
		
		// retorna json para o metodo btnEditarBairro
		print json_encode($bairro);
	}

	// metodo para pegar os bairros da cidade selecionada no dropdown
	public function getBairroFormCliente()
	{
		$this->load->model('pesquisaBairro_mod');

		header('Content-Type: application/json');

		// recupera o idcidade via post 
		$idcidade = $_POST['idcidade'];

		// chama o metodo getBairroFormCliente para pegar os bairros
		$bairro = $this->pesquisaBairro_mod->getBairroFormCliente($idcidade);
		
		// retorna json para o metodo getBairroFormCliente
		print json_encode($bairro);
	}

	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todos os bairros cadastrados
	public function getBairroLinhas()
	{
		$this->load->model('pesquisaBairro_mod');

		header('Content-Type: application/json');

		
		// chama o metodo getBairroLinhas para pegar as linhas
		$linhas = $this->pesquisaBairro_mod->getBairroLinhas();
		
		// retorna json para o metodo getBairroLinhas
		print json_encode($linhas);
	}

	// metodo para pegar bairro do banco que o usuário esta digitando
	// e fazer o auto complete no input 
	public function pegarBairro()
	{
		$this->load->model('pesquisaBairro_mod');

		header('Content-Type: application/json');

		// recupera o que o usuario digitar no input bairro via post 
		$bairro = $_POST['bairro'];

		// chama o metodo auto_bairro para pegar os bairros 
		// que contenham caracteres que o usuario esta digitando
		$bairroSQL = $this->pesquisaBairro_mod->auto_bairro($bairro);
		
		// retorna json para o metodo auto_bairro
		print json_encode($bairroSQL);
	}

	
}