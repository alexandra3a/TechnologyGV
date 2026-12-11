<div>
    <div class="md:grid md:grid-cols-3 md:gap-6">
        <div class="md:col-span-1">
            <div class="px-4 sm:px-0">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Editar Usuario</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Formulario de edición de datos del usuario.
                </p>
            </div>
        </div>
        <div class="mt-5 md:mt-0 md:col-span-2">
            {{-- <form action="#" method="POST"> --}}
            <div class="border-2 shadow sm:rounded-md sm:overflow-hidden">
                <div class="px-4 py-5 space-y-6 bg-white sm:p-6">

                    @include('livewire.usuarios.usuarios-form')

                </div>
                <div class="flex items-center justify-end px-4 py-3 bg-gray-50 sm:px-6">
                    <x-button-form wire:click="update" type="button" class="ml-2 text-gray-700 border-gray-700 hover:bg-turquesa-500 hover:text-white hover:shadow-outer focus:ring-gray-500" onclick="$('.spinner-load').show()">
                        Actualizar
                    </x-button-form>
                    {{-- <x-button wire:click="cancelar" onclick="verUserList()" type="button" class="ml-2 text-gray-700 border-gray-700 hover:text-white hover:bg-gray-600 hover:shadow-outer focus:ring-gray-500">
                        Ir a la lista
                    </x-button> --}}
                    <x-button wire:click="cancelar" onclick="verUserList()" type="button" class="ml-2 text-gray-700 border-gray-700 hover:text-white hover:bg-gray-600 hover:shadow-outer focus:ring-gray-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg></x-button>
                </div>
            </div>
            {{-- </form> --}}
        </div>
    </div>

</div>