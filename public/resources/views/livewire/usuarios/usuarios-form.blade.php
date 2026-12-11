<div>

    <div class="grid grid-cols-6 gap-6 mb-3">
        <div class="col-span-6 row-span-2 sm:col-span-3">
            <label class="block text-sm font-medium text-gray-700">
            {{ __('Photo') }}
            </label>
            <div class="flex items-center mt-1">
                <div class="inline-block overflow-hidden bg-gray-100 border-b rounded-full w-36 h-36 hover:shadow-outer">
                    @if ($photo)
                        <x-img-user wire:model="photo" src="{{ asset($photo) }}" alt="{{ $email }}" class="img-fluid"></x-img-user>
                    @else
                        <x-img-user wire:model="photo" src="{{ $profile_photo_url }}" alt="{{ $email }}" class="w-full img-fluid"></x-img-user>
                    
                        {{-- <svg class="w-full h-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg> --}}
                    @endif
                </div>
            </div>
        </div>
        <div class="grid col-span-6 grid-rows-2 gap-6 sm:col-span-3">
            {{-- Activar --}}
            <div class="col-span-6 sm:col-span-3">
                <div class="flex items-center justify-center my-2 md:-mx-4">
                    <x-switch-base >
                        <x-slot name="prelabel">Inactivo</x-slot>
                            <input type="checkbox" wire:click="toggleEstado" {{ $state==1 ? 'checked' :  '' }}>
                        <x-slot name="poslabel">Activo</x-slot>
                    </x-switch-base>
                </div>
            </div>
            {{-- Roles --}}
            {{-- <div class="col-span-6 sm:col-span-3">
                <div class="col-span-6 sm:col-span-3">
                    <label for="rol" class="block text-sm font-medium text-gray-700">Rol</label>
                    <select wire:model="roles_id" id="rol" name="rol" autocomplete="rolesid" class="block w-full px-3 py-2 mt-1 bg-white border border-gray-300 rounded-md shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 focus:outline-none sm:text-sm">
                        <option value="">Seleccione...</option>
                        @foreach ($roles as $r)
                            <option value="{{ $r->id }}" >{{ $r->nombre }}</option>
                        @endforeach
                    </select>
                    @error('uSexoID') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div> --}}
        </div>
    </div>

    <div class="grid grid-cols-6 gap-6 mb-3">
        <div class="col-span-6 sm:col-span-3">
            <label for="company_website" class="block text-sm font-medium text-gray-700">
                Nickname
            </label>
            <div class="flex mt-1 rounded-md shadow-sm">
                {{-- <x-input-base wire:model="name" type="text" class="flex-1 block w-full sm:text-sm"></x-input-base> --}}
                <span class="inline-flex items-center px-3 text-sm text-gray-500 border border-r-0 border-gray-300 rounded-l-md bg-gray-50">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </span>
                <input wire:model="name" type="text" name="company_website" id="company_website" class="flex-1 block w-full border-gray-300 rounded-none focus:ring-indigo-200 focus:border-indigo-300 focus:ring-opacity-50 rounded-r-md sm:text-sm" placeholder="">
            </div>
            @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="col-span-6 sm:col-span-3">
            <label for="company_website" class="block text-sm font-medium text-gray-700">
                {{ __('Username') }}
            </label>
            <div class="flex mt-1 rounded-md shadow-sm">
                <span class="inline-flex items-center px-3 text-sm text-gray-500 border border-r-0 border-gray-300 rounded-l-md bg-gray-50">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </span>
                <input wire:model="email" type="email" name="email" id="email" class="flex-1 block w-full border-gray-300 rounded-none focus:ring-indigo-200 focus:border-indigo-300 focus:ring-opacity-50 rounded-r-md sm:text-sm">
            </div>
            @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    {{-- <div class="grid grid-cols-6 gap-6 mb-3">
        <div class="col-span-6 sm:col-span-3">
            <label for="correo_empresa" class="block text-sm font-medium text-gray-700">
                {{ __('Business email address') }}
            </label>
            <div class="flex mt-1 rounded-md shadow-sm">
                <span class="inline-flex items-center px-3 text-sm text-gray-500 border border-r-0 border-gray-300 rounded-l-md bg-gray-50">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                    </svg>
                </span>
                <input wire:model="CorreoEmpresa" type="email" name="correo_empresa" id="correo_empresa" class="flex-1 block w-full border-gray-300 rounded-none focus:ring-indigo-200 focus:border-indigo-300 focus:ring-opacity-50 rounded-r-md sm:text-sm">
            </div>
            @error('CorreoEmpresa') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="col-span-6 sm:col-span-3">
            <label for="correo_personal" class="block text-sm font-medium text-gray-700">
                {{ __('Personal email address') }}
            </label>
            <div class="flex mt-1 rounded-md shadow-sm">
                <span class="inline-flex items-center px-3 text-sm text-gray-500 border border-r-0 border-gray-300 rounded-l-md bg-gray-50">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                    </svg>
                </span>
                <input wire:model="Correo" type="email" name="correo_personal" id="correo_personal" class="flex-1 block w-full border-gray-300 rounded-none focus:ring-indigo-200 focus:border-indigo-300 focus:ring-opacity-50 rounded-r-md sm:text-sm">
            </div>
            @error('Correo') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div> --}}

    {{-- <div class="mb-3">
        <label for="about" class="block text-sm font-medium text-gray-700">
            {{ __('Email') }}
        </label>
        <div class="mt-1">
            <textarea id="about" name="about" rows="3" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-200 focus:border-indigo-300 focus:ring-opacity-50 sm:text-sm" placeholder="you@example.com"></textarea>
        </div>
        <p class="mt-2 text-sm text-gray-500">
            Brief description for your profile. URLs are hyperlinked.
        </p>
    </div> --}}

    <div class="grid grid-cols-6 gap-6 mb-3">
        <div class="col-span-6 sm:col-span-3">
            <label for="company_website" class="block text-sm font-medium text-gray-700">
                Nombre
            </label>
            <div class="flex mt-1 rounded-md shadow-sm">
                <x-input-base wire:model="nombres" type="text" class="flex-1 block w-full sm:text-sm"></x-input-base>
            </div>
            @error('nombres') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="col-span-6 sm:col-span-3">
            <div class="col-span-6 sm:col-span-3">
                <label for="sexo" class="block text-sm font-medium text-gray-700">Sexo</label>
                <select wire:model="sexo_id" id="sexo" name="sexo" autocomplete="sexo_id" class="block w-full px-3 py-2 mt-1 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-200 focus:border-indigo-300 focus:ring-opacity-50 sm:text-sm">
                    <option value="">Seleccione...</option>
                    @foreach ($sexos as $sex)
                        <option value="{{ $sex->id }}">{{ ($sex->abreviado =='M')? 'MASCULINO':(($sex->abreviado =='F')? 'FEMENINO': 'OTROS') }}</option>
                    @endforeach
                </select>
            </div>
            @error('uSexoID') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-6 gap-6 mb-3">
        <div class="col-span-6 sm:col-span-3">
            <label for="company_website" class="block text-sm font-medium text-gray-700">
                Apellido Paterno
            </label>
            <div class="flex mt-1 rounded-md shadow-sm">
                <x-input-base wire:model="apellido_paterno" type="text" class="flex-1 block w-full sm:text-sm"></x-input-base>
            </div>
            @error('apellido_paterno') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="col-span-6 sm:col-span-3">
            <label for="company_website" class="block text-sm font-medium text-gray-700">
                Apellido Materno
            </label>
            <div class="flex mt-1 rounded-md shadow-sm">
                <x-input-base wire:model="apellido_materno" type="text" class="flex-1 block w-full sm:text-sm"></x-input-base>
            </div>
            @error('apellido_materno') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-6 gap-6 mb-3">
        <div class="col-span-6 sm:col-span-3">
            <div class="col-span-6 sm:col-span-3">
                <label for="Nacionalidad" class="block text-sm font-medium text-gray-700">Nacionalidad</label>
                <select wire:model="Nacionalidad" id="Nacionalidad" name="Nacionalidad" autocomplete="Nacionalidad" class="block w-full px-3 py-2 mt-1 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-200 focus:border-indigo-300 focus:ring-opacity-50 sm:text-sm">
                    <option value="">Seleccione...</option>
                    <option value="PERUANO">PERUANO</option>
                    <option value="EXTRANJERO">EXTRANJERO</option>
                </select>
            </div>
            @error('Nacionalidad') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="col-span-6 sm:col-span-3">
            <label for="company_website" class="block text-sm font-medium text-gray-700">
                DNI / CE
            </label>
            <div class="flex mt-1 rounded-md shadow-sm">
                <x-input-base wire:model="nro_doc" type="text" class="flex-1 block w-full sm:text-sm"></x-input-base>
            </div>
            @error('nro_doc') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-6 gap-6 mb-3">
        <div class="col-span-6 sm:col-span-3">
            <label for="telefono_fijo" class="block text-sm font-medium text-gray-700">
                Teléfono fijo
            </label>
            <div class="flex mt-1 rounded-md shadow-sm">
                <span class="inline-flex items-center px-3 text-sm text-gray-500 border border-r-0 border-gray-300 rounded-l-md bg-gray-50">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                </span>
                <input wire:model="Telefono" type="text" name="telefono_fijo" id="telefono_fijo" class="flex-1 block w-full border-gray-300 rounded-none focus:ring-indigo-200 focus:border-indigo-300 focus:ring-opacity-50 rounded-r-md sm:text-sm" placeholder="">
            </div>
            @error('Telefono') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="col-span-6 sm:col-span-3">
            <label for="telefono_celular" class="block text-sm font-medium text-gray-700">
                Celular
            </label>
            <div class="flex mt-1 rounded-md shadow-sm">
                <span class="inline-flex items-center px-3 text-sm text-gray-500 border border-r-0 border-gray-300 rounded-l-md bg-gray-50">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </span>
                <input wire:model="Celular" type="text" name="telefono_celular" id="telefono_celular" class="flex-1 block w-full border-gray-300 rounded-none focus:ring-indigo-200 focus:border-indigo-300 focus:ring-opacity-50 rounded-r-md sm:text-sm" placeholder="">
            </div>
            @error('Celular') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    
</div>


