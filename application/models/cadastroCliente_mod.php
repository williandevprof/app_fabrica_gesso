<?php
	
class CadastroCliente_mod extends CI_Model{

	function get_ultimo_id()
	{
		// seleciona o ultimo id da tabela pessoa
		$query = $this->db->query('select max(idPessoa) FROM pessoa');
		return $query->result();
	}

	function add_pessoa($data = array())
	{
		$this->db->insert('pessoa', $data);
		return $this->db->affected_rows();
	}

	function add_pessoaFisica($data = array())
	{
		$this->db->insert('pessoa_fisica', $data);
		return $this->db->affected_rows();
	}

	function add_pessoaJuridica($data = array())
	{
		$this->db->insert('pessoa_juridica', $data);
		return $this->db->affected_rows();
	}

	function add_telefone($data = array())
	{
		$this->db->insert('telefone', $data);
		return $this->db->affected_rows();
	}

	
	function add_endereco($data = array())
	{
		$this->db->insert('endereco', $data);
		return $this->db->affected_rows();
	}

	function add_email($data = array())
	{
		$this->db->insert('email', $data);
		return $this->db->affected_rows();
	}


	function update_pessoa($data = array(), $idPessoa)
	{

		$this->db->where('idPessoa', $idPessoa);
		$this->db->update('pessoa', $data);
		return $this->db->affected_rows();
	}

	function update_pessoaFisica($data = array(), $idPessoa)
	{
		
		$this->db->where('Pessoa_idPessoa', $idPessoa);
		$this->db->update('pessoa_fisica', $data);
		return $this->db->affected_rows();
	}

	function update_pessoaJuridica($data = array(), $idPessoa)
	{

		$this->db->where('Pessoa_idPessoa', $idPessoa);
		$this->db->update('pessoa_juridica', $data);
		return $this->db->affected_rows();
	}

	function update_telefone($data = array(), $idPessoa)
	{
		$this->db->where('Pessoa_idPessoa', $idPessoa);
		$this->db->update('telefone', $data);
		return $this->db->affected_rows();
	}

	
	function update_endereco($data = array(), $idPessoa)
	{
		$this->db->where('Pessoa_idPessoa', $idPessoa);
		$this->db->update('endereco', $data);
		return $this->db->affected_rows();
	}

	function update_email($data = array(), $idPessoa)
	{
		$this->db->where('Pessoa_idPessoa', $idPessoa);
		$this->db->update('email', $data);
		return $this->db->affected_rows();
	}



	function get_bairro()
	{
		$query = $this->db->get('bairro');
		
		if($query->num_rows() != 0)
        {
            return $query->result();
        }
        else
        {

            return false;
        }

	}

	function get_cidade()
	{
		
		$query = $this->db->get('cidade');
		
		if($query->num_rows() != 0)
        {
            return $query->result();
        }
        else
        {

            return false;
        }

	}

	function get_estado()
	{
		$query = $this->db->get('estado');
		return $query->result();
	}

	function get_cliente_alterar($id_pessoa)
	{
		$this->db->select('p.id_pessoa, p.ativo, p.credito, p.limite_credito, 
		 pf.nome, pf.cpf, pf.rg, pf.data_nascimento, t.numero, e.email, c.cidade');
		
		$this->db->from('pessoa as p');
		
		$this->db->join('pessoa_fisica as pf', 'p.id_pessoa = pf.id_pessoa');

		$this->db->join('telefone as t', 'p.id_pessoa = t.id_pessoa' );
		
		$this->db->join('email as e', 'p.id_pessoa = e.id_pessoa' );

		$this->db->join('endereco as end', 'p.id_pessoa = end.id_pessoa' );

		$this->db->join('bairro as b', 'b.id_bairro = end.id_bairro' );

		$this->db->join('cidade as c', 'c.id_cidade = b.id_cidade' );

		$this->db->where('p.id_pessoa', $id_pessoa);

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