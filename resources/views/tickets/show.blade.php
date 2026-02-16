<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detalle del Ticket #') . $ticket->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div style="background-color: #240046;" class="overflow-hidden shadow-xl sm:rounded-lg p-8">
                
                {{-- Bloque Principal --}}
                <div style="background-color: #4B0082; color: white;" class="mb-8 p-6 rounded-lg shadow-2xl border border-purple-500">
                    
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-2xl font-bold text-white tracking-wide">{{ $ticket->title }}</h3>
                        
                        {{-- TRADUCCIÓN DE PRIORIDAD --}}
                        <span class="px-4 py-1 rounded-full text-xs font-extrabold shadow-sm 
                            {{ $ticket->priority === 'high' ? 'bg-red-500 text-white' : 'bg-yellow-500 text-black' }}">
                            @if($ticket->priority === 'high') ALTA 
                            @elseif($ticket->priority === 'medium') MEDIA 
                            @else BAJA @endif
                        </span>
                    </div>
                    
                    <div class="flex items-center text-sm p-4 rounded-md mb-6" style="background-color: rgba(0,0,0, 0.3);">
                        <div class="mr-4 text-yellow-400">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>

                        <div>
                            <span class="font-bold uppercase tracking-wider text-xs" style="color: #FCD34D;">Reportado por:</span>
                            <div class="font-bold text-white text-lg leading-tight">{{ $ticket->user->name }}</div>
                            
                            <div class="mt-2 text-yellow-300 font-bold flex items-center">
                                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                UBICACIÓN: {{ $ticket->location ?? 'No especificada' }}
                            </div>
                            
                            {{-- TRADUCCIÓN DE ESTADO --}}
                            <div class="text-gray-300 text-xs mt-1">Estado: 
                                <span class="uppercase font-bold text-white">
                                    @if($ticket->status === 'open') ABIERTO
                                    @elseif($ticket->status === 'in_progress') EN PROGRESO
                                    @else CERRADO @endif
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <p class="font-bold text-yellow-400 mb-2 uppercase text-xs tracking-wider">Detalle de la falla:</p>
                        <div class="p-4 rounded bg-purple-900 bg-opacity-50 border border-purple-700 text-gray-100 text-lg leading-relaxed italic">
                            "{{ $ticket->description }}"
                        </div>
                    </div>
                </div>

                {{-- Bloque de Calificación (Solo aparece si está cerrado y NO ha sido calificado) --}}
                @if($ticket->status === 'closed' && is_null($ticket->rating) && auth()->id() === $ticket->user_id)
                    <div class="mt-8 p-6 bg-white bg-opacity-5 rounded-lg border-2 border-yellow-500 shadow-inner">
                        <h4 class="text-xl font-bold text-white mb-4 flex items-center">
                            <span class="mr-2 text-yellow-400">⭐</span> ¿Cómo calificarías la atención recibida?
                        </h4>
                        
                        <form action="{{ route('tickets.rate', $ticket) }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-xs font-bold text-purple-300 uppercase mb-2">Puntuación</label>
                                    <select name="rating" required class="w-full rounded-lg bg-gray-100 text-gray-900 border-2 border-purple-400 p-3 font-bold focus:ring-yellow-500">
                                        <option value="5">⭐⭐⭐⭐⭐ (Excelente)</option>
                                        <option value="4">⭐⭐⭐⭐ (Muy Bueno)</option>
                                        <option value="3">⭐⭐⭐ (Bueno)</option>
                                        <option value="2">⭐⭐ (Regular)</option>
                                        <option value="1">⭐ (Malo)</option>
                                    </select>
                                </div>
                            </div>

                            <label class="block text-xs font-bold text-purple-300 uppercase mb-2">Comentario sobre la solución</label>
                            <textarea name="feedback_comment" rows="3" 
                                      style="background-color: #ffffff !important; color: #000000 !important;"
                                      class="w-full rounded-lg p-3 border-2 border-purple-400 mb-4"
                                      placeholder="Escriba aquí sus observaciones..."></textarea>
                            
                            <div class="flex justify-end">
                                <button type="submit" style="background-color: #F59E0B;" 
                                        class="px-8 py-3 rounded-lg font-bold text-black shadow-lg hover:bg-yellow-400 transition transform hover:-translate-y-1">
                                    ENVIAR CALIFICACIÓN
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                {{-- Botones de Acción --}}
                <div class="flex justify-between items-center mt-8 pt-6 border-t border-purple-700">
                    <a href="{{ route('tickets.index') }}" class="text-purple-300 hover:text-white font-bold flex items-center transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Volver a Mis Tickets
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>