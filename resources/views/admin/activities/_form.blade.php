<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nombre</label>
        <input type="text" id="name" name="name" value="{{ old('name', $activity->name ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">Descripción</label>
        <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>{{ old('description', $activity->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="duration_minutes" class="block text-sm font-medium text-gray-700">Duración (minutos)</label>
            <input type="number" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', $activity->duration_minutes ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            <x-input-error :messages="$errors->get('duration_minutes')" class="mt-2" />
        </div>
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700">Precio (MXN)</label>
            <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $activity->price ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            <x-input-error :messages="$errors->get('price')" class="mt-2" />
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="state" class="block text-sm font-medium text-gray-700">Estado</label>
            <input type="text" id="state" name="state" value="{{ old('state', $activity->state ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            <x-input-error :messages="$errors->get('state')" class="mt-2" />
        </div>
        <div>
            <label for="city" class="block text-sm font-medium text-gray-700">Ciudad</label>
            <input type="text" id="city" name="city" value="{{ old('city', $activity->city ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            <x-input-error :messages="$errors->get('city')" class="mt-2" />
        </div>
    </div>

    <div>
        <label for="location" class="block text-sm font-medium text-gray-700">Lugar / Dirección</label>
        <input type="text" id="location" name="location" value="{{ old('location', $activity->location ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        <x-input-error :messages="$errors->get('location')" class="mt-2" />
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-gray-700">Imagen (identificador)</label>
        <input type="text" id="image" name="image" value="{{ old('image', $activity->image ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        <x-input-error :messages="$errors->get('image')" class="mt-2" />
    </div>
</div>
