<?php

class PesquisaLogin_mod extends CI_Model{

	public function pesquisa_usuario($data = array())
	{
		// ira selecionar no banco de dados usuario e senha que corresponde ao login e senha digitado 
		$this->db->where('Usuario', $data['usuario']);
		$this->db->where('Senha',   $data['senha']);
		
		$query = $this->db->get('usuario');
		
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