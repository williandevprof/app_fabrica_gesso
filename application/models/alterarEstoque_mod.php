<?php
	
class alterarEstoque_mod extends CI_Model{

	// seleciona na tabela estoque o id do produto selecionado
	function select_id_estoque($data = array())
	{
		
		$query = $this->db->query("select  id_produto from estoque where id_produto = '{$data["id_produto"]}'");
				
		return $query->result();
		
	}

	
	function update_estoque($id, $data = array())
	{

		// foreach para percorrer o objeto id correspondente ao id do produto
		foreach ($id as $value) {
			$idproduto = $value->id_produto;
			
		}
		
		
		// verifica se o id selecionado é nulo, se for adiciona um novo produto	
		// o id será nulo quando o usuario estiver adicionando quantidade no estoque
		// pela primeira vez	
		if ($idproduto == null)
		{
			$this->db->insert('estoque', $data);
			
		}
		else
		{
			// se o produto já existir acrescenta a quantidade inserida pelo usuario
			$query = $this->db->query("update estoque set quantidade = quantidade + '{$data["quantidade"]}' where id_produto = '{$idproduto}'");
		}	

		return $this->db->affected_rows();
		
		
	}
	
}	