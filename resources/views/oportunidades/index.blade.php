<x-app-layout>
    <div class="py-12 w-ful">
        <div class="w-full p-2 m-2 sm:px-4 lg:px-8">
            <div id="listadoOportunidades">
                @livewire('modules.oportunidades')
            </div>
            {{--<div id="detalleOportunidades" class="hidden">
                @include('oportunidades.detail')
            </div>--}}
        </div>
    </div>
</x-app-layout>