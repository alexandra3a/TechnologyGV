<div>
    <div class="bg-white shadow sm:rounded-lg">
        <div class="flex items-center justify-between px-4 py-5 border-b sm:px-6">
            <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">Usuarios</h3>
                <p class="text-sm text-gray-500">Administra usuarios, datos y contrasenas.</p>
            </div>
            <button type="button" wire:click="create" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">
                Nuevo usuario
            </button>
        </div>

        <div class="grid grid-cols-1 gap-3 px-4 py-4 border-b sm:grid-cols-4 sm:px-6">
            <input wire:model.debounce.400ms="search" type="text" class="w-full border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm" placeholder="Buscar por nombre, correo o tipo...">

            <select wire:model="active" class="w-full border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm">
                <option value="">Todos</option>
                <option value="1">Activos</option>
                <option value="0">Inactivos</option>
            </select>

            <select wire:model="perPage" class="w-full border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm">
                <option value="12">12 por pagina</option>
                <option value="24">24 por pagina</option>
                <option value="48">48 por pagina</option>
                <option value="96">96 por pagina</option>
            </select>

            <button wire:click="clear" type="button" class="inline-flex items-center justify-center w-full px-3 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">
                Limpiar filtros
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold tracking-wider text-left text-gray-500 uppercase">Nombre</th>
                        <th class="px-4 py-3 text-xs font-semibold tracking-wider text-left text-gray-500 uppercase">Correo</th>
                        <th class="px-4 py-3 text-xs font-semibold tracking-wider text-left text-gray-500 uppercase">Tipo</th>
                        <th class="px-4 py-3 text-xs font-semibold tracking-wider text-left text-gray-500 uppercase">Estado</th>
                        <th class="px-4 py-3 text-xs font-semibold tracking-wider text-right text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $user->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $user->email }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ optional($user->TipoUsuario)->tipo ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if ((int) $user->state === 1)
                                    <span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Activo</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Inactivo</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-right">
                                <button type="button" wire:click="edit({{ $user->id }})" class="px-3 py-1 text-xs font-medium text-blue-700 bg-blue-100 rounded hover:bg-blue-200">
                                    Editar
                                </button>
                                <button
                                    type="button"
                                    wire:click="resetPassword({{ $user->id }})"
                                    onclick="return confirm('Se restablecera la contrasena del usuario. Desea continuar?')"
                                    class="px-3 py-1 ml-2 text-xs font-medium text-orange-700 bg-orange-100 rounded hover:bg-orange-200"
                                >
                                    Reset password
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-5 text-sm text-center text-gray-500">
                                No hay usuarios para mostrar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-4 bg-white border-t sm:px-6">
            {{ $users->links() }}
        </div>
    </div>
</div>
