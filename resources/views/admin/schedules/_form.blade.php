<div class="space-y-4">
    <div>
        <label for="start_at" class="block text-sm font-medium text-gray-700">Inicio</label>
        <input type="datetime-local" id="start_at" name="start_at" value="{{ old('start_at', isset($schedule) ? $schedule->start_at->format('Y-m-d\TH:i') : '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        <x-input-error :messages="$errors->get('start_at')" class="mt-2" />
    </div>

    <div>
        <label for="end_at" class="block text-sm font-medium text-gray-700">Fin</label>
        <input type="datetime-local" id="end_at" name="end_at" value="{{ old('end_at', isset($schedule) ? $schedule->end_at->format('Y-m-d\TH:i') : '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        <x-input-error :messages="$errors->get('end_at')" class="mt-2" />
    </div>

    <div>
        <label for="capacity" class="block text-sm font-medium text-gray-700">Capacidad (cupos)</label>
        <input type="number" id="capacity" name="capacity" value="{{ old('capacity', $schedule->capacity ?? 8) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
    </div>

    <div class="flex items-center gap-2">
        <input type="checkbox" id="is_available" name="is_available" value="1" @checked(old('is_available', $schedule->is_available ?? true)) class="rounded border-gray-300">
        <label for="is_available" class="text-sm text-gray-700">Horario disponible para reservar</label>
    </div>
</div>
