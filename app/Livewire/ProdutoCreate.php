<?php

namespace App\Livewire;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{

    public $nome;
    public $ingredientes;
    public $preco;
    public $produto_id;
    public $search = '';

    public function render()
    {
        $produtos = Produto::where('nome', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->get();

        return view('livewire.produto-create', compact('produtos'));
    }

    public function save()
    {

        $produto = Produto::create([
            'id' => $this->produto_id,
            'nome' => $this->nome,
            'ingredientes' => $this->ingredientes,
            'preco' => $this->preco
        ]);

      
    }

    public function edit($id)
    {
        $produto = Produto::findOrFail($id);

        $this->produto_id = $produto->id;
        $this->nome = $produto->nome;
        $this->ingredientes = $produto->ingredientes;
        $this->preco = $produto->preco;
    }

    public function delete($id)
    {
        Produto::find($id)->delete();
    }

  
}
