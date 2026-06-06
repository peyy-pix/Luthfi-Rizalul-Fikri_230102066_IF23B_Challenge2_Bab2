<?php
namespace App\View\Components;
use Illuminate\View\Component;

class Button extends Component
{
    public function __construct(
        public string $label = 'Klik',
        public string $color = 'primary',
        public string $type = 'button'
    ) {}

    public function render()
    {
        return view('components.button');
    }
}