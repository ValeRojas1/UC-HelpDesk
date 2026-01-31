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
                            Complete los datos a continuación. Los márgenes han sido ampliados para mayor comodidad.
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
                                placeholder="Describa qué sucedió..." required>{{ old('description') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-10">
                            <div>
                                <label class="block text-yellow-300 font-bold text-sm uppercase mb-3 tracking-widest">Nivel de Urgencia</label>
                                <select name="priority" id="priority" 
                                    style="background-color: #320b5c; color: #ffffff; border: 1px solid #7e22ce; padding: 15px;"
                                    class="w-full rounded-lg shadow-inner cursor-pointer">
                                    <option value="low">🟢 Baja (Puede esperar)</option>
                                    <option value="medium" selected>🟡 Media (Afecta el trabajo)</option>
                                    <option value="high">🔴 Alta (Impide dar clase)</option>
                                </select>
                            </div>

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
</x-app-layout>