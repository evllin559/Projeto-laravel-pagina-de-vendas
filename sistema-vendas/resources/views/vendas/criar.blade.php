@extends('layouts.app')

@section('title', 'Criar Nova Venda')

@section('css')
<style>
    .item-venda {
        border: 1px solid #dee2e6;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 10px;
        background-color: #f8f9fa;
        position: relative;
    }
    .btn-remover-item {
        position: static;
        margin-top: 10px;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1 class="mb-4"><i class="fas fa-plus-circle"></i> Criar Nova Venda</h1>

        <form action="/vendas" method="POST" id="formVenda" class="needs-validation">
            @csrf

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Informações do Cliente</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Cliente Existente</label>
                                <select name="cliente_id" id="clienteSelect" class="form-select">
                                    <option value="">-- Selecione um cliente --</option>
                                    @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="alert alert-info">Ou preencha os dados abaixo para criar novo cliente</div>

                            <div class="mb-3">
                                <label class="form-label">Nome do Cliente</label>
                                <input type="text" name="cliente_novo_nome" class="form-control"
                                       value="{{ old('cliente_novo_nome') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="cliente_novo_email" class="form-control"
                                       value="{{ old('cliente_novo_email') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Telefone</label>
                                <input type="text" name="cliente_novo_telefone" class="form-control"
                                       value="{{ old('cliente_novo_telefone') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">CEP</label>
                                <input type="text" name="cliente_novo_cep" class="form-control"
                                       value="{{ old('cliente_novo_cep') }}" maxlength="9" placeholder="00000-000">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">CPF</label>
                                <input type="text" name="cliente_novo_cpf" class="form-control"
                                       value="{{ old('cliente_novo_cpf') }}" maxlength="14" placeholder="000.000.000-00">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Informações de Pagamento</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Forma de Pagamento *</label>
                                <select name="forma_pagamento" class="form-select" required>
                                    <option value="">-- Selecione --</option>
                                    <option value="dinheiro" @selected(old('forma_pagamento') === 'dinheiro')>Dinheiro</option>
                                    <option value="cartao" @selected(old('forma_pagamento') === 'cartao')>Cartão</option>
                                    <option value="boleto" @selected(old('forma_pagamento') === 'boleto')>Boleto</option>
                                    <option value="transferencia" @selected(old('forma_pagamento') === 'transferencia')>Transferência</option>
                                    <option value="pix" @selected(old('forma_pagamento') === 'pix')>PIX</option>
                                </select>
                                @error('forma_pagamento')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Número de Parcelas *</label>
                                <input type="number" name="numero_parcelas" class="form-control" min="1" max="12"
                                       value="{{ old('numero_parcelas', 1) }}" required>
                                @error('numero_parcelas')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Data da 1ª Parcela *</label>
                                <input type="date" name="data_primeira_parcela" class="form-control"
                                       value="{{ old('data_primeira_parcela') }}" required>
                                @error('data_primeira_parcela')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="alert alert-warning">
                                <strong>Valor Total da Venda:</strong>
                                <h4 id="valorTotal">R$ 0,00</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Itens da Venda -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Itens da Venda</h5>
                    <button type="button" class="btn btn-sm btn-success" onclick="adicionarItem()">
                        <i class="fas fa-plus"></i> Adicionar Item
                    </button>
                </div>
                <div class="card-body">
                    <div id="itensContainer">
                        <div class="item-venda">
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label class="form-label">Produto *</label>
                                    <select name="itens[0][produto_id]" class="form-select produto-select" required
                                            onchange="atualizarPreco(0)">
                                        <option value="">-- Selecione --</option>
                                        @foreach($produtos as $produto)
                                            <option value="{{ $produto->id }}" data-preco="{{ $produto->preco }}">
                                                {{ $produto->nome }} (R$ {{ number_format($produto->preco, 2, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Quantidade *</label>
                                    <input type="number" name="itens[0][quantidade]" class="form-control quantidade-input"
                                           min="1" value="1" required onchange="calcularTotal()">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Preço Unitário</label>
                                    <input type="text" class="form-control preco-display" readonly>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Subtotal</label>
                                    <input type="text" class="form-control subtotal-display" readonly>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger btn-remover-item"
                                    onclick="removerItem(this)" style="display: none;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <label class="form-label">Observações</label>
                    <textarea name="observacoes" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i> Criar Venda
                </button>
                <a href="/vendas" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<script>
let itemCount = 1;

function adicionarItem() {
    const container = document.getElementById('itensContainer');
    const novoItem = document.createElement('div');
    novoItem.className = 'item-venda';
    novoItem.innerHTML = `
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label">Produto *</label>
                <select name="itens[${itemCount}][produto_id]" class="form-select produto-select"
                        required onchange="atualizarPreco(${itemCount})">
                    <option value="">-- Selecione --</option>
                    @foreach($produtos as $produto)
                        <option value="{{ $produto->id }}" data-preco="{{ $produto->preco }}">
                            {{ $produto->nome }} (R$ {{ number_format($produto->preco, 2, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Quantidade *</label>
                <input type="number" name="itens[${itemCount}][quantidade]" class="form-control quantidade-input"
                       min="1" value="1" required onchange="calcularTotal()">
            </div>
            <div class="col-md-3">
                <label class="form-label">Preço Unitário</label>
                <input type="text" class="form-control preco-display" readonly>
            </div>
            <div class="col-md-2">
                <label class="form-label">Subtotal</label>
                <input type="text" class="form-control subtotal-display" readonly>
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-danger btn-remover-item"
                onclick="removerItem(this)">
            <i class="fas fa-trash"></i>
        </button>
    `;
    container.appendChild(novoItem);
    itemCount++;
    atualizarBotoesRemover();
}

function removerItem(btn) {
    btn.closest('.item-venda').remove();
    atualizarBotoesRemover();
    calcularTotal();
}

function atualizarBotoesRemover() {
    const itens = document.querySelectorAll('.item-venda');
    itens.forEach((item, index) => {
        const btn = item.querySelector('.btn-remover-item');
        btn.style.display = itens.length > 1 ? 'block' : 'none';
    });
}

function atualizarPreco(index) {
    const select = document.querySelector(`select[name="itens[${index}][produto_id]"]`);
    const option = select.options[select.selectedIndex];
    const preco = parseFloat(option.dataset.preco) || 0;
    
    const item = select.closest('.item-venda');
    item.querySelector('.preco-display').value = 'R$ ' + preco.toLocaleString('pt-BR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
    
    calcularTotal();
}

function calcularTotal() {
    let total = 0;
    document.querySelectorAll('.item-venda').forEach(item => {
        const quantidade = parseInt(item.querySelector('.quantidade-input').value) || 0;
        const select = item.querySelector('.produto-select');
        const preco = parseFloat(select.options[select.selectedIndex].dataset.preco) || 0;
        const subtotal = quantidade * preco;
        
        item.querySelector('.subtotal-display').value = 'R$ ' + subtotal.toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        
        total += subtotal;
    });
    
    document.getElementById('valorTotal').textContent = 'R$ ' + total.toLocaleString('pt-BR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function formatarCPF(valor) {
    return valor
        .replace(/\D/g, '')
        .slice(0, 11)
        .replace(/(\d{3})(\d)/, '$1.$2')
        .replace(/(\d{3})(\d)/, '$1.$2')
        .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
}

function formatarCEP(valor) {
    return valor
        .replace(/\D/g, '')
        .slice(0, 8)
        .replace(/(\d{5})(\d)/, '$1-$2');
}

function aplicarMascara(element, formatter) {
    if (!element) return;
    element.addEventListener('input', function () {
        this.value = formatter(this.value);
    });
}

// Inicializar
document.addEventListener('DOMContentLoaded', function() {
    atualizarBotoesRemover();
    atualizarPreco(0);
    aplicarMascara(document.querySelector('input[name="cliente_novo_cpf"]'), formatarCPF);
});
</script>
@endsection
