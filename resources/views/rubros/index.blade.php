<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div><p class="text-sm text-slate-500">Clasificación</p><h1 class="mt-1 text-xl font-semibold text-slate-950">Rubros</h1></div>
            @can('rubros.create')
            <a href="{{ route('rubros.create') }}" class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Nuevo rubro</a>
            @endcan
        </div>
    </x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <x-flash-messages />
                <div class="overflow-x-auto"><table class="min-w-full text-sm">
                    <thead><tr class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <th class="px-5 py-3">Nombre</th><th class="px-5 py-3">Slug</th><th class="px-5 py-3">Estado</th><th class="px-5 py-3 text-right">Acciones</th>
                    </tr></thead>
                    <tbody>
                    @forelse($rubros as $rubro)
                        <tr class="border-b border-slate-100 hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-medium text-slate-900">{{ $rubro->name }}</td>
                            <td class="px-5 py-4 text-slate-500">{{ $rubro->slug }}</td>
                            <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $rubro->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $rubro->is_active ? 'Activo' : 'Inactivo' }}</span></td>
                            <td class="px-5 py-4"><div class="flex justify-end gap-3">
                                @can('rubros.update')
                                <a class="text-indigo-600" href="{{ route('rubros.edit', $rubro) }}">Editar</a>
                                @endcan
                                @can('rubros.delete')
                                <form method="POST" action="{{ route('rubros.destroy', $rubro) }}" onsubmit="return confirm('¿Eliminar rubro?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600">Eliminar</button>
                                </form>
                                @endcan
                            </div></td>
                        </tr>
                    @empty
                        <tr><td class="py-4" colspan="4">No hay rubros cargados.</td></tr>
                    @endforelse
                    </tbody>
                </table></div>
                <div class="border-t border-slate-100 px-5 py-4">{{ $rubros->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
