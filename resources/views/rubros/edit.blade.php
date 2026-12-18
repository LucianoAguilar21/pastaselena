<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar rubro</h2></x-slot>
    <div class="py-6"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-sm sm:rounded-lg p-6">
        <x-flash-messages />
        <form method="POST" action="{{ route('rubros.update', $rubro) }}" class="space-y-4">
            @csrf @method('PUT')
            <div><x-input-label for="name" value="Nombre" /><x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $rubro->name)" required /></div>
            <div><x-input-label for="slug" value="Slug (opcional)" /><x-text-input id="slug" name="slug" class="mt-1 block w-full" :value="old('slug', $rubro->slug)" /></div>
            <div><x-input-label for="description" value="Descripción" /><textarea id="description" name="description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $rubro->description) }}</textarea></div>
            <div class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $rubro->is_active)) class="rounded border-gray-300"><label for="is_active">Activo</label></div>
            <div class="flex gap-2"><x-primary-button>Actualizar</x-primary-button><a href="{{ route('rubros.index') }}" class="px-4 py-2 text-sm text-gray-600">Cancelar</a></div>
        </form>
    </div></div></div>
</x-app-layout>
