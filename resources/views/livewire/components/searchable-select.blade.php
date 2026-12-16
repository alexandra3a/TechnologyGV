<div
    class="relative w-full"
    x-data="{ open: false }"
    :style="open ? 'z-index: 5000;' : 'z-index: 20;'"
    @click.outside="open = false"
>
    <input type="hidden" id="{{ $name }}" name="{{ $name }}" value="{{ $selected }}">

    <label for="{{ $name }}_search" class="ergo-field-label">{{ $label }}</label>

    <button
        type="button"
        id="{{ $name }}_search"
        @click="open = !open"
        class="flex items-center justify-between w-full px-4 py-3 text-left transition bg-white border rounded-2xl shadow-sm border-slate-300 hover:border-slate-400 focus:outline-none"
        style="min-height: 48px;"
    >
        <span class="{{ $selectedLabel ? 'text-slate-800' : 'text-slate-400' }}">
            {{ $selectedLabel ?: $placeholder }}
        </span>
        <span class="text-slate-400">&#9662;</span>
    </button>

    <div
        x-show="open"
        x-transition
        class="absolute w-full mt-2 overflow-hidden bg-white border border-slate-200 shadow-xl rounded-2xl"
        style="display: none; z-index: 6000; box-shadow: 0 22px 42px rgba(15, 23, 42, 0.16);"
    >
        <div class="p-3 border-b border-slate-100 bg-slate-50">
            <input
                type="text"
                wire:model.debounce.250ms="search"
                placeholder="{{ $searchPlaceholder }}"
                class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none"
                style="min-height: 44px;"
            >
        </div>

        <div class="overflow-y-auto max-h-64">
            @forelse($this->filteredOptions as $option)
                <button
                    type="button"
                    wire:key="{{ $name }}-{{ $option['value'] }}"
                    wire:click="selectOption('{{ $option['value'] }}')"
                    @click="open = false"
                    class="block w-full px-4 py-3 text-sm text-left transition border-b border-slate-100 last:border-b-0 hover:bg-slate-50 {{ $selected === $option['value'] ? 'font-medium' : 'text-slate-700' }}"
                    style="{{ $selected === $option['value'] ? 'background:#eaf3fb;color:#0C5FAB;' : '' }}"
                >
                    {{ $option['label'] }}
                </button>
            @empty
                <div class="px-4 py-6 text-sm text-center text-slate-500">
                    {{ $emptyText }}
                </div>
            @endforelse
        </div>
        @if(isset($hasMore) && $this->hasMore)
            <div class="p-3 border-t border-slate-100">
                <button type="button" wire:click="loadMore" wire:loading.attr="disabled"
                    class="w-full px-4 py-2 text-sm font-semibold text-blue-700 rounded-xl bg-slate-50">
                    Cargar 100 más
                </button>
            </div>
        @endif
        <div wire:loading role="status" class="px-4 py-2 text-sm text-slate-500">Cargando...</div>
    </div>
</div>
