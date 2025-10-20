<?php
	
class CadastroCompra_mod extends CI_Model{

	
	function add_compra($data = array())
	{
		$this->db->insert('compras', $data);
		return $this->db->affected_rows();
	}

	function update_compra($data = array(), $idCompra)
	{
		$this->db->where('idProduto', $idCompra);
		$this->db->update('compras', $data);
		return $this->db->affected_rows();
	}

}	