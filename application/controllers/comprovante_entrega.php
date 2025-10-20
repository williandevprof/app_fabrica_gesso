<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Comprovante_entrega extends CI_Controller {

	
	public function index()
	{
		
				
	}

	//metodo para gerar o comprovante de entrega
	public function gerar_comprovanteEntrega()
	{		
		$this->load->model('pesquisaPedido_mod');

		// verifica se tem valor no terceiro parametro da url
		// se tiver pega o valor, se não é porque a view foi 
		// preenchida com jquery, neste caso pega o valor pelo nome do input hidden
		if ($this->uri->segment(3) != "") 
		{
			// recupera o id do pedido atraves da url 
			$idPedido = $this->uri->segment(3);
		}
		else if ($this->uri->segment(3) == "")
		{
			// recupera o id do pedido pelo nome do input hidden
			$idPedido = $this->input->post("input_idPedido");
		}

		
		// chama o metodo de selecionar os dados do pedido para gerar o comprovante
		$data['pedidos'] = $this->pesquisaPedido_mod->gerar_comprovanteEntrega($idPedido);

		// pega os dados exclusivos da tabela pedido_produto
		$data['pedidos_produtos'] = $this->pesquisaPedido_mod->gerar_comprovanteEntrega_pedProd($idPedido); 
		
		// carrega a view do pdf para imprimir passando dados do pedido
		$this->load->view('comprovante_entrega', $data);
	}
		
}	