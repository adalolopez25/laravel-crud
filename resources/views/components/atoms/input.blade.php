
@props([
    'label' => '',
    'name' => '',
    'type' => 'text',
    'placeholder' => '',
    'value' => ''
])

<div class="w-full flex flex-col gap-2">
    @if($label)
        <label for="{{ $name }}" class="text-sm font-medium text-slate-400 uppercase tracking-wider">
            {{ $label }}
        </label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        class="w-full bg-slate-950 border border-slate-700 rounded-lg p-3 text-white
               placeholder:text-slate-600 outline-none transition-all
               focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 shadow-sm"
    >
</div>
