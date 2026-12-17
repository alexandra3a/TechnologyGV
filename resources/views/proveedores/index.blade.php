<x-app-layout>
    <script>window.PROVEEDORES_MONEDAS = @json($monedas);</script>
    <div class="py-12 w-ful">
        <div class="w-full p-2 m-2 sm:px-4 lg:px-8">
            @livewire('modules.proveedores')
        </div>
    </div>
</x-app-layout>
