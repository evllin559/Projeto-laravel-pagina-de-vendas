<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Parcela extends Model
{
    protected $table = 'parcelas';
    
    protected $fillable = [
        'venda_id',
        'numero_parcela',
        'data_vencimento',
        'valor',
        'pago',
        'data_pagamento',
        'status',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'data_vencimento' => 'date',
        'data_pagamento' => 'date',
        'pago' => 'boolean',
    ];

    public function venda(): BelongsTo
    {
        return $this->belongsTo(Venda::class);
    }

    /**
     * Marca a parcela como paga
     */
    public function marcarComoPaga(): void
    {
        $this->update([
            'pago' => true,
            'data_pagamento' => now(),
            'status' => 'paga',
        ]);

        $this->venda->atualizarStatus();
    }

    /**
     * Marca a parcela como pendente
     */
    public function marcarComoPendente(): void
    {
        $this->update([
            'pago' => false,
            'data_pagamento' => null,
            'status' => $this->isAtrasada() ? 'atrasada' : 'pendente',
        ]);

        $this->venda->atualizarStatus();
    }

    /**
     * Verifica se a parcela está atrasada
     */
    public function isAtrasada(): bool
    {
        return !$this->pago && $this->data_vencimento < now()->toDateString();
    }

    /**
     * Retorna dias até o vencimento
     */
    public function diasParaVencimento(): int
    {
        return now()->diffInDays($this->data_vencimento, false);
    }

    protected static function boot()
    {
        parent::boot();

        static::updating(function ($model) {
            if ($model->isDirty('pago')) {
                $model->venda->atualizarStatus();
            }
        });
    }
}
