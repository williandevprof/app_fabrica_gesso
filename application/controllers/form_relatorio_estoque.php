<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form_relatorio_estoque extends CI_Controller {

	
	public function index()
	{
		$this->load->view('form_relatorio_estoque');
	}

	// executa o metodo sempre que clicar no buscar
	public function pesquisar()
	{
		$this->load->model('PesquisaEstoque_mod');

		// recupera os dados de busca
		$estoque['produto'] = $this->input->post('pesProduto');
								
		$data['estoque'] = $this->PesquisaEstoque_mod->pesquisarRelatorio($estoque);
		
		$this->load->view('relatorio_estoque', $data);
	}
}	