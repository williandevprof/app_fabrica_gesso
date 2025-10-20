<?php
	
class PesquisaPedido_mod extends CI_Model{

	// metodo que pesquisa todos os pedidos para carregar a grid da view
	public function pesPedidosPessoa()
	{
		$this->db->select("ped.idPedido, p.Nome, ped.Situacao, ped.Data_Pedido,
						   ped.Total_Bruto, ped.Total_Liquido");
		$this->db->from('pedido as ped');
		$this->db->join('pessoa as p' , 'ped.Pessoa_idPessoa = p.idPessoa');
		$this->db->order_by("ped.Data_Pedido", "desc");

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

	// metodo que pesquisa dados quando clica no botao buscar
	public function pesquisar($pedido)
	{
		$this->db->select("ped.idPedido, p.Nome, ped.Situacao, ped.Data_Pedido,
						   ped.Total_Bruto, ped.Total_Liquido");
		$this->db->from('pedido as ped');
		$this->db->join('pessoa as p' , 'ped.Pessoa_idPessoa = p.idPessoa');

		$this->db->order_by("ped.Data_Pedido", "desc");

		// traz os dados caso esteja filtrando apenas por cliente
		if(($pedido['cliente'] != "") && ($pedido['dataInicial'] ==  "") && ($pedido['dataFinal'] ==  "")
			&& ($pedido['status'] == "Todos")) 
		{
			$this->db->like('p.Nome', $pedido['cliente']);
		}
		else
		// traz os dados caso esteja filtrando apenas por data
		if(($pedido['cliente'] == "") && ($pedido['dataInicial'] !=  "") && ($pedido['dataFinal'] !=  "")
			&& ($pedido['status'] == "Todos")) 
		{
			$this->db->where('ped.Data_Pedido >=', $pedido['dataInicial']);
			$this->db->where('ped.Data_Pedido <=', $pedido['dataFinal']);
		}
		else
		// traz os dados caso esteja filtrando apenas por situação
		if(($pedido['cliente'] == "") && ($pedido['dataInicial'] ==  "") && ($pedido['dataFinal'] ==  "")
			&& ($pedido['status'] != "Todos")) 
		{
			$this->db->where('ped.Situacao', $pedido['status']);
		}		
		else
		// traz os dados se filtrar por cliente e data	
		if(($pedido['cliente'] != "") && ($pedido['dataInicial'] !=  "") && ($pedido['dataFinal'] !=  "")
			&& ($pedido['status'] == "Todos")) 
		{
			$this->db->like('p.Nome', $pedido['cliente']);
			$this->db->where('ped.Data_Pedido >=', $pedido['dataInicial']);
			$this->db->where('ped.Data_Pedido <=', $pedido['dataFinal']);
		}
		else
		// traz os dados se filtrar por cliente e situação	
		if(($pedido['cliente'] != "") && ($pedido['dataInicial'] ==  "") && ($pedido['dataFinal'] ==  "")
			&& ($pedido['status'] != "Todos")) 
		{
			$this->db->like('p.Nome', $pedido['cliente']);
			$this->db->where('ped.Situacao', $pedido['status']);
		}
		else
		// traz os dados se filtrar por data e situação	
		if(($pedido['cliente'] == "") && ($pedido['dataInicial'] !=  "") && ($pedido['dataFinal'] !=  "")
			&& ($pedido['status'] != "Todos")) 
		{
			$this->db->where('ped.Data_Pedido >=', $pedido['dataInicial']);
			$this->db->where('ped.Data_Pedido <=', $pedido['dataFinal']);
			$this->db->where('ped.Situacao', $pedido['status']);
		}
		// traz os dados se filtrar por cliente, data e situação	
		if(($pedido['cliente'] != "") && ($pedido['dataInicial'] !=  "") && ($pedido['dataFinal'] !=  "")
			&& ($pedido['status'] != "Todos")) 
		{
			$this->db->like('p.Nome', $pedido['cliente']);
			$this->db->where('ped.Data_Pedido >=', $pedido['dataInicial']);
			$this->db->where('ped.Data_Pedido <=', $pedido['dataFinal']);
			$this->db->where('ped.Situacao', $pedido['status']);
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


	// metodo que pesquisa dados para o relatório
	public function pesquisarRelatorio($pedido)
	{
		$this->db->select("ped.idPedido, p.Nome, ped.Situacao, ped.Data_Pedido,
						   ped.Total_Bruto, ped.Total_Liquido, ped.Desconto, ped.Acrescimo");
		$this->db->from('pedido as ped');
				
		$this->db->join('pessoa as p' , 'ped.Pessoa_idPessoa = p.idPessoa');

		$this->db->order_by("ped.Data_Pedido", "desc");

		
		if (($pedido['cliente'] != "") && ($pedido['status'] !=  "Todos")
			&& ($pedido['dataInicial'] !=  "") && ($pedido['dataFinal'] !=  ""))
		{
			$this->db->where('p.Nome', $pedido['cliente']);
			$this->db->where('ped.Situacao', $pedido['status']);
			$this->db->where('ped.Data_Pedido >=', $pedido['dataInicial']);
			$this->db->where('ped.Data_Pedido <=', $pedido['dataFinal']);
		}
		else if (($pedido['cliente'] != "") && ($pedido['status'] !=  "Todos"))
		{
			$this->db->where('p.Nome', $pedido['cliente']);
			$this->db->where('ped.Situacao', $pedido['status']);
		}
		else if (($pedido['cliente'] != "") && ($pedido['dataInicial'] !=  "")
			&& ($pedido['dataFinal'] !=  ""))
		{
			$this->db->where('p.Nome', $pedido['cliente']);
			$this->db->where('ped.Data_Pedido >=', $pedido['dataInicial']);
			$this->db->where('ped.Data_Pedido <=', $pedido['dataFinal']);
		}
		else if (($pedido['dataInicial'] !=  "") && ($pedido['dataFinal'] !=  "")
		 && ($pedido['status'] !=  "Todos"))
		{
			$this->db->where('ped.Situacao', $pedido['status']);
			$this->db->where('ped.Data_Pedido >=', $pedido['dataInicial']);
			$this->db->where('ped.Data_Pedido <=', $pedido['dataFinal']);
		}	
		else if ($pedido['cliente'] != "")
		{
			$this->db->where('p.Nome', $pedido['cliente']);
		}
		else if ($pedido['status'] !=  "Todos")
		{
			$this->db->where('ped.Situacao', $pedido['status']);
		}
		else if (($pedido['dataInicial'] !=  "") && ($pedido['dataFinal'] !=  ""))
		{
			$this->db->where('ped.Data_Pedido >=', $pedido['dataInicial']);
			$this->db->where('ped.Data_Pedido <=', $pedido['dataFinal']);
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

	// metodo que pesquisa dados para o relatório exclusivo da tabela pedido_produto
	public function pesquisarRelatorioPedido_Produto($pedido)
	{
		$this->db->select("ped.idPedido, p.Nome, ped_prod.idPedido_Produto, ped_prod.Pedido_idPedido, ped_prod.Quantidade, ped_prod.SubTotal,
							prod.Produto, prod.Preco_venda");
		$this->db->from('pedido as ped');
		$this->db->join('pedido_produto as ped_prod' , 'ped.idPedido = ped_prod.Pedido_idPedido');
		$this->db->join('produto as prod' , 'ped_prod.Produto_idProduto = prod.idProduto');
		$this->db->join('pessoa as p' , 'ped.Pessoa_idPessoa = p.idPessoa');
		
		$this->db->order_by("ped_prod.idPedido_Produto", "asc");

		
		if (($pedido['cliente'] != "") && ($pedido['status'] !=  "Todos")
			&& ($pedido['dataInicial'] !=  "") && ($pedido['dataFinal'] !=  ""))
		{
			$this->db->where('p.Nome', $pedido['cliente']);
			$this->db->where('ped.Situacao', $pedido['status']);
			$this->db->where('ped.Data_Pedido >=', $pedido['dataInicial']);
			$this->db->where('ped.Data_Pedido <=', $pedido['dataFinal']);
		}
		else if (($pedido['cliente'] != "") && ($pedido['status'] !=  "Todos"))
		{
			$this->db->where('p.Nome', $pedido['cliente']);
			$this->db->where('ped.Situacao', $pedido['status']);
		}
		else if (($pedido['cliente'] != "") && ($pedido['dataInicial'] !=  "")
			&& ($pedido['dataFinal'] !=  ""))
		{
			$this->db->where('p.Nome', $pedido['cliente']);
			$this->db->where('ped.Data_Pedido >=', $pedido['dataInicial']);
			$this->db->where('ped.Data_Pedido <=', $pedido['dataFinal']);
		}
		else if (($pedido['dataInicial'] !=  "") && ($pedido['dataFinal'] !=  "")
		 && ($pedido['status'] !=  "Todos"))
		{
			$this->db->where('ped.Situacao', $pedido['status']);
			$this->db->where('ped.Data_Pedido >=', $pedido['dataInicial']);
			$this->db->where('ped.Data_Pedido <=', $pedido['dataFinal']);
		}	
		else if ($pedido['cliente'] != "")
		{
			$this->db->where('p.Nome', $pedido['cliente']);
		}
		else if ($pedido['status'] !=  "Todos")
		{
			$this->db->where('ped.Situacao', $pedido['status']);
		}
		else if (($pedido['dataInicial'] !=  "") && ($pedido['dataFinal'] !=  ""))
		{
			$this->db->where('ped.Data_Pedido >=', $pedido['dataInicial']);
			$this->db->where('ped.Data_Pedido <=', $pedido['dataFinal']);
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

	// metodo que pesquisa dados para o comprovante de entrega
	public function gerar_comprovanteEntrega($idPedido)
	{
		$this->db->select("ped.idPedido, p.Nome, ped.Situacao, ped.Data_Pedido,
						   ped.Total_Bruto, ped.Total_Liquido, ped.Desconto, ped.Acrescimo");
		$this->db->from('pedido as ped');
		
		$this->db->join('pessoa as p' , 'ped.Pessoa_idPessoa = p.idPessoa');

		$this->db->order_by("idPedido", "asc");

		
		$this->db->where('ped.idPedido', $idPedido);
			
	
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

	// metodo que pesquisa dados para o comprovante de entrega exclusivo da tabela pedido_produto
	public function gerar_comprovanteEntrega_pedProd($idPedido)
	{
		$this->db->select("ped.idPedido, ped_prod.idPedido_Produto, ped_prod.Pedido_idPedido, ped_prod.Quantidade, ped_prod.SubTotal,
							prod.Produto, prod.Preco_venda");
		$this->db->from('pedido as ped');
		$this->db->join('pedido_produto as ped_prod' , 'ped.idPedido = ped_prod.Pedido_idPedido');
		$this->db->join('produto as prod' , 'ped_prod.Produto_idProduto = prod.idProduto');
		
		$this->db->order_by("ped_prod.idPedido_Produto", "asc");
		
		$this->db->where('ped_prod.Pedido_idPedido', $idPedido);
	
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

	

	
	// pega os dados do pedido para alterar 
	public function pesAlterarPedido($idpedido)
	{
		$this->db->select('pe.Nome, ped.idPedido, ped.Situacao, ped.Data_Pedido, ped.Data_Entrega, ped.Observacao,
						   ped.Desconto, ped.Acrescimo, ped.Total_Liquido,
						   ped.Total_Bruto,
						   ped_prod.Quantidade, ped_prod.SubTotal,
						   prod.idProduto, prod.Produto, prod.Preco_venda	
						   ');
        $this->db->from('pessoa as pe');
        $this->db->join('pedido as ped', 'pe.idPessoa = ped.Pessoa_idPessoa');
        $this->db->join('pedido_produto as ped_prod', 'ped.idPedido = ped_prod.Pedido_idPedido');
        $this->db->join('produto as prod', 'ped_prod.Produto_idProduto = prod.idProduto');
        $this->db->where('idPedido', $idpedido);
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

	// busca o cliente digitado no imput
	// traz somente os ativo, pois clientes inativos não podem realizar pedidos
	public function pesClienteValida($cliente)
	{
		$this->db->select("Nome");
		$this->db->from("pessoa");
		$this->db->where('Nome', $cliente);
		$this->db->where('ativo', "Ativo");
		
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

	// busca o produto de acordo com o valor do input digitado
	public function pesProdutoValida($produto)
	{
		$this->db->select("Produto");
		$this->db->from("produto");
		$this->db->where('Produto', $produto);
		
		$query = $this->db->get();

		if($query->num_rows() != 0)
        {
           return true;
        }
        else
        {

           return false;
         }
	}

	// metodo que verifica se o produto que está sendo cadastrado
	// no pedido tem em estoque, a quantidade em estoque 
	// deve ser superior ou igual a quantidade feita no pedido
	public function valida_ProdutoEstoque($id_produto)
	{
		$this->db->select("Quantidade");
		$this->db->from("Estoque");
		$this->db->where('Produto_idProduto', $id_produto);
		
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


	// busca os pedidos de acordo com o id digitado
	public function getPedidoId($idPedido)
	{

		$this->db->select("ped.idPedido, p.Nome, ped.Situacao, ped.Data_Pedido,
						   ped.Total_Bruto, ped.Total_Liquido");
		$this->db->from('pedido as ped');
		$this->db->join('pessoa as p' , 'ped.Pessoa_idPessoa = p.idPessoa');
		$this->db->like('ped.idPedido', $idPedido);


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
	// para passar  para o totalrecords para listar todas os pedidos cadastrados
	public function getPedidoLinhas()
	{
		
		$query = $this->db->get("pedido");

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

	// metodo para pegar todas as linhas da tabela Pedido_Produto relacionada ao pedido
	// para preencher a grid quando clicar em vizualizar
	public function getLinhas_Pedido_Produto($idpedido)
	{
		
		$this->db->select("ped_prod.idPedido_Produto");
		$this->db->from('pedido_produto as ped_prod');
		$this->db->join('pedido as ped' , 'ped_prod.Pedido_idPedido = ped.idPedido');
		$this->db->where('ped_prod.Pedido_idPedido', $idpedido);


		$query = $this->db->get();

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