<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $activity->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700">
                    <p><strong>Descripción:</strong> {{ $activity->description }}</p>
                    <div class="space-y-2">
                        <p><strong>Duración:</strong> {{ $activity->duration_minutes }} minutos</p>
                        <p><strong>Costo:</strong> ${{ number_format($activity->price, 2) }} MXN</p>
                        <p><strong>Ubicación:</strong> {{ $activity->location }}</p>
                        <p><strong>Ciudad:</strong> {{ $activity->city }}, {{ $activity->state }}</p>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-800 mb-3">Horarios disponibles</h3>
                    @if ($activity->schedules->isEmpty())
                        <p class="text-gray-500">No hay horarios disponibles por el momento.</p>
                    @else
                        <ul class="divide-y divide-gray-200 border rounded-md">
                            @foreach ($activity->schedules as $schedule)
                                <li class="p-3 flex justify-between items-center text-sm">
                                    <span>{{ $schedule->start_at->format('d/m/Y H:i') }} - {{ $schedule->end_at->format('H:i') }}</span>
                                    <span class="text-gray-500">Cupos: {{ $schedule->capacity - $schedule->activeReservationsCount() }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('activities.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 rounded-md text-xs font-semibold uppercase tracking-widest text-gray-700 hover:bg-gray-300">
                        Volver
                    </a>
                    @auth
                        @if ($activity->schedules->isNotEmpty())
                            <a href="{{ route('reservations.create', $activity) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 rounded-md text-xs font-semibold uppercase tracking-widest text-white hover:bg-indigo-700">
                                Reservar clase
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 rounded-md text-xs font-semibold uppercase tracking-widest text-white hover:bg-indigo-700">
                            Inicia sesión para reservar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
