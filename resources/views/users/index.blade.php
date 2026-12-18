<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Usuarios</h2>
            <a href="{{ route('users.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Nuevo usuario</a>
        </div>
    </x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-sm sm:rounded-lg p-6">
        <x-flash-messages />
        <table class="min-w-full text-sm">
            <thead><tr class="text-left border-b"><th class="py-2">Nombre</th><th class="py-2">Email</th><th class="py-2">Rol</th><th class="py-2">Acciones</th></tr></thead>
            <tbody>
            @foreach($users as $user)
                <tr class="border-b">
                    <td class="py-2">{{ $user->name }}</td>
                    <td class="py-2">{{ $user->email }}</td>
                    <td class="py-2">{{ $user->roles->pluck('name')->join(', ') }}</td>
                    <td class="py-2 flex gap-2">
                        <a class="text-indigo-600" href="{{ route('users.edit', $user) }}">Editar</a>
                        <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('¿Eliminar usuario?')">@csrf @method('DELETE')<button class="text-red-600">Eliminar</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $users->links() }}</div>
    </div></div></div>
</x-app-layout>
