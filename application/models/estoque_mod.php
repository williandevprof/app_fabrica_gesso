<?php
	
class Estoque_mod extends CI_Model{

	
	function pesEstoque($pesEstoque)
	{

		$this->db->select('estoque.id_estoque, estoque.quantidade, produto.descricao');
		$this->db->from('estoque');
		$this->db->join('produto', 'estoque.id_produto = produto.id_produto');

		if ($pesEstoque != "")
		{
		 	$this->db->where("produto.descricao = '{$pesEstoque}'");    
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


