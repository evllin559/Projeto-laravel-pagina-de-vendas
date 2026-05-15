<?php

namespace App\Http\Controllers;

use App\Models\Cliente;

class ClienteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Lista todos os clientes
     */
    public function index()
    {
        $clientes = Cliente::withCount('vendas')
            ->orderBy('nome')
            ->paginate(20);

        return view('clientes.index', ['clientes' => $clientes]);
    }

    /**
     * Cria novo cliente
     */
    public function criar()
    {
        return view('clientes.criar');
    }

    /**
     * Salva novo cliente
     */
    public function salvar()
    {
        $dados = request()->validate([
            'nome' => 'required|string|unique:clientes',
            'email' => 'nullable|email|unique:clientes',
            'telefone' => 'nullable|string',
            'cpf' => 'nullable|unique:clientes',
            'endereco' => 'nullable|string',
        ]);

        Cliente::create($dados);

        return redirect('/clientes')->with('sucesso', 'Cliente criado com sucesso!');
    }

    /**
     * Edita cliente
     */
    public function editar($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('clientes.editar', ['cliente' => $cliente]);
    }

    /**
     * Atualiza cliente
     */
    public function atualizar($id)
    {
        $cliente = Cliente::findOrFail($id);

        $dados = request()->validate([
            'nome' => 'required|string|unique:clientes,nome,' . $id,
            'email' => 'nullable|email|unique:clientes,email,' . $id,
            'telefone' => 'nullable|string',
            'cpf' => 'nullable|unique:clientes,cpf,' . $id,
            'endereco' => 'nullable|string',
        ]);

        $cliente->update($dados);

        return redirect('/clientes')->with('sucesso', 'Cliente atualizado com sucesso!');
    }

    /**
     * Exclui cliente
     */
    public function excluir($id)
    {
        $cliente = Cliente::findOrFail($id);

        // Verifica se o cliente tem vendas
        if ($cliente->vendas()->exists()) {
            return back()->withErrors(['erro' => 'Não é possível excluir um cliente com vendas!']);
        }

        $cliente->delete();

        return redirect('/clientes')->with('sucesso', 'Cliente excluído com sucesso!');
    }
}
