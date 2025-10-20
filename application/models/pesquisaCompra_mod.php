<?php
	
class PesquisaCompra_mod extends CI_Model{

	// seleciona os dados para preencher a grid de compras
	public function get_compras()
	{
		$this->db->select('c.idCompras, c.Quantidade, c.Total_Compra,
						   c.Data_compra, p.Produto, p.Preco_compra');
		$this->db->from('compras as c');
		$this->db->join('produto as p', 'c.Produto_idProduto = p.idProduto');

		$this->db->order_by("c.Data_compra", "desc");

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
	public function pesquisar($compra)
	{
		$this->db->select('c.idCompras, c.Quantidade, c.Total_Compra,
						   c.Data_compra, p.Produto, p.Preco_compra');
		$this->db->from('compras as c');
		$this->db->join('produto as p', 'c.Produto_idProduto = p.idProduto');

		$this->db->order_by("c.Data_compra", "desc");

		// traz os dados caso esteja filtrando apenas por produto
		if(($compra['produto'] != "") && ($compra['dataInicial'] ==  "") && ($compra['dataFinal'] ==  "")) 
		{
			$this->db->like('p.Produto', $compra['produto']);
		}
		else
		// traz os dados caso esteja filtrando apenas por data
		if(($compra['produto'] == "") && ($compra['dataInicial'] !=  "") && ($compra['dataFinal'] !=  "")) 
		{
			$this->db->where(' c.Data_compra >=', $compra['dataInicial']);
			$this->db->where(' c.Data_compra <=', $compra['dataFinal']);
		}
		else
		// traz os dados se filtrar por produto e data	
		if(($compra['produto'] != "") && ($compra['dataInicial'] !=  "") && ($compra['dataFinal'] !=  "")) 
		{
			$this->db->like('p.Produto', $compra['produto']);
			$this->db->where(' c.Data_compra >=', $compra['dataInicial']);
			$this->db->where(' c.Data_compra <=', $compra['dataFinal']);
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


	// seleciona os dados para preencher a grid 
	// de acordo com o que o usuário estiver buscando
	public function pesquisa_Compra($compra)
	{
		$this->db->select('c.idCompras, c.Quantidade, c.Total_Compra,
						   c.Data_compra, p.Produto, p.Preco_compra');
		$this->db->from('compras as c');
		$this->db->join('produto as p', 'c.Produto_idProduto = p.idProduto');

		$this->db->like('p.Produto', $compra);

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

	// metodo para pegar dados para montar o relatório
	public function pesquisarRelatorio($compra)
	{
		$this->db->select('c.idCompras, c.Quantidade, c.Total_Compra,
						   c.Data_compra, p.Produto, p.Preco_compra');
		$this->db->from('compras as c');
		$this->db->join('produto as p', 'c.Produto_idProduto = p.idProduto');

		$this->db->order_by("c.Data_compra", "desc");

		if (($compra['produto'] != "") && ($compra['dataInicial'] !=  "") && ($compra['dataFinal'] !=  ""))
		{
			$this->db->where('p.Produto', $compra['produto']);
			$this->db->where('c.Data_compra >=', $compra['dataInicial']);
			$this->db->where('c.Data_compra <=', $compra['dataFinal']);
			

		}
		else if ($compra['produto'] != "")
		{
			$this->db->where('p.Produto', $compra['produto']);
		}
		else if (($compra['dataInicial'] !=  "") && ($compra['dataFinal'] !=  ""))
		{
			$this->db->where('c.Data_compra >=', $compra['dataInicial']);
			$this->db->where('c.Data_compra <=', $compra['dataFinal']);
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


	// verifica se tem compras cadastradas
	public function getCompraValidaForm()
	{
		
		$query = $this->db->get('compras');
		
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
	// para passar  para o totalrecords para listar todas compras cadastradas
	public function getCompraLinhas()
	{
		
		$query = $this->db->get('compras');
		
		if($query->num_rows() != 0)
        {
            return $query->num_rows();
        }
        else
        {
            return false;
        }
	}

}	