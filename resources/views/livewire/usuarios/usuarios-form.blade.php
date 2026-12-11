<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
    <div>
        <label class="block mb-1 text-sm font-medium text-gray-700">Nombre</label>
        <input wire:model.defer="name" type="text" class="w-full border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1 text-sm font-medium text-gray-700">Correo</label>
        <input wire:model.defer="email" type="email" class="w-full border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm">
        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1 text-sm font-medium text-gray-700">Tipo de usuario</label>
        <select wire:model.defer="tipos_usuarios_id" class="w-full border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm">
            <option value="">Seleccione...</option>
            @foreach ($tiposUsuarios as $tipoUsuario)
                <option value="{{ $tipoUsuario->id }}">{{ $tipoUsuario->tipo }}</option>
            @endforeach
        </select>
        @error('tipos_usuarios_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1 text-sm font-medium text-gray-700">Estado</label>
        <select wire:model.defer="state" class="w-full border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm">
            <option value="1">Activo</option>
            <option value="0">Inactivo</option>
        </select>
        @error('state') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1 text-sm font-medium text-gray-700">{{ $view === 'usuarios-crear' ? 'Contrasena' : 'Nueva contrasena (opcional)' }}</label>
        <input wire:model.defer="password" type="password" class="w-full border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm">
        @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1 text-sm font-medium text-gray-700">Confirmar contrasena</label>
        <input wire:model.defer="password_confirmation" type="password" class="w-full border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm">
    </div>
</div>
