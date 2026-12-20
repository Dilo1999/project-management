@props([
    'label',
    'value',
    'iconWrapperClass' => 'bg-slate-100 text-slate-500',
    'hint' => null,
])

<div {{ $attributes->merge(['class' => 'card card-interactive p-5 sm:p-6']) }}>
    <div class="flex items-start justify-between gap-3">
        <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
        <span class="icon-tile {{ $iconWrapperClass }}">{{ $slot }}</span>
    </div>
    <p class="mt-3 text-4xl font-semibold tracking-tight text-slate-900 tabular-nums">{{ $value }}</p>
    @if($hint)
        <p class="mt-2 text-sm text-slate-500">{{ $hint }}</p>
    @endif
</div>
