@php($__fmt = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'))
@if(($waived ?? 0) > 0)
    <s style="opacity:.7">{{ $__fmt($waived) }}</s> <strong style="color:{{ $freeColor ?? 'var(--primary-light)' }}">Gratis</strong>
@else
    {{ $__fmt($amount ?? 0) }}
@endif
