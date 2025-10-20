<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form_relatorio_pedido extends CI_Controller {

	
	public function index()
	{
			
		$this->load->view('form_relatorio_pedido');
	}

	// executa o metodo sempre que clicar no buscar
	public function pesquisar()
	{
		$this->load->model('PesquisaPedido_mod');

		// recupera os dados de busca
		$pedido['cliente'] = $this->input->post('pesCliente');
		
		$pedido['dataInicial'] = $this->input->post('dataInicial');
		// metodo para converter a data do formato brasileiro para o do mysql
		$pedido['dataInicial'] = implode("-",array_reverse(explode("/",$pedido['dataInicial'])));
		
		$pedido['dataFinal'] = $this->input->post('dataFinal');
		$pedido['dataFinal'] = implode("-",array_reverse(explode("/",$pedido['dataFinal'])));
		
		$pedido['status']  = $this->input->post('pesquisaSituacao');
						
		$data['pedidos'] = $this->PesquisaPedido_mod->pesquisarRelatorio($pedido);

		// pega os dados exclusivos da tabela pedido_produto
		$data['pedidos_produtos']= $this->PesquisaPedido_mod->pesquisarRelatorioPedido_Produto($pedido); 
		
		$this->load->view('relatorio_pedido', $data);
	}
}	