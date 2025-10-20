<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form_relatorio_compra extends CI_Controller {

	
	public function index()
	{
		$this->load->view('form_relatorio_compra');
	}

	// executa o metodo sempre que clicar no buscar
	public function pesquisar()
	{
		$this->load->model('PesquisaCompra_mod');

		// recupera os dados de busca
		$compra['produto'] = $this->input->post('pesProduto');
		
		$compra['dataInicial'] = $this->input->post('dataInicial');
		// metodo para converter a data do formato brasileiro para o do mysql
		$compra['dataInicial'] = implode("-",array_reverse(explode("/",$compra['dataInicial'])));
		
		$compra['dataFinal'] = $this->input->post('dataFinal');
		$compra['dataFinal'] = implode("-",array_reverse(explode("/",$compra['dataFinal'])));
		
						
		$data['compras'] = $this->PesquisaCompra_mod->pesquisarRelatorio($compra);
		
		$this->load->view('relatorio_compra', $data);
	}
}	