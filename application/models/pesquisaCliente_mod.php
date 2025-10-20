<?php
	
class PesquisaCliente_mod extends CI_Model{

	function pesPessoaFisica()
	{
		
		$this->db->select('p.idPessoa, p.ativo, p.nome, p.observacao, 
		pf.cpf, pf.rg, pf.data_nascimento, t.telefone1, t.contato1, t.telefone2, t.contato2,
		t.telefone3, t.contato3, t.telefone4, t.contato4, t.telefone5, t.contato5, e.email, c.cidade');
		
		$this->db->from('pessoa as p');
		
		$this->db->join('pessoa_fisica as pf', 'p.idPessoa = pf.Pessoa_idPessoa');

		$this->db->join('telefone as t', 'p.idPessoa = t.Pessoa_idPessoa' );
		
		$this->db->join('email as e', 'p.idPessoa = e.Pessoa_idPessoa' );

		$this->db->join('endereco as end', 'p.idPessoa = end.Pessoa_idPessoa' );

		$this->db->join('bairro as b', 'b.idBairro = end.Bairro_idBairro' );

		$this->db->join('cidade as c', 'c.idCidade = b.Cidade_idCidade' );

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

	
	function pesPessoaJuridica()
	{
		
		$this->db->select('p.idPessoa, p.ativo, p.nome, p.observacao, 
		 pj.cnpj, pj.razao_social, pj.inscricao_estadual,
		 t.telefone1, t.contato1, t.telefone2, t.contato2,
		 t.telefone3, t.contato3, t.telefone4, t.contato4, 
		 t.telefone5, t.contato5, e.email, c.cidade');
		
		$this->db->from('pessoa as p');
		
		$this->db->join('pessoa_juridica as pj', 'p.idPessoa = pj.Pessoa_idPessoa');

		$this->db->join('telefone as t', 'p.idPessoa = t.Pessoa_idPessoa' );
		
		$this->db->join('email as e', 'p.idPessoa = e.Pessoa_idPessoa' );

		$this->db->join('endereco as end', 'p.idPessoa = end.Pessoa_idPessoa' );

		$this->db->join('bairro as b', 'b.idBairro = end.Bairro_idBairro' );

		$this->db->join('cidade as c', 'c.idCidade = b.Cidade_idCidade' );

		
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

	// metodo que pesquisa dados quando clica no botao buscar e for pessoa juridica
	public function pesquisarPF($cliente)
	{
		$this->db->select('p.idPessoa, p.ativo, p.nome, p.observacao, 
		pf.cpf, pf.rg, pf.data_nascimento, t.telefone1, t.contato1, t.telefone2, t.contato2,
		t.telefone3, t.contato3, t.telefone4, t.contato4, t.telefone5, t.contato5, e.email, c.cidade');
		
		$this->db->from('pessoa as p');
		
		$this->db->join('pessoa_fisica as pf', 'p.idPessoa = pf.Pessoa_idPessoa');

		$this->db->join('telefone as t', 'p.idPessoa = t.Pessoa_idPessoa' );
		
		$this->db->join('email as e', 'p.idPessoa = e.Pessoa_idPessoa' );

		$this->db->join('endereco as end', 'p.idPessoa = end.Pessoa_idPessoa' );

		$this->db->join('bairro as b', 'b.idBairro = end.Bairro_idBairro' );

		$this->db->join('cidade as c', 'c.idCidade = b.Cidade_idCidade' );
		
		$this->db->like('p.nome', $cliente);
				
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

	// busca os dados do cliente para gerar o relatório
	public function pesquisarRelatorio($cliente)
	{
		if ($cliente['nome'] != "")
		{
			if ($cliente['pessoa'] == "Fisica")
			{
				$this->db->select('p.idPessoa, p.ativo, p.nome, p.observacao, p.data_cadastro, 
				pf.cpf, pf.rg, pf.data_nascimento, pf.estado_civil, pf.conjugue, pf.genero,
				t.telefone1, t.contato1, t.telefone2, t.contato2,
				t.telefone3, t.contato3, t.telefone4, t.contato4, t.telefone5, t.contato5,
				e.email, end.endereco, end.complemento, end.referencia, end.cep,
				b.bairro, c.cidade, est.sigla');
				
				$this->db->from('pessoa as p');
				
				$this->db->join('pessoa_fisica as pf', 'p.idPessoa = pf.Pessoa_idPessoa');

				$this->db->join('telefone as t', 'p.idPessoa = t.Pessoa_idPessoa' );
				
				$this->db->join('email as e', 'p.idPessoa = e.Pessoa_idPessoa' );

				$this->db->join('endereco as end', 'p.idPessoa = end.Pessoa_idPessoa' );

				$this->db->join('bairro as b', 'b.idBairro = end.Bairro_idBairro' );

				$this->db->join('cidade as c', 'c.idCidade = b.Cidade_idCidade' );

				$this->db->join('estado as est', 'c.Estado_idEstado = est.id_Estado' );

				$this->db->where('p.Nome', $cliente['nome']);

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
			else if ($cliente['pessoa'] == "Juridica")
			{
				$this->db->select('p.idPessoa, p.ativo, p.nome, p.observacao, p.data_cadastro, 
				pj.cnpj, pj.razao_social, pj.inscricao_estadual,
				t.telefone1, t.contato1, t.telefone2, t.contato2,
				t.telefone3, t.contato3, t.telefone4, t.contato4, t.telefone5, t.contato5,
				e.email, end.endereco, end.complemento, end.referencia, end.cep,
				b.bairro, c.cidade, est.sigla');
				
				$this->db->from('pessoa as p');
				
				$this->db->join('pessoa_juridica as pj', 'p.idPessoa = pj.Pessoa_idPessoa');

				$this->db->join('telefone as t', 'p.idPessoa = t.Pessoa_idPessoa' );
				
				$this->db->join('email as e', 'p.idPessoa = e.Pessoa_idPessoa' );

				$this->db->join('endereco as end', 'p.idPessoa = end.Pessoa_idPessoa' );

				$this->db->join('bairro as b', 'b.idBairro = end.Bairro_idBairro' );

				$this->db->join('cidade as c', 'c.idCidade = b.Cidade_idCidade' );

				$this->db->join('estado as est', 'c.Estado_idEstado = est.id_Estado' );

				$this->db->where('p.Nome', $cliente['nome']);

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
	}

	// seleciona os dados no banco de dados para preencher o formulario para alterar
	function pesAlterarPessoaFisica($idpessoa)
	{
		$this->db->select('p.nome, p.observacao, p.ativo, p.data_cadastro,
						   pf.cpf, pf.rg, pf.data_nascimento, pf.genero,
						   pf.estado_civil, pf.conjugue,
						   t.telefone1, t.contato1, t.telefone2, t.contato2,
						   t.telefone3, t.contato3, t.telefone4, t.contato4, t.telefone5, t.contato5,
						   e.endereco, e.complemento, e.referencia, e.cep,
						   em.email,
						   b.bairro, c.cidade');
		$this->db->from('pessoa as p');
		$this->db->join('pessoa_fisica as pf', 'p.idPessoa = pf.Pessoa_idPessoa');
		$this->db->join('telefone as t', 't.Pessoa_idPessoa = p.idPessoa');
		$this->db->join('endereco as e', 'e.Pessoa_idPessoa = p.idPessoa');
		$this->db->join('bairro as b', 'e.Bairro_idBairro = b.idBairro');
		$this->db->join('cidade as c', 'b.Cidade_idCidade = c.idCidade');
		$this->db->join('email as em', 'em.Pessoa_idPessoa = p.idPessoa');
		
		$this->db->where('p.idPessoa', $idpessoa);
		
		$query = $this->db->get();
		
		return $query->result();
	}

	function pesAlterarPessoaJuridica($idpessoaJuridica)
	{
		$this->db->select('p.nome, p.observacao, p.ativo, p.data_cadastro, 
						   pj.razao_social, pj.cnpj, pj.inscricao_estadual,  	
				     	   t.telefone1, t.contato1, t.telefone2, t.contato2,
						   t.telefone3, t.contato3, t.telefone4, t.contato4, t.telefone5, t.contato5,
				     	   e.endereco, e.complemento, e.referencia, e.cep,
				     	   em.email');
		$this->db->from('pessoa as p');
		$this->db->join('pessoa_juridica as pj', 'p.idPessoa = pj.Pessoa_idPessoa');
		$this->db->join('telefone as t', 't.Pessoa_idPessoa = p.idPessoa');
		$this->db->join('endereco as e', 'e.Pessoa_idPessoa = p.idPessoa');
		$this->db->join('email as em', 'em.Pessoa_idPessoa = p.idPessoa');
		
		$this->db->where('p.idPessoa', $idpessoaJuridica);
		
		$query = $this->db->get();
		
		return $query->result();
		
	}


	// pesquisa o cliente que o usuario estiver buscando
	function pesquisa_Cliente($cliente)
	{
		
		$this->db->select('p.idPessoa, p.ativo, p.nome, p.observacao, 
		pf.cpf, pf.rg, pf.data_nascimento, t.telefone1, t.contato1, t.telefone2, t.contato2,
		t.telefone3, t.contato3, t.telefone4, t.contato4, t.telefone5, t.contato5, e.email, c.cidade');
		
		$this->db->from('pessoa as p');
		
		$this->db->join('pessoa_fisica as pf', 'p.idPessoa = pf.Pessoa_idPessoa');

		$this->db->join('telefone as t', 'p.idPessoa = t.Pessoa_idPessoa' );
		
		$this->db->join('email as e', 'p.idPessoa = e.Pessoa_idPessoa' );

		$this->db->join('endereco as end', 'p.idPessoa = end.Pessoa_idPessoa' );

		$this->db->join('bairro as b', 'b.idBairro = end.Bairro_idBairro' );

		$this->db->join('cidade as c', 'c.idCidade = b.Cidade_idCidade' );

		$this->db->like('p.nome', $cliente); 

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

	// pesquisa o cliente que o usuario estiver buscando
	function pesquisa_Cliente_Juridica($cliente)
	{
		
		$this->db->select('p.idPessoa, p.ativo, p.nome, p.observacao, 
		 pj.cnpj, pj.razao_social, pj.inscricao_estadual,
		 t.telefone1, t.contato1, t.telefone2, t.contato2,
		 t.telefone3, t.contato3, t.telefone4, t.contato4, t.telefone5, t.contato5, e.email, c.cidade');
		
		$this->db->from('pessoa as p');
		
		$this->db->join('pessoa_juridica as pj', 'p.idPessoa = pj.Pessoa_idPessoa');

		$this->db->join('telefone as t', 'p.idPessoa = t.Pessoa_idPessoa' );
		
		$this->db->join('email as e', 'p.idPessoa = e.Pessoa_idPessoa' );

		$this->db->join('endereco as end', 'p.idPessoa = end.Pessoa_idPessoa' );

		$this->db->join('bairro as b', 'b.idBairro = end.Bairro_idBairro' );

		$this->db->join('cidade as c', 'c.idCidade = b.Cidade_idCidade' );

		$this->db->like('p.nome', $cliente); 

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


	// metodo que pega os clientes do banco
	// conforme o que o usuário digita no imput
	// para preencher o auto complete
	function pegarNomeCliente($cliente)
	{
		$this->db->select('Nome, idPessoa');
		$this->db->from('pessoa');
		$this->db->like('Nome', $cliente); 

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

	// metodo para pegar o total de linhas na tabela pessoa_fisica
	// para passar  para o totalrecords para listar todas as pessoas fisicas cadastradas
	public function getPessoaFisicaLinhas()
	{
		
		$query = $this->db->get('pessoa_fisica');
		
		if($query->num_rows() != 0)
        {
            return $query->num_rows();
        }
        else
        {
            return false;
        }
	}


	// metodo para pegar o total de linhas na tabela pessoa_fisica
	// para passar  para o totalrecords para listar todas as pessoas juridicas cadastradas
	public function getPessoaJuridicaLinhas()
	{
		
		$query = $this->db->get('pessoa_juridica');
		
		if($query->num_rows() != 0)
        {
            return $query->num_rows();
        }
        else
        {
            return false;
        }
	}

}	


