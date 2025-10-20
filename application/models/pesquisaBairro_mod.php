<?php
	
class PesquisaBairro_mod extends CI_Model{

	// metodo para pegar todas as os bairros e preencher a grid
	function get_bairros()
	{
		$this->db->select("b.idBairro, b.Bairro, c.Cidade, e.Estado");
		$this->db->from("bairro as b");
		$this->db->join("cidade as c", 'b.Cidade_idCidade = c.idCidade');
		$this->db->join("estado as e", 'c.Estado_idEstado = e.id_Estado');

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

	// seleciona os bairros que contenham caracter 
	// que o usuário estiver digitando
	public function pesquisa_Bairro($bairro)
	{
		$this->db->select("b.idBairro, b.Bairro, c.Cidade, e.Estado");
		$this->db->from("bairro as b");
		$this->db->join("cidade as c", 'b.Cidade_idCidade = c.idCidade');
		$this->db->join("estado as e", 'c.Estado_idEstado = e.id_Estado');
		$this->db->like('Bairro', $bairro);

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

	
	// seleciona o bairro para preencher o formulario para alterar
	public function getBairro($idBairro)
	{
		$this->db->select("b.idBairro, b.Bairro, c.Cidade");
		$this->db->from("bairro as b");
		$this->db->join("cidade as c", 'b.Cidade_idCidade = c.idCidade');
		$this->db->where('idBairro', $idBairro);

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

	// metodo para pegar os bairros da cidade selecionada no dropdown
	public function getBairroFormCliente($idcidade)
	{
		$this->db->select("Bairro, idBairro");
		$this->db->from("bairro");
		$this->db->where('Cidade_idCidade', $idcidade);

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
	// para passar  para o totalrecords para listar todos os bairros cadastrados
	public function getBairroLinhas()
	{
		
		$query = $this->db->get("bairro");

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

	// seleciona os bairros que contenham caracter 
	// que o usuário estiver digitando para preencher no auto complete
	public function auto_bairro($bairro)
	{
		$this->db->select('Bairro');
		$this->db->from('bairro');
		$this->db->like('Bairro', $bairro); 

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

