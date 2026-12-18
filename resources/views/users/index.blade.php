<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div><p class="text-sm text-slate-500">Accesos</p><h1 class="mt-1 text-xl font-semibold text-slate-950">Usuarios</h1></div>
            <a href="{{ route('users.create') }}" class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Nuevo usuario</a>
        </div>
    </x-slot>
    <div class="py-8"><div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"><div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <x-flash-messages />
        <div class="overflow-x-auto"><table class="min-w-full text-sm">
            <thead><tr class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500"><th class="px-5 py-3">Nombre</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Rol</th><th class="px-5 py-3 text-right">Acciones</th></tr></thead>
            <tbody>
            @foreach($users as $user)
                <tr class="border-b border-slate-100 hover:bg-slate-50/70">
                    <td class="px-5 py-4 font-medium text-slate-900">{{ $user->name }}</td>
                    <td class="px-5 py-4 text-slate-600">{{ $user->email }}</td>
                    <td class="px-5 py-4 text-slate-600">{{ $user->roles->pluck('name')->join(', ') }}</td>
                    <td class="px-5 py-4"><div class="flex justify-end gap-3">
                        <a class="text-indigo-600" href="{{ route('users.edit', $user) }}">Editar</a>
                        <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('¿Eliminar usuario?')">@csrf @method('DELETE')<button class="text-red-600">Eliminar</button></form>
                    </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $users->links() }}</div>
    </div></div></div>
</x-app-layout>
