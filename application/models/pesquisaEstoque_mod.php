<?php
	
class PesquisaEstoque_mod extends CI_Model{

	// seleciona os dados para preencher a grid de estoque
	public function get_estoque()
	{
		$this->db->select('p.Produto, e.idEstoque, e.Quantidade');
		$this->db->from('produto as p');
		$this->db->join('estoque as e', 'p.idProduto = e.Produto_idProduto');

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
	public function pesquisar($produto)
	{
		$this->db->select('p.Produto, e.idEstoque, e.Quantidade');
		$this->db->from('produto as p');
		$this->db->join('estoque as e', 'p.idProduto = e.Produto_idProduto');
		$this->db->like('p.Produto', $produto);
				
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

	// metodo para pegar o estoque do produto procurado
	public function pesquisa_Estoque($estoque)
	{
		$this->db->select('p.Produto, e.idEstoque, e.Quantidade');
		$this->db->from('produto as p');
		$this->db->join('estoque as e', 'p.idProduto = e.Produto_idProduto');

		$this->db->like('p.Produto', $estoque);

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
	// para passar  para o totalrecords para listar todas os produtos cadastrados no estoque
	public function getProdutoEstoqueLinhas()
	{
		
		$query = $this->db->get("estoque");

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


	// metodo para pegar dados para montar o relatório
	public function pesquisarRelatorio($estoque)
	{
		$this->db->select('e.idEstoque, p.Produto, e.Quantidade');
		$this->db->from('estoque as e');
		$this->db->join('produto as p', 'e.Produto_idProduto = p.idProduto');

		$this->db->order_by("p.Produto", "asc");

		if ($estoque['produto'] != "")
		{
			$this->db->where('p.Produto', $estoque['produto']);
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