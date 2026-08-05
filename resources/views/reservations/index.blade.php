<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mis Reservas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <p class="text-gray-600">Consulta tus reservas pendientes. Puedes <strong>modificar</strong> la fecha o <strong>cancelar</strong> una reserva. Para dar de alta una nueva, usa el botón de la derecha.</p>
                        <a href="{{ route('activities.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold whitespace-nowrap ms-4">+ Nueva reserva</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left">Actividad</th>
                                    <th class="px-4 py-2 text-left">Fecha y hora</th>
                                    <th class="px-4 py-2 text-left">Estado</th>
                                    <th class="px-4 py-2 text-left">Notas</th>
                                    <th class="px-4 py-2 text-left">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($reservations as $reservation)
                                    <tr>
                                        <td class="px-4 py-3">{{ $reservation->activity->name }}</td>
                                        <td class="px-4 py-3">{{ $reservation->schedule->start_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $reservation->statusBadgeClasses() }}">
                                                {{ $reservation->statusLabel() }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">{{ $reservation->notes ?? '—' }}</td>
                                        <td class="px-4 py-3 space-x-2">
                                            <a href="{{ route('reservations.edit', $reservation) }}" class="text-indigo-600 hover:text-indigo-800">Editar</a>
                                            <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" class="inline" onsubmit="return confirm('¿Cancelar esta reserva?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800">Cancelar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No tienes reservas activas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
