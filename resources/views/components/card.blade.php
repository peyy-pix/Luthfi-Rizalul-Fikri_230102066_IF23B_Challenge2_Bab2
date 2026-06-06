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