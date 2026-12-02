@props(['title' => ''])

<div class="card shadow-sm">
    @if($title)
        <div class="card-header bg-primary text-white">
            <h5 class="card-title mb-0">{{ $title }}</h5>
        </div>
    @endif
    <div class="card-body">
        {{ $slot }}
    </div>
</div>