<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Rubros</h2>
            @can('rubros.create')
            <a href="{{ route('rubros.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Nuevo rubro</a>
            @endcan
        </div>
    </x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <x-flash-messages />
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left border-b">
                        <th class="py-2">Nombre</th><th class="py-2">Slug</th><th class="py-2">Activo</th><th class="py-2">Acciones</th>
                    </tr></thead>
                    <tbody>
                    @forelse($rubros as $rubro)
                        <tr class="border-b">
                            <td class="py-2">{{ $rubro->name }}</td>
                            <td class="py-2">{{ $rubro->slug }}</td>
                            <td class="py-2">{{ $rubro->is_active ? 'Sí' : 'No' }}</td>
                            <td class="py-2 flex gap-2">
                                @can('rubros.update')
                                <a class="text-indigo-600" href="{{ route('rubros.edit', $rubro) }}">Editar</a>
                                @endcan
                                @can('rubros.delete')
                                <form method="POST" action="{{ route('rubros.destroy', $rubro) }}" onsubmit="return confirm('¿Eliminar rubro?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600">Eliminar</button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td class="py-4" colspan="4">No hay rubros cargados.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $rubros->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
