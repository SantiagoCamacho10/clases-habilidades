<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar reserva #{{ $reservation->id }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="text-sm text-gray-600">
                    <p><strong>Usuario:</strong> {{ $reservation->user->name }} ({{ $reservation->user->email }})</p>
                    <p><strong>Actividad:</strong> {{ $reservation->activity->name }}</p>
                </div>

                <form method="POST" action="{{ route('admin.reservations.update', $reservation) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">Estado</label>
                        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option value="pending" @selected(old('status', $reservation->status) === 'pending')>Pendiente</option>
                            <option value="completed" @selected(old('status', $reservation->status) === 'completed')>Realizada</option>
                            <option value="cancelled" @selected(old('status', $reservation->status) === 'cancelled')>Cancelada</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div>
                        <label for="schedule_id" class="block text-sm font-medium text-gray-700">Horario</label>
                        <select id="schedule_id" name="schedule_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option value="{{ $reservation->schedule_id }}" @selected(true)>
                                Actual: {{ $reservation->schedule->start_at->format('d/m/Y H:i') }}
                            </option>
                            @foreach ($schedules as $schedule)
                                @if ($schedule->id !== $reservation->schedule_id)
                                    <option value="{{ $schedule->id }}" @selected(old('schedule_id') == $schedule->id)>
                                        {{ $schedule->start_at->format('d/m/Y H:i') }}
                                    </option>
                                @endif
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
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-indigo-700">Guardar</button>
                        <a href="{{ route('admin.reservations.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-xs font-semibold uppercase rounded-md hover:bg-gray-300">Volver</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
