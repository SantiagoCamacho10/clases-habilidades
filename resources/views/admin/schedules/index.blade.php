<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Horarios — {{ $activity->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.alert')

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <a href="{{ route('admin.activities.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm">← Volver a actividades</a>
                    <a href="{{ route('admin.activities.schedules.create', $activity) }}" class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-indigo-700">+ Nuevo horario</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">Inicio</th>
                                <th class="px-4 py-2 text-left">Fin</th>
                                <th class="px-4 py-2 text-left">Cupos</th>
                                <th class="px-4 py-2 text-left">Disponible</th>
                                <th class="px-4 py-2 text-left">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($schedules as $schedule)
                                <tr>
                                    <td class="px-4 py-3">{{ $schedule->start_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3">{{ $schedule->end_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3">{{ $schedule->capacity }}</td>
                                    <td class="px-4 py-3">{{ $schedule->is_available ? 'Sí' : 'No' }}</td>
                                    <td class="px-4 py-3 space-x-2">
                                        <a href="{{ route('admin.activities.schedules.edit', [$activity, $schedule]) }}" class="text-indigo-600 hover:text-indigo-800">Editar</a>
                                        <form action="{{ route('admin.activities.schedules.destroy', [$activity, $schedule]) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar horario?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No hay horarios.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $schedules->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
