<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm text-slate-500">Catálogo</p>
                <h1 class="mt-1 text-xl font-semibold text-slate-950">Productos</h1>
            </div>
            @can('products.create')
            <a href="{{ route('products.create') }}" class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800">Nuevo producto</a>
            @endcan
        </div>
    </x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <x-flash-messages />
                <form method="GET" class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-end sm:p-5">
                    <div class="sm:min-w-72">
                        <label class="block text-sm font-medium text-slate-700">Buscar</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nombre o código de barras" class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-slate-500 focus:ring-slate-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Rubro</label>
                        <select name="rubro_id" class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm sm:w-48 focus:border-slate-500 focus:ring-slate-500">
                            <option value="">Todos</option>
                            @foreach($rubros as $rubro)
                                <option value="{{ $rubro->id }}" @selected(request('rubro_id') == $rubro->id)>{{ $rubro->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Filtrar</button>
                </form>
                <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead><tr class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <th class="px-5 py-3">Nombre</th><th class="px-5 py-3">Código barras</th><th class="px-5 py-3">Rubro</th><th class="px-5 py-3">Precio</th><th class="px-5 py-3">Estado</th><th class="px-5 py-3 text-right">Acciones</th>
                    </tr></thead>
                    <tbody>
                    @forelse($products as $product)
                        <tr class="border-b border-slate-100 transition hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-medium text-slate-900">{{ $product->name }}</td>
                            <td class="px-5 py-4 text-slate-500">{{ $product->barcode ?: '-' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $product->rubro?->name }}</td>
                            <td class="px-5 py-4 font-medium text-slate-900">${{ number_format($product->price, 2, ',', '.') }}</td>
                            <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $product->is_active ? 'Activo' : 'Inactivo' }}</span></td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-3">
                                @can('products.update')
                                <a class="font-medium text-slate-700 hover:text-slate-950" href="{{ route('products.edit', $product) }}">Editar</a>
                                @endcan
                                @can('products.delete')
                                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('¿Eliminar producto?')">
                                    @csrf @method('DELETE')
                                    <button class="font-medium text-red-600 hover:text-red-700">Eliminar</button>
                                </form>
                                @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="py-4" colspan="6">No hay productos cargados.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                </div>
                <div class="border-t border-slate-100 px-5 py-4">{{ $products->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
