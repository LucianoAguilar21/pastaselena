<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Nuevo usuario</h2></x-slot>
    <div class="py-6"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-sm sm:rounded-lg p-6">
        <x-flash-messages />
        <form method="POST" action="{{ route('users.store') }}" class="space-y-4">@csrf
            <div><x-input-label for="name" value="Nombre" /><x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name')" required /></div>
            <div><x-input-label for="email" value="Email" /><x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required /></div>
            <div><x-input-label for="role" value="Rol" />
                <select id="role" name="role" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    @foreach($roles as $role)<option value="{{ $role->name }}" @selected(old('role')===$role->name)>{{ $role->name }}</option>@endforeach
                </select>
            </div>
            <div><x-input-label for="password" value="Contraseña" /><x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required /></div>
            <div><x-input-label for="password_confirmation" value="Confirmar contraseña" /><x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" required /></div>
            <div class="flex gap-2"><x-primary-button>Guardar</x-primary-button><a href="{{ route('users.index') }}" class="px-4 py-2 text-sm text-gray-600">Cancelar</a></div>
        </form>
    </div></div></div>
</x-app-layout>
