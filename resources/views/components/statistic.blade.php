@props([
    'value' => '0',
    'label' => '',
    'suffix' => '+',
    'target' => '0',
])

<div class="text-center">
    <div class="counter text-4xl md:text-5xl lg:text-4xl font-light text-white tracking-tighter mb-2"
         data-target="{{ $target }}"
         data-suffix="{{ $suffix }}">
        {{ $value }}{{ $suffix }}
    </div>
    <div class="text-xs text-white-tertiary tracking-widest uppercase font-medium mt-1">{{ $label }}</div>
</div>
