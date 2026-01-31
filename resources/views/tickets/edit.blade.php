<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Gestionar Incidencia #') . $ticket->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div style="background-color: #240046;" class="overflow-hidden shadow-xl sm:rounded-lg p-8">
                
                <div style="background-color: #4B0082; color: white;" class="mb-8 p-6 rounded-lg shadow-2xl border border-purple-500">
                    
                    <h3 class="text-2xl font-bold text-white mb-4 tracking-wide">{{ $ticket->title }}</h3>
                    
                    <div class="flex items-center text-sm p-3 rounded-md mb-6" style="background-color: rgba(0,0,0, 0.3);">
                        
                        <div class="mr-3 text-yellow-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>

                        <div>
                            <span class="font-bold uppercase tracking-wider text-xs" style="color: #FCD34D;">Reportado por:</span>
                            <div class="font-bold text-white text-lg leading-tight">{{ $ticket->user->name }}</div>
                            
                            <div class="mt-2 text-yellow-300 font-bold flex items-center">
                                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                UBICACIÓN: {{ $ticket->location ?? 'No especificada' }}
                            </div>
                            
                            <span class="text-gray-300 text-xs">{{ $ticket->created_at->format('d/m/Y - h:i A') }}</span>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <p class="font-bold text-yellow-400 mb-2 uppercase text-xs tracking-wider">Detalle de la falla:</p>
                        <div class="p-4 rounded bg-purple-900 bg-opacity-50 border border-purple-700 text-gray-100 text-lg leading-relaxed">
                            {{ $ticket->description }}
                        </div>
                    </div>

                    @if($ticket->attachment)
                        <div class="mt-6">
                            <p class="text-sm font-bold text-yellow-400 mb-2 uppercase">Evidencia Adjunta:</p>
                            <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank" class="inline-block hover:opacity-90 transition">
                                <img src="{{ asset('storage/' . $ticket->attachment) }}" alt="Evidencia" class="rounded-lg shadow-lg border-2 border-purple-400 max-h-80">
                            </a>
                        </div>
                    @endif
                </div>

                @if(auth()->user()->role === 'technician')
                
                    <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="bg-white bg-opacity-5 p-6 rounded-lg border border-purple-700">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="status" class="block text-white font-bold text-lg mb-2">Dictamen Técnico (Cambiar Estado)</label>
                            
                            <select name="status" id="status" 
                                style="background-color: #ffffff; color: #000000; border: 2px solid #F59E0B; height: 50px; font-size: 1rem;" 
                                class="block w-full rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500 cursor-pointer">
                                
                                <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>
                                    🔴 Abierto (Pendiente)
                                </option>
                                
                                <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>
                                    🟡 En Progreso (Atendiendo)
                                </option>
                                
                                <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>
                                    🟢 Cerrado (Solucionado)
                                </option>
                            </select>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('tickets.all') }}" class="text-gray-300 hover:text-white underline mr-6 font-medium">
                                Cancelar
                            </a>
                            
                            <button type="submit" 
                                style="background-color: #F59E0B; color: #000000;"
                                class="px-6 py-3 rounded-lg font-bold shadow-lg hover:bg-yellow-400 transition duration-150 transform hover:-translate-y-1">
                                GUARDAR CAMBIOS
                            </button>
                        </div>
                    </form>

                @else
                    <div class="flex justify-end mt-6">
                        <a href="{{ route('tickets.index') }}" 
                           style="background-color: #F59E0B; color: #000000;"
                           class="px-6 py-3 rounded-lg font-bold shadow-lg hover:bg-yellow-400 transition duration-150 transform hover:-translate-y-1">
                            ← Volver a Mis Tickets
                        </a>
                    </div>
                @endif
                </div>
        </div>
    </div>
</x-app-layout>