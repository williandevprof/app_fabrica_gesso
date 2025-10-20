<?php
	
class cadastroCidade_mod extends CI_Model{

	
	function add_cidade($data = array())
	{
		$this->db->insert('cidade', $data);
		return $this->db->affected_rows();
	}

	function update_cidade($data = array(), $idCidade)
	{

		$this->db->where('idCidade', $idCidade);
		$this->db->update('cidade', $data);
		return $this->db->affected_rows();
	}

}	