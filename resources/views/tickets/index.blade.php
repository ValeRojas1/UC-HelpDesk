<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mis Tickets de Soporte') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div style="background-color: #240046; padding: 40px;" class="overflow-hidden shadow-2xl sm:rounded-lg">
                
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-3xl font-bold text-white tracking-wide">Historial de Incidencias</h3>
                    
                    <a href="{{ route('tickets.create') }}" 
                       style="background-color: #F59E0B; color: #000000;"
                       class="px-6 py-3 rounded-lg font-bold shadow-lg hover:bg-yellow-400 transition transform hover:-translate-y-1 flex items-center">
                        
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path>
                        </svg>
                        
                        Nuevo Ticket
                    </a>
                </div>

                <div style="background-color: #4B0082; border: 1px solid #7e22ce;" class="rounded-xl shadow-lg overflow-hidden">
                    
                    @if($tickets->isEmpty())
                        <div class="p-10 text-center text-white">
                            <svg class="w-16 h-16 mx-auto text-purple-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            <p class="text-xl font-bold">Aún no tienes tickets reportados.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left">
                                <thead style="background-color: #320b5c; color: #FCD34D;">
                                    <tr>
                                        <th class="px-6 py-5 font-extrabold uppercase tracking-wider text-sm">Título</th>
                                        <th class="px-6 py-5 font-extrabold uppercase tracking-wider text-sm text-center">Estado</th>
                                        <th class="px-6 py-5 font-extrabold uppercase tracking-wider text-sm text-center">Prioridad</th>
                                        <th class="px-6 py-5 font-extrabold uppercase tracking-wider text-sm text-center">Fecha</th>
                                        <th class="px-6 py-5 font-extrabold uppercase tracking-wider text-sm text-center">Acciones</th>
                                    </tr>
                                </thead>
                                
                                <tbody class="divide-y divide-purple-600 text-white">
                                    @foreach($tickets as $ticket)
                                        <tr class="hover:bg-purple-700 transition duration-150">
                                            
                                            <td class="px-6 py-4 font-medium align-middle">
                                                <div class="text-lg">{{ $ticket->title }}</div>
                                                <div class="text-xs text-purple-300 flex items-center mt-1">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                    {{ $ticket->location ?? 'No especificada' }}
                                                </div>
                                            </td>

                                            <td class="px-6 py-4 text-center align-middle">
                                                @if($ticket->status === 'open')
                                                    <span style="background-color: #166534; color: #dcfce7; border: 1px solid #22c55e;" 
                                                          class="px-4 py-1 rounded-full text-xs font-bold shadow-sm inline-block min-w-[100px]">
                                                        ABIERTO
                                                    </span>
                                                @elseif($ticket->status === 'in_progress')
                                                    <span style="background-color: #854d0e; color: #fef3c7; border: 1px solid #eab308;" 
                                                          class="px-4 py-1 rounded-full text-xs font-bold shadow-sm inline-block min-w-[100px]">
                                                        EN PROGRESO
                                                    </span>
                                                @else
                                                    <span style="background-color: #991b1b; color: #fee2e2; border: 1px solid #ef4444;" 
                                                          class="px-4 py-1 rounded-full text-xs font-bold shadow-sm inline-block min-w-[100px]">
                                                        CERRADO
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-6 py-4 text-center align-middle">
                                                @if($ticket->priority === 'high')
                                                    <span class="text-red-400 font-bold uppercase text-xs flex items-center justify-center gap-1">
                                                        🔴 Alta
                                                    </span>
                                                @elseif($ticket->priority === 'medium')
                                                    <span class="text-yellow-400 font-bold uppercase text-xs flex items-center justify-center gap-1">
                                                        🟡 Media
                                                    </span>
                                                @else
                                                    <span class="text-green-400 font-bold uppercase text-xs flex items-center justify-center gap-1">
                                                        🟢 Baja
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-6 py-4 text-center text-sm text-purple-200 align-middle">
                                                {{ $ticket->created_at->format('d/m/Y') }} <br>
                                                <span class="text-xs text-purple-400">{{ $ticket->created_at->format('h:i A') }}</span>
                                            </td>

                                            <td class="px-6 py-4 text-center align-middle">
                                                <a href="{{ route('tickets.edit', $ticket) }}" 
                                                   class="text-cyan-300 hover:text-white font-bold underline decoration-2 underline-offset-4 transition">
                                                    VER DETALLES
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