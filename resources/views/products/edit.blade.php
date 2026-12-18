<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar producto</h2></x-slot>
    <div class="py-6"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-sm sm:rounded-lg p-6">
        <x-flash-messages />
        <form method="POST" action="{{ route('products.update', $product) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <x-input-label for="rubro_id" value="Rubro" />
                <select id="rubro_id" name="rubro_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    @foreach($rubros as $rubro)
                        <option value="{{ $rubro->id }}" @selected(old('rubro_id', $product->rubro_id) == $rubro->id)>{{ $rubro->name }}</option>
                    @endforeach
                </select>
            </div>
            <div><x-input-label for="name" value="Nombre" /><x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $product->name)" required /></div>
            <div><x-input-label for="barcode" value="Código de barras (opcional)" /><x-text-input id="barcode" name="barcode" class="mt-1 block w-full" :value="old('barcode', $product->barcode)" /></div>
            <div><x-input-label for="price" value="Precio" /><x-text-input id="price" name="price" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('price', $product->price)" required /></div>
            <div><x-input-label for="description" value="Descripción" /><textarea id="description" name="description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $product->description) }}</textarea></div>
            <div class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $product->is_active)) class="rounded border-gray-300"><label for="is_active">Activo</label></div>
            <div class="flex gap-2"><x-primary-button>Actualizar</x-primary-button><a href="{{ route('products.index') }}" class="px-4 py-2 text-sm text-gray-600">Cancelar</a></div>
        </form>
    </div></div></div>
</x-app-layout>
