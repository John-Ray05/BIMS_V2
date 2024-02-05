<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DisabledInput extends Component
{
    public $label, $container;

    public function __construct($label, $container)
    {
        $this->label=$label;
        $this->container=$container;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.disabled-input');
    }
}
