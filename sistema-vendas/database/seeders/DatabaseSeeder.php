<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produto;
use App\Models\Cliente;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Criar usuário de teste
        User::create([
            'name' => 'Vendedor Teste',
            'email' => 'vendedor@teste.com',
            'password' => bcrypt('12345678'),
        ]);

        // Criar produtos
        $produtos = [
            ['nome' => 'Notebook', 'preco' => 3000.00, 'descricao' => 'Notebook 15 polegadas'],
            ['nome' => 'Mouse', 'preco' => 50.00, 'descricao' => 'Mouse sem fio'],
            ['nome' => 'Teclado', 'preco' => 150.00, 'descricao' => 'Teclado mecânico RGB'],
            ['nome' => 'Monitor', 'preco' => 800.00, 'descricao' => 'Monitor 24 polegadas Full HD'],
            ['nome' => 'Webcam', 'preco' => 200.00, 'descricao' => 'Webcam Full HD com microfone'],
            ['nome' => 'Headset', 'preco' => 300.00, 'descricao' => 'Headset gamer com Dolby 7.1'],
            ['nome' => 'Mousepad', 'preco' => 80.00, 'descricao' => 'Mousepad XXL RGB'],
            ['nome' => 'Suporte para Monitor', 'preco' => 120.00, 'descricao' => 'Suporte ajustável'],
        ];

        foreach ($produtos as $produto) {
            Produto::create($produto);
        }

        // Criar clientes
        $clientes = [
            [
                'nome' => 'João Silva',
                'email' => 'joao@email.com',
                'telefone' => '11999999999',
                'cpf' => '12345678901',
                'endereco' => 'Rua A, 123',
            ],
            [
                'nome' => 'Maria Santos',
                'email' => 'maria@email.com',
                'telefone' => '11988888888',
                'cpf' => '98765432109',
                'endereco' => 'Avenida B, 456',
            ],
            [
                'nome' => 'Pedro Costa',
                'email' => 'pedro@email.com',
                'telefone' => '11977777777',
                'cpf' => '55555555555',
                'endereco' => 'Rua C, 789',
            ],
        ];

        foreach ($clientes as $cliente) {
            Cliente::create($cliente);
        }
    }
}
