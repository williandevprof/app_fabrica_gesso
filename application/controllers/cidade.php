<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cidade extends CI_Controller {

	
	public function index()
	{
		
		$this->load->model('pesquisaCidade_mod');

		$this->load->model('cadastroCliente_mod');

		$data['cidade'] = $this->pesquisaCidade_mod->get_cidades();

		$data['estado'] = $this->cadastroCliente_mod->get_estado();
		
		$this->load->view('cidade', $data);
	}

	// cadastra ou altera o a cidade no banco de dados
	public function dados_Cidade()
	{
		
		$this->load->model('cadastroCidade_mod');

		header('Content-Type: application/json');

		// recupera os dados via post 
		$idCidade  = $_POST['idCidade'];
		$cidade    = $_POST['cidade'];
		$idEstado  = $_POST['idEstado'];
		

		$data = array(
			'Cidade' 		  => $cidade,
			'Estado_idEstado' => $idEstado

		);

		if (($idCidade == "") || ($idCidade == null))
		{
			// chama o metodo para adicionar na tabela cidade
			$this->cadastroCidade_mod->add_cidade($data);	
		}	
		else if (($idCidade != "") || ($idCidade != null))
		{
			// chama o metodo para alterar na tabela cidade
			$this->cadastroCidade_mod->update_cidade($data, $idCidade);	
		}

		
		print json_encode($idCidade);
		// retorna o json do idCidade para o metodo dados_Cidade
		// para mostrar mensagem para usuário de cadastrado ou alterado com sucesso

	}

	// faz a pesquisa filtando pelo que o usuário está digitando
	public function pesquisa_Cidade()
	{
		$this->load->model('pesquisaCidade_mod');

		header('Content-Type: application/json');

		// pega o valor que o usuario esta digitando no campo pesquisar vindo do jquey 
		$cidade = $_POST['cidade'];

		// chama o metodo pesquisa_produto para carregar a grid com o produto procurado
		$resultCidade = $this->pesquisaCidade_mod->pesquisa_Cidade($cidade);
		
		// retorna json para o metodo pesquisa_Cidade
		print json_encode($resultCidade);
	}

	// metodo paga pegar os valores para preencher o formulario para alterar
	public function pegarDadosCidade()
	{
		$this->load->model('pesquisaCidade_mod');

		header('Content-Type: application/json');

		// recupera o id da cidade via post 
		$idCidade = $_POST['idCidade'];

		// chama o metodo getCidade para pegar o produto
		// e preencher no formulario
		$cidade = $this->pesquisaCidade_mod->getCidade($idCidade);
		
		// retorna json para o metodo btnEditarCidade
		print json_encode($cidade);
	}


	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todos as cidades cadastradas
	public function getCidadeLinhas()
	{
		$this->load->model('pesquisaCidade_mod');

		header('Content-Type: application/json');

		
		// chama o metodo getCidadeLinhas para pegar as linhas
		$linhas = $this->pesquisaCidade_mod->getCidadeLinhas();
		
		// retorna json para o metodo getCidadeLinhas
		print json_encode($linhas);
	}

	// metodo para pegar  cidade do banco que o usuário esta digitando
	// e fazer o auto complete no input 
	public function pegarCidade()
	{
		$this->load->model('pesquisaCidade_mod');

		header('Content-Type: application/json');

		// recupera o que o usuario digitar no input cidade via post 
		$cidade = $_POST['cidade'];

		// chama o metodo auto_Produtos para pegar os produtos 
		// que contenham caracteres que o usuario esta digitando
		$cidadeSQL = $this->pesquisaCidade_mod->auto_cidade($cidade);
		
		// retorna json para o metodo auto_cidade
		print json_encode($cidadeSQL);
	}



}