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

	$pdf->Cell(4,1, 'Via do Cliente', 0,1,'L');

	// celula para separar o cabeçalho do titulo
	$pdf->Cell(18,2, '', 0,1, 'C');
	
	$pdf->SetFont('Arial', 'B', 16); // definição da font o B é negrito 
	// titulo
	$pdf->Cell(18,2, 'Comprovante de Entrega de Pedido', 0,1, 'C'); // o C centraliza o titulo 

	// dados da venda
	$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito 
	
		
	$pdf->SetFont('Arial', '', 12); // definição da font sem o negrito 
	
	$totalGeral = 0;

	foreach ($pedidos as $pedido)
	{
		// conta a quantidade de registros
		$registros += 1;

		$pdf->Cell(18,1, 'Id Pedido: '.$pedido->idPedido,0,1,'L');
		$pdf->Cell(18,1, 'Cliente: '.$pedido->Nome,0,1,'L');
	 	$pdf->Cell(18,1, '_____________________ Dados dos produtos do pedido ________________________', 0,1,'L');	
	 	// foreach exclusiva dos dados da tabela pedido_produto	 	
	 	foreach ($pedidos_produtos as $ped_prod)
	 	{

	 		// lista todos os dados da tabela pedido_produto desde que seja
	 		// igual ao pedido que está sendo listado agora
	 		// esse if faz listar apenas os dados relacionado ao pedido da vez
	 		if ($pedido->idPedido == $ped_prod->Pedido_idPedido)
	 		{
	 			$pdf->Cell(18,1, 'Produto: '.$ped_prod->Produto, 0,1,'L');
		 	    $pdf->Cell(18,1, 'Preço unitário: '.$ped_prod->Preco_venda, 0,1, 'L');
		 	    $pdf->Cell(18,1, 'Quantidade: '.$ped_prod->Quantidade, 0,1, 'L');
		 	    $pdf->Cell(18,1, 'SubTotal: '.$ped_prod->SubTotal, 0,1, 'L');
		 	    $pdf->Cell(18,1, '_______________________________', 0,1,'L');
	 		}
	 	}

	 	
	 	$pdf->Cell(18,1, 'Desconto: R$ '.$pedido->Desconto.
	 		"   Acrescimo: R$ ".$pedido->Acrescimo, 0,1,'L');
	 	$pdf->Cell(18,1, 'Total Bruto: R$ '.$pedido->Total_Bruto.
	 		"   Total Liquido: R$ ".$pedido->Total_Liquido, 0,1,'L');
	 	// converte a data para o formato brasileiro
	 	$pedido->Data_Pedido = implode("/",array_reverse(explode("-",$pedido->Data_Pedido )));
	 	$pdf->Cell(18,1, 'Data do Pedido: '.$pedido->Data_Pedido.
	 		"   Situação: ".$pedido->Situacao, 0,1,'L');
	 			
	 	$pdf->Cell(18,1, '_____________________________________________________________________', 0,1,'L');
	
	 	$totalGeral += $pedido->Total_Liquido;

	} 
	
	
	// PageNo() esse metodo traz o número total de páginas 
	$pdf->Cell(18, 1, "Total de Registros: " .$registros.
		"  Total de Páginas: " .$pdf->PageNo().
		'    Data do Comprovante'.'  '.date('d/m/y'),0,1,'L');

	$pdf->Cell(18,1, '', 0,1,'L');

	$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito 
	
	$pdf->Cell(18,1, 'Favor verifique os produtos do pedido, não aceitamos reclamações posteriores.', 0,1,'L');

	$pdf->SetFont('Arial', '', 12); // definição da font sem o negrito 	

	$pdf->Cell(18,1, '', 0,1,'L');

	$pdf->Cell(18, 1, "Assinatura do Cliente:  ______________________________" ,0,1,'L');
	$pdf->Cell(18, 1, "Assinatura da Empresa: ______________________________" ,0,1,'L');

	$pdf->Cell(18,1, '', 0,1,'L');

	// comando para quebrar a página
	$pdf->AddPage('','');

	//_____________  via da empresa _____________________________//

	
	// inicialização da variável que irá contar o total de registros
	$registros = 0;

	// cabeçalho 
	$pdf->SetFont('Arial', 'B', 12);

	$pdf->Cell(4,1, 'Razão Social', 0,1,'L'); 

	$pdf->Cell(4,1, 'Endereço', 0,1,'L'); 

	$pdf->Cell(4,1, 'Telefone', 0,1,'L'); 

	$pdf->Cell(4,1, 'Via da Empresa', 0,1,'L');

	// celula para separar o cabeçalho do titulo
	$pdf->Cell(18,2, '', 0,1, 'C');
	
	$pdf->SetFont('Arial', 'B', 16); // definição da font o B é negrito 
	// titulo
	$pdf->Cell(18,2, 'Comprovante de Entrega de Pedido', 0,1, 'C'); // o C centraliza o titulo 

	// dados da venda
	$pdf->SetFont('Arial', 'B', 12); // definição da font o B é negrito 
	
		
	$pdf->SetFont('Arial', '', 12); // definição da font sem o negrito 
	
	$totalGeral = 0;

	foreach ($pedidos as $pedido)
	{
		// conta a quantidade de registros
		$registros += 1;

		$pdf->Cell(18,1, 'Id Pedido: '.$pedido->idPedido,0,1,'L');
		$pdf->Cell(18,1, 'Cliente: '.$pedido->Nome,0,1,'L');
	 	$pdf->Cell(18,1, '_____________________ Dados dos produtos do pedido ________________________', 0,1,'L');	
	 	// foreach exclusiva dos dados da tabela pedido_produto	 	
	 	foreach ($pedidos_produtos as $ped_prod)
	 	{

	 		// lista todos os dados da tabela pedido_produto desde que seja
	 		// igual ao pedido que está sendo listado agora
	 		// esse if faz listar apenas os dados relacionado ao pedido da vez
	 		if ($pedido->idPedido == $ped_prod->Pedido_idPedido)
	 		{
	 			$pdf->Cell(18,1, 'Produto: '.$ped_prod->Produto, 0,1,'L');
		 	    $pdf->Cell(18,1, 'Preço unitário: '.$ped_prod->Preco_venda, 0,1, 'L');
		 	    $pdf->Cell(18,1, 'Quantidade: '.$ped_prod->Quantidade, 0,1, 'L');
		 	    $pdf->Cell(18,1, 'SubTotal: '.$ped_prod->SubTotal, 0,1, 'L');
		 	    $pdf->Cell(18,1, '_______________________________', 0,1,'L');
	 		}
	 	}

	 	
	 	$pdf->Cell(18,1, 'Desconto: R$ '.$pedido->Desconto.
	 		"   Acrescimo: R$ ".$pedido->Acrescimo, 0,1,'L');
	 	$pdf->Cell(18,1, 'Total Bruto: R$ '.$pedido->Total_Bruto.
	 		"   Total Liquido: R$ ".$pedido->Total_Liquido, 0,1,'L');
	 	// converte a data para o formato brasileiro
	 	$pedido->Data_Pedido = implode("/",array_reverse(explode("-",$pedido->Data_Pedido )));
	 	$pdf->Cell(18,1, 'Data do Pedido: '.$pedido->Data_Pedido.
	 		"   Situação: ".$pedido->Situacao, 0,1,'L');
	 			
	 	$pdf->Cell(18,1, '_____________________________________________________________________', 0,1,'L');
	
	 	$totalGeral += $pedido->Total_Liquido;

	} 
	
	
	// PageNo() esse metodo traz o número total de páginas 
	$pdf->Cell(18, 1, "Total de Registros: " .$registros.
		"  Total de Páginas: " .$pdf->PageNo().
		'    Data do Comprovante'.'  '.date('d/m/y'),0,1,'L');
	
	$pdf->Cell(18,1, '', 0,1,'L');

	$pdf->Cell(18, 1, "Assinatura do Cliente:  ______________________________" ,0,1,'L');
	$pdf->Cell(18, 1, "Assinatura da Empresa: ______________________________" ,0,1,'L');

	
	// legenda para o conteúdo do loop  correspondente a primeira linha
	// Cell adiciona uma célula, 3 largura e 1 altura, 1 após o array representa a borda
	// 0 corresponde a não quebrar linha perceba que a ultima celula tem 1 ou seja irá quebrar linha
	// o L corresponde a Left ou seja a celula será adicionada a esquerda   
	ob_start (); // essa linha corrigi esse erro FPDF error: Some data has already been output, can't send PDF file
	$pdf->Output(); // saida do pdf para criar a página 