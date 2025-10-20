<?php
	
class PesquisaProduto_mod extends CI_Model{

	// seleciona todos os dados da tabela produto para a view produto
	public function get_produtos()
	{
		
		$query = $this->db->get('produto');
		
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
	public function pesquisar($produto)
	{
		$this->db->select("*");
		$this->db->from('produto');
		$this->db->like('produto', $produto);
				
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
		

	// seleciona os produtos que contenham caracter 
	// que o usuário estiver digitando
	public function pesquisa_Produto($produto)
	{
		$this->db->select('*');
		$this->db->from('produto');
		$this->db->like('Produto', $produto);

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

	// metodo para pegar dados para montar o relatório
	public function pesquisarRelatorio($produto)
	{
		$this->db->select('idProduto, Produto, Preco_compra, Preco_venda');
		$this->db->from('Produto');
		
		$this->db->order_by("Produto", "asc");

		if ($produto['nomeProduto'] != "")
		{
			$this->db->where('Produto', $produto['nomeProduto']);
		}
		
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


	// retorna o produto para preencher o formulário
	public function getProduto($idProduto)
	{
		$this->db->select('*');
		$this->db->from('produto');
		$this->db->where('idProduto', $idProduto);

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

	// seleciona os produtos que contenham caracter 
	// que o usuário estiver digitando para preencher no auto complete
	public function auto_Produtos($produto)
	{
		$this->db->select('Produto');
		$this->db->from('produto');
		$this->db->like('Produto', $produto); 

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


	// pega o preço do produto de acordo com o nome selecionado pelo usuario no input
	public function getPrecoProduto($produto)
	{

		$this->db->select('idProduto, Preco_compra, Preco_venda');
		$this->db->from('produto');
		$this->db->where('Produto', $produto); 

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

	// verifica se tem produtos cadastrados
	public function getProdutoValidaForm()
	{
		
		$query = $this->db->get('produto');
		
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
	// para passar  para o totalrecords para listar todas os produtos cadastrados
	public function getProdutoLinhas()
	{
		
		$query = $this->db->get("produto");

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