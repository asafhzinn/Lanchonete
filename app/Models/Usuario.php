<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'endereco',
        'telefone',
        'CPF',
        'email',
        'senha',
        'role'
    ];

    protected $hidden = [
        'senha',
        'remember_token',
    ];

    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }

}
