<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar cliente</h2></x-slot>
    <div class="py-6"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-sm sm:rounded-lg p-6">
        <x-flash-messages />
        <form method="POST" action="{{ route('clients.update', $client) }}" class="space-y-4">@csrf @method('PUT')
            <div><x-input-label for="name" value="Nombre" /><x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $client->name)" required /></div>
            <div><x-input-label for="phone" value="Teléfono" /><x-text-input id="phone" name="phone" class="mt-1 block w-full" :value="old('phone', $client->phone)" /></div>
            <div><x-input-label for="email" value="Email" /><x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $client->email)" /></div>
            <div><x-input-label for="address" value="Dirección" /><x-text-input id="address" name="address" class="mt-1 block w-full" :value="old('address', $client->address)" /></div>
            <div><x-input-label for="notes" value="Notas" /><textarea id="notes" name="notes" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('notes', $client->notes) }}</textarea></div>
            <div class="flex gap-2"><x-primary-button>Actualizar</x-primary-button><a href="{{ route('clients.index') }}" class="px-4 py-2 text-sm text-gray-600">Cancelar</a></div>
        </form>
    </div></div></div>
</x-app-layout>
