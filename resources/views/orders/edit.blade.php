<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar pedido #{{ $order->id }}</h2></x-slot>
    <div class="py-6"><div class="max-w-5xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-sm sm:rounded-lg p-6">
        <x-flash-messages />
        <form method="POST" action="{{ route('orders.update', $order) }}" x-data="orderForm()" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <x-input-label for="client_id" value="Cliente (opcional)" />
                    <select id="client_id" name="client_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">Consumidor Final</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id', $order->client_id) == $client->id)>{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="order_type" value="Tipo de pedido" />
                    <select id="order_type" name="order_type" x-model="orderType" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value="pickup" @selected(old('order_type', $order->order_type)==='pickup')>Retiro en local</option>
                        <option value="delivery" @selected(old('order_type', $order->order_type)==='delivery')>Envío a domicilio</option>
                    </select>
                </div>
                <div>
                    <x-input-label for="status" value="Estado" />
                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        @foreach(['pending'=>'Pendiente','in_preparation'=>'En preparación','delivered'=>'Entregado','cancelled'=>'Cancelado'] as $k=>$v)
                            <option value="{{ $k }}" @selected(old('status', $order->status)===$k)>{{ $v }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">La confirmación se hace desde "Ver pedido".</p>
                </div>
            </div>

            <div x-show="orderType === 'delivery'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="delivery_address" value="Dirección de entrega" />
                    <x-text-input id="delivery_address" name="delivery_address" class="mt-1 block w-full" :value="old('delivery_address', $order->delivery_address)" />
                </div>
                <div>
                    <x-input-label for="delivery_fee" value="Costo de envío (manual)" />
                    <x-text-input id="delivery_fee" name="delivery_fee" type="number" step="0.01" min="0" x-model.number="deliveryFee" class="mt-1 block w-full" :value="old('delivery_fee', $order->delivery_fee)" />
                </div>
                <div class="md:col-span-2">
                    <x-input-label for="delivery_notes" value="Notas de entrega" />
                    <textarea id="delivery_notes" name="delivery_notes" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('delivery_notes', $order->delivery_notes) }}</textarea>
                </div>
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-medium text-gray-800">Items</h3>
                    <button type="button" @click="addItem()" class="px-3 py-1 bg-gray-200 rounded text-sm">+ Agregar item</button>
                </div>
                <div class="space-y-2">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="grid grid-cols-12 gap-2 items-end border rounded p-2">
                            <div class="col-span-7">
                                <label class="block text-xs text-gray-600">Producto</label>
                                <select class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" :name="`items[${index}][product_id]`" x-model="item.product_id">
                                    <option value="">Seleccionar...</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->rubro?->name }}) - ${{ number_format($product->price,2,',','.') }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs text-gray-600">Cantidad</label>
                                <input type="number" min="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" :name="`items[${index}][quantity]`" x-model.number="item.quantity">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs text-gray-600">Subtotal</label>
                                <div class="mt-2 text-sm" x-text="formatMoney(lineTotal(item))"></div>
                            </div>
                            <div class="col-span-1">
                                <button type="button" @click="removeItem(index)" class="text-red-600 text-sm" x-show="items.length > 1">Quitar</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div>
                <x-input-label for="notes" value="Notas del pedido" />
                <textarea id="notes" name="notes" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('notes', $order->notes) }}</textarea>
            </div>

            <div class="border-t pt-4 text-right space-y-1">
                <div>Subtotal: <span class="font-medium" x-text="formatMoney(subtotal())"></span></div>
                <div>Envío: <span class="font-medium" x-text="formatMoney(orderType === 'delivery' ? Number(deliveryFee||0) : 0)"></span></div>
                <div class="text-lg">Total: <span class="font-semibold" x-text="formatMoney(total())"></span></div>
            </div>

            <div class="flex gap-2"><x-primary-button>Actualizar pedido</x-primary-button><a href="{{ route('orders.show', $order) }}" class="px-4 py-2 text-sm text-gray-600">Cancelar</a></div>
        </form>
    </div></div></div>
    @php
        $productsForJs = $products->map(fn ($p) => ['id' => $p->id, 'price' => (float) $p->price])->values();
        $initialItems = old('items', $order->items->map(fn ($i) => ['product_id' => $i->product_id, 'quantity' => $i->quantity])->values());
    @endphp
    <script>
        function orderForm() {
            const products = @json($productsForJs);
            const initialItems = @json($initialItems);
            return {
                orderType: @json(old('order_type', $order->order_type)),
                deliveryFee: {{ (float) old('delivery_fee', $order->delivery_fee) }},
                items: initialItems.length ? initialItems : [{product_id:'', quantity:1}],
                addItem() { this.items.push({product_id:'', quantity:1}); },
                removeItem(i) { this.items.splice(i,1); },
                priceFor(id) { const p = products.find(x => String(x.id) === String(id)); return p ? Number(p.price) : 0; },
                lineTotal(item) { return this.priceFor(item.product_id) * Number(item.quantity || 0); },
                subtotal() { return this.items.reduce((s,i)=>s+this.lineTotal(i),0); },
                total() { const fee = this.orderType === 'delivery' ? Number(this.deliveryFee || 0) : 0; return this.subtotal() + fee; },
                formatMoney(v) { return '$' + Number(v||0).toLocaleString('es-AR', {minimumFractionDigits:2, maximumFractionDigits:2}); }
            }
        }
    </script>
</x-app-layout>
