<x-app-layout>
    <div class="w-full p-4 lg:p-10 ergo-orders">
        @if(session('warning'))<p role="alert">{{ session('warning') }}</p>@endif
        @livewire('compras.pendientes')
    </div>
</x-app-layout>
