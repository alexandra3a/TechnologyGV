<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex sm:hidden">
                <!-- Logo -->      
                <div class="flex items-center mr-30 shrink-0 ">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('/image/logo_color.png') }}" alt="ERGO" width="40" height="40" >
                    </a>
                </div>           
                <div class="content-center py-1 my-1">
                    <div class="vertical-line ergo-separador-vertical"></div>
                </div>
                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <img src="{{ asset('/image/logo_completo_home.png') }}" alt="ERGO" width="250" height="300">
                </div>
            </div>

            <div class="hidden sm:flex">
                <!-- Logo --> 
                <div class="flex items-center mr-30 shrink-0 ">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('/image/logo_color.png') }}" alt="ERGO" width="20" height="20" >
                    </a>
                </div>      
                <div class="content-center py-1 my-1">
                    <div class="vertical-line ergo-separador-vertical"></div>
                </div>      
                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:flex">
                    <img src="{{ asset('/image/logo_completo_home.png') }}" alt="ERGO" width="150" height="50">
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <!-- Teams Dropdown -->
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                    <div class="relative ml-3">
                        <x-jet-dropdown align="right" width="60">
                            <x-slot name="trigger">
                                <span class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition bg-white border border-transparent rounded-md hover:bg-gray-50 hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50">
                                        {{ Auth::user()->currentTeam->name }}

                                        <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 3a1 1 0 01.707.293l3 3a1 1 0 01-1.414 1.414L10 5.414 7.707 7.707a1 1 0 01-1.414-1.414l3-3A1 1 0 0110 3zm-3.707 9.293a1 1 0 011.414 0L10 14.586l2.293-2.293a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </span>
                            </x-slot>

                            <x-slot name="content">
                                <div class="w-60">
                                    <!-- Team Management -->
                                    <div class="block px-4 py-2 text-xs text-gray-400">
                                        {{ __('Manage Team') }}
                                    </div>

                                    <!-- Team Settings -->
                                    <x-jet-dropdown-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}">
                                        {{ __('Team Settings') }}
                                    </x-jet-dropdown-link>

                                    @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                                        <x-jet-dropdown-link href="{{ route('teams.create') }}">
                                            {{ __('Create New Team') }}
                                        </x-jet-dropdown-link>
                                    @endcan

                                    <div class="border-t border-gray-100"></div>

                                    <!-- Team Switcher -->
                                    <div class="block px-4 py-2 text-xs text-gray-400">
                                        {{ __('Switch Teams') }}
                                    </div>

                                    @foreach (Auth::user()->allTeams() as $team)
                                        <x-jet-switchable-team :team="$team" />
                                    @endforeach
                                </div>
                            </x-slot>
                        </x-jet-dropdown>
                    </div>
                @endif
                <div class="p-1 mr-0 text-right">
                    <div class="">{{ Auth::user()->name }}</div>
                    <div class="text-xs">{{ Auth::user()->TipoUsuario->tipo }}</div>
                </div>
                <!-- Settings Dropdown -->
                <div class="relative pr-4 ml-2 mr-4">
                    
                    <x-jet-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <button class="flex text-sm transition border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300">
                                    <img class="object-cover w-8 h-8 rounded-full" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                </button>
                            @else
                                <span class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition bg-white border border-transparent rounded-md hover:text-gray-700 focus:outline-none">
                                        {{ Auth::user()->name }}

                                        <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </span>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            <!-- Account Management -->
                            <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ __('Manage Account') }}
                            </div>

                            <x-jet-dropdown-link href="{{ route('profile.show') }}">
                                {{ __('Profile') }}
                            </x-jet-dropdown-link>

                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                <x-jet-dropdown-link href="{{ route('api-tokens.index') }}">
                                    {{ __('API Tokens') }}
                                </x-jet-dropdown-link>
                            @endif

                            <div class="border-t border-gray-100"></div>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-jet-dropdown-link href="{{ route('logout') }}"
                                         onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-jet-dropdown-link>
                            </form>
                        </x-slot>
                    </x-jet-dropdown>
                </div>
                <!-- Excel -->
                <div class="px-4 mx-4">
                    <a href="/tablaExcel"  id="reporteexcel" class="reporteexcel" title="Exportar a Excel" style="display: none">
                        <img src="{{ asset('/image/excel.png') }}" alt="excel">
                    </a>
                </div>
                
                <!-- Options -->
                <div class="px-4 pl-4 mx-4 ml-4">
                    {{-- <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('/image/ajuste.png') }}" alt="AJUSTES" width="30" height="30">
                    </a> --}}
                    <x-jet-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <img src="{{ asset('/image/ajuste.png') }}" class="cursor-pointer" alt="AJUSTES" width="30" height="30">
                        </x-slot>
                        <x-slot name="content">
                            <!-- Ajustes -->
                            @if(Auth::user()->TipoUsuario->tipo == "Administradora")
                            <x-jet-dropdown-link href="{{ route('usuarios') }}">
                                Usuarios
                            </x-jet-dropdown-link>

                            <div class="border-t border-gray-100"></div>

                            <x-jet-dropdown-link href="{{ route('marcas') }}">
                                Marcas
                            </x-jet-dropdown-link>

                            <div class="border-t border-gray-100"></div>

                            <x-jet-dropdown-link href="{{ route('unidadesmedidas') }}">
                                Unidades de Medidas
                            </x-jet-dropdown-link>

                            <div class="border-t border-gray-100"></div>
                                
                            @endif

                            <x-jet-dropdown-link href="{{ route('productos') }}">
                                Productos
                            </x-jet-dropdown-link>

                            <div class="border-t border-gray-100"></div>

                            <x-jet-dropdown-link href="{{ route('clientes') }}">
                                Clientes
                            </x-jet-dropdown-link>

                            <div class="border-t border-gray-100"></div>

                            <x-jet-dropdown-link href="{{ route('proveedores') }}">
                                Proveedores
                            </x-jet-dropdown-link>
                        </x-slot>
                    </x-jet-dropdown>
                </div>
                <div class="px-4 pl-0 mx-4 ml-0">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('/image/home.png') }}" alt="AJUSTES" width="30" height="30">
                    </a>
                </div>
            
                {{-- <div class="px-4 mx-4">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('/image/package.png') }}" alt="AJUSTES" width="30" height="30">
                    </a>
                </div> --}}
                <div class="ml-1 cursor-pointer">
                    <x-jet-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            {{-- <i class='text-2xl fas fa-cog'></i> --}}
                            <img src="{{ asset('/image/package.png') }}" alt="AJUSTES" width="30" height="30">
                        </x-slot>
                        <x-slot name="content">
                            <!-- Simulador -->
                            {{-- <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ __('Manage users') }}
                            </div> --}}
                            <x-jet-dropdown-link href="{{ route('cotizaciones') }}">
                                {{ __('Cotizaciones') }}
                            </x-jet-dropdown-link>
                            <div class="border-t border-gray-100"></div>
                            <x-jet-dropdown-link href="{{ route('ordenventa') }}">
                                {{ __('Orden Venta') }}
                            </x-jet-dropdown-link>
                            <div class="border-t border-gray-100"></div>
                            {{-- <x-jet-dropdown-link href="{{ route('ordencompra') }}">
                                {{ __('Orden Compra') }}
                            </x-jet-dropdown-link> --}}
                            <div class="border-t border-gray-100"></div>
                            {{-- <x-jet-dropdown-link href="{{ route('productoscomprarproveedores') }}">
                                {{ __('Productos por Comprar') }}
                            </x-jet-dropdown-link> --}}
                            @if(Auth::user()->TipoUsuario->tipo == "Administradora")
                            <div class="border-t border-gray-100"></div>
                            <x-jet-dropdown-link href="{{ route('oportunidades') }}">
                                {{ __('Oportunidades') }}
                            </x-jet-dropdown-link>
                            @endif
                        </x-slot>
                    </x-jet-dropdown>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="flex items-center -mr-2 sm:hidden">
                <!-- Excel -->
                <div class="flex items-center px-4 mx-4">
                    <a href="/tablaExcel"  id="reporteexcel" class="reporteexcel" title="Exportar a excel" style="display:none">
                        <img src="{{ asset('/image/excel.png') }}" alt="excel">
                    </a>
                </div>
                
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 text-gray-400 transition rounded-md hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500">
                    <svg class="w-6 h-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 space-y-1 hover:bg-gray-100">
            <x-jet-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                {{ __('Cotizaciones') }}
            </x-jet-responsive-nav-link>
        </div>
        <div class="pt-2 space-y-1 hover:bg-gray-100">
            <x-jet-responsive-nav-link href="{{ route('ordenventa') }}" :active="request()->routeIs('dashboard')">
                {{ __('Orden Venta') }}
            </x-jet-responsive-nav-link>
        </div>
        <div class="pt-2 space-y-1 hover:bg-gray-100">
            <x-jet-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('oportunidades')">
                {{ __('Oportunidades') }}
            </x-jet-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="flex items-center px-4">
                @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                    <div class="mr-3 shrink-0">
                        <img class="object-cover w-10 h-10 rounded-full" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                    </div>
                @endif

                <div>
                    <div class="text-base font-medium text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-sm font-medium text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <!-- Account Management -->
                <x-jet-responsive-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
                    {{ __('Profile') }}
                </x-jet-responsive-nav-link>

                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                    <x-jet-responsive-nav-link href="{{ route('api-tokens.index') }}" :active="request()->routeIs('api-tokens.index')">
                        {{ __('API Tokens') }}
                    </x-jet-responsive-nav-link>
                @endif

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-jet-responsive-nav-link href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                    this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-jet-responsive-nav-link>
                </form>

                <!-- Team Management -->
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                    <div class="border-t border-gray-200"></div>

                    <div class="block px-4 py-2 text-xs text-gray-400">
                        {{ __('Manage Team') }}
                    </div>

                    <!-- Team Settings -->
                    <x-jet-responsive-nav-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}" :active="request()->routeIs('teams.show')">
                        {{ __('Team Settings') }}
                    </x-jet-responsive-nav-link>

                    @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                        <x-jet-responsive-nav-link href="{{ route('teams.create') }}" :active="request()->routeIs('teams.create')">
                            {{ __('Create New Team') }}
                        </x-jet-responsive-nav-link>
                    @endcan

                    <div class="border-t border-gray-200"></div>

                    <!-- Team Switcher -->
                    <div class="block px-4 py-2 text-xs text-gray-400">
                        {{ __('Switch Teams') }}
                    </div>

                    @foreach (Auth::user()->allTeams() as $team)
                        <x-jet-switchable-team :team="$team" component="jet-responsive-nav-link" />
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</nav>
