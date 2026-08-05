<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Administración — Actividades</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.alert')

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <p class="text-gray-600">Gestiona las clases disponibles para reservar.</p>
                    <a href="{{ route('admin.activities.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-indigo-700">+ Nueva actividad</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">Nombre</th>
                                <th class="px-4 py-2 text-left">Ciudad</th>
                                <th class="px-4 py-2 text-left">Precio</th>
                                <th class="px-4 py-2 text-left">Horarios</th>
                                <th class="px-4 py-2 text-left">Reservas</th>
                                <th class="px-4 py-2 text-left">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($activities as $activity)
                                <tr>
                                    <td class="px-4 py-3">{{ $activity->name }}</td>
                                    <td class="px-4 py-3">{{ $activity->city }}, {{ $activity->state }}</td>
                                    <td class="px-4 py-3">${{ number_format($activity->price, 2) }}</td>
                                    <td class="px-4 py-3">{{ $activity->schedules_count }}</td>
                                    <td class="px-4 py-3">{{ $activity->reservations_count }}</td>
                                    <td class="px-4 py-3 space-x-2">
                                        <a href="{{ route('admin.activities.schedules.index', $activity) }}" class="text-indigo-600 hover:text-indigo-800">Horarios</a>
                                        <a href="{{ route('admin.activities.edit', $activity) }}" class="text-indigo-600 hover:text-indigo-800">Editar</a>
                                        <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar esta actividad?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">No hay actividades.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $activities->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
