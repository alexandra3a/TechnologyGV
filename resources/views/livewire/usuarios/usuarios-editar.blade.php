<div>
    <div class="md:grid md:grid-cols-3 md:gap-6">
        <div class="md:col-span-1">
            <div class="px-4 sm:px-0">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Editar Usuario</h3>
                <p class="mt-1 text-sm text-gray-600">Actualiza datos, estado o contrasena del usuario.</p>
            </div>
        </div>

        <div class="mt-5 md:mt-0 md:col-span-2">
            <div class="overflow-hidden border-2 shadow sm:rounded-md">
                <div class="px-4 py-5 space-y-6 bg-white sm:p-6">
                    @include('livewire.usuarios.usuarios-form')
                </div>

                <div class="flex items-center justify-end px-4 py-3 bg-gray-50 sm:px-6">
                    <button type="button" wire:click="update" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">
                        Actualizar
                    </button>
                    <button type="button" wire:click="cancelar" class="inline-flex items-center px-4 py-2 ml-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Volver
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
