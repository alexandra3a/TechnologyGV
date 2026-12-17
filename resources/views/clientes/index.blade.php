<x-app-layout>
    <div class="py-12 w-ful">
        <div class="w-full p-2 m-2 sm:px-4 lg:px-8">
            <div id="listacliente">
                @livewire('modules.clientes')
            </div>
            {{--<div id="formulariocliente" class="">
                @include('clientes.form')
            </div> --}}
        </div>
    </div>
</x-app-layout>