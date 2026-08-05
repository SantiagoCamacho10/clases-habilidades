<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Administración — Reservas</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('admin.partials.alert')

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex gap-4 mb-4 items-end">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">Estado</label>
                        <select id="status" name="status" class="mt-1 rounded-md border-gray-300 shadow-sm">
                            <option value="">Todos</option>
                            <option value="pending" @selected(request('status') === 'pending')>Pendiente</option>
                            <option value="completed" @selected(request('status') === 'completed')>Realizada</option>
                            <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelada</option>
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-indigo-700">Filtrar</button>
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left">Usuario</th>
                                <th class="px-4 py-2 text-left">Actividad</th>
                                <th class="px-4 py-2 text-left">Fecha</th>
                                <th class="px-4 py-2 text-left">Estado</th>
                                <th class="px-4 py-2 text-left">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($reservations as $reservation)
                                <tr>
                                    <td class="px-4 py-3">{{ $reservation->user->name }}</td>
                                    <td class="px-4 py-3">{{ $reservation->activity->name }}</td>
                                    <td class="px-4 py-3">{{ $reservation->schedule->start_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3">{{ $reservation->statusLabel() }}</td>
                                    <td class="px-4 py-3 space-x-2">
                                        <a href="{{ route('admin.reservations.edit', $reservation) }}" class="text-indigo-600 hover:text-indigo-800">Editar</a>
                                        @if ($reservation->status !== 'cancelled')
                                            <form action="{{ route('admin.reservations.destroy', $reservation) }}" method="POST" class="inline" onsubmit="return confirm('¿Cancelar reserva?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800">Cancelar</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No hay reservas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $reservations->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
