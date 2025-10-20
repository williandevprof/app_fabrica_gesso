<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Compra extends CI_Controller {

	
	public function index()
	{
		
		$this->load->model('pesquisaCompra_mod');

		$data['compras'] = $this->pesquisaCompra_mod->get_compras();
		
		$this->load->view('compra', $data);
	}

	// executa o metodo sempre que clicar no buscar
	public function pesquisar()
	{
		$this->load->model('PesquisaCompra_mod');

		// recupera os dados de busca
		$compra['produto'] = $this->input->post('pesCompra');
		

		$compra['dataInicial'] = $this->input->post('dataInicial');
		// metodo para converter a data do formato brasileiro para o do mysql
		$compra['dataInicial'] = implode("-",array_reverse(explode("/",$compra['dataInicial'])));
		
		$compra['dataFinal'] = $this->input->post('dataFinal');
		$compra['dataFinal'] = implode("-",array_reverse(explode("/",$compra['dataFinal'])));
		
			
		$data['compras'] = $this->PesquisaCompra_mod->pesquisar($compra);
		
		$this->load->view('compra', $data);
	}

	// cadastra ou altera o produto no banco de dados
	public function dados_Compra()
	{
		
		$this->load->model('cadastroCompra_mod');

		header('Content-Type: application/json');

		// recupera os dados via post 
		$idCompra   = $_POST['idCompra'];
		$idProduto  = $_POST['idProduto'];
		$qtde  	    = $_POST['qtde'];
		$total      = $_POST['total'];
		$dataCompra = $_POST['dataCompra'];

		// metodo para converter a data do formato brasileiro para o do mysql
		$dataCompra = implode("-",array_reverse(explode("/",$dataCompra)));

		$data = array(
			'Produto_idProduto' => $idProduto,
			'Quantidade' 		=> $qtde,
			'Total_Compra'  	=> $total,
			'Data_compra'   	=> $dataCompra  

		);

		if (($idCompra == "") || ($idCompra == null))
		{
			// chama o metodo para adicionar na tabela compras
			$this->cadastroCompra_mod->add_compra($data);	
		}	
		else if (($idCompra != "") || ($idCompra != null))
		{
			// chama o metodo para alterar na tabela compras
			$this->cadastroCompra_mod->update_compra($data, $idCompra);	
		}

		
		print json_encode($idCompra);
		// retorna o json do idCompra para o metodo dados_Compra
		// para mostrar mensagem para usuário de cadastrado ou alterado com sucesso

	}

	// metodo para pegar a compra que o usuário estiver digitando no input
	public function pesquisa_Compra()
	{
		$this->load->model('PesquisaCompra_mod');

		header('Content-Type: application/json');

		// pega o valor que o usuario esta digitando no campo pesquisar vindo do jquey 
		$compra = $_POST['compra'];

		// chama o metodo PesquisaCompra_mod para carregar a grid com a compra procurado
		$resultCompra = $this->PesquisaCompra_mod->pesquisa_Compra($compra);
		
		// retorna json para o metodo pesquisa_Compra
		print json_encode($resultCompra);
	}

	// pesquisa para ver se tem produtos cadastrados
	public function getProdutoValidaForm()
	{
		$this->load->model('pesquisaProduto_mod');

		header('Content-Type: application/json');

		$produto = $this->pesquisaProduto_mod->getProdutoValidaForm();
		
		// retorna json para o metodo getProdutoValidaForm
		print json_encode($produto);
	}


	// pesquisa para ver se tem compras cadastradas
	public function getCompraValidaForm()
	{
		$this->load->model('pesquisaCompra_mod');

		header('Content-Type: application/json');

		$compra = $this->pesquisaCompra_mod->getCompraValidaForm();
		
		// retorna json para o metodo getProdutoValidaForm
		print json_encode($compra);
	}

	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todas compras cadastradas
	public function getCompraLinhas()
	{
		$this->load->model('pesquisaCompra_mod');

		header('Content-Type: application/json');

		
		// chama o metodo getCompraLinhas para pegar as linhas
		$linhas = $this->pesquisaCompra_mod->getCompraLinhas();
		
		// retorna json para o metodo getCompraLinhas
		print json_encode($linhas);
	}
}	