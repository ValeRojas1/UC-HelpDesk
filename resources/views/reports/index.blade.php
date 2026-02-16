<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard de Calidad y Auditoría') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- CONTENEDOR PRINCIPAL --}}
            <div style="background-color: #240046; padding: 40px;" class="overflow-hidden shadow-2xl sm:rounded-lg">
                
                {{-- Encabezado --}}
                <div class="mb-10 border-b border-purple-600 pb-4">
                    <h3 style="color: #FFFFFF !important;" class="text-3xl font-black tracking-wide uppercase">Métricas de Rendimiento</h3>
                </div>

                {{-- 1. TARJETAS KPI --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                    
                    {{-- Tarjeta 1: Total --}}
                    <div style="background-color: #4B0082; border: 1px solid #7e22ce;" class="rounded-xl shadow-lg p-8 flex flex-col items-center transition hover:scale-105 hover:bg-purple-800">
                        <div style="background-color: #6b21a8;" class="p-4 rounded-full mb-4 shadow-lg">
                             <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                        <p style="color: #FFFFFF !important;" class="text-sm font-bold uppercase tracking-widest mb-2">Total Incidencias</p>
                        <p style="color: #FFFFFF !important;" class="text-6xl font-black tracking-tight">{{ $totalTickets }}</p>
                    </div>

                    {{-- Tarjeta 2: Eficiencia --}}
                    <div style="background-color: #4B0082; border: 1px solid #7e22ce;" class="rounded-xl shadow-lg p-8 flex flex-col items-center transition hover:scale-105 hover:bg-purple-800">
                        <div style="background-color: #6b21a8;" class="p-4 rounded-full mb-4 shadow-lg">
                             <svg class="w-10 h-10 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <p style="color: #FFFFFF !important;" class="text-sm font-bold uppercase tracking-widest mb-2">Eficiencia de Cierre</p>
                        <p style="color: #FFFFFF !important;" class="text-6xl font-black tracking-tight">
                            {{ $totalTickets > 0 ? round(($cerrados / $totalTickets) * 100) : 0 }}<span style="color: #FFFFFF !important;" class="text-4xl">%</span>
                        </p>
                    </div>

                    {{-- Tarjeta 3: Satisfacción --}}
                    <div style="background-color: #4B0082; border: 2px solid #F59E0B;" class="rounded-xl shadow-xl p-8 flex flex-col items-center transition hover:scale-105 relative overflow-hidden">
                        <div style="background-color: #6b21a8;" class="p-4 rounded-full mb-4 shadow-lg z-10">
                            <svg class="w-10 h-10 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <p style="color: #FCD34D !important;" class="text-sm font-black uppercase tracking-widest mb-2 z-10">Satisfacción (CSAT)</p>
                        <p style="color: #FFFFFF !important;" class="text-6xl font-black tracking-tight z-10">
                            {{ number_format($promedioSatisfaccion, 1) }} <span style="color: #d1d5db !important;" class="text-3xl">/ 5</span>
                        </p>
                    </div>
                </div>

                {{-- 2. GRÁFICOS Y COMENTARIOS --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-12">
                    
                    {{-- Gráfico --}}
                    <div style="background-color: #4B0082; border: 1px solid #7e22ce;" class="rounded-xl shadow-lg p-8 flex flex-col items-center">
                        <h4 style="color: #FFFFFF !important;" class="font-black mb-6 text-lg tracking-wide uppercase border-b border-purple-600 pb-2 w-full text-center">
                            Distribución de Calificaciones
                        </h4>
                        <div class="w-full max-w-xs">
                            <canvas id="satisfactionChart"></canvas>
                        </div>
                    </div>

                    {{-- Feedback (AQUÍ ESTÁ LA CORRECCIÓN DE MÁRGENES) --}}
                    <div style="background-color: #4B0082; border: 1px solid #7e22ce;" class="rounded-xl shadow-lg overflow-hidden">
                        <div class="p-6 border-b border-purple-600" style="background-color: #320b5c;">
                            <h4 style="color: #FCD34D !important;" class="font-black text-lg tracking-wide flex items-center uppercase">
                                <svg style="color: #FCD34D !important;" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                                Últimos Comentarios
                            </h4>
                        </div>
                        
                        {{-- Aumentamos el espacio entre comentarios (space-y-6) --}}
                        <div class="p-6 space-y-6">
                            @forelse($comentarios as $comentario)
                                {{-- CORRECCIÓN: Padding aumentado a 30px y márgenes internos --}}
                                <div class="rounded-lg border-l-4 border-yellow-500 shadow-md" 
                                     style="background-color: #240046; padding: 30px;">
                                    
                                    {{-- Encabezado del Comentario (Nombre y Estrellas) --}}
                                    <div class="flex justify-between items-start mb-4">
                                        <span style="color: #FFFFFF !important;" class="font-black text-lg tracking-wide block">
                                            {{ $comentario->user->name }}
                                        </span>
                                        <span style="color: #FCD34D !important;" class="font-black text-lg tracking-wide block whitespace-nowrap ml-4">
                                            ⭐ {{ $comentario->rating }} / 5
                                        </span>
                                    </div>

                                    {{-- Texto del comentario con margen --}}
                                    <p style="color: #FFFFFF !important; line-height: 1.6;" class="font-medium italic text-sm mb-4">
                                        "{{ $comentario->feedback_comment }}"
                                    </p>

                                    {{-- Fecha alineada a la derecha --}}
                                    <div style="border-top: 1px solid #4c1d95; padding-top: 10px; margin-top: 10px;">
                                        <p style="color: #d8b4fe !important; text-align: right !important;" class="text-xs font-bold uppercase w-full block">
                                            {{ $comentario->created_at->format('d/m/Y') }}
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <p style="color: #FFFFFF !important;" class="text-center font-bold py-4">No hay feedback disponible.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- 3. TABLA DE RESUMEN --}}
                <div style="background-color: #4B0082; border: 1px solid #7e22ce;" class="rounded-xl shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left">
                            <thead style="background-color: #320b5c; color: #FCD34D;">
                                <tr>
                                    <th class="px-6 py-5 font-extrabold uppercase tracking-wider text-sm">Métrica de Calidad</th>
                                    <th class="px-6 py-5 font-extrabold uppercase tracking-wider text-sm text-center">Valor Actual</th>
                                    <th class="px-6 py-5 font-extrabold uppercase tracking-wider text-sm text-center">Estado Gestión</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-purple-600" style="color: #FFFFFF !important;">
                                <tr class="hover:bg-purple-700 transition duration-150">
                                    <td class="px-6 py-6 align-middle font-bold text-lg">Total Tickets Cerrados</td>
                                    <td class="px-6 py-6 align-middle text-center text-xl font-black">{{ $cerrados }}</td>
                                    <td class="px-6 py-6 align-middle text-center">
                                        <span style="background-color: #166534; color: #ffffff; border: 1px solid #22c55e;" 
                                              class="px-4 py-2 rounded-full text-xs font-black uppercase shadow-sm inline-block min-w-[120px]">
                                            ✅ ÓPTIMO
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-purple-700 transition duration-150">
                                    <td class="px-6 py-6 align-middle font-bold text-lg">Satisfacción Promedio</td>
                                    <td class="px-6 py-6 align-middle text-center text-xl font-black">
                                        {{ number_format($promedioSatisfaccion, 1) }}
                                    </td>
                                    <td class="px-6 py-6 align-middle text-center">
                                        @if($promedioSatisfaccion >= 4)
                                            <span style="background-color: #854d0e; color: #ffffff; border: 1px solid #eab308;" 
                                                  class="px-4 py-2 rounded-full text-xs font-black uppercase shadow-sm inline-block min-w-[120px]">
                                                ⭐ EXCELENTE
                                            </span>
                                        @else
                                            <span style="background-color: #991b1b; color: #ffffff; border: 1px solid #ef4444;" 
                                                  class="px-4 py-2 rounded-full text-xs font-black uppercase shadow-sm inline-block min-w-[120px]">
                                                ⚠️ MEJORAR
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr class="hover:bg-purple-700 transition duration-150">
                                    <td style="color: #fca5a5 !important;" class="px-6 py-6 align-middle font-bold text-lg">Alertas Críticas (1-2⭐)</td>
                                    <td style="color: #fca5a5 !important;" class="px-6 py-6 align-middle text-center text-xl font-black">{{ $comentariosNegativos }}</td>
                                    <td class="px-6 py-6 align-middle text-center">
                                        @if($comentariosNegativos > 0)
                                            <span style="background-color: #991b1b; color: #ffffff; border: 1px solid #ef4444;" 
                                                  class="px-4 py-2 rounded-full text-xs font-black uppercase shadow-sm inline-block min-w-[120px] animate-pulse">
                                                🚨 REVISAR
                                            </span>
                                        @else
                                            <span style="background-color: #166534; color: #ffffff; border: 1px solid #22c55e;" 
                                                  class="px-4 py-2 rounded-full text-xs font-black uppercase shadow-sm inline-block min-w-[120px]">
                                                ✔ CONFORME
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Script de Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Chart.defaults.color = '#ffffff'; 
            Chart.defaults.font.family = "ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif";
            Chart.defaults.font.weight = 'bold';

            const ctx = document.getElementById('satisfactionChart').getContext('2d');
            const chartData = @json($dataGrafico);
            const hasData = chartData.some(val => val > 0);
            
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Excelente', 'Bueno', 'Regular', 'Bajo'],
                    datasets: [{
                        data: hasData ? chartData : [1], 
                        backgroundColor: hasData ? ['#10B981', '#3B82F6', '#F59E0B', '#EF4444'] : ['#6B7280'],
                        borderColor: '#4B0082',
                        borderWidth: 3,
                        hoverOffset: 10
                    }]
                },
                options: { 
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom', labels: { padding: 20, font: { size: 12, weight: 'bold' }, color: '#ffffff' } },
                        tooltip: { backgroundColor: '#240046', titleColor: '#fff', bodyColor: '#fff', borderColor: '#F59E0B', borderWidth: 1 }
                    },
                    cutout: '70%'
                }
            });
        });
    </script>
</x-app-layout>