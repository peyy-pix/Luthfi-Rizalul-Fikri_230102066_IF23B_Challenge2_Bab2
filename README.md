Challenge 2 — Blade Component Library

Langkah 1: Buat semua component via Artisan

php artisan make:component Alert
php artisan make:component Card
php artisan make:component Badge
php artisan make:component Button
php artisan make:component Breadcrumb

Langkah 2: Edit class PHP tiap component

app/View/Components/Alert.php

<?php
namespace App\View\Components;
use Illuminate\View\Component;

class Alert extends Component
{
    public function __construct(
        public string $type = 'info',
        public string $message = ''
    ) {}

    public function render()
    {
        return view('components.alert');
    }
}

app/View/Components/Card.php:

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

app/View/Components/Badge.php:

<?php
namespace App\View\Components;
use Illuminate\View\Component;

class Badge extends Component
{
    public function __construct(
        public string $color = 'primary',
        public string $label = ''
    ) {}

    public function render()
    {
        return view('components.badge');
    }
}

app/View/Components/Button.php:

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

app/View/Components/Breadcrumb.php:

<?php
namespace App\View\Components;
use Illuminate\View\Component;

class Breadcrumb extends Component
{
    public function __construct(
        public array $items = []
    ) {}

    public function render()
    {
        return view('components.breadcrumb');
    }
}

Langkah 3: Edit template Blade tiap component

resources/views/components/alert.blade.php

<div class="alert alert-{{ $type }} alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
    @if($type === 'success') <span>✅</span>
    @elseif($type === 'danger') <span>❌</span>
    @elseif($type === 'warning') <span>⚠️</span>
    @else <span>💡</span>
    @endif
    <span>{{ $message }}</span>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>

resources/views/components/card.blade.php:

<div class="card border-0 shadow-sm h-100">
    @if($title)
    <div class="card-header fw-bold bg-transparent border-bottom">{{ $title }}</div>
    @endif
    <div class="card-body">
        {{ $slot->isNotEmpty() ? $slot : $body }}
    </div>
    @if($footer)
    <div class="card-footer text-secondary small bg-transparent">{{ $footer }}</div>
    @endif
</div>

resources/views/components/badge.blade.php:

<span class="badge text-bg-{{ $color }}">{{ $label }}</span>

resources/views/components/button.blade.php:

<button type="{{ $type }}" class="btn btn-{{ $color }}">
    {{ $label }}
</button>

resources/views/components/breadcrumb.blade.php:

@if(count($items) > 0)
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        @foreach($items as $index => $item)
        @if($index === count($items) - 1)
            <li class="breadcrumb-item active" aria-current="page">{{ $item['label'] }}</li>
        @else
            <li class="breadcrumb-item">
                <a href="{{ $item['url'] }}" class="text-decoration-none">{{ $item['label'] }}</a>
            </li>
        @endif
        @endforeach
    </ol>
</nav>
@endif

