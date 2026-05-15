<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VendaController extends Controller
{
    public function criar()
    {
        $clientes = [
            (object) ['id' => 1, 'nome' => 'João Silva'],
            (object) ['id' => 2, 'nome' => 'Maria Santos'],
            (object) ['id' => 3, 'nome' => 'Pedro Costa'],
        ];

        $produtos = [
            (object) ['id' => 1, 'nome' => 'Notebook', 'preco' => 3200.00],
            (object) ['id' => 2, 'nome' => 'Mouse Gamer', 'preco' => 120.00],
            (object) ['id' => 3, 'nome' => 'Teclado Mecânico', 'preco' => 280.00],
            (object) ['id' => 4, 'nome' => 'Monitor 24"', 'preco' => 950.00],
            (object) ['id' => 5, 'nome' => 'Webcam HD', 'preco' => 230.00],
        ];

        return view('vendas.criar', compact('clientes', 'produtos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'forma_pagamento' => 'required|string',
            'numero_parcelas' => 'required|integer|min:1|max:12',
            'data_primeira_parcela' => 'required|date',
            'itens' => 'required|array|min:1',
            'itens.*.produto_id' => 'required|integer',
            'itens.*.quantidade' => 'required|integer|min:1',
        ]);

        $successMessage = 'Venda criada com sucesso! Valor total: R$ ' . number_format($this->calcularTotal($request->input('itens')), 2, ',', '.');

        return redirect()->back()->with('success', $successMessage)->withInput();
    }

    private function calcularTotal(array $itens): float
    {
        $produtos = collect([
            1 => 3200.00,
            2 => 120.00,
            3 => 280.00,
            4 => 950.00,
            5 => 230.00,
        ]);

        $total = 0;
        foreach ($itens as $item) {
            $preco = $produtos->get($item['produto_id'], 0);
            $total += $preco * ($item['quantidade'] ?? 0);
        }

        return $total;
    }
}
