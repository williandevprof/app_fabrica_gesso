<?php

class CadastroVenda_mod extends CI_Model{

	public function addVenda($data = array())
	{
		$this->db->insert('venda', $data);
		return $this->db->affected_rows();
	}
}	