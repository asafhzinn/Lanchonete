<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'ingredientes',
        'preco',
        'image'
    ];

    public function pedido_items()
    {
        return $this->hasMany(PedidoItem::class);
    }
}
