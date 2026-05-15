<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parcelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venda_id')->constrained('vendas')->onDelete('cascade');
            $table->integer('numero_parcela');
            $table->date('data_vencimento');
            $table->decimal('valor', 10, 2);
            $table->boolean('paga')->default(false);
            $table->date('data_pagamento')->nullable();
            $table->enum('status', ['pendente', 'paga', 'atrasada'])->default('pendente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parcelas');
    }
};
