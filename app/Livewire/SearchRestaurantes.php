<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Restaurante;

class SearchRestaurantes extends Component
{
    public $search = '';

    public function render()
    {
        $resultados = [];

        if (strlen($this->search) >= 2) {
            $resultados = Restaurante::where('nombre', 'like', '%' . $this->search . '%')
                ->orWhere('tipo_comida', 'like', '%' . $this->search . '%')
                ->take(5)
                ->get();
        }

        return view('livewire.search-restaurantes', [
            'resultados' => $resultados
        ]);
    }
}
