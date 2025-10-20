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
	$pdf->Cell(18,2, '', 0,1, 'C');
	
	$pdf->SetFont('Arial', 'B', 16); // definição da font o B é negrito 
	// titulo
	$pdf->Cell(18,2, 'Relatório de Compras', 0,1, 'C'); // o C centraliza o titulo 

	// dados da venda
	$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito 
	
	$totalGeral = 0; 
		
	$pdf->SetFont('Arial', '', 12); // definição da font sem o negrito 
	
	foreach ($compras as $compra)
	{
		// conta a quantidade de registros
		$registros += 1;

		$pdf->Cell(18,1, 'Id Compra: '.$compra->idCompras,0,1,'L');
		$pdf->Cell(18,1, 'Produto: '.$compra->Produto,0,1,'L');
	 	
	 	$pdf->Cell(18,1, 'Preço de Compra: R$ '.$compra->Preco_compra.
	 		"   Quantidade: ".$compra->Quantidade.
	 		"   Total da Compra: R$ ".$compra->Total_Compra, 0,1,'L');
	 	// converte a data para o formato brasileiro
	 	$compra->Data_compra = implode("/",array_reverse(explode("-",$compra->Data_compra)));
	 	$pdf->Cell(18,1, 'Data da Compra: '.$compra->Data_compra, 0,1,'L');
	 	$pdf->Cell(18,1, '_____________________________________________________________________', 0,1,'L');
	
		$totalGeral += $compra->Total_Compra;
	} 
	
	$pdf->Cell(18,1, 'Total Geral das Compras: R$ '.$totalGeral, 0,1,'L');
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