<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div><p class="text-sm text-slate-500">Directorio</p><h1 class="mt-1 text-xl font-semibold text-slate-950">Clientes</h1></div>
            @can('clients.create')
            <a href="{{ route('clients.create') }}" class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Nuevo cliente</a>
            @endcan
        </div>
    </x-slot>
    <div class="py-8"><div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"><div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <x-flash-messages />
        <form method="GET" class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-end sm:p-5">
            <div class="sm:min-w-72"><label class="block text-sm font-medium text-slate-700">Buscar</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nombre o teléfono" class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-slate-500 focus:ring-slate-500"></div>
            <button class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Buscar</button>
        </form>
        <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead><tr class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500"><th class="px-5 py-3">Nombre</th><th class="px-5 py-3">Teléfono</th><th class="px-5 py-3">Dirección</th><th class="px-5 py-3 text-right">Acciones</th></tr></thead>
            <tbody>
            @forelse($clients as $client)
                <tr class="border-b border-slate-100 hover:bg-slate-50/70">
                    <td class="px-5 py-4 font-medium text-slate-900">{{ $client->name }}</td>
                    <td class="px-5 py-4 text-slate-600">{{ $client->phone }}</td>
                    <td class="px-5 py-4 text-slate-600">{{ $client->address }}</td>
                    <td class="px-5 py-4"><div class="flex justify-end gap-3">
                        @can('clients.update')<a class="text-indigo-600" href="{{ route('clients.edit', $client) }}">Editar</a>@endcan
                        @can('clients.delete')
                        <form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('¿Eliminar cliente?')">@csrf @method('DELETE')<button class="text-red-600">Eliminar</button></form>
                        @endcan
                    </div></td>
                </tr>
            @empty
                <tr><td class="py-4" colspan="4">No hay clientes cargados.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $clients->links() }}</div>
    </div></div></div>
</x-app-layout>
