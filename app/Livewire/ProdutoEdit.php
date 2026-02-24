<?php

namespace App\Livewire;

use App\Models\Produto;
use Livewire\Component;

class ProdutoEdit extends Component
{

public $produto;
public $nome;
public $ingrediente;
public $preco;


    public function mount($id)
    {
        $this->produto= Produto::find($id);
        
        $this-> nome = $this->produto->nome;
        $this-> ingrediente = $this->produto->ingrediente;
        $this-> preco = $this->produto->preco;
    }
    public function update()
    {
        $this->validate([
    'nome' => 'required',
    'ingrediente' => 'required',
    'preco' => 'required|numeric'
        ]);

        return redirect('/produtos');
        
    }

    public function render()
    {
        return view('livewire.produto-edit');
    }
}
