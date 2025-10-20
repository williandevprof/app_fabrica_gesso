<?php 

class CadastroBairro_mod extends CI_Model{
	
	function add_bairro($data = array())
	{
		$this->db->insert('bairro', $data);
		return $this->db->affected_rows();
	}

	function update_bairro($data = array(), $idBairro)
	{

		$this->db->where('idBairro', $idBairro);
		$this->db->update('bairro', $data);
		return $this->db->affected_rows();
	}
}