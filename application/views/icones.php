<?php 
	// verifica se esta na página de pesquisa
	// para passar o endereço correto dos icones 
	$param = $this->uri->segment(2); 

	if ($param == "pesquisar")
	{
		$urlIconHome       = "../assets/icon/home.png";
	    $urlIconCliente    = "../assets/icon/cliente.png";
	    $urlIconProduto    = "../assets/icon/produto.png";
	    $urlIconPedido     = "../assets/icon/pedido.png";
	    $urlIconVenda      = "../assets/icon/venda.png";
	    $urlIconCompra     = "../assets/icon/compra.png";
	    $urlIconEstoque    = "../assets/icon/estoque.png";
	    $urlIconFinanceiro = "../assets/icon/financeiro.png";
	    $urlIconCidade     = "../assets/icon/cidade.png";
	    $urlIconBairro     = "../assets/icon/bairro.png";
	    $urlIconSair       = "../assets/icon/sair.png";
	}
	else
	{
		$urlIconHome       = "./assets/icon/home.png";
		$urlIconCliente    = "./assets/icon/cliente.png";
		$urlIconProduto    = "./assets/icon/produto.png";
		$urlIconPedido     = "./assets/icon/pedido.png";
		$urlIconVenda      = "./assets/icon/venda.png";
		$urlIconCompra     = "./assets/icon/compra.png";
		$urlIconEstoque    = "./assets/icon/estoque.png";
		$urlIconFinanceiro = "./assets/icon/financeiro.png";
		$urlIconCidade     = "./assets/icon/cidade.png";
		$urlIconBairro     = "./assets/icon/bairro.png";
		$urlIconSair       = "./assets/icon/sair.png";
	}	
?>