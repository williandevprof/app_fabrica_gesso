<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form_relatorio_financeiro extends CI_Controller {

	
	public function index()
	{
		$this->load->view('form_relatorio_financeiro');
	}

	// executa o metodo sempre que clicar no buscar
	public function pesquisar()
	{
		$this->load->model('PesquisaFinanceiro_mod');

		// recupera os dados de busca
		$dados['cliente'] = $this->input->post('pesCliente');
		$dados['dataVenda'] = $this->input->post('dataVenda');

		$dados['dataInicial'] = $this->input->post('dataInicial');
		// metodo para converter a data do formato brasileiro para o do mysql
		$dados['dataInicial'] = implode("-",array_reverse(explode("/",$dados['dataInicial'])));
		
		$dados['dataFinal'] = $this->input->post('dataFinal');
		$dados['dataFinal'] = implode("-",array_reverse(explode("/",$dados['dataFinal'])));
		
		$data['financeiro'] = $this->PesquisaFinanceiro_mod->pesquisarRelatorio($dados);

		// chama o metodo que pega dados das tabela produto e pedido_produto
		$data['pedido_produto'] = $this->PesquisaFinanceiro_mod->pesquisarRelatorioPedidoProduto($dados);
		

		$this->load->view('relatorio_financeiro', $data);
	}
}	