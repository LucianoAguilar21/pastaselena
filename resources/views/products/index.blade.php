<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Productos</h2>
            @can('products.create')
            <a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Nuevo producto</a>
            @endcan
        </div>
    </x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <x-flash-messages />
                <form method="GET" class="mb-4 flex flex-wrap gap-2 items-end">
                    <div>
                        <label class="block text-sm text-gray-700">Buscar (nombre o código de barras)</label>
                        <input type="text" name="search" value="{{ request('search') }}" class="border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700">Rubro</label>
                        <select name="rubro_id" class="border-gray-300 rounded-md shadow-sm">
                            <option value="">Todos</option>
                            @foreach($rubros as $rubro)
                                <option value="{{ $rubro->id }}" @selected(request('rubro_id') == $rubro->id)>{{ $rubro->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="px-4 py-2 bg-gray-200 rounded-md text-sm">Filtrar</button>
                </form>
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left border-b">
                        <th class="py-2">Nombre</th><th class="py-2">Código barras</th><th class="py-2">Rubro</th><th class="py-2">Precio</th><th class="py-2">Activo</th><th class="py-2">Acciones</th>
                    </tr></thead>
                    <tbody>
                    @forelse($products as $product)
                        <tr class="border-b">
                            <td class="py-2">{{ $product->name }}</td>
                            <td class="py-2">{{ $product->barcode ?: '-' }}</td>
                            <td class="py-2">{{ $product->rubro?->name }}</td>
                            <td class="py-2">${{ number_format($product->price, 2, ',', '.') }}</td>
                            <td class="py-2">{{ $product->is_active ? 'Sí' : 'No' }}</td>
                            <td class="py-2 flex gap-2">
                                @can('products.update')
                                <a class="text-indigo-600" href="{{ route('products.edit', $product) }}">Editar</a>
                                @endcan
                                @can('products.delete')
                                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('¿Eliminar producto?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600">Eliminar</button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td class="py-4" colspan="6">No hay productos cargados.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $products->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
