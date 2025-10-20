<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Venda extends CI_Controller {

	
	public function index()
	{
		$this->load->model('pesquisaVenda_mod');

		$data['vendas'] = $this->pesquisaVenda_mod->pesVendas(); 
				
		$this->load->view('venda', $data);
	}

	// executa o metodo sempre que clicar no buscar
	public function pesquisar()
	{
		$this->load->model('PesquisaVenda_mod');

		// recupera os dados de busca
		$venda['cliente'] = $this->input->post('pesCliente');
		
		$venda['dataInicial'] = $this->input->post('dataInicial');
		// metodo para converter a data do formato brasileiro para o do mysql
		$venda['dataInicial'] = implode("-",array_reverse(explode("/",$venda['dataInicial'])));
		
		$venda['dataFinal'] = $this->input->post('dataFinal');
		$venda['dataFinal'] = implode("-",array_reverse(explode("/",$venda['dataFinal'])));
								
		$data['vendas'] = $this->PesquisaVenda_mod->pesquisar($venda);
		
		$this->load->view('venda', $data);
	}





	// função para receber os dados vindo do javascript, fazer a consulda no 
	// banco e retornar o resultado para o javascript
	public function passarDados()
	{
		// cabeçalho para funções json 
		header('Content-Type: application/json');
		
		// recupera o id do produto que veio do javascript por get
		$produtoId = $_GET['produtoId'];
		
		// carrega o model cadastroVenda para fazer a consulta		
		$this->load->model('cadastroVenda_mod');
		// recebe na variavel preco o resultado da consulta 
		// do metodo get_Preco passando o id do produto por parametro 
		$preco = $this->cadastroVenda_mod->get_Preco($produtoId);

		// devolve para o javascript o preco, resultado da consulta sql 
		print json_encode($preco);
	}

	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todas vendas cadastradas
	public function getVendaLinhas()
	{
		$this->load->model('pesquisaVenda_mod');

		header('Content-Type: application/json');

		// chama o metodo getVendaLinhas para pegar as linhas
		$linhas = $this->pesquisaVenda_mod->getVendaLinhas();
		
		// retorna json para o metodo getVendaLinhas
		print json_encode($linhas);
	}

	// metodo para imprimir a venda
	public function imprimir_venda()
	{		
		$this->load->model('pesquisaVenda_mod');

		// verifica se tem valor no terceiro parametro da url
		// se tiver pega o valor, se não é porque a view foi 
		// preenchida com jquery, neste caso pega o valor pelo nome do input hidden
		if ($this->uri->segment(3) != "") 
		{
			// recupera o id da venda atraves da url 
			$idVenda = $this->uri->segment(3);
		}
		else if ($this->uri->segment(3) == "")
		{
			// recupera o id da venda pelo nome do input hidden
			$idVenda = $this->input->post("input_idVenda");
		}

		
		// chama o metodo de selecionar os dados do pedido, venda, cliente, produto para imprimir
		$data['venda'] = $this->pesquisaVenda_mod->imprimir_venda($idVenda);

		// chama o metodo que pega os dados da tabela produto e pedido_produto par imprimir
		$data['vendaPedido_Produto'] = $this->pesquisaVenda_mod->imprimir_vendaPedido_Produto($idVenda);
		

		// carrega a view do pdf para imprimir passando dados da venda e do pedido
		$this->load->view('venda_imprimir', $data);
	}

	// metodo para buscar as vendas de acordo com o id do pedido digitado
	public function getVenda_IdPedido()
	{
		$this->load->model('pesquisaVenda_mod');

		header('Content-Type: application/json');

		// recupera o idpedido via post 
		$idPedido = $_POST['idPedido'];

		// chama o metodo getPedidoId 
		$venda = $this->pesquisaVenda_mod->getVenda_IdPedido($idPedido);
		
		// retorna json para o metodo getVenda_IdPedido
		print json_encode($venda);
	}


	// metodo para buscar as vendas de acordo com o id da venda digitado
	public function getVenda_idVenda()
	{
		$this->load->model('pesquisaVenda_mod');

		header('Content-Type: application/json');

		// recupera o idVenda via post 
		$idVenda = $_POST['idVenda'];

		// chama o metodo getVenda_idVenda 
		$venda = $this->pesquisaVenda_mod->getVenda_idVenda($idVenda);
		
		// retorna json para o metodo getVenda_idVenda
		print json_encode($venda);
	}	
	
}