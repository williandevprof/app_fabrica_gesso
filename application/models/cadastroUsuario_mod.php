<?php 

class CadastroUsuario_mod extends CI_Model{

	public function add_usuario($data = array())
	{
		$this->db->insert('usuario', $data);
		return $this->db->affected_rows();
	}

	
	public function update_usuario($data = array(), $idUsuario)
	{
		$this->db->where('idUsuario', $idUsuario);
		$this->db->update('usuario', $data);
		return $this->db->affected_rows();
	}
}	