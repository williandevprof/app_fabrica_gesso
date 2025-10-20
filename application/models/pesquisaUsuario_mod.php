<?php
	
class PesquisaUsuario_mod extends CI_Model{

	// seleciona todos os usuários da tabela usuário
	public function get_users()
	{
		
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

	// metodo que pesquisa dados quando clica no botao buscar
	public function pesquisar($usuario)
	{
		$this->db->select("*");
		$this->db->from('usuario');
		$this->db->like('Nome', $usuario);
				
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

	// pega os dados do usuario para preencher o form para alterar
	public function getUsuario($idUsuario)
	{
		$this->db->where("idUsuario", $idUsuario);
		$query = $this->db->get("usuario");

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
	// para passar  para o totalrecords para listar todas os usuários cadastrados
	public function getUsuarioLinhas()
	{
		
		$query = $this->db->get("usuario");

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
}	