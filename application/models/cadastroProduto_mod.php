<?php
	
class CadastroProduto_mod extends CI_Model{

	
	function add_produto($data = array())
	{
		$this->db->insert('produto', $data);
		return $this->db->affected_rows();
	}

	function update_produto($data = array(), $idProduto)
	{
		$this->db->where('idProduto', $idProduto);
		$this->db->update('produto', $data);
		return $this->db->affected_rows();
	}
}	