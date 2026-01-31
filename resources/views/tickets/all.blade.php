<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Bandeja de Entrada - Soporte TI') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div style="background-color: #240046; padding: 40px;" class="overflow-hidden shadow-2xl sm:rounded-lg">
                
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-3xl font-bold text-white tracking-wide">Tickets Pendientes</h3>
                    
                    <span style="border: 2px solid #ffffff; color: #ffffff; background-color: rgba(255, 255, 255, 0.1);" 
                          class="px-5 py-2 rounded-full font-bold text-sm tracking-wider">
                        TOTAL: {{ $tickets->count() }}
                    </span>
                </div>

                <div style="background-color: #4B0082; border: 1px solid #7e22ce;" class="rounded-xl shadow-lg overflow-hidden">
                    
                    @if($tickets->isEmpty())
                        <div class="p-10 text-center text-white">
                            <p class="text-xl font-bold">🎉 ¡Excelente trabajo! No hay tickets pendientes.</p>
                            <p class="text-purple-200 mt-2">La bandeja de entrada está vacía.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left">
                                
                                <thead style="background-color: #320b5c; color: #FCD34D;">
                                    <tr>
                                        <th class="px-6 py-5 font-extrabold uppercase tracking-wider text-sm">Solicitante</th>
                                        <th class="px-6 py-5 font-extrabold uppercase tracking-wider text-sm">Título</th>
                                        <th class="px-6 py-5 font-extrabold uppercase tracking-wider text-sm text-center">Estado</th>
                                        <th class="px-6 py-5 font-extrabold uppercase tracking-wider text-sm text-center">Prioridad</th>
                                        <th class="px-6 py-5 font-extrabold uppercase tracking-wider text-sm text-center">Acción</th>
                                    </tr>
                                </thead>
                                
                                <tbody class="divide-y divide-purple-600 text-white">
                                    @foreach($tickets as $ticket)
                                        <tr class="hover:bg-purple-700 transition duration-150">
                                            
                                            <td class="px-6 py-4 align-middle">
                                                <div class="font-bold text-white text-lg">{{ $ticket->user->name }}</div>
                                                <div class="text-xs text-purple-300">{{ $ticket->user->email }}</div>
                                            </td>

                                            <td class="px-6 py-4 font-medium align-middle">
                                                {{ $ticket->title }}
                                                <div class="text-xs text-purple-300 mt-1 flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                    {{ $ticket->location ?? 'Ubicación no especificada' }}
                                                </div>
                                            </td>

                                            <td class="px-6 py-4 text-center align-middle">
                                                @if($ticket->status === 'open')
                                                    <span style="background-color: #166534; color: #dcfce7; border: 1px solid #22c55e;" 
                                                          class="px-3 py-1 rounded-full text-xs font-bold shadow-sm inline-block min-w-[90px]">
                                                        ABIERTO
                                                    </span>
                                                @elseif($ticket->status === 'in_progress')
                                                    <span style="background-color: #854d0e; color: #fef3c7; border: 1px solid #eab308;" 
                                                          class="px-3 py-1 rounded-full text-xs font-bold shadow-sm inline-block min-w-[90px]">
                                                        EN PROGRESO
                                                    </span>
                                                @else
                                                    <span style="background-color: #991b1b; color: #fee2e2; border: 1px solid #ef4444;" 
                                                          class="px-3 py-1 rounded-full text-xs font-bold shadow-sm inline-block min-w-[90px]">
                                                        CERRADO
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-6 py-4 text-center align-middle">
                                                @if($ticket->priority === 'high')
                                                    <span class="text-red-400 font-bold uppercase text-xs flex items-center justify-center gap-1">🔴 Alta</span>
                                                @elseif($ticket->priority === 'medium')
                                                    <span class="text-yellow-400 font-bold uppercase text-xs flex items-center justify-center gap-1">🟡 Media</span>
                                                @else
                                                    <span class="text-green-400 font-bold uppercase text-xs flex items-center justify-center gap-1">🟢 Baja</span>
                                                @endif
                                            </td>

                                            <td class="px-6 py-4 text-center align-middle">
                                                <a href="{{ route('tickets.edit', $ticket) }}" 
                                                   style="background-color: #F59E0B; color: #000000;"
                                                   class="font-black py-2 px-6 rounded shadow-md transition transform hover:scale-110 hover:bg-yellow-400 text-xs tracking-wider inline-block">
                                                    ATENDER
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>