<?php
// Configurações da Empresa
$config = [
    'empresa' => 'Dialu Ferreira',
    'nif' => '5000166120',
    'morada' => 'Luanda, Angola',
    'telefone' => '+244 900 000 000',
    'email' => 'dialuferreira@email.com',
    'moeda' => 'Kz'
];

// Dados do formulário
$cliente = !empty($_POST['cliente']) ? $_POST['cliente'] : 'Consumidor Final';
$nif_cliente = !empty($_POST['nif_cliente']) ? $_POST['nif_cliente'] : '0000000000';
$morada_cliente = $_POST['morada_cliente'] ?? '';
$telefone_cliente = $_POST['telefone_cliente'] ?? '';
$observacoes = $_POST['observacoes'] ?? '';
$descricao = $_POST['descricao'] ?? [];
$quantidade = $_POST['quantidade'] ?? [];
$valor_unitario = $_POST['valor_unitario'] ?? [];

// Dados da fatura
$data = date("d/m/Y");
$hora = date("H:i");
$numero = "OR-" . date("Ymd") . "-" . rand(1000,9999);
$total_geral = 0;

// Calcular totais
$itens = [];
for($i=0; $i<count($descricao); $i++) {
    if(trim($descricao[$i]) == '') continue;
    
    $qty = floatval($quantidade[$i]) ?: 1;
    $price = floatval($valor_unitario[$i]) ?: 0;
    $total_item = $qty * $price;
    $total_geral += $total_item;
    
    $itens[] = [
        'descricao' => $descricao[$i],
        'quantidade' => $qty,
        'valor_unitario' => $price,
        'total' => $total_item
    ];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orçamento - <?php echo $numero; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            background: #f5f5f5;
        }

        @page {
            size: A4;
            margin: 5mm;
        }

        @media print {
            body { 
                background: white;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print { display: none !important }
            .page { 
                box-shadow: none !important;
                margin: 0 !important;
            }
        }

        .page {
            width: 190mm;
            min-height: 277mm;
            margin: 10mm auto;
            padding: 15mm;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            border-radius: 8px;
        }

        /* Logo e Cabeçalho */
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #2563eb;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            border-radius: 8px;
        }

        .company-details h1 {
            font-size: 20px;
            color: #1e40af;
            margin-bottom: 4px;
            font-weight: 700;
        }

        .company-details .nif-badge {
            display: inline-block;
            background: #1e40af;
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 600;
        }

        .company-details p {
            margin: 3px 0;
            font-size: 10px;
            color: #555;
        }

        /* Documento info */
        .doc-info {
            text-align: right;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
        }

        .doc-info .doc-type {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 3px;
            margin-bottom: 5px;
        }

        .doc-info p {
            font-size: 10px;
            margin: 2px 0;
        }

        /* Cliente */
        .client-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .client-box {
            width: 48%;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 1px solid #bae6fd;
            border-radius: 8px;
            padding: 12px;
        }

        .client-box h3 {
            font-size: 11px;
            color: #0369a1;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .client-box p {
            margin: 4px 0;
            font-size: 11px;
        }

        .client-box strong {
            color: #1e40af;
        }

        /* Tabela */
        .items-section {
            margin: 20px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        th {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        th:nth-child(3),
        th:nth-child(4),
        th:nth-child(5) {
            text-align: right;
        }

        td {
            padding: 10px 8px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 10px;
        }

        td:nth-child(3),
        td:nth-child(4),
        td:nth-child(5) {
            text-align: right;
        }

        tr:nth-child(even) {
            background: #f9fafb;
        }

        tr:hover {
            background: #f0f9ff;
        }

        .num-col { width: 5%; }
        .desc-col { width: 50%; }
        .qty-col { width: 10%; }
        .price-col { width: 17%; }
        .total-col { width: 18%; }

        /* Totais */
        .totals {
            display: flex;
            justify-content: flex-end;
            margin: 20px 0;
        }

        .totals-box {
            width: 200px;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 12px;
        }

        .total-row.grand-total {
            border-top: 2px solid rgba(255,255,255,0.3);
            margin-top: 8px;
            padding-top: 10px;
            font-weight: 700;
            font-size: 16px;
        }

        /* Observações */
        .observations {
            margin: 15px 0;
            padding: 12px;
            background: #fefce8;
            border: 1px solid #fef08a;
            border-radius: 6px;
        }

        .observations h4 {
            font-size: 10px;
            color: #a16207;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .observations p {
            font-size: 10px;
            color: #713f12;
            white-space: pre-line;
        }

        /* Rodapé */
        .footer {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
        }

        .footer p {
            font-size: 10px;
            color: #6b7280;
            margin: 3px 0;
        }

        .footer .thank-you {
            color: #1e40af;
            font-weight: 600;
            font-size: 11px;
        }

        /* Botões */
        .buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        .buttons button {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .print-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .print-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        .back-btn {
            background: #6b7280;
            color: white;
        }

        .back-btn:hover {
            background: #4b5563;
        }
    </style>
</head>
<body>

<div class="page">

    <!-- Logo e Dados da Empresa -->
    <div class="header-top">
        <div class="logo-section">
            <?php if(file_exists('logo.jpg')): ?>
                <img src="logo.jpg" alt="Logo" class="logo">
            <?php endif; ?>
            <div class="company-details">
                <h1><?php echo $config['empresa']; ?></h1>
                <p><span class="nif-badge">NIF: <?php echo $config['nif']; ?></span></p>
                <p><?php echo $config['morada']; ?></p>
                <p><?php echo $config['telefone']; ?> | <?php echo $config['email']; ?></p>
            </div>
        </div>
        
        <div class="doc-info">
            <div class="doc-type">ORÇAMENTO</div>
            <p><strong>Nº:</strong> <?php echo $numero; ?></p>
            <p><strong>Data:</strong> <?php echo $data; ?></p>
            <p><strong>Hora:</strong> <?php echo $hora; ?></p>
        </div>
    </div>

    <!-- Dados do Cliente (direita) -->
    <div class="client-section">
        <div class="client-box">
            <h3>👤 Dados do Cliente</h3>
            <p><strong>Nome:</strong> <?php echo htmlspecialchars($cliente); ?></p>
            <p><strong>NIF:</strong> <?php echo htmlspecialchars($nif_cliente); ?></p>
            <?php if($morada_cliente): ?>
                <p><strong>Morada:</strong> <?php echo htmlspecialchars($morada_cliente); ?></p>
            <?php endif; ?>
            <?php if($telefone_cliente): ?>
                <p><strong>Telefone:</strong> <?php echo htmlspecialchars($telefone_cliente); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tabela de Itens -->
    <div class="items-section">
        <table>
            <thead>
                <tr>
                    <th class="num-col">#</th>
                    <th class="desc-col">Descrição do Produto/Serviço</th>
                    <th class="qty-col">Qtd</th>
                    <th class="price-col">Valor Unit.</th>
                    <th class="total-col">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($itens) > 0): ?>
                    <?php foreach($itens as $index => $item): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo htmlspecialchars($item['descricao']); ?></td>
                        <td><?php echo $item['quantidade']; ?></td>
                        <td><?php echo number_format($item['valor_unitario'], 2, ',', '.'); ?></td>
                        <td><strong><?php echo number_format($item['total'], 2, ',', '.'); ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <!-- Linhas vazias -->
                    <?php for($i = count($itens); $i < 12; $i++): ?>
                    <tr>
                        <td style="color: #ccc;"><?php echo $i + 1; ?></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <?php endfor; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999;">Nenhum item adicionado</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Total -->
    <div class="totals">
        <div class="totals-box">
            <div class="total-row grand-total">
                <span>Total Geral:</span>
                <span><?php echo number_format($total_geral, 2, ',', '.'); ?> Kz</span>
            </div>
        </div>
    </div>

    <!-- Observações -->
    <?php if(trim($observacoes)): ?>
    <div class="observations">
        <h4>📝 Observações</h4>
        <p><?php echo nl2br(htmlspecialchars($observacoes)); ?></p>
    </div>
    <?php endif; ?>

    <!-- Rodapé -->
    <div class="footer">
        <p class="thank-you">Obrigado pela sua preferência!</p>
        <p>Este orçamento é válido por 30 dias.</p>
        <p><?php echo $config['empresa']; ?> - <?php echo $config['morada']; ?></p>
    </div>

    <!-- Botões -->
    <div class="buttons no-print">
        <button class="print-btn" onclick="window.print()">💾 Imprimir / Salvar PDF</button>
        <button class="back-btn" onclick="window.location.href='index.php'">➕ Nova Fatura</button>
    </div>

</div>

</body>
</html>
