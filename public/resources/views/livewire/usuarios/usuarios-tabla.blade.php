{{-- usuarios tabla --}}
<div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">USUARIOS</h3>
        </div>
        <!-- Barrra de busqueda -->
        <div class="items-center content-center flex-none px-4 py-3 bg-white border  sm:flex sm:px-6">
            <div class="relative w-full mt-3 rounded-md shadow-sm sm:mt-1">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <span class="text-gray-500 sm:text-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                </div>
                <input wire:model.lazy='search'  type="text" class="block w-full pl-10 pr-10 border-gray-300 rounded-md focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 sm:text-sm" placeholder="{{ __('Search') }}...">
                <div class="absolute inset-y-0 right-0 flex items-center mx-2 text-gray-300 hover:text-gray-500 hover:cursor-pointer">
                    <svg class="w-6 h-6" wire:click="clear" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            {{-- <div class="block w-full mt-3 rounded-md shadow-sm sm:mt-1 sm:ml-6">
                <select wire:model='company' class='w-full h-full py-2 pl-2 text-gray-500 border-gray-300 rounded-md outline-none focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 pr-7 sm:text-sm'>
                    <option value="">Todas las empresas</option>
                    @foreach ($empresas as $empresa)
                        <option value="{{ $empresa->EmpresaID }}">{{ $empresa->NombreEmpresa }}</option>
                    @endforeach 
                </select>
            </div> --}}
            <div class="block w-full mt-3 rounded-md shadow-sm sm:mt-1 sm:ml-6">
                <select wire:model='active' class='w-full h-full py-2 pl-2 text-gray-500 border-gray-300 rounded-md outline-none focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 pr-7 sm:text-sm'>
                    <option value="">Todos los usuarios</option>
                    <option value="1">Activos</option>
                    <option value="0">Inactivos</option>
                </select>
            </div>
            <div class="block w-full mt-3 rounded-md shadow-sm sm:mt-1 sm:ml-6">
                <select wire:model='perPage' class='w-full h-full py-2 pl-2 text-gray-500 border-gray-300 rounded-md outline-none focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 pr-7 sm:text-sm'>
                    <option value="6">6 por página</option>
                    <option value="12">12 por página</option>
                    <option value="18">18 por página</option>
                    <option value="24">24 por página</option>
                    <option value="48">48 por página</option>
                    <option value="96">96 por página</option>
                </select>
            </div>
        </div>
        <div class="border-t border-gray-200">
            <!-- Lista -->
            <div class="bg-gray-50 px-4 py-5 sm:px-6 flex flex-wrap justify-center">
                @foreach ($users as $user)
                    @isset($user->Persona)
                        <x-users-card wire:click="edit({{ $user->id }})" @click="$('#spinner-load').show()" class="mb-4"> {{--   $wire.set('spload', true) --}}
                            {{ $user->name }}
                            <x-slot name="foto">{{ ($user->Persona->foto)? asset($user->Persona->foto) : $user->profile_photo_url }}</x-slot>
                            <x-slot name="sexo">{{ $user->Persona->sexo_id }}</x-slot>
                            <x-slot name="email">{{ $user->email }}</x-slot>
                            <x-slot name="estado">{{ $user->state }}</x-slot>
                            <x-slot name="alias">{{-- $user->Persona->Empresa->Alias --}}</x-slot>
                        </x-users-card>
                    @endisset
                @endforeach
            </div>
            <!-- Barra de paginación -->
            <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                @if ($users->count())
                    Total de registros: {{ $users->count() }}
                    {{ $users->links() }}
                @else
                    No hay resultados para la búsqueda "{{ $search }}" en la página {{ $page }} al mostrar {{ $perPage }} por página.
                @endif  
            </div>
        </div>
      </div>
    
</div>