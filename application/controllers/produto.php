<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produto extends CI_Controller {

	
	public function index()
	{
		
		$this->load->model('pesquisaProduto_mod');

		$data['produtos'] = $this->pesquisaProduto_mod->get_produtos();
		
		$this->load->view('produto', $data);
	}

	// executa o metodo sempre que clicar no buscar
	public function pesquisar()
	{
		$this->load->model('PesquisaProduto_mod');

		// recupera os dados de busca
		$produto = $this->input->post('pesProduto');
							
		$data['produtos'] = $this->PesquisaProduto_mod->pesquisar($produto);
		
		$this->load->view('produto', $data);
	}


	// cadastra ou altera o produto no banco de dados
	public function dados_Produto()
	{
		
		$this->load->model('cadastroProduto_mod');

		header('Content-Type: application/json');


		// recupera os dados via post 
		$idProduto    = $_POST['idProduto'];
		$nome         = $_POST['nome'];
		$precoCompra  = $_POST['precoCompra'];
		$precoVenda   = $_POST['precoVenda'];
		$obs          = $_POST['obs'];

		// monta o array para inserir na tabela produtos
		$data = array(
			'Produto' 	   => $nome,
			'Preco_compra' => $precoCompra,
			'Preco_venda'  => $precoVenda,
			'Observacao'   => $obs  

		);

		if (($idProduto == "") || ($idProduto == null))
		{
			// chama o metodo para adicionar na tabela produto
			$this->cadastroProduto_mod->add_produto($data);	

		}	
		else if (($idProduto != "") || ($idProduto != null))
		{
			// chama o metodo para alterar na tabela produto
			$this->cadastroProduto_mod->update_produto($data, $idProduto);	
		}

				
		print json_encode($idProduto);
		// retorna o json do idProduto para o metodo dados_Produto
		// para mostrar mensagem para usuário de cadastrado ou alterado com sucesso

	}

	public function pesquisa_Produto()
	{
		$this->load->model('pesquisaProduto_mod');

		header('Content-Type: application/json');

		// pega o valor que o usuario esta digitando no campo pesquisar vindo do jquey 
		$produto = $_POST['produto'];

		// chama o metodo pesquisa_produto para carregar a grid com o produto procurado
		$resultProduto = $this->pesquisaProduto_mod->pesquisa_Produto($produto);
		
		// retorna json para o metodo btnEditar
		print json_encode($resultProduto);
	}

	
	public function pegarDadosProduto()
	{
		$this->load->model('pesquisaProduto_mod');

		header('Content-Type: application/json');

		// recupera o produto via post 
		$idProduto = $_POST['idProduto'];

		// chama o metodo getProduto para pegar o produto
		// e preencher no formulario
		$produto = $this->pesquisaProduto_mod->getProduto($idProduto);
		
		// retorna json para o metodo btnEditarProduto
		print json_encode($produto);
	}
		
	public function pegarPrecoProduto()
	{
		$this->load->model('pesquisaProduto_mod');

		header('Content-Type: application/json');

		// recupera o produto via post 
		$produto = $_POST['produto'];

		// chama o metodo getPrecoProduto para pegar o preço e o id do produto
		// e preencher no formulario
		$precoProduto = $this->pesquisaProduto_mod->getPrecoProduto($produto);
		
		// retorna json para o metodo btnEditar
		print json_encode($precoProduto);
	}

	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todos os produtos cadastrados
	public function getProdutoLinhas()
	{
		$this->load->model('pesquisaProduto_mod');

		header('Content-Type: application/json');

		
		// chama o metodo getProdutoLinhas para pegar as linhas
		$linhas = $this->pesquisaProduto_mod->getProdutoLinhas();
		
		// retorna json para o metodo getCidadeLinhas
		print json_encode($linhas);
	}

}
