<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Clases de Habilidades
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('activities.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label for="state" class="block text-sm font-medium text-gray-700">Estado</label>
                        <select id="state" name="state" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">Todos</option>
                            @foreach ($states as $state)
                                <option value="{{ $state }}" @selected(request('state') === $state)>{{ $state }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-700">Ciudad</label>
                        <select id="city" name="city" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">Todas</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                            Filtrar
                        </button>
                        <a href="{{ route('activities.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                            Limpiar
                        </a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($activities as $activity)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="h-32 bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center">
                            <span class="text-white text-lg font-bold px-4 text-center">{{ $activity->name }}</span>
                        </div>
                        <div class="p-6 space-y-3">
                            <p class="text-gray-600 text-sm line-clamp-3">{{ $activity->description }}</p>
                            <div class="text-sm text-gray-500 space-y-1">
                                <p><strong>Duración:</strong> {{ $activity->duration_minutes }} min</p>
                                <p><strong>Costo:</strong> ${{ number_format($activity->price, 2) }}</p>
                                <p><strong>Lugar:</strong> {{ $activity->city }}, {{ $activity->state }}</p>
                            </div>
                            <a href="{{ route('activities.show', $activity) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                                Ver detalle
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-6 shadow-sm sm:rounded-lg text-gray-600">
                        No hay actividades con los filtros seleccionados.
                    </div>
                @endforelse
            </div>

            <div>
                {{ $activities->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
