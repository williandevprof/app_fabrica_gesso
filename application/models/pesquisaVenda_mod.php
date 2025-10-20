<?php
	
class PesquisaVenda_mod extends CI_Model{

	// metodo que pesquisa todos as vendas para carregar a grid da view
	public function pesVendas()
	{
		$this->db->select("ve.idVenda, ve.Data_Venda,
						   ped.idPedido, p.Nome, ped.Situacao, ped.Data_Pedido,
						   ped.Total_Bruto, ped.Total_Liquido");
		$this->db->from('venda as ve');
		$this->db->join('pedido as ped', 've.Pedido_idPedido = ped.idPedido');
		$this->db->join('pessoa as p', 'ped.Pessoa_idPessoa = p.idPessoa');
		
		$this->db->order_by("ve.Data_Venda", "desc");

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


	// metodo que pesquisa dados quando clica no botao buscar
	public function pesquisar($venda)
	{
		$this->db->select("v.idVenda, v.Data_Venda,
						 ped.idPedido, p.Nome, ped.Situacao, ped.Data_Pedido,
			     		 ped.Total_Bruto, ped.Total_Liquido");
		$this->db->from('pedido as ped');
		$this->db->join('pessoa as p' , 'ped.Pessoa_idPessoa = p.idPessoa');
		$this->db->join('venda as v' , 'ped.idPedido = v.Pedido_idPedido');

		$this->db->order_by("v.Data_Venda", "desc");

		// traz os dados filtrando por cliente e datas
		if (($venda['cliente'] !=  "") && ($venda['dataInicial'] != "") && ($venda['dataFinal'] != ""))
		
		{
			$this->db->like('p.Nome', $venda['cliente']);
			$this->db->where('v.Data_Venda >=', $venda['dataInicial']);
			$this->db->where('v.Data_Venda <=', $venda['dataFinal']);
			
			
		}
		// traz os dados filtrando por cliente
		else if ($venda['cliente'] !=  "")
		{
			
			$this->db->like('p.Nome', $venda['cliente']);
		}
		// traz os dados filtrando por datas
		else if (($venda['dataInicial'] != "") && ($venda['dataFinal'] != ""))
		{
			$this->db->where('v.Data_Venda >=', $venda['dataInicial']);
			$this->db->where('v.Data_Venda <=', $venda['dataFinal']);
			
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


	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todas as vendas cadastradas
	public function getVendaLinhas()
	{
		
		$query = $this->db->get("venda");

		 if($query->num_rows() != 0)
         {
         	// retorna o numero de linhas da tabela
            return $query->num_rows();
         }
         else
         {
            return false;
         }
	}

	// metodo para selecionar os dados do pedido, venda, cliente, para imprimir
	public function imprimir_venda($idVenda)
	{
		$this->db->select("*");
		$this->db->from("pessoa as p");
		$this->db->join("pedido as ped", 'p.idPessoa = ped.Pessoa_idPessoa');
		$this->db->join("venda as v", 'ped.idPedido = v.Pedido_idPedido');
		$this->db->where('idVenda', $idVenda);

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

	// metodo para selecionar os dados dos produtos e pedido_produto para imprimir
	public function imprimir_vendaPedido_Produto($idVenda)
	{
		$this->db->select("*");
		$this->db->from("pedido as ped");
		$this->db->join("pedido_produto as ped_prod", 'ped.idPedido = ped_prod.Pedido_idPedido');
		$this->db->join("produto as prod", 'ped_prod.Produto_idProduto = prod.idProduto');
		$this->db->join("venda as v", 'ped.idPedido = v.Pedido_idPedido');
		$this->db->where('idVenda', $idVenda);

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

	


	// busca as vendas de acordo com o id do pedido digitado
	public function getVenda_IdPedido($idPedido)
	{

		$this->db->select("ped.idPedido, p.Nome, ped.Situacao, ped.Data_Pedido,
						   ped.Total_Bruto, ped.Total_Liquido, v.idVenda, v.Data_Venda");
		$this->db->from('pedido as ped');
		$this->db->join('pessoa as p' , 'ped.Pessoa_idPessoa = p.idPessoa');
		$this->db->join('venda as v' , 'ped.idPedido = v.Pedido_idPedido');
		$this->db->like('ped.idPedido', $idPedido);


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


	// busca as vendas de acordo com o id da venda digitado
	public function getVenda_idVenda($idVenda)
	{

		$this->db->select("ped.idPedido, p.Nome, ped.Situacao, ped.Data_Pedido,
						   ped.Total_Bruto, ped.Total_Liquido, v.idVenda, v.Data_Venda");
		$this->db->from('pedido as ped');
		$this->db->join('pessoa as p' , 'ped.Pessoa_idPessoa = p.idPessoa');
		$this->db->join('venda as v' , 'ped.idPedido = v.Pedido_idPedido');
		$this->db->like('v.idVenda', $idVenda);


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