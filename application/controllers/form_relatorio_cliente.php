<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form_relatorio_cliente extends CI_Controller {

	
	public function index()
	{
		$this->load->view('form_relatorio_cliente');
	}

	// executa o metodo sempre que clicar no buscar
	public function pesquisar()
	{
		$this->load->model('PesquisaCliente_mod');

		// recupera os dados de busca
		$cliente['nome'] = $this->input->post('pesCliente');
		$cliente['pessoa'] = $this->input->post('pessoa');
		
		$data['cliente'] = $this->PesquisaCliente_mod->pesquisarRelatorio($cliente);
		
		// verifica se é pessoa fisica ou juridica para carregar o relatório correto
		if ($cliente['pessoa'] == "Fisica")
		{
			$this->load->view('relatorio_cliente_fisica', $data);
		}
		else if ($cliente['pessoa'] == "Juridica")
		{
			$this->load->view('relatorio_cliente_juridica', $data);
		}	
	}
}	