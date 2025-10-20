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
	$pdf->Cell(18,2, 'Relatório Financeiro de Vendas', 0,1, 'C'); // o C centraliza o titulo 

	// dados da venda
	$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito 
	
	$pdf->SetFont('Arial', '', 12); // definição da font sem o negrito 
	
	// inicialização da variável que irá contar o total de registros
	$registros = 0;

	// inicialização das váriaveis de totais
	$totalCompraPedido = 0;

	
	// inicialização das variaveis de totais gerais
	$totalGeralVendas = 0;
	$totalGeralCompras = 0;
	$totalGeralDesconto = 0;
	$totalGeralAcrescimo = 0;

	foreach ($financeiro as $financeiro)
	{
		// conta a quantidade de registros
		$registros += 1;

		$pdf->Cell(18,1, '___________________________  Venda  _______________________',0,1,'L');

		$pdf->Cell(18,1, 'Id Pedido: '.$financeiro->idPedido.
						 '   Id Venda: '.$financeiro->idVenda,0,1,'L');
		$pdf->Cell(18,1, 'Cliente: '.$financeiro->Nome,0,1,'L');
				
		
		foreach ($pedido_produto as $ped_prod)
		{
			// dados da tabela pedido_produto e produto executa sempre
			// quando o id do pedido for igual ao pedido_idpedido da tabela pedido_produto
			if ($financeiro->idPedido == $ped_prod->Pedido_idPedido)
	 		{
				// calcula o lucro por produto sendo o preço da venda menos o preço de compra
				$lucro_por_produto = $ped_prod->Preco_venda - $ped_prod->Preco_compra;
				// calcula o total da compra sendo preço da compra vezes a quantidade
				$total_compra =  $ped_prod->Preco_compra * $ped_prod->Quantidade;

				$pdf->Cell(18,1, '___________________________ Dados do Produto _______________________',0,1,'L'); 

				$pdf->Cell(18,1, 'Produto: '.$ped_prod->Produto, 0,1,'L');
		 		$pdf->Cell(18,1, 'Preço Unitário de Compra: R$ '.$ped_prod->Preco_compra.
		 		 		"     Preço Total de Compra: R$ ".$total_compra, 0,1,'L');
		 		$pdf->Cell(18,1, 'Preço Unitário de Venda: R$ '.$ped_prod->Preco_venda.
		 		"   Quantidade: ".$ped_prod->Quantidade."   Preço Total de Venda: R$ " .$ped_prod->SubTotal, 0,1,'L');
		 		$pdf->Cell(18,1, 'Lucro por Produto: R$ '.$lucro_por_produto.'  Lucro Total: R$ '.$lucro_por_produto * $ped_prod->Quantidade, 0,1,'L');
		 		
		 		// soma o total geral das compras do pedido
		 		$totalCompraPedido += $total_compra;

		 	}	
		}

	 	$pdf->Cell(18,1, '___________________________ Dados Gerais da Venda _______________________',0,1,'L');
	 	$pdf->Cell(18,1,"Preço Total Bruto da Venda: R$ ".$financeiro->Total_Bruto, 0,1,'L');
	  	$pdf->Cell(18,1, 'Desconto da Venda: R$ '.$financeiro->Desconto.
	 		"   Acrescimo da Venda: R$ ".$financeiro->Acrescimo, 0,1,'L');
	  	$pdf->Cell(18,1, "Preço Total Liquido da Venda: R$ ".$financeiro->Total_Liquido, 0,1,'L');
	  	$pdf->Cell(18,1, "Preço Total da Compra: R$ ".$totalCompraPedido, 0,1,'L');
	  	// calcula o lucro da venda
	  	$lucroVenda = $financeiro->Total_Liquido - $totalCompraPedido;
	  	$pdf->Cell(18,1, 'Lucro Total da Venda: R$ '.$lucroVenda, 0,1,'L');
	  	// converte a data para o formato brasileiro
	 	$financeiro->Data_Pedido = implode("/",array_reverse(explode("-",$financeiro->Data_Pedido)));
	 	$pdf->Cell(18,1, 'Data do Pedido: '.$financeiro->Data_Pedido, 0,1,'L');
	 	$financeiro->Data_Venda = implode("/",array_reverse(explode("-",$financeiro->Data_Venda)));
	 	$pdf->Cell(18,1, 'Data da Venda: '.$financeiro->Data_Venda, 0,1,'L');
	 	
	
		// soma o total geral de vendas
	 	$totalGeralVendas += $financeiro->Total_Liquido;
	 	// soma o total geral das compras
	 	$totalGeralCompras += $totalCompraPedido;
	 	// zera a totalCompraPedido 
	 	$totalCompraPedido = 0;
	 	
	 	// soma o total geral de descontos
	 	$totalGeralDesconto += $financeiro->Desconto;
	 	// soma o total geral de acrescimos
	 	$totalGeralAcrescimo += $financeiro->Acrescimo;
	} 
	

	$pdf->Cell(18,1, '___________________________ Total Geral do Relatório _______________________',0,1,'L');

	$pdf->Cell(18,1, 'Total Geral das Vendas: R$ '.$totalGeralVendas, 0,1,'L');
	$pdf->Cell(18,1, 'Total Geral das Compras: R$ '.$totalGeralCompras, 0,1,'L');
	$pdf->Cell(18,1, 'Total Geral de Descontos: R$ '.$totalGeralDesconto, 0,1,'L');
	$pdf->Cell(18,1, 'Total Geral de Acrescimos: R$ '.$totalGeralAcrescimo, 0,1,'L');
	// faz o calculo de lucro total de todas as vendas
	$totalGeralLucroVendas = $totalGeralVendas - $totalGeralCompras;
	$pdf->Cell(18,1, 'Total de Lucro das Vendas: R$ '.$totalGeralLucroVendas, 0,1,'L');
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