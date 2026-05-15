<?php

namespace App\Http\Controllers;

use App\Models\Venda;
use App\Models\VendaItem;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Parcela;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class VendaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Lista todas as vendas com filtros
     */
    public function index()
    {
        $query = Venda::with(['cliente', 'vendedor'])
            ->where('vendedor_id', Auth::id());

        // Filtro por cliente
        if (request('cliente')) {
            $query->whereHas('cliente', function ($q) {
                $q->where('nome', 'like', '%' . request('cliente') . '%');
            });
        }

        // Filtro por período
        if (request('data_inicio')) {
            $query->whereDate('created_at', '>=', request('data_inicio'));
        }

        if (request('data_fim')) {
            $query->whereDate('created_at', '<=', request('data_fim'));
        }

        // Filtro por status
        if (request('status')) {
            $query->where('status', request('status'));
        }

        $vendas = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('vendas.index', ['vendas' => $vendas]);
    }

    /**
     * Exibe formulário para criar venda
     */
    public function criar()
    {
        $clientes = Cliente::all();
        $produtos = Produto::where('ativo', true)->get();

        return view('vendas.criar', [
            'clientes' => $clientes,
            'produtos' => $produtos,
        ]);
    }

    /**
     * Salva nova venda com itens e parcelas
     */
    public function salvar()
    {
        $dados = request()->validate([
            'cliente_id' => 'nullable|exists:clientes,id',
            'cliente_novo_nome' => 'nullable|string|required_if:cliente_id,null',
            'cliente_novo_email' => 'nullable|email',
            'cliente_novo_telefone' => 'nullable|string',
            'cliente_novo_cpf' => 'nullable|string',
            'forma_pagamento' => 'required|in:dinheiro,cartao,boleto,transferencia,pix',
            'numero_parcelas' => 'required|integer|min:1|max:12',
            'data_primeira_parcela' => 'required|date|after:today',
            'itens' => 'required|array|min:1',
            'itens.*.produto_id' => 'required|exists:produtos,id',
            'itens.*.quantidade' => 'required|integer|min:1',
            'observacoes' => 'nullable|string',
        ]);

        // Se não houver cliente_id, criar novo cliente
        if (!$dados['cliente_id'] && $dados['cliente_novo_nome']) {
            $cliente = Cliente::create([
                'nome' => $dados['cliente_novo_nome'],
                'email' => $dados['cliente_novo_email'] ?? null,
                'telefone' => $dados['cliente_novo_telefone'] ?? null,
                'cpf' => $dados['cliente_novo_cpf'] ?? null,
            ]);
            $dados['cliente_id'] = $cliente->id;
        }

        // Criar venda
        $venda = Venda::create([
            'cliente_id' => $dados['cliente_id'] ?? null,
            'vendedor_id' => Auth::id(),
            'forma_pagamento' => $dados['forma_pagamento'],
            'numero_parcelas' => $dados['numero_parcelas'],
            'valor_total' => 0, // Será calculado
            'observacoes' => $dados['observacoes'] ?? null,
            'status' => 'pendente',
        ]);

        // Adicionar itens e calcular total
        $valorTotal = 0;
        foreach ($dados['itens'] as $item) {
            $produto = Produto::find($item['produto_id']);
            
            $subtotal = $produto->preco * $item['quantidade'];
            
            VendaItem::create([
                'venda_id' => $venda->id,
                'produto_id' => $item['produto_id'],
                'quantidade' => $item['quantidade'],
                'preco_unitario' => $produto->preco,
                'subtotal' => $subtotal,
            ]);

            $valorTotal += $subtotal;
        }

        // Atualizar valor total
        $venda->update(['valor_total' => $valorTotal]);

        // Gerar parcelas
        $venda->gerarParcelas(
            $dados['numero_parcelas'],
            Carbon::parse($dados['data_primeira_parcela'])
        );

        return redirect('/vendas')->with('sucesso', 'Venda criada com sucesso!');
    }

    /**
     * Exibe detalhes de uma venda
     */
    public function detalhes($id)
    {
        $venda = Venda::with(['cliente', 'itens.produto', 'parcelas'])
            ->findOrFail($id);

        // Verificar se o vendedor é o autenticado
        if ($venda->vendedor_id !== Auth::id()) {
            abort(403);
        }

        $resumo = $venda->resumoParcelas();

        return view('vendas.detalhes', ['venda' => $venda, 'resumo' => $resumo]);
    }

    /**
     * Exibe formulário para editar venda
     */
    public function editar($id)
    {
        $venda = Venda::with(['cliente', 'itens'])
            ->findOrFail($id);

        if ($venda->vendedor_id !== Auth::id()) {
            abort(403);
        }

        $clientes = Cliente::all();
        $produtos = Produto::where('ativo', true)->get();

        return view('vendas.editar', [
            'venda' => $venda,
            'clientes' => $clientes,
            'produtos' => $produtos,
        ]);
    }

    /**
     * Atualiza venda (itens e parcelamento)
     */
    public function atualizar($id)
    {
        $venda = Venda::findOrFail($id);

        if ($venda->vendedor_id !== Auth::id()) {
            abort(403);
        }

        $dados = request()->validate([
            'cliente_id' => 'nullable|exists:clientes,id',
            'numero_parcelas' => 'required|integer|min:1|max:12',
            'data_primeira_parcela' => 'required|date',
            'itens' => 'required|array|min:1',
            'itens.*.produto_id' => 'required|exists:produtos,id',
            'itens.*.quantidade' => 'required|integer|min:1',
            'observacoes' => 'nullable|string',
        ]);

        // Atualizar cliente
        $venda->update([
            'cliente_id' => $dados['cliente_id'],
            'observacoes' => $dados['observacoes'],
        ]);

        // Remover itens antigos
        $venda->itens()->delete();

        // Adicionar novos itens
        $valorTotal = 0;
        foreach ($dados['itens'] as $item) {
            $produto = Produto::find($item['produto_id']);
            $subtotal = $produto->preco * $item['quantidade'];

            VendaItem::create([
                'venda_id' => $venda->id,
                'produto_id' => $item['produto_id'],
                'quantidade' => $item['quantidade'],
                'preco_unitario' => $produto->preco,
                'subtotal' => $subtotal,
            ]);

            $valorTotal += $subtotal;
        }

        // Atualizar valor total
        $venda->update([
            'valor_total' => $valorTotal,
            'numero_parcelas' => $dados['numero_parcelas'],
        ]);

        // Remover parcelas antigas e gerar novas
        $venda->parcelas()->delete();
        $venda->gerarParcelas(
            $dados['numero_parcelas'],
            Carbon::parse($dados['data_primeira_parcela'])
        );

        $venda->atualizarStatus();

        return redirect("/vendas/{$venda->id}")->with('sucesso', 'Venda atualizada com sucesso!');
    }

    /**
     * Exclui uma venda
     */
    public function excluir($id)
    {
        $venda = Venda::findOrFail($id);

        if ($venda->vendedor_id !== Auth::id()) {
            abort(403);
        }

        $venda->delete();

        return redirect('/vendas')->with('sucesso', 'Venda excluída com sucesso!');
    }

    /**
     * Gera PDF da venda
     */
    public function pdf($id)
    {
        $venda = Venda::with(['cliente', 'itens.produto', 'parcelas'])
            ->findOrFail($id);

        if ($venda->vendedor_id !== Auth::id()) {
            abort(403);
        }

        $resumo = $venda->resumoParcelas();

        return view('vendas.pdf', ['venda' => $venda, 'resumo' => $resumo]);
    }

    /**
     * Marca uma parcela como paga
     */
    public function pagarParcela($parcelaId)
    {
        $parcela = Parcela::findOrFail($parcelaId);

        if ($parcela->venda->vendedor_id !== Auth::id()) {
            abort(403);
        }

        $parcela->marcarComoPaga();

        return back()->with('sucesso', 'Parcela marcada como paga!');
    }
}
