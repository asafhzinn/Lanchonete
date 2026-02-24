<?php

use App\Livewire\ProdutoCreate;
use App\Livewire\ProdutoEdit;
use Illuminate\Support\Facades\Route;

Route::get('/produtos', ProdutoCreate::class);
Route::get('/produtoEdit', ProdutoEdit::class);