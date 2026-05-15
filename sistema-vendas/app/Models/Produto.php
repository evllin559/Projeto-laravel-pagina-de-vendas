<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produto extends Model
{
    protected $table = 'produtos';
    
    protected $fillable = [
        'nome',
        'preco',
        'descricao',
        'ativo',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'ativo' => 'boolean',
    ];

    public function vendaItens(): HasMany
    {
        return $this->hasMany(VendaItem::class);
    }
}
