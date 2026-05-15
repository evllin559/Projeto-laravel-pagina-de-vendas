<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Venda extends Model
{
    protected $table = 'vendas';
    
    protected $fillable = [
        'cliente_id',
        'vendedor_id',
        'valor_total',
        'forma_pagamento',
        'numero_parcelas',
        'observacoes',
        'status',
    ];

    protected $casts = [
        'valor_total' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendedor_id');
    }

    public function itens(): HasMany
    {
        return $this->hasMany(VendaItem::class);
    }

    public function parcelas(): HasMany
    {
        return $this->hasMany(Parcela::class);
    }

    /**
     * Calcula o valor total based on items
     */
    public function calcularValorTotal(): float
    {
        return $this->itens->sum(function ($item) {
            return (float) $item->subtotal;
        });
    }

    /**
     * Recalcula todas as parcelas quando há mudanças nos itens
     */
    public function recalcularParcelas(): void
    {
        $novoTotal = $this->calcularValorTotal();
        
        // Atualiza o valor total
        $this->update(['valor_total' => $novoTotal]);

        // Remove parcelas antigas
        $this->parcelas()->delete();

        // Regenera as parcelas
        $this->gerarParcelas(
            $this->numero_parcelas,
            $this->parcelas()->first()?->data_vencimento ?? now()->addMonth()
        );
    }

    /**
     * Gera as parcelas de forma correta
     */
    public function gerarParcelas(int $numeroParcelas, $dataPrimeiraParcela = null): void
    {
        $dataPrimeiraParcela = $dataPrimeiraParcela ?? now()->addMonth();
        if (is_string($dataPrimeiraParcela)) {
            $dataPrimeiraParcela = Carbon::parse($dataPrimeiraParcela);
        }

        $valorTotal = $this->calcularValorTotal();
        $valorParcela = round($valorTotal / $numeroParcelas, 2);
        $diferenca = round($valorTotal - ($valorParcela * $numeroParcelas), 2);

        for ($i = 1; $i <= $numeroParcelas; $i++) {
            $valor = $valorParcela;
            
            // Adiciona diferença na última parcela
            if ($i === $numeroParcelas) {
                $valor += $diferenca;
            }

            $data = (clone $dataPrimeiraParcela)->addMonths($i - 1);

            $this->parcelas()->create([
                'numero_parcela' => $i,
                'data_vencimento' => $data,
                'valor' => $valor,
                'pago' => false,
                'status' => 'pendente',
            ]);
        }
    }

    /**
     * Atualiza o status da venda based on parcelas pagas
     */
    public function atualizarStatus(): void
    {
        $totalPago = $this->parcelas()
            ->where('pago', true)
            ->sum('valor');

        $valorTotal = $this->valor_total;

        if ($totalPago >= $valorTotal) {
            $this->status = 'paga';
        } elseif ($totalPago > 0) {
            $this->status = 'parcial';
        } else {
            $this->status = 'pendente';
        }

        $this->save();
    }

    /**
     * Retorna resumo de parcelas
     */
    public function resumoParcelas(): array
    {
        $parcelas = $this->parcelas()->get();
        
        return [
            'total_parcelas' => $parcelas->count(),
            'parcelas_pagas' => $parcelas->where('pago', true)->count(),
            'parcelas_pendentes' => $parcelas->where('pago', false)->count(),
            'valor_total' => (float) $this->valor_total,
            'valor_pago' => (float) $parcelas->where('pago', true)->sum('valor'),
            'valor_pendente' => (float) $parcelas->where('pago', false)->sum('valor'),
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->valor_total = $model->calcularValorTotal();
        });

        static::updating(function ($model) {
            if ($model->isDirty('numero_parcelas')) {
                $model->recalcularParcelas();
            }
        });
    }
}
