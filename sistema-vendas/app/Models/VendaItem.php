<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendaItem extends Model
{
    protected $table = 'venda_itens';
    
    protected $fillable = [
        'venda_id',
        'produto_id',
        'quantidade',
        'preco_unitario',
        'subtotal',
    ];

    protected $casts = [
        'preco_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function venda(): BelongsTo
    {
        return $this->belongsTo(Venda::class);
    }

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            $model->subtotal = $model->quantidade * $model->preco_unitario;
        });

        static::updating(function ($model) {
            $model->subtotal = $model->quantidade * $model->preco_unitario;
            $model->venda->recalcularParcelas();
        });

        static::deleting(function ($model) {
            $model->venda->recalcularParcelas();
        });
    }
}
