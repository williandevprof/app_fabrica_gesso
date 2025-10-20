<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pedido extends CI_Controller {

	
	public function index()
	{
		
		$this->load->model('PesquisaPedido_mod');
		
		$data['pedidos'] = $this->PesquisaPedido_mod->pesPedidosPessoa(); 

		$this->load->view('pedido', $data);

	}

	// executa o metodo sempre que clicar no buscar
	public function pesquisar()
	{
		$this->load->model('PesquisaPedido_mod');

		// recupera os dados de busca
		$pedido['cliente'] = $this->input->post('pesCliente');
		

		$pedido['dataInicial'] = $this->input->post('dataInicial');
		// metodo para converter a data do formato brasileiro para o do mysql
		$pedido['dataInicial'] = implode("-",array_reverse(explode("/",$pedido['dataInicial'])));
		
		$pedido['dataFinal'] = $this->input->post('dataFinal');
		$pedido['dataFinal'] = implode("-",array_reverse(explode("/",$pedido['dataFinal'])));
		
		$pedido['status']  = $this->input->post('pesquisaSituacao');
						
		$data['pedidos'] = $this->PesquisaPedido_mod->pesquisar($pedido);
		
		$this->load->view('pedido', $data);
	}


	// metodo para pegar os produtos do banco que o usuário esta digitando
	// e fazer o auto complete no input 
	public function pegarProdutos()
	{
		$this->load->model('pesquisaProduto_mod');

		header('Content-Type: application/json');

		// recupera o que o usuario digitar no input descricao produto via post 
		$produto = $_POST['produto'];

		// chama o metodo auto_Produtos para pegar os produtos 
		// que contenham caracteres que o usuario esta digitando
		$produtosSQL = $this->pesquisaProduto_mod->auto_Produtos($produto);
		
		// retorna json para o metodo auto_produto
		print json_encode($produtosSQL);
	}


	
	// metodo para adicionar ou alterar na tabela pedido e pedido_produto
	public function dados_Pedido()
	{
		$this->load->model('cadastroPedido_mod');

		header('Content-Type: application/json');

		$idPedido  = $_POST['id_pedido'];


		// verifica se o campo id pedido esta preenchido ou não
		// se não estiver é porque estão cadastrando pedido
		if (($idPedido == "") || ($idPedido == null)) {

			//chama o metodo que seleciona o ultimo id da tabela pedido
			$ultimoIDPedido = $this->cadastroPedido_mod->get_ultimo_idPedido();
				
			// se retornar nulo é porque não tem registros na tabela
			// logo é atribuido o valor zero para comecar a inserção pelo numero 1
			
			if ($ultimoIDPedido == 'NULL' || $ultimoIDPedido == NULL) 
			{
				$ultimoIDPedido = 0;
				
			}
			else
			{
				// foreach para pecorrer o array e passar o valor para $value
				foreach ($ultimoIDPedido as $value)
				{
								 
				}
				
				// pega o objeto stdClass $value e acessa suas propriedades
				// utilize essa função sempre que precisar pegar o valor de um StdClass object
				// mais explicação dessa função neste link 
				// http://php.net/manual/pt_BR/function.get-object-vars.php 
				$ultimoIDPedido = get_object_vars($value); 
					
				// passa o valor para variavel na posicao de retorno do objeto
				$ultimoIDPedido = $ultimoIDPedido["max(idPedido)"];

			}	
			
			// id_pedido recebe o ultimo  id_pedido mais um para inserir o proximo registro 
			// na tabela pedido 
			$id_pedido = $ultimoIDPedido + 1;

		}
		else if (($idPedido != "") || ($idPedido != null))
		{
			// se for alterar o registro, o id_pedido recebe o idPedido que 
			// é o mesmo id do formulario, para que o id não seja alterado
			// e não de erro de id_pedido nulo 
			$id_pedido = $idPedido;
			
		}	

				
		// recupera os dados da tabela pedido via post
		$id_pessoa          = $_POST['id_pessoa'];
		$preco 		        = $_POST['preco'];
		$dataPedido 	    = $_POST['dataPedido'];

		// metodo para converter a data do formato brasileiro para o do mysql
		$dataPedido         = implode("-",array_reverse(explode("/",$dataPedido)));
		
		$dataEntrega 	    = $_POST['dataEntrega'];
		// metodo para converter a data do formato brasileiro para o do mysql
		$dataEntrega        = implode("-",array_reverse(explode("/",$dataEntrega)));

		$obs 	            = $_POST['obs'];
		$desconto 	        = $_POST['desconto'];
		$acrescimo 	        = $_POST['acrescimo'];
		$total_bruto 	    = $_POST['total_bruto'];
		$total 	            = $_POST['total'];

		// monta o array para a tabela pedido
		$data = array(

			'Pessoa_idPessoa'			=> $id_pessoa,
			'Data_Pedido' 				=> $dataPedido,
			'Data_Entrega' 				=> $dataEntrega,
			'Situacao' 					=> 'Aberto',
			'Observacao' 				=> $obs,
			'Desconto' 					=> $desconto,
			'Acrescimo' 				=> $acrescimo,
			'Total_Bruto'				=> $total_bruto,
			'Total_Liquido'				=> $total
		);


		if (($idPedido == "") || ($idPedido == null))
		{
			// chama o metodo para adicionar na tabela pedido
			$this->cadastroPedido_mod->addPedido($data);
		}	
		else if (($idPedido != "") || ($idPedido != null))
		{

		}	

		// recupera os dados da tabela pedido_produto via post
		// esses dados estão em formas de array
		$id_produto = $_POST['id_produto'];
		$qtde 		= $_POST['qtde'];
		$subTotal   = $_POST['subTotal'];
		// recupera o contador para montarmos o laço de repetição e 
		// montar os arrays necessários para popular a tabela pedido_produto
		$contProdutoGridValue = $_POST['contProdutoGridValue'];
		
		// laço de repetição para montar os arrays para popular a tabela pedido_produto
		for ($i=0; $i < $contProdutoGridValue; $i++) 
		{ 
			// monta o array para pedido_produto
			$data = array(

				'Pedido_idPedido'  	=> $id_pedido,
				'Produto_idProduto'	=> $id_produto[$i],
				'Quantidade'   		=> $qtde[$i],
				'SubTotal'          => $subTotal[$i],
				'Situacao' 			=> 'Aberto',
			);
			
			if (($idPedido == "") || ($idPedido == null))
			{
				// chama o metodo para adicionar na tabela pedido_produto
				$this->cadastroPedido_mod->addPedido_produto($data);
			}	
			else if (($idPedido != "") || ($idPedido != null))
			{

			}		
		}
			
				
		// retorna o json do idPedido para dar a mensagem cadastrado ou alterado
		print json_encode($idPedido);
	}

	// metodo para pegar valores do banco e preencher no formulario para alterar
	public function pegarDados()
	{
		$this->load->model('pesquisaPedido_mod');

		header('Content-Type: application/json');

		// recupera o idpessoa via post 
		$idpedido = $_POST['idpedido'];

		// chama o metodo pesAlterar para pegar os valores do usuáro
		// e preencher no formulario
		$pedido = $this->pesquisaPedido_mod->pesAlterarPedido($idpedido);
		
		// retorna json para o metodo btnEditar
		print json_encode($pedido);
	}

	// busca o cliente que o usuario digitou para verificar se o mesmo
	// se encontra cadastrado no banco de dados
	public function validaCliente()
	{
		$this->load->model('pesquisaPedido_mod');

		header('Content-Type: application/json');

		// recupera o cliente via post 
		$cliente = $_POST['cliente'];

		// chama o metodo pesClienteValida para pegar verificar se o cliente
		// digitado existe no banco de dados
		$cliente = $this->pesquisaPedido_mod->pesClienteValida($cliente);
		
		// retorna json para o metodo validaCliente
		print json_encode($cliente);
	}

	// valida para não cadastrar pedido com produto que não tem em estoque
	public function valida_ProdutoEstoque()
	{
		$this->load->model('pesquisaPedido_mod');

		header('Content-Type: application/json');

		// recupera o id do produto via post
		$id_produto = $_POST['id_produto'];

		// chama o metodo valida_ProdutoEstoque 
		$qtdeProduto_Estoque = $this->pesquisaPedido_mod->valida_ProdutoEstoque($id_produto);
		
		// retorna json para o metodo valida_ProdutoEstoque
		print json_encode($qtdeProduto_Estoque);
	}

	// Depois de cadastrar o pedido, da a mensagem 
	// que o produto no estoque está acabando
	// a quantidade maxima para esse aviso é de 20
	public function avisa_quantidade_estoque()
	{
		$this->load->model('pesquisaPedido_mod');

		header('Content-Type: application/json');

		// recupera o id do produto via post
		$id_produto = $_POST['id_produto'];
		$contProdutoGridValue = $_POST['contProdutoGridValue'];

		// laço de repetição para pegar as quantidades de todos os produtos
		// que foi adicionado
		for ($i=0; $i < $contProdutoGridValue; $i++) 
		{ 
			// chama o metodo valida_ProdutoEstoque e recebe o array de 
			// quantidade dos produtos que foram cadastrados 
			$qtdeProduto_Estoque[$i] = $this->pesquisaPedido_mod->valida_ProdutoEstoque($id_produto[$i]);	
		}
				
		
		// retorna json para o metodo avisa_quantidade_estoque
		print json_encode($qtdeProduto_Estoque);
	}

	

	public function validaProdutoAddGrid()
	{
		$this->load->model('pesquisaPedido_mod');

		header('Content-Type: application/json');

		// recupera o produto via post 
		$produto = $_POST['produto'];

		// chama o metodo pesProdutoValida verificar se o produto esta cadastrado
		$produto = $this->pesquisaPedido_mod->pesProdutoValida($produto);
		
		// retorna json para o metodo validaProdutoAddGrid
		print json_encode($produto);
	}


	// metodo para selecionar os pedidos de acordo com o id que o usuario digitar
	public function getPedidoId()
	{
		$this->load->model('pesquisaPedido_mod');

		header('Content-Type: application/json');

		// recupera o idpedido via post 
		$idPedido = $_POST['idPedido'];

		// chama o metodo getPedidoId 
		$pedido = $this->pesquisaPedido_mod->getPedidoId($idPedido);
		
		// retorna json para o metodo getPedidoId
		print json_encode($pedido);
	}

	// metodo para alterar o status do pedido
	public function alteraStatus()
	{
		$this->load->model('cadastroPedido_mod');

		header('Content-Type: application/json');

		// recupera os dados via post e o status 
		$idPedido = $_POST['idPedido'];
		$situacao = $_POST['situacao'];
		$motivo   = $_POST['motivo'];
		$data_cancelamento = $_POST['data_cancelamento'];

		// metodo para converter a data do formato brasileiro para o do mysql
		$data_cancelamento  = implode("-",array_reverse(explode("/",$data_cancelamento)));

		
		 //chama o metodo alteraStatus 
		$pedido = $this->cadastroPedido_mod->alteraStatus($idPedido, $situacao);

		// verifica se esta alterando para cancelado
		// para fazer o insert na tabela pedidos_cancelados
		if ($situacao == "Cancelado")
		{
			
			$data = array(
				'Pedido_idPedido' => $idPedido,
				'Motivo' => $motivo,
				'Data_Cancelamento' => $data_cancelamento
			);
			
			$this->cadastroPedido_mod->insert_pedido_cancelado($data);
		}
		
		// retorna json para o metodo alteraStatus
		print json_encode($pedido);
	}


	// metodo para gerar venda
	public function gerarVenda()
	{
		$this->load->model('cadastroPedido_mod');
		$this->load->model('cadastroVenda_mod');

		header('Content-Type: application/json');

		// recupera os dados via post 
		$idPedido  = $_POST['idPedido'];
		$situacao  = $_POST['situacao'];
		$dataVenda = $_POST['dataVenda'];

		// metodo para converter a data do formato brasileiro para o do mysql
		$dataVenda = implode("-",array_reverse(explode("/",$dataVenda)));

		//chama o metodo alteraStatus para atualizar o status do pedido 
		// para faturado 
		$pedido = $this->cadastroPedido_mod->alteraStatus($idPedido, $situacao);
		
		// monta o array para cadastrar na tabela venda
		$data = array(
			'Pedido_idPedido' => $idPedido,
			'Data_Venda'      => $dataVenda 
		);

		// chama o metodo para cadastrar a venda 
		$venda = $this->cadastroVenda_mod->addVenda($data);

		// retorna json para o metodo alteraStatus
		print json_encode($venda);
	}

	// metodo para pegar o total de linhas na tabela
	// para passar  para o totalrecords para listar todos os pedidos cadastrados
	public function getPedidoLinhas()
	{
		$this->load->model('pesquisaPedido_mod');

		header('Content-Type: application/json');

		
		// chama o metodo getPedidoLinhas para pegar as linhas
		$linhas = $this->pesquisaPedido_mod->getPedidoLinhas();
		
		// retorna json para o metodo getPedidoLinhas
		print json_encode($linhas);
	}

	// metodo para pegar todas as linhas da tabela Pedido_Produto relacionada ao pedido
	// para preencher a grid quando clicar em vizualizar
	public function getLinhas_Pedido_Produto()
	{
		$this->load->model('pesquisaPedido_mod');

		header('Content-Type: application/json');

		// recupera o id do pedido via post
		$idpedido = $_POST['idpedido'];
		
		// chama o metodo getLinhas_Pedido_Produto para pegar a quantidade de linhas
		// do pedido_produto relacionada a esse pedido
		$linhas = $this->pesquisaPedido_mod->getLinhas_Pedido_Produto($idpedido);
		
		// retorna json para o metodo getPedidoLinhas
		print json_encode($linhas);
	}
	
}	