<?php

namespace App\Http\Controllers;

use App\Models\Produto;

class ProdutoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Lista todos os produtos
     */
    public function index()
    {
        $produtos = Produto::orderBy('nome')->paginate(20);
        return view('produtos.index', ['produtos' => $produtos]);
    }

    /**
     * Cria novo produto
     */
    public function criar()
    {
        return view('produtos.criar');
    }

    /**
     * Salva novo produto
     */
    public function salvar()
    {
        $dados = request()->validate([
            'nome' => 'required|string|unique:produtos',
            'preco' => 'required|numeric|min:0.01',
            'descricao' => 'nullable|string',
        ]);

        Produto::create($dados);

        return redirect('/produtos')->with('sucesso', 'Produto criado com sucesso!');
    }

    /**
     * Edita produto
     */
    public function editar($id)
    {
        $produto = Produto::findOrFail($id);
        return view('produtos.editar', ['produto' => $produto]);
    }

    /**
     * Atualiza produto
     */
    public function atualizar($id)
    {
        $produto = Produto::findOrFail($id);

        $dados = request()->validate([
            'nome' => 'required|string|unique:produtos,nome,' . $id,
            'preco' => 'required|numeric|min:0.01',
            'descricao' => 'nullable|string',
        ]);

        $produto->update($dados);

        return redirect('/produtos')->with('sucesso', 'Produto atualizado com sucesso!');
    }

    /**
     * Lista de produtos em JSON (para AJAX)
     */
    public function json()
    {
        $produtos = Produto::where('ativo', true)->get(['id', 'nome', 'preco']);
        return response()->json($produtos);
    }
}
