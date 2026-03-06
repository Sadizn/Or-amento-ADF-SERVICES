<?php
// Configurações da Empresa - Arquivo centralizado
$config = [
    'empresa' => 'Dialu Ferreira co',
    'nif' => '5000166120',
    'morada' => 'Luanda, Angola',
    'telefone' => '+244 900 000 000',
    'email' => 'dialuferreira@email.com',
    'moeda' => 'Kz'
];

// Salvar configurações em sessão para persistência
session_start();
if (!isset($_SESSION['config'])) {
    $_SESSION['config'] = $config;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Orçamento / Fatura</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container">

    <header class="header">
        <div class="logo-section">
            <div class="logo-icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div>
                <h1>Criar Orçamento / Fatura</h1>
                <p class="subtitle">Sistema de Gestão de Faturas</p>
            </div>
        </div>
        <div class="company-info">
            <p><strong><?php echo $config['empresa']; ?></strong></p>
            <p>NIF: <?php echo $config['nif']; ?></p>
        </div>
    </header>

    <button class="open-modal-btn" onclick="openModal()">
        <i class="fas fa-plus"></i> Nova Fatura
    </button>

    <div class="modal-bg" id="modalBg">
        <div class="modal">
            <div class="modal-header">
                <h2><i class="fas fa-file-invoice-dollar"></i> Novo Orçamento</h2>
                <button class="close-modal-btn" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form action="fatura.php" method="POST" id="faturaForm" onsubmit="return validateForm()">
                
                <!-- Dados do Cliente -->
                <div class="form-section">
                    <h3><i class="fas fa-user"></i> Dados do Cliente</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cliente">Nome do Cliente</label>
                            <input type="text" id="cliente" name="cliente" placeholder="Nome completo ou Consumidor Final">
                        </div>
                        <div class="form-group">
                            <label for="nif_cliente">NIF</label>
                            <input type="text" id="nif_cliente" name="nif_cliente" placeholder="NIF do cliente">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="morada_cliente">Morada</label>
                            <input type="text" id="morada_cliente" name="morada_cliente" placeholder="Endereço completo">
                        </div>
                        <div class="form-group">
                            <label for="telefone_cliente">Telefone</label>
                            <input type="tel" id="telefone_cliente" name="telefone_cliente" placeholder="+244 ...">
                        </div>
                    </div>
                </div>

                <!-- Itens -->
                <div class="form-section">
                    <div class="items-header">
                        <h3><i class="fas fa-list"></i> Itens</h3>
                        <button type="button" class="add-item-btn" onclick="addItem()">
                            <i class="fas fa-plus"></i> Adicionar Item
                        </button>
                    </div>
                    
                    <div id="items-container">
                        <!-- Itens serão adicionados aqui dinamicamente -->
                    </div>
                    
                    <div class="item-template" style="display: none;">
                        <div class="item-row">
                            <div class="item-field item-desc">
                                <label>Descrição</label>
                                <input type="text" name="descricao[]" placeholder="Produto/Serviço">
                            </div>
                            <div class="item-field item-qty">
                                <label>Qtd</label>
                                <input type="number" name="quantidade[]" min="1" value="1" onchange="calculateTotals()">
                            </div>
                            <div class="item-field item-price">
                                <label>Valor (Kz)</label>
                                <input type="number" name="valor_unitario[]" min="0" step="0.01" value="0.00" onchange="calculateTotals()">
                            </div>
                            <div class="item-field item-total">
                                <label>Total</label>
                                <span class="item-total-value">0,00 Kz</span>
                            </div>
                            <button type="button" class="remove-item-btn" onclick="removeItem(this)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Observações -->
                <div class="form-section">
                    <h3><i class="fas fa-sticky-note"></i> Observações</h3>
                    <textarea name="observacoes" id="observacoes" placeholder="Notas adicionais, condições de pagamento, etc." rows="3"></textarea>
                </div>

                <!-- Totais -->
                <div class="totals-section">
                    <div class="total-row total-final">
                        <span>Total:</span>
                        <span id="total_geral">0,00 Kz</span>
                    </div>
                </div>

                <!-- Botões -->
                <div class="form-actions">
                    <button type="button" class="cancel-btn" onclick="closeModal()">Cancelar</button>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-check"></i> Gerar Fatura
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    // Inicializar com 5 itens
    document.addEventListener('DOMContentLoaded', function() {
        for (let i = 0; i < 5; i++) {
            addItem();
        }
    });

    function addItem() {
        const container = document.getElementById('items-container');
        const template = document.querySelector('.item-template').cloneNode(true);
        template.classList.remove('item-template');
        template.style.display = 'block';
        container.appendChild(template);
    }

    function removeItem(btn) {
        const container = document.getElementById('items-container');
        if (container.children.length > 1) {
            btn.closest('.item-row').remove();
            calculateTotals();
        }
    }

    function calculateTotals() {
        let subtotal = 0;
        const items = document.querySelectorAll('.item-row:not(.item-template)');
        
        items.forEach(item => {
            const qty = parseFloat(item.querySelector('[name="quantidade[]"]').value) || 0;
            const price = parseFloat(item.querySelector('[name="valor_unitario[]"]').value) || 0;
            const total = qty * price;
            subtotal += total;
            item.querySelector('.item-total-value').textContent = formatCurrency(total);
        });

        const ivaRate = 0;
        const iva = 0;
        const totalGeral = subtotal + iva;

        document.getElementById('subtotal').textContent = '';
        document.getElementById('iva').textContent = '';
        document.getElementById('total_geral').textContent = formatCurrency(totalGeral);
    }

    function formatCurrency(value) {
        return value.toFixed(2).replace('.', ',') + ' Kz';
    }

    function openModal() {
        document.getElementById('modalBg').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        document.getElementById('modalBg').classList.remove('show');
        document.body.style.overflow = 'auto';
    }

    function validateForm() {
        // O formulário agora é opcional - usa "Consumidor Final" se vazio
        return true;
    }

    // Fechar modal ao clicar fora
    document.getElementById('modalBg').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
</script>

</body>
</html>
