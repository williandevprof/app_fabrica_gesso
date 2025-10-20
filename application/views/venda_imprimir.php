<?php 
	include_once("validasessao.php");

	define('FPDF_FONTPATH', 'font/'); // definição da pasta de fonte da classe fpdf 
	require('fpdf/fpdf.php'); // inclusão da classe fpdf 
	
	$pdf = new FPDF('P', 'cm', 'A4'); // instancia da classe fpdf passando por parametro P tipo retrato, centimetros espessura e tamaho da folha
	$pdf->Open(); // abertura da classe fpdf
	$pdf->AddPage(); // adição da pagina em fpdf 

	// cabeçalho 
	$pdf->SetFont('Arial', 'B', 12);

	$pdf->Cell(4,1, 'Razão Social', 0,1,'L'); 

	$pdf->Cell(4,1, 'Endereço', 0,1,'L'); 

	$pdf->Cell(4,1, 'Telefone', 0,1,'L'); 

	// celula para separar o cabeçalho do titulo
	$pdf->Cell(18,2, '', 0,1, 'C');
	
	$pdf->SetFont('Arial', 'B', 16); // definição da font o B é negrito 
	// titulo
	$pdf->Cell(18,2, 'Comprovante de Compra', 1,1, 'C'); // o C centraliza o titulo 

	// dados da venda
	$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito 
	
	$pdf->Cell(4,1, 'id Venda',   1,0,'L'); 
	$pdf->Cell(4,1, 'id Pedido',  1,0,'L');
	$pdf->Cell(5,1, 'Data Pedido',1,0,'L');
	$pdf->Cell(5,1, 'Data Venda', 1,1,'L');
	
	
	$pdf->SetFont('Arial', '', 12); // definição da font sem o negrito 
	
	foreach ($venda as $venda)
	{
	 	$pdf->Cell(4,1, $venda->idVenda,1,0,'L');
	 	$pdf->Cell(4,1, $venda->idPedido,1,0,'L');
	 	// metodo para converter a data do formato mysql para o brasileiro
	 	$venda->Data_Pedido = implode("/",array_reverse(explode("-",$venda->Data_Pedido )));
		$pdf->Cell(5,1, $venda->Data_Pedido,1,0,'L');
		$venda->Data_Venda = implode("/",array_reverse(explode("-",$venda->Data_Venda )));
		$pdf->Cell(5,1, $venda->Data_Venda,1,1,'L');
		
		$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito
		
		$pdf->Cell(18,1, 'Cliente',   1,1,'L'); 

		$pdf->SetFont('Arial', '', 12); // definição da font sem o negrito 
		
		$pdf->Cell(18,1, $venda->Nome,1,1,'L');

		// foreach para listar os dados da tabela produto e pedido_produto
		foreach ($vendaPedido_Produto as $ped_prod)
		{
			// lista apenas os dados do pedido que esta sendo listado no momento
			if ($venda->idPedido == $ped_prod->Pedido_idPedido)
			{

			
				$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito
			
				$pdf->Cell(18,1, 'Produto', 1,1,'L'); 

				$pdf->SetFont('Arial', '', 12); // definição da font sem o negrito

				$pdf->Cell(18,1, $ped_prod->Produto,1,1,'L');

				$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito

				$pdf->Cell(4,1, 'Quantidade', 1,0,'L'); 

				$pdf->Cell(4,1, 'Preço unitário', 1,0,'L');

				$pdf->Cell(10,1, 'SubTotal', 1,1,'L'); 				

				
				$pdf->SetFont('Arial', '', 12); // definição da font sem o negrito 
						
				$pdf->Cell(4,1, $ped_prod->Quantidade,1,0,'L');

				$pdf->Cell(4,1, $ped_prod->Preco_venda,1,0,'L');

				$pdf->Cell(10,1, $ped_prod->SubTotal,1,1,'L');

				
			}	
		}

		$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito

		$pdf->Cell(8,1, 'Desconto',1,0,'L');
		$pdf->Cell(10,1, 'Acrescimo',1,1,'L');

		$pdf->SetFont('Arial', '', 12); // definição da font sem negrito
		
		$pdf->Cell(8,1, $venda->Desconto,1,0,'L');
		$pdf->Cell(10,1, $venda->Acrescimo,1,1,'L');

		$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito

		$pdf->Cell(8,1, 'Total Bruto',1,0,'L');
		$pdf->Cell(10,1, 'Total a Pagar',1,1,'L');

		$pdf->SetFont('Arial', '', 12); // definição da font sem negrito
		
		$pdf->Cell(8,1, $venda->Total_Bruto,1,0,'L');
		$pdf->Cell(10,1, $venda->Total_Liquido,1,1,'L');

		$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito
		
		$pdf->Cell(18,1, 'Data da Impressão'.'  '.date('d/m/y'),1,1,'R'); // apresenta a data atual no relatório 
	} 


	$pdf->Cell(18,1, '', 0,1,'L');

	$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito 
	
	$pdf->Cell(18,1, 'Favor verifique os produtos do pedido, não aceitamos reclamações posteriores.', 0,1,'L');

	$pdf->SetFont('Arial', '', 12); // definição da font sem o negrito 	

	$pdf->Cell(18,1, '', 0,1,'L');
	
	// celulas para separar os dados da venda da assinatura
	$pdf->Cell(18,2, '', 0,1, 'C');
	$pdf->Cell(18,2, '', 0,1, 'C');
	$pdf->Cell(18,2, '', 0,1, 'C');

	$pdf->Cell(18,2, 'Assinatura:_________________________________', 0,1, 'L');

	// legenda para o conteúdo do loop  correspondente a primeira linha
	// Cell adiciona uma célula, 3 largura e 1 altura, 1 após o array representa a borda
	// 0 corresponde a não quebrar linha perceba que a ultima celula tem 1 ou seja irá quebrar linha
	// o L corresponde a Left ou seja a celula será adicionada a esquerda   
	ob_start (); // essa linha corrigi esse erro FPDF error: Some data has already been output, can't send PDF file
	$pdf->Output(); // saida do pdf para criar a página 