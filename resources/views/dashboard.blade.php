<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Panel de Control - Resumen Operativo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    
                <a href="{{ auth()->user()->role === 'technician' ? route('tickets.all') : route('tickets.index') }}" 
                class="transform hover:scale-105 transition duration-300">
                    <div style="background-color: #3b82f6;" class="overflow-hidden shadow-lg sm:rounded-lg p-6 text-white cursor-pointer">
                        <div class="text-3xl font-bold">{{ $totalTickets }}</div>
                        <div class="uppercase tracking-wide text-sm font-bold">Total Tickets</div>
                    </div>
                </a>

                <a href="{{ auth()->user()->role === 'technician' ? route('tickets.all', ['status' => 'open']) : route('tickets.index') }}" 
                class="transform hover:scale-105 transition duration-300">
                    <div style="background-color: #16a34a;" class="overflow-hidden shadow-lg sm:rounded-lg p-6 text-white cursor-pointer">
                        <div class="text-3xl font-bold">{{ $openTickets }}</div>
                        <div class="uppercase tracking-wide text-sm font-bold">Abiertos</div>
                    </div>
                </a>

                <a href="{{ auth()->user()->role === 'technician' ? route('tickets.all', ['status' => 'in_progress']) : route('tickets.index') }}" 
                class="transform hover:scale-105 transition duration-300">
                    <div style="background-color: #eab308;" class="overflow-hidden shadow-lg sm:rounded-lg p-6 text-black cursor-pointer">
                        <div class="text-3xl font-bold">{{ $inProgressTickets }}</div>
                        <div class="uppercase tracking-wide text-sm font-bold">En Progreso</div>
                    </div>
                </a>

                <a href="{{ auth()->user()->role === 'technician' ? route('tickets.all', ['status' => 'closed']) : route('tickets.index') }}" 
                class="transform hover:scale-105 transition duration-300">
                    <div style="background-color: #dc2626;" class="overflow-hidden shadow-lg sm:rounded-lg p-6 text-white cursor-pointer">
                        <div class="text-3xl font-bold">{{ $closedTickets }}</div>
                        <div class="uppercase tracking-wide text-sm font-bold">Cerrados</div>
                    </div>
                </a>

            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="font-bold text-lg mb-2">
                        Bienvenido, {{ Auth::user()->name }} 
                        <span class="text-sm font-normal text-gray-500">- Campus Huancayo</span>
                    </h3>
                    
                    <p>Este es el resumen del estado actual del sistema de soporte de la <strong>Universidad Continental</strong>.</p>
                    
                    @if(Auth::user()->role === 'technician')
                        <div class="mt-4 p-4 bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800">
                            <p class="font-bold">⚠️ Recordatorio:</p>
                            <p>Recuerda revisar tu <a href="{{ route('tickets.all') }}" class="underline hover:text-yellow-900">Bandeja de Entrada</a> para atender los tickets pendientes del campus.</p>
                        </div>
                    @else
                        <p class="mt-2 text-gray-600">Si tienes una incidencia en tu aula o laboratorio, usa el botón de "Mis Tickets" para reportarlo.</p>
                    @endif
                </div>
            </div>
</x-app-layout>