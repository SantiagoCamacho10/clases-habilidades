<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar reserva: {{ $reservation->activity->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('reservations.update', $reservation) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="schedule_id" class="block text-sm font-medium text-gray-700">Reprogramar horario</label>
                        <select id="schedule_id" name="schedule_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            @foreach ($schedules as $schedule)
                                @php
                                    $cupos = $schedule->availableSpots($reservation);
                                @endphp
                                <option value="{{ $schedule->id }}" @selected(old('schedule_id', $reservation->schedule_id) == $schedule->id)>
                                    {{ $schedule->start_at->format('d/m/Y H:i') }} — {{ $cupos }} {{ $cupos === 1 ? 'cupo disponible' : 'cupos disponibles' }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('schedule_id')" class="mt-2" />
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700">Notas</label>
                        <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('notes', $reservation->notes) }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 rounded-md text-xs font-semibold uppercase tracking-widest text-white hover:bg-indigo-700">
                            Guardar cambios
                        </button>
                        <a href="{{ route('reservations.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 rounded-md text-xs font-semibold uppercase tracking-widest text-gray-700 hover:bg-gray-300">
                            Volver
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
