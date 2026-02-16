<nav x-data="{ open: false }" style="background-color: #4B0082; border-bottom: 1px solid #F59E0B;" class="border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        {{-- Aseguramos que el logo sea blanco --}}
                        <x-application-logo class="block h-9 w-auto fill-current text-white" />
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:text-yellow-400" style="color: white !important;">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    {{-- LÓGICA DE ROLES --}}
                    @if(Auth::user()->role === 'technician')
                        {{-- ENLACES PARA TÉCNICOS --}}
                        <x-nav-link :href="route('tickets.all')" :active="request()->routeIs('tickets.all')" class="text-white hover:text-yellow-400" style="color: white !important;">
                            {{ __('Bandeja de Entrada') }}
                        </x-nav-link>

                        <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.index')" class="text-white hover:text-yellow-400" style="color: white !important;">
                            {{ __('Reportes de Calidad') }}
                        </x-nav-link>
                    @else
                        {{-- ENLACES PARA DOCENTES/EMPLEADOS --}}
                        <x-nav-link :href="route('tickets.index')" :active="request()->routeIs('tickets.index')" class="text-white hover:text-yellow-400" style="color: white !important;">
                            {{ __('Mis Tickets') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-purple-700 text-sm leading-4 font-bold rounded-md transition ease-in-out duration-150 shadow-lg group"
                                style="background-color: #2e0057; /* Morado muy oscuro para resaltar */">
                            
                            <div class="flex flex-col items-end mr-2">
                                {{-- NOMBRE: Blanco Puro --}}
                                <span class="text-white text-base font-medium">{{ Auth::user()->name }}</span>
                                
                                {{-- ROL: Traducido al español, Dorado y en Negrita --}}
                                <span class="text-yellow-400 font-black text-xs uppercase tracking-widest" style="color: #FFD700 !important;">
                                    @if(Auth::user()->role === 'technician')
                                        ⭐ TÉCNICO
                                    @elseif(Auth::user()->role === 'admin')
                                        👑 ADMIN
                                    @else
                                        👤 DOCENTE
                                    @endif
                                </span>
                            </div>

                            <div class="ms-1 bg-purple-800 p-1 rounded-full group-hover:bg-purple-600 transition">
                                <svg class="fill-current h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Perfil') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Cerrar Sesión') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-yellow-400 hover:text-white hover:bg-purple-700 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-purple-900 border-t border-purple-700">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:bg-purple-800 hover:text-yellow-400">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            {{-- LÓGICA DE ROLES PARA MÓVIL --}}
            @if(Auth::user()->role === 'technician')
                <x-responsive-nav-link :href="route('tickets.all')" :active="request()->routeIs('tickets.all')" class="text-white hover:bg-purple-800 hover:text-yellow-400">
                    {{ __('Bandeja de Entrada') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.index')" class="text-white hover:bg-purple-800 hover:text-yellow-400">
                    {{ __('Reportes de Calidad') }}
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('tickets.index')" :active="request()->routeIs('tickets.index')" class="text-white hover:bg-purple-800 hover:text-yellow-400">
                    {{ __('Mis Tickets') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-purple-800">
            <div class="px-4">
                <div class="font-medium text-base text-yellow-400">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-purple-300">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-white hover:bg-purple-800">
                    {{ __('Perfil') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();" class="text-white hover:bg-purple-800">
                        {{ __('Cerrar Sesión') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>