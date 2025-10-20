<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Estoque extends CI_Controller {

	
	public function index()
	{
		
		$this->load->model('PesquisaEstoque_mod');

		$data['estoque'] = $this->PesquisaEstoque_mod->get_estoque();
		
		$this->load->view('estoque', $data);
	}

	// executa o metodo sempre que clicar no buscar
	public function pesquisar()
	{
		$this->load->model('PesquisaEstoque_mod');

		// recupera os dados de busca
		$produto = $this->input->post('pesEstoque');
							
		$data['estoque'] = $this->PesquisaEstoque_mod->pesquisar($produto);
		
		$this->load->view('estoque', $data);
	}

	public function pesquisa_Estoque()
	{
		$this->load->model('PesquisaEstoque_mod');

		header('Content-Type: application/json');

		// pega o valor que o usuario esta digitando no campo pesquisar vindo do jquery 
		$estoque = $_POST['estoque'];

		// chama o metodo pesquisa_Estoque para carregar a grid com o estoque procurado
		$resultEstoque = $this->PesquisaEstoque_mod->pesquisa_Estoque($estoque);
		
		// retorna json para o metodo pesquisa_Estoque
		print json_encode($resultEstoque);
	}

	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todos os produtos cadastrados no estoque
	public function getProdutoEstoqueLinhas()
	{
		$this->load->model('pesquisaEstoque_mod');

		header('Content-Type: application/json');

		
		// chama o metodo getProdutoLinhas para pegar as linhas
		$linhas = $this->pesquisaEstoque_mod->getProdutoEstoqueLinhas();
		
		// retorna json para o metodo getProdutoEstoqueLinhas
		print json_encode($linhas);
	}
}	