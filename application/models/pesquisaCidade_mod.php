<?php
	
class PesquisaCidade_mod extends CI_Model{

	// metodo para pegar todas as cidades e preencher a grid
	function get_cidades()
	{
		$this->db->select("c.idCidade, c.Cidade, e.Estado");
		$this->db->from("cidade as c");
		$this->db->join("estado as e", 'e.id_Estado = c.Estado_idEstado');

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

	// seleciona os cidades que contenham caracter 
	// que o usuário estiver digitando
	public function pesquisa_Cidade($cidade)
	{
		$this->db->select("c.idCidade, c.Cidade, e.Estado");
		$this->db->from("cidade as c");
		$this->db->join("estado as e", 'e.id_Estado = c.Estado_idEstado');
		$this->db->like('cidade', $cidade);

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

	
	// seleciona a cidade para preencher o fomrmulario para alterar
	public function getCidade($idCidade)
	{
		$this->db->select("c.idCidade, c.Cidade, e.Estado");
		$this->db->from("cidade as c");
		$this->db->join("estado as e", 'e.id_Estado = c.Estado_idEstado');
		$this->db->where('idCidade', $idCidade);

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
	// para passar  para o totalrecords para listar todas as cidades cadastradas
	public function getCidadeLinhas()
	{
		
		$query = $this->db->get("cidade");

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

	// seleciona os produtos que contenham caracter 
	// que o usuário estiver digitando para preencher no auto complete
	public function auto_cidade($cidade)
	{
		$this->db->select('Cidade');
		$this->db->from('cidade');
		$this->db->like('Cidade', $cidade); 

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

