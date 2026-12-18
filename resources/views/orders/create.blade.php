<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Nuevo pedido</h2></x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <x-flash-messages />
        <form method="POST" action="{{ route('orders.store') }}" x-data="orderForm()" class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            @csrf
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <h3 class="font-medium text-gray-800 mb-3">Carga rápida (POS)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div class="md:col-span-2">
                            <label class="block text-sm text-gray-700">Buscar por nombre o código de barras</label>
                            <input type="text" x-model="query" @input.debounce.200ms="filterProducts()" @keydown.enter.prevent="addBySearch()" placeholder="Ej: pizza / coca / 779..." class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" autofocus>
                            <p class="text-xs text-gray-500 mt-1">Enter agrega el primer resultado. También podés hacer click en un producto.</p>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700">Rubro</label>
                            <select x-model="rubroFilter" @change="filterProducts()" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Todos</option>
                                @foreach($products->pluck('rubro')->filter()->unique('id')->sortBy('name') as $rubro)
                                    <option value="{{ $rubro->id }}">{{ $rubro->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-3 max-h-72 overflow-auto border rounded-md divide-y bg-gray-50">
                        <template x-for="product in filteredProducts" :key="product.id">
                            <button type="button" @click="addProduct(product)" class="w-full text-left px-3 py-2 hover:bg-white flex justify-between gap-3">
                                <div>
                                    <div class="text-sm font-medium text-gray-800" x-text="product.name"></div>
                                    <div class="text-xs text-gray-500">
                                        <span x-text="product.rubro_name || 'Sin rubro'"></span>
                                        <template x-if="product.barcode"><span> · Cod: <span x-text="product.barcode"></span></span></template>
                                    </div>
                                </div>
                                <div class="text-sm font-semibold text-gray-700" x-text="formatMoney(product.price)"></div>
                            </button>
                        </template>
                        <div x-show="filteredProducts.length === 0" class="px-3 py-4 text-sm text-gray-500">No se encontraron productos.</div>
                    </div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="font-medium text-gray-800">Items del pedido</h3>
                        <span class="text-xs text-gray-500" x-text="items.length + ' ítem(s)'"></span>
                    </div>
                    <div class="space-y-2">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="grid grid-cols-12 gap-2 items-end border rounded p-2">
                                <div class="col-span-6">
                                    <label class="block text-xs text-gray-600">Producto</label>
                                    <select class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" :name="`items[${index}][product_id]`" x-model="item.product_id">
                                        <option value="">Seleccionar...</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->name }} @if($product->barcode) ({{ $product->barcode }}) @endif</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-xs text-gray-600">Cant.</label>
                                    <input type="number" min="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" :name="`items[${index}][quantity]`" x-model.number="item.quantity">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-xs text-gray-600">Precio</label>
                                    <div class="mt-2 text-sm" x-text="formatMoney(priceFor(item.product_id))"></div>
                                </div>
                                <div class="col-span-1">
                                    <label class="block text-xs text-gray-600">Subt.</label>
                                    <div class="mt-2 text-sm" x-text="formatMoney(lineTotal(item))"></div>
                                </div>
                                <div class="col-span-1 text-right">
                                    <button type="button" @click="removeItem(index)" class="text-red-600 text-sm" x-show="items.length > 1">Quitar</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-4 space-y-4">
                    <h3 class="font-medium text-gray-800">Datos del pedido</h3>
                    <div>
                        <x-input-label for="client_id" value="Cliente (opcional)" />
                        <select id="client_id" name="client_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Consumidor Final</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>{{ $client->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-input-label for="order_type" value="Tipo de pedido" />
                        <select id="order_type" name="order_type" x-model="orderType" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="pickup">Retiro en local</option>
                            <option value="delivery">Envío a domicilio</option>
                        </select>
                    </div>
                    <div x-show="orderType === 'delivery'" class="space-y-3">
                        <div>
                            <x-input-label for="delivery_address" value="Dirección de entrega" />
                            <x-text-input id="delivery_address" name="delivery_address" class="mt-1 block w-full" :value="old('delivery_address')" />
                        </div>
                        <div>
                            <x-input-label for="delivery_fee" value="Costo de envío (manual)" />
                            <x-text-input id="delivery_fee" name="delivery_fee" type="number" step="0.01" min="0" x-model.number="deliveryFee" class="mt-1 block w-full" :value="old('delivery_fee', 0)" />
                        </div>
                        <div>
                            <x-input-label for="delivery_notes" value="Notas de entrega" />
                            <textarea id="delivery_notes" name="delivery_notes" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('delivery_notes') }}</textarea>
                        </div>
                    </div>
                    <div>
                        <x-input-label for="notes" value="Notas del pedido" />
                        <textarea id="notes" name="notes" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-4 space-y-2">
                    <div class="flex justify-between text-sm"><span>Subtotal</span><span class="font-medium" x-text="formatMoney(subtotal())"></span></div>
                    <div class="flex justify-between text-sm"><span>Envío</span><span class="font-medium" x-text="formatMoney(orderType === 'delivery' ? Number(deliveryFee||0) : 0)"></span></div>
                    <div class="flex justify-between text-lg border-t pt-2"><span>Total</span><span class="font-semibold" x-text="formatMoney(total())"></span></div>
                    <div class="pt-2 flex gap-2">
                        <x-primary-button class="w-full justify-center">Guardar pedido</x-primary-button>
                    </div>
                    <a href="{{ route('orders.index') }}" class="block text-center px-4 py-2 text-sm text-gray-600">Cancelar</a>
                </div>
            </div>
        </form>
    </div></div>
    @php
        $productsForJs = $products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'barcode' => $p->barcode,
            'price' => (float) $p->price,
            'rubro_id' => $p->rubro_id,
            'rubro_name' => $p->rubro?->name,
        ])->values();
    @endphp
    <script>
        function orderForm() {
            const products = @json($productsForJs);
            const initialItems = @json(old('items', []));
            return {
                products,
                query: '',
                rubroFilter: '',
                filteredProducts: products.slice(0, 30),
                orderType: @json(old('order_type', 'pickup')),
                deliveryFee: {{ (float) old('delivery_fee', 0) }},
                items: initialItems.length ? initialItems : [],
                filterProducts() {
                    const q = this.query.trim().toLowerCase();
                    this.filteredProducts = this.products.filter(p => {
                        const matchesRubro = !this.rubroFilter || String(p.rubro_id) === String(this.rubroFilter);
                        const haystack = `${p.name} ${p.barcode ?? ''}`.toLowerCase();
                        const matchesQuery = !q || haystack.includes(q);
                        return matchesRubro && matchesQuery;
                    }).slice(0, 30);
                },
                addBySearch() {
                    const q = this.query.trim().toLowerCase();
                    if (!q) return;
                    const exactBarcode = this.products.find(p => (p.barcode || '').toLowerCase() === q);
                    const product = exactBarcode || this.filteredProducts[0];
                    if (product) {
                        this.addProduct(product);
                        this.query = '';
                        this.filterProducts();
                    }
                },
                addProduct(product) {
                    const existing = this.items.find(i => String(i.product_id) === String(product.id));
                    if (existing) { existing.quantity = Number(existing.quantity || 0) + 1; return; }
                    this.items.push({product_id: String(product.id), quantity: 1});
                },
                removeItem(i) { this.items.splice(i,1); },
                priceFor(id) { const p = this.products.find(x => String(x.id) === String(id)); return p ? Number(p.price) : 0; },
                lineTotal(item) { return this.priceFor(item.product_id) * Number(item.quantity || 0); },
                subtotal() { return this.items.reduce((s,i)=>s+this.lineTotal(i),0); },
                total() { const fee = this.orderType === 'delivery' ? Number(this.deliveryFee || 0) : 0; return this.subtotal() + fee; },
                formatMoney(v) { return '$' + Number(v||0).toLocaleString('es-AR', {minimumFractionDigits:2, maximumFractionDigits:2}); }
            }
        }
    </script>
</x-app-layout>
