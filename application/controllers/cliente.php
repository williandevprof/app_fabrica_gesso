<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cliente extends CI_Controller {

	
	public function index()
	{
		$this->load->model('pesquisaCliente_mod');

		$this->load->model('cadastroCliente_mod');

		$data['pessoaFisica'] = $this->pesquisaCliente_mod->pesPessoaFisica();

		$data['pessoaJuridica'] = $this->pesquisaCliente_mod->pesPessoaJuridica();
		
		
		$data['bairro'] = $this->cadastroCliente_mod->get_bairro();
		
		$data['cidade'] = $this->cadastroCliente_mod->get_cidade();

		$data['estado'] = $this->cadastroCliente_mod->get_estado();
		
		$this->load->view('cliente', $data);
	}


	// valida para não abrir o formulário sem bairros cadastrados
	public function getBairroValidaForm()
	{
		
		$this->load->model('cadastroCliente_mod');

		header('Content-Type: application/json');

		$bairro = $this->cadastroCliente_mod->get_bairro();

		print json_encode($bairro);
	}	
	// valida para não abrir o formulário sem cidades cadastradas
	public function getCidadeValidaForm()
	{
		
		$this->load->model('cadastroCliente_mod');

		header('Content-Type: application/json');

		$bairro = $this->cadastroCliente_mod->get_cidade();

		print json_encode($bairro);
	}	
	


	public function dados_Cliente()
	{
		
		$this->load->model('cadastroCliente_mod');

		header('Content-Type: application/json');

		// recupera o idpessoa via post 
		$idPessoa    = $_POST['id_pessoa'];
		$ativo       = $_POST['ativo'];


		// verifica se vai adicionar ou alterar
		// se for adicionar faz o processo para pegar o proximo id
		if (($idPessoa == "") || ($idPessoa == null))
		{
			
			// chama o metodo que seleciona o ultimo id da tabela pessoa
			$ultimoID = $this->cadastroCliente_mod->get_ultimo_id();
				
			// foreach para pecorrer o array e passar o valor para $value
			foreach ($ultimoID as $value) {
							 
			}
			
			// pega o objeto stdClass $value e acessa suas propriedades
			// utilize essa função sempre que precisar pegar o valor de um StdClass object
			// mais explicação dessa função neste link 
			// http://php.net/manual/pt_BR/function.get-object-vars.php 
			$ultimoID = get_object_vars($value); 
				
			// passa o valor para variavel na posicao de retorno do objeto
			$ultimoID = $ultimoID["max(idPessoa)"];
			
			// se retornar nulo é porque não tem registros na tabela
			// logo é atribuido o valor zero para comecar a inserção pelo numero 1
			if ($ultimoID == 'NULL' || $ultimoID == NULL) 
			{
				$ultimoID = 0;
				
			}
			
			// id_pessoa recebe o ultimo id pessoa mais um para inserir o proximo registro 
			// na tabela pessoa fisica ou juridica 
			$id_pessoa = $ultimoID + 1;

		}
		else if (($idPessoa != "") || ($idPessoa != null))
		{
			// se for alterar o registro, o id_pessoa recebe o idPessoa que 
			// é o mesmo id do formulario, para que o id não seja alterado
			// e não de erro de id_pessoa nulo 
			$id_pessoa = $idPessoa;

		}	


		// recupera o tipo de pessoa 
	
		$pessoa  = $_POST['pessoa'];

		
		// recupera os dados vindo do jquery via post

		// tabela pessoa
		$nome         = $_POST['nome'];
		$observacao   = $_POST['observacao'];
		$dataCad      = $_POST['dataCad'];
		// metodo para converter a data do formato brasileiro para o do mysql
		$dataCad      = implode("-",array_reverse(explode("/",$dataCad)));
		
		//tabela pessoa fisica
		$genero       = $_POST['genero'];
		$rg           = $_POST['rg'];
		$cpf          = $_POST['cpf'];
		$dataNasc     = $_POST['data_nascimento'];
		// metodo para converter a data do formato brasileiro para o do mysql
		$dataNasc     = implode("-",array_reverse(explode("/",$dataNasc)));
		$estado_civil = $_POST['estado_civil'];
		$conjugue     = $_POST['conjugue'];
			
		
		// tabela telefone
		$telefone1      = $_POST['telefone1'];
		$tipoTelefone1  = $_POST['tipoTelefone1'];	
		$contato1       = $_POST['contato1'];


		$telefone2      = $_POST['telefone2'];
		$tipoTelefone2  = $_POST['tipoTelefone2'];	
		$contato2       = $_POST['contato2'];

		$telefone3      = $_POST['telefone3'];
		$tipoTelefone3  = $_POST['tipoTelefone3'];	
		$contato3       = $_POST['contato3'];

		$telefone4      = $_POST['telefone4'];
		$tipoTelefone4  = $_POST['tipoTelefone4'];	
		$contato4       = $_POST['contato4'];

		$telefone5      = $_POST['telefone5'];
		$tipoTelefone5  = $_POST['tipoTelefone5'];	
		$contato5       = $_POST['contato5'];

				
		// tabela bairro
		$bairro       = $_POST['bairro'];
		
		// tabela endereco
		$endereco     = $_POST['endereco'];
		$complemento  = $_POST['complemento'];
		$referencia   = $_POST['referencia'];
		$cep          = $_POST['cep'];

		// tabela email
		$email        = $_POST['email'];

		
		// dados pessoa juridica  
		$cnpj               = $_POST['cnpj'];
		$razaoSocial        = $_POST['razaoSocial'];	
		$inscricaoEstadual  = $_POST['inscricaoEstadual'];	


		// forma os arrays e envia os dados para o model 
		//_____________________________________//


		// guarda no array os dados para inserir na tabela pessoa
		$data = array(

			'Nome'          => $nome,
			'Observacao'    => $observacao,
			'ativo'         => $ativo,
			'data_cadastro' => $dataCad
		);
		
		if (($idPessoa == "") || ($idPessoa == null))
		{

		// chama o metodo para adicionar na tabela pessoa
			$this->cadastroCliente_mod->add_pessoa($data);
		}	
		else if (($idPessoa != "") || ($idPessoa != null))
		{
			// chama o metodo para alterar na tabela pessoa
			$this->cadastroCliente_mod->update_pessoa($data, $idPessoa);
		}	
			


		// verifica qual tipo de pessoa esta selecionado no radio button 
		if ($pessoa == 'fisica') {

			$data = array(
				'Pessoa_idPessoa' => $id_pessoa,
				'Genero'          => $genero,
				'Cpf'             => $cpf,
				'Rg'              => $rg,
				'Data_Nascimento' => $dataNasc,
				'Estado_Civil'    => $estado_civil,
				'Conjugue'        => $conjugue
						
			);
			
			if (($idPessoa == "") || ($idPessoa == null))
			{
				// chama o metodo para adicionar na tabela pessoa fisica 
				$this->cadastroCliente_mod->add_pessoaFisica($data);
			}	
			else if (($idPessoa != "") || ($idPessoa != null))
			{
				
				// chama o metodo para alterar na tabela pessoa fisica 
				$this->cadastroCliente_mod->update_pessoaFisica($data, $idPessoa);
			
			}

		}
		else if ($pessoa == 'juridica')
		{
			$data = array(
				'Pessoa_idPessoa'    => $id_pessoa,
				'Cnpj'				 => $cnpj,
				'Razao_Social'       => $razaoSocial,
				'Inscricao_Estadual' => $inscricaoEstadual
			);

			if (($idPessoa == "") || ($idPessoa == null))
			{
				// chama o metodo para adicionar na tabela pessoa juridica
				$this->cadastroCliente_mod->add_pessoaJuridica($data);
			}	
			else if (($idPessoa != "") || ($idPessoa != null))
			{
				// chama o metodo para alterar na tabela pessoa juridica
				$this->cadastroCliente_mod->update_pessoaJuridica($data, $idPessoa);
			}

					
		}

		//_______Telefones_______________
		$data = array(
			'Pessoa_idPessoa' => $id_pessoa,
			'Telefone1' 	  => $telefone1,
			'Tipo1'	   		  => $tipoTelefone1,
			'Contato1' 		  => $contato1,

			'Telefone2' 	  => $telefone2,
			'Tipo2'	   		  => $tipoTelefone2,
			'Contato2' 		  => $contato2,

			'Telefone3' 	  => $telefone3,
			'Tipo3'	   		  => $tipoTelefone3,
			'Contato3' 		  => $contato3,

			'Telefone4' 	  => $telefone4,
			'Tipo4'	   		  => $tipoTelefone4,
			'Contato4' 		  => $contato4,

			'Telefone5' 	  => $telefone5,
			'Tipo5'	   		  => $tipoTelefone5,
			'Contato5' 		  => $contato5
		);

		if (($idPessoa == "") || ($idPessoa == null))
		{
			// chama o metodo para adicionar na tabela telefone
			$this->cadastroCliente_mod->add_telefone($data);
		}	
		else if (($idPessoa != "") || ($idPessoa != null))
		{
			// chama o metodo para alterar na tabela telefone
			$this->cadastroCliente_mod->update_telefone($data, $idPessoa);
		}


		

		//______Endereço_____________
		
		$data = array(
			'Pessoa_idPessoa'  => $id_pessoa,
			'Bairro_idBairro'  => $bairro,
			'Endereco'         => $endereco,
			'Complemento'      => $complemento,
			'Referencia'       => $referencia,
			'Cep'              => $cep
		);
		
		
		if (($idPessoa == "") || ($idPessoa == null))
		{
			
			// chama o metodo para adicionar na tabela endereco
			$this->cadastroCliente_mod->add_endereco($data);	
		}	
		else if (($idPessoa != "") || ($idPessoa != null))
		{
			// chama o metodo para alterar na tabela endereco
			$this->cadastroCliente_mod->update_endereco($data, $idPessoa);
		}


			//______Email_____________
		
		$data = array(
			'Pessoa_idPessoa'  => $id_pessoa,
			'Email'      	   => $email
			
		);

		if (($idPessoa == "") || ($idPessoa == null))
		{
			// chama o metodo para adicionar na tabela email
			$this->cadastroCliente_mod->add_email($data);	
		}	
		else if (($idPessoa != "") || ($idPessoa != null))
		{
			// chama o metodo para alterar na tabela email
			$this->cadastroCliente_mod->update_email($data, $idPessoa);	
		}

		
		print json_encode($idPessoa);
		// retorna o json do idpessoa para o metodo dados_cliente
		// para mostrar mensagem para usuário de cadastrado ou alterado com sucesso
		

		
	}

	// metodo para preencher os dados do formulário 
	public function atualizar($id_pessoa)
	{
		$this->load->model('cadastroCliente_mod');
		
		$data['pessoa'] = $this->cadastroCliente_mod->get_cliente_alterar($id_pessoa);
		
		$this->load->view('cliente', $data );
	}

	// metodo para pegar o idpessoa que vem do metodo btnEditar do cliente.js
	public function pegarDadosPessoaFisica()
	{
		$this->load->model('pesquisaCliente_mod');

		header('Content-Type: application/json');

		// recupera o idpessoa via post 
		$idpessoa = $_POST['pessoa'];

		// chama o metodo pesAlterar para pegar os valores do usuáro
		// e preencher no formulario
		$pessoa = $this->pesquisaCliente_mod->pesAlterarPessoaFisica($idpessoa);
		
		// retorna json para o metodo btnEditar
		print json_encode($pessoa);
	}

	// metodo para pegar o idpessoa que vem do metodo btnEditar do cliente.js
	public function pegarDadosPessoaJuridica()
	{
		$this->load->model('pesquisaCliente_mod');

		header('Content-Type: application/json');

		// recupera o idpessoa via post 
		$idpessoaJuridica = $_POST['pessoaJuridica'];

		// chama o metodo pesAlterar para pegar os valores do usuáro
		// e preencher no formulario
		$pessoaJuridica = $this->pesquisaCliente_mod->pesAlterarPessoaJuridica($idpessoaJuridica);
		
		// retorna json para o metodo btnEditar
		print json_encode($pessoaJuridica);
	}

	


	public function pesquisa_Cliente()
	{
		$this->load->model('pesquisaCliente_mod');

		header('Content-Type: application/json');

		// pega o valor que o usuario esta digitando no campo pesquisar vindo do jquey 
		$cliente = $_POST['cliente'];

		// chama o metodo pesquisa_cliente para carregar a grid com o usuario procurado
		$pessoaFisica = $this->pesquisaCliente_mod->pesquisa_Cliente($cliente);
		
		// retorna json para o metodo btnEditar
		print json_encode($pessoaFisica);

		
	}

	public function pesquisa_Cliente_Juridica()
	{
		$this->load->model('pesquisaCliente_mod');

		header('Content-Type: application/json');

		// pega o valor que o usuario esta digitando no campo pesquisar vindo do jquey 
		$cliente = $_POST['clienteJuridica'];

		// chama o metodo pesquisa_cliente para carregar a grid com o usuario procurado
		$pessoaJuridica = $this->pesquisaCliente_mod->pesquisa_Cliente_Juridica($cliente);
		
		// retorna json para o metodo btnEditar
		print json_encode($pessoaJuridica);

		
	}


	// metodo para pegar os clientes do banco de acordo com o que o usuário
	// digita, para fazer o auto complete no input 
	public function pegarNomeCliente()
	{
		$this->load->model('pesquisaCliente_mod');

		header('Content-Type: application/json');

		// recupera o produto via post 
		$cliente = $_POST['cliente'];

		// chama o metodo getPrecoProduto para pegar o preço do produto
		// e preencher no formulario
		$nomeCliente = $this->pesquisaCliente_mod->pegarNomeCliente($cliente);
		
		// retorna json para o metodo btnEditar
		print json_encode($nomeCliente);
	}

	// metodo para pegar o total de linhas na tabela pessoa_fisica
	// para passar  para o totalrecords para listar todas as pessoas fisicas cadastradas
	public function getPessoaFisicaLinhas()
	{
		$this->load->model('pesquisaCliente_mod');

		header('Content-Type: application/json');

		
		// chama o metodo getPessoaFisicaLinhas para pegar as linhas
		$linhas = $this->pesquisaCliente_mod->getPessoaFisicaLinhas();
		
		// retorna json para o metodo getPessoaFisicaLinhas
		print json_encode($linhas);
	}

	// metodo para pegar o total de linhas na tabela pessoa_fisica
	// para passar  para o totalrecords para listar todas as pessoas juridicas cadastradas
	public function getPessoaJuridicaLinhas()
	{
		$this->load->model('pesquisaCliente_mod');

		header('Content-Type: application/json');

		
		// chama o metodo getPessoaFisicaLinhas para pegar as linhas
		$linhas = $this->pesquisaCliente_mod->getPessoaJuridicaLinhas();
		
		// retorna json para o metodo getPessoaJuridicaLinhas
		print json_encode($linhas);
	}

	
}
