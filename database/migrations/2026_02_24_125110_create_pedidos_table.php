<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuarios_id')
            ->references('id')
            ->on('users')
            ->onDelete('cascade');
            $table->decimal('valor_total', 8, 2);
            $table->decimal('valor_desconto', 8, 2)->nullable();

            $table->enum('metodo_pagamento', [
                'Cartão de Crédito',
                'Débito',
                'Pix',
                'Dinheiro'
            ]);

            $table->enum('status' , [
                'Em Aberto',
                'Aguardando Preparo',
                'Em Preparo',
                'Em Rota de Entrega',
                'Entregue'
            ])->default('Em Aberto');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
