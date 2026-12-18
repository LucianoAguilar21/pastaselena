<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Clientes</h2>
            @can('clients.create')
            <a href="{{ route('clients.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Nuevo cliente</a>
            @endcan
        </div>
    </x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-sm sm:rounded-lg p-6">
        <x-flash-messages />
        <form method="GET" class="mb-4 flex gap-2 items-end">
            <div><label class="block text-sm text-gray-700">Buscar (nombre/teléfono)</label>
                <input type="text" name="search" value="{{ request('search') }}" class="border-gray-300 rounded-md shadow-sm"></div>
            <button class="px-4 py-2 bg-gray-200 rounded-md text-sm">Buscar</button>
        </form>
        <table class="min-w-full text-sm">
            <thead><tr class="text-left border-b"><th class="py-2">Nombre</th><th class="py-2">Teléfono</th><th class="py-2">Dirección</th><th class="py-2">Acciones</th></tr></thead>
            <tbody>
            @forelse($clients as $client)
                <tr class="border-b">
                    <td class="py-2">{{ $client->name }}</td>
                    <td class="py-2">{{ $client->phone }}</td>
                    <td class="py-2">{{ $client->address }}</td>
                    <td class="py-2 flex gap-2">
                        @can('clients.update')<a class="text-indigo-600" href="{{ route('clients.edit', $client) }}">Editar</a>@endcan
                        @can('clients.delete')
                        <form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('¿Eliminar cliente?')">@csrf @method('DELETE')<button class="text-red-600">Eliminar</button></form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td class="py-4" colspan="4">No hay clientes cargados.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $clients->links() }}</div>
    </div></div></div>
</x-app-layout>
