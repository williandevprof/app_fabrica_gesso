<?php

class CadastroPedido_mod extends CI_Model{

	public function addPedido($data = array())
	{
		$this->db->insert('pedido', $data);
		return $this->db->affected_rows();
	}	

	public function addPedido_produto($data = array())
	{
		$this->db->insert('pedido_produto', $data);
		return $this->db->affected_rows();
	}

	public function get_ultimo_idPedido()
	{
		// seleciona o ultimo id da tabela pedido
		$query = $this->db->query('select max(idPedido) FROM pedido');
		if($query->num_rows() != 0)
	    {
	        return $query->result();
	    }
	    else
	    {
	     return false;
        }

	}


	// altera o status do pedido nas duas tabelas
	public function alteraStatus($idPedido, $situacao)
	{
		$this->db->set('Situacao', $situacao);
		$this->db->where('idPedido', $idPedido);
		$this->db->update('pedido');

		$this->db->set('Situacao', $situacao);
		$this->db->where('Pedido_idPedido', $idPedido);
		$this->db->update('pedido_produto');

		return $this->db->affected_rows();
	}

	// insere na tabela pedidos_cancelados 
	public function insert_pedido_cancelado($data = array())
	{
		$this->db->insert('pedidos_cancelados', $data);
		return $this->db->affected_rows();
	}
}	