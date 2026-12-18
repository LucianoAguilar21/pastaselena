<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Nuevo rubro</h2></x-slot>
    <div class="py-6"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-sm sm:rounded-lg p-6">
        <x-flash-messages />
        <form method="POST" action="{{ route('rubros.store') }}" class="space-y-4">
            @csrf
            <div><x-input-label for="name" value="Nombre" /><x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name')" required /></div>
            <div><x-input-label for="slug" value="Slug (opcional)" /><x-text-input id="slug" name="slug" class="mt-1 block w-full" :value="old('slug')" /></div>
            <div><x-input-label for="description" value="Descripción" /><textarea id="description" name="description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description') }}</textarea></div>
            <div class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" id="is_active" checked class="rounded border-gray-300"><label for="is_active">Activo</label></div>
            <div class="flex gap-2"><x-primary-button>Guardar</x-primary-button><a href="{{ route('rubros.index') }}" class="px-4 py-2 text-sm text-gray-600">Cancelar</a></div>
        </form>
    </div></div></div>
</x-app-layout>
