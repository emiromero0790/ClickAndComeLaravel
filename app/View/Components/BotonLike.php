<?php

namespace App\View\Components;

use Illuminate\View\Component;

class BotonLike extends Component
{
    public $restaurante;

    public function __construct($restaurante)
    {
        $this->restaurante = $restaurante;
    }

    public function render()
    {
        return view('components.boton-like');
    }
}
