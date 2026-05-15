<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->onDelete('set null');
            $table->foreignId('vendedor_id')->constrained('users')->onDelete('cascade');
            $table->decimal('valor_total', 10, 2);
            $table->enum('forma_pagamento', ['dinheiro', 'cartao', 'boleto', 'transferencia', 'pix']);
            $table->integer('numero_parcelas')->default(1);
            $table->text('observacoes')->nullable();
            $table->enum('status', ['pendente', 'parcial', 'paga', 'cancelada'])->default('pendente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendas');
    }
};
