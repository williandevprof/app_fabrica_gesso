<?php 
	include_once("validasessao.php");


	define('FPDF_FONTPATH', 'font/'); // definição da pasta de fonte da classe fpdf 
	require('fpdf/fpdf.php'); // inclusão da classe fpdf 
	
	$pdf = new FPDF('P', 'cm', 'A4'); // instancia da classe fpdf passando por parametro P tipo retrato, centimetros espessura e tamaho da folha
	$pdf->Open(); // abertura da classe fpdf
	$pdf->AddPage(); // adição da pagina em fpdf 

	// inicialização da variável que irá contar o total de registros
	$registros = 0;

	// cabeçalho 
	$pdf->SetFont('Arial', 'B', 12);

	$pdf->Cell(4,1, 'Razão Social', 0,1,'L'); 

	$pdf->Cell(4,1, 'Endereço', 0,1,'L'); 

	$pdf->Cell(4,1, 'Telefone', 0,1,'L'); 

	// celula para separar o cabeçalho do titulo
	$pdf->Cell(18,1, '', 0,1, 'C');
	
	$pdf->SetFont('Arial', 'B', 16); // definição da font o B é negrito 
	// titulo
	$pdf->Cell(18,1, 'Relatório de Cliente', 0,1, 'C'); // o C centraliza o titulo 

	// dados da venda
	$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito 
	
	 
		
	$pdf->SetFont('Arial', '', 12); // definição da font sem o negrito 
	
	foreach ($cliente as $cliente)
	{
		// conta a quantidade de registros
		$registros += 1;

		
		$pdf->Cell(18,1, 'Id Cliente: '.$cliente->idPessoa,0,1,'L');
		$pdf->Cell(18,1, 'Nome: '.$cliente->nome,0,1,'L');
		$pdf->Cell(18,1, 'Tipo de Pessoa: Pessoa Física',0,1,'L');
		$pdf->Cell(18,1, 'Cliente: '.$cliente->ativo,0,1,'L');
		// converte a data para o formato brasileiro
	 	$cliente->data_cadastro = implode("/",array_reverse(explode("-",$cliente->data_cadastro)));
		$pdf->Cell(18,1, 'Data do Cadastro: '.$cliente->data_cadastro,0,1,'L');
	 		 	$pdf->Cell(18,1, 'CPF: '.$cliente->cpf.
	 		"   RG: ".$cliente->rg, 0,1,'L');
	 	// converte a data para o formato brasileiro
	 	$cliente->data_nascimento = implode("/",array_reverse(explode("-",$cliente->data_nascimento)));	 	
	 	$pdf->Cell(18,1, 'Data de Nascimento: '.$cliente->data_nascimento,0,1,'L');
	 		 	$pdf->Cell(18,1, 'Estado Civil: '.$cliente->estado_civil.
	 		"  Conjugue: ".$cliente->conjugue,0,1,'L');
	 	$pdf->Cell(18,1, 'Genero: '.$cliente->genero,0,1,'L');
	 	$pdf->Cell(18,1, 'Telefone 1 : '.$cliente->telefone1." "."Contato ".$cliente->contato1 ,0,1,'L');
		$pdf->Cell(18,1, 'Telefone 2 : '.$cliente->telefone2." "."Contato ".$cliente->contato2 ,0,1,'L');
		$pdf->Cell(18,1, 'Telefone 3 : '.$cliente->telefone3." "."Contato ".$cliente->contato3 ,0,1,'L');
		$pdf->Cell(18,1, 'Telefone 4 : '.$cliente->telefone4." "."Contato ".$cliente->contato4 ,0,1,'L');
		$pdf->Cell(18,1, 'Telefone 5 : '.$cliente->telefone5." "."Contato ".$cliente->contato5 ,0,1,'L');
		$pdf->Cell(18,1, 'Email: '.$cliente->email,0,1,'L');
		$pdf->Cell(18,1, 'Endereço: '.$cliente->endereco,0,1,'L');
		$pdf->Cell(18,1, 'Complemento: '.$cliente->complemento,0,1,'L');
		$pdf->Cell(18,1, 'Referencia: '.$cliente->referencia,0,1,'L');
		$pdf->Cell(18,1, 'Bairro: '.$cliente->bairro,0,1,'L');
		$pdf->Cell(18,1, 'Cep: '.$cliente->cep,0,1,'L');
		$pdf->Cell(18,1, 'Cidade: '.$cliente->cidade."  Estado: ".$cliente->sigla,0,1,'L');
	 	$pdf->Cell(18,1, '_____________________________________________________________________', 0,1,'L');
	} 
	

	// PageNo() esse metodo traz o número total de páginas 
	$pdf->Cell(18, 1, "Total de Registros: " .$registros.
		"  Total de Páginas: " .$pdf->PageNo().
		'    Data do Relatório'.'  '.date('d/m/y'),0,1,'L');
	

	// legenda para o conteúdo do loop  correspondente a primeira linha
	// Cell adiciona uma célula, 3 largura e 1 altura, 1 após o array representa a borda
	// 0 corresponde a não quebrar linha perceba que a ultima celula tem 1 ou seja irá quebrar linha
	// o L corresponde a Left ou seja a celula será adicionada a esquerda   
	ob_start (); // essa linha corrigi esse erro FPDF error: Some data has already been output, can't send PDF file
	$pdf->Output(); // saida do pdf para criar a página 