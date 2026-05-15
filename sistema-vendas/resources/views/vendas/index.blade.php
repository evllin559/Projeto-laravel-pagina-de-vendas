@extends('layouts.app')

@section('title', 'Listagem de Vendas')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-receipt"></i> Minhas Vendas</h1>
            <a href="/vendas/criar" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nova Venda
            </a>
        </div>

        <!-- Filtros -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="cliente" class="form-control" placeholder="Nome do cliente"
                               value="{{ request('cliente') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="data_inicio" class="form-control"
                               value="{{ request('data_inicio') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="data_fim" class="form-control"
                               value="{{ request('data_fim') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Todos os status</option>
                            <option value="pendente" @selected(request('status') === 'pendente')>Pendente</option>
                            <option value="parcial" @selected(request('status') === 'parcial')>Parcial</option>
                            <option value="paga" @selected(request('status') === 'paga')>Paga</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-info w-100">
                            <i class="fas fa-search"></i> Filtrar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabela de Vendas -->
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Valor Total</th>
                            <th>Status</th>
                            <th>Parcelas</th>
                            <th>Data</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendas as $venda)
                            <tr>
                                <td><strong>#{{ $venda->id }}</strong></td>
                                <td>
                                    {{ $venda->cliente?->nome ?? 'Sem cliente' }}
                                </td>
                                <td>
                                    <strong>R$ {{ number_format($venda->valor_total, 2, ',', '.') }}</strong>
                                </td>
                                <td>
                                    @if($venda->status === 'paga')
                                        <span class="badge bg-success">Paga</span>
                                    @elseif($venda->status === 'parcial')
                                        <span class="badge bg-warning text-dark">Parcial</span>
                                    @else
                                        <span class="badge bg-danger">Pendente</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $venda->numero_parcelas }}x
                                </td>
                                <td>
                                    {{ $venda->created_at->format('d/m/Y') }}
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="/vendas/{{ $venda->id }}" class="btn btn-sm btn-info" title="Ver detalhes">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="/vendas/{{ $venda->id }}/editar" class="btn btn-sm btn-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="/vendas/{{ $venda->id }}/pdf" class="btn btn-sm btn-danger" title="PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="deletarVenda({{ $venda->id }})" title="Excluir">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Nenhuma venda encontrada
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Paginação -->
        @if($vendas->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $vendas->links() }}
            </div>
        @endif
    </div>
</div>

<script>
function deletarVenda(vendaId) {
    if (confirm('Tem certeza que deseja excluir esta venda?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/vendas/' + vendaId;
        form.innerHTML = '@csrf <input type="hidden" name="_method" value="DELETE">';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
