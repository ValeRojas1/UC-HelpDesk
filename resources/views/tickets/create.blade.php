<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Reportar Nueva Incidencia') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div style="background-color: #240046; padding: 40px;" class="overflow-hidden shadow-2xl sm:rounded-lg">
                
                <div style="background-color: #4B0082; color: white; padding: 60px 100px; border: 1px solid #7e22ce;" class="rounded-xl shadow-lg">
                    
                    <div class="mb-12 border-b border-purple-400 pb-6">
                        <h2 class="text-3xl font-bold text-white mb-2 tracking-wide">Formulario de Solicitud</h2>
                        <p class="text-purple-200 text-sm">
                            Complete los datos a continuación. El sistema sugerirá la prioridad automáticamente.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-8 p-4 bg-red-900 border-l-4 border-red-500 text-white rounded">
                            <ul class="list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-8">
                            <label class="block text-yellow-300 font-bold text-sm uppercase mb-3 tracking-widest">Título del Problema</label>
                            <input type="text" name="title" 
                                style="background-color: #320b5c; color: #ffffff; border: 1px solid #7e22ce; padding: 18px;"
                                class="w-full rounded-lg shadow-inner focus:ring-2 focus:ring-yellow-400 placeholder-purple-300"
                                placeholder="Ej: Proyector no enciende en aula..." 
                                required value="{{ old('title') }}">
                        </div>

                        <div class="mb-8">
                            <label class="block text-yellow-300 font-bold text-sm uppercase mb-3 tracking-widest">Ubicación Exacta</label>
                            <input type="text" name="location" 
                                style="background-color: #320b5c; color: #ffffff; border: 1px solid #7e22ce; padding: 18px;"
                                class="w-full rounded-lg shadow-inner focus:ring-2 focus:ring-yellow-400 placeholder-purple-300"
                                placeholder="Ej: Pabellón G, Aula 304, Piso 3" 
                                required value="{{ old('location') }}">
                        </div>

                        <div class="mb-8">
                            <label class="block text-yellow-300 font-bold text-sm uppercase mb-3 tracking-widest">Descripción Detallada</label>
                            <textarea name="description" rows="5" 
                                style="background-color: #320b5c; color: #ffffff; border: 1px solid #7e22ce; padding: 18px;"
                                class="w-full rounded-lg shadow-inner focus:ring-2 focus:ring-yellow-400 placeholder-purple-300"
                                placeholder="Describa qué sucedió... (Al terminar, la IA analizará la gravedad)" required>{{ old('description') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-10">
                            
                            {{-- BLOQUE MODIFICADO PARA AUTOMATIZACIÓN --}}
                            <div>
                                <div class="flex justify-between items-center mb-3">
                                    <label class="block text-yellow-300 font-bold text-sm uppercase tracking-widest">
                                        Nivel de Urgencia
                                    </label>
                                    
                                    {{-- Indicador de Carga (Se muestra solo cuando trabaja la IA) --}}
                                    <span id="aiStatus" class="text-xs text-purple-300 italic hidden flex items-center gap-2 bg-purple-900 px-3 py-1 rounded-full border border-purple-500">
                                        <svg class="animate-spin h-3 w-3 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Analizando con IA...
                                    </span>
                                </div>

                                <select name="priority" id="priority" 
                                    style="background-color: #320b5c; color: #ffffff; border: 1px solid #7e22ce; padding: 15px;"
                                    class="w-full rounded-lg shadow-inner cursor-pointer transition-all duration-500 focus:ring-2 focus:ring-yellow-400">
                                    <option value="low">🟢 Baja (Puede esperar)</option>
                                    <option value="medium" selected>🟡 Media (Afecta el trabajo)</option>
                                    <option value="high">🔴 Alta (Impide dar clase)</option>
                                </select>
                                
                                {{-- Mensaje de Feedback --}}
                                <p id="aiFeedback" class="text-xs text-green-400 mt-2 hidden font-bold flex items-center gap-1">
                                    <span>✨</span> <span id="aiFeedbackText"></span>
                                </p>
                            </div>
                            {{-- FIN BLOQUE MODIFICADO --}}

                            <div>
                                <label class="block text-yellow-300 font-bold text-sm uppercase mb-3 tracking-widest">Evidencia (Opcional)</label>
                                <input type="file" name="attachment" 
                                    style="background-color: #320b5c; color: #ffffff; border: 1px solid #7e22ce;"
                                    class="block w-full text-sm rounded-lg cursor-pointer file:mr-4 file:py-3 file:px-6 file:bg-yellow-500 file:text-black file:font-bold">
                            </div>
                        </div>

                        <div class="flex items-center justify-end pt-10 border-t border-purple-500 mt-10">
                            
                            <a href="{{ route('dashboard') }}" class="text-purple-300 hover:text-white underline font-medium text-xl">
                                Cancelar Operación
                            </a>
                            
                            <button type="submit" 
                                style="background-color: #F59E0B; color: #000000; padding: 18px 50px; margin-left: 80px;" 
                                class="rounded-lg font-black text-xl shadow-2xl hover:bg-yellow-400 transition transform hover:-translate-y-1">
                                ENVIAR SOLICITUD
                            </button>
                            
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT AUTOMATIZADO --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Referencias a los campos
            const descriptionField = document.querySelector('textarea[name="description"]');
            
            // Evento BLUR: Se activa cuando el usuario sale del campo descripción
            descriptionField.addEventListener('blur', function() {
                suggestPriorityWithAI();
            });
        });

        async function suggestPriorityWithAI() {
            // 1. Obtener datos
            const title = document.querySelector('input[name="title"]').value;
            const description = document.querySelector('textarea[name="description"]').value;
            const statusLabel = document.getElementById('aiStatus');
            const feedback = document.getElementById('aiFeedback');
            const feedbackText = document.getElementById('aiFeedbackText');
            const select = document.getElementById('priority');

            // 2. Validación: No molestar a la IA si hay muy poco texto
            if (title.length < 4 || description.length < 5) {
                return; 
            }

            // 3. Mostrar estado "Cargando"
            statusLabel.classList.remove('hidden'); 
            feedback.classList.add('hidden'); 

            try {
                // 4. Petición al servidor
                const response = await fetch("{{ route('tickets.analyze') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ title, description })
                });

                if (!response.ok) throw new Error('Error en análisis');

                const data = await response.json();

                // 5. Aplicar cambios si hay respuesta
                if (data.priority) {
                    // Cambiamos el valor del select
                    select.value = data.priority;
                    
                    // Efecto visual de "Flash Dorado" para que el usuario note el cambio
                    select.style.borderColor = "#F59E0B"; 
                    select.style.boxShadow = "0 0 20px rgba(245, 158, 11, 0.6)";
                    select.style.transition = "all 0.5s ease";
                    
                    // Texto de confirmación
                    feedbackText.innerHTML = "Prioridad ajustada a <b>" + data.priority.toUpperCase() + "</b> por la IA.";
                    feedback.classList.remove('hidden');

                    // Quitar el brillo después de 3 segundos
                    setTimeout(() => {
                        select.style.borderColor = "#7e22ce";
                        select.style.boxShadow = "none";
                    }, 3000);
                }

            } catch (error) {
                console.error("La IA no pudo procesar la solicitud:", error);
            } finally {
                // Ocultar spinner siempre
                statusLabel.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>