<?php
namespace App\View\Components;
use Illuminate\View\Component;

class Card extends Component
{
    public function __construct(
        public string $title = '',
        public string $body = '',
        public string $footer = ''
    ) {}

    public function render()
    {
        return view('components.card');
    }
}