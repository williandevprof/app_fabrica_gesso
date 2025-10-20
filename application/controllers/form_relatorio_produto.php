<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form_relatorio_produto extends CI_Controller {

	
	public function index()
	{
		$this->load->view('form_relatorio_produto');
	}

	// executa o metodo sempre que clicar no buscar
	public function pesquisar()
	{
		$this->load->model('PesquisaProduto_mod');

		// recupera os dados de busca
		$produto['nomeProduto'] = $this->input->post('pesProduto');
								
		$data['produto'] = $this->PesquisaProduto_mod->pesquisarRelatorio($produto);
		
		$this->load->view('relatorio_produto', $data);
	}
}	