<?php
	
class PesquisaFinanceiro_mod extends CI_Model{

	// metodo que pesquisa dados para o relatório
	public function pesquisarRelatorio($dados)
	{
		$this->db->select("ped.idPedido, p.Nome, ped.Situacao, ped.Data_Pedido,
						   ped.Total_Bruto, ped.Total_Liquido, ped.Desconto, ped.Acrescimo,
						   v.idVenda, v.Data_Venda, v.Pedido_idPedido");
		$this->db->from('pedido as ped');
		$this->db->join('venda as v' , 'ped.idPedido = v.Pedido_idPedido');
		$this->db->join('pessoa as p' , 'ped.Pessoa_idPessoa = p.idPessoa');
		$this->db->where('ped.Situacao', 'Faturado');
		
		$this->db->order_by("v.Data_Venda", "desc");
		
		if (($dados['cliente'] != "") && ($dados['dataInicial'] !=  "") && ($dados['dataFinal'] !=  ""))
		{
			$this->db->where('p.Nome', $dados['cliente']);
			$this->db->where('v.Data_Venda >=', $dados['dataInicial']);
			$this->db->where('v.Data_Venda <=', $dados['dataFinal']);
			
		}
		else if ($dados['cliente'] != "")
		{
			$this->db->where('p.Nome', $dados['cliente']);
		}
		else if (($dados['dataInicial'] !=  "") && ($dados['dataFinal'] !=  ""))
		{
			$this->db->where('v.Data_Venda >=', $dados['dataInicial']);
			$this->db->where('v.Data_Venda <=', $dados['dataFinal']);
		}

		$query = $this->db->get();

		if($query->num_rows() != 0)
        {
           return $query->result();
        }
        else
        {
           return false;
        }
	}

	// metodo que pesquisa dados exclusivos das tabela pedido_produto e prooduto para o relatório 
	public function pesquisarRelatorioPedidoProduto($dados)
	{
		$this->db->select("ped_prod.Pedido_idPedido, ped_prod.Produto_idProduto, 
						   ped_prod.Quantidade, ped_prod.SubTotal,
						   prod.Produto, prod.Preco_venda, prod.Preco_compra");
		$this->db->from('pedido as ped');
		$this->db->join('pedido_produto as ped_prod' , 'ped.idPedido = ped_prod.Pedido_idPedido');
		$this->db->join('venda as v' , 'ped.idPedido = v.Pedido_idPedido');
		$this->db->join('produto as prod' , 'ped_prod.Produto_idProduto = prod.idProduto');
		$this->db->join('pessoa as p' , 'ped.Pessoa_idPessoa = p.idPessoa');

		$this->db->where('ped.Situacao', 'Faturado');
		
		$this->db->order_by("idPedido", "asc");

		
		if (($dados['cliente'] != "") && ($dados['dataInicial'] !=  "") && ($dados['dataFinal'] !=  ""))
		{
			$this->db->where('p.Nome', $dados['cliente']);
			$this->db->where('v.Data_Venda >=', $dados['dataInicial']);
			$this->db->where('v.Data_Venda <=', $dados['dataFinal']);
			
		}
		else if ($dados['cliente'] != "")
		{
			$this->db->where('p.Nome', $dados['cliente']);
		}
		else if (($dados['dataInicial'] !=  "") && ($dados['dataFinal'] !=  ""))
		{
			$this->db->where('v.Data_Venda >=', $dados['dataInicial']);
			$this->db->where('v.Data_Venda <=', $dados['dataFinal']);
		}


		$query = $this->db->get();

		if($query->num_rows() != 0)
        {
           return $query->result();
        }
        else
        {
           return false;
        }
	}
}	