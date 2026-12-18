<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pedido #{{ $order->id }}</h2>
            <div class="flex gap-2">
                @can('orders.update')
                    @if($order->status !== 'confirmed')
                    <a href="{{ route('orders.edit', $order) }}" class="px-4 py-2 bg-amber-500 text-white rounded-md text-xs font-semibold uppercase">Editar</a>
                    @endif
                @endcan
                <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-200 rounded-md text-xs font-semibold uppercase">Volver</a>
            </div>
        </div>
    </x-slot>
    <div class="py-6"><div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <x-flash-messages />
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            @php($labels=['pending'=>'Pendiente','in_preparation'=>'En preparación','delivered'=>'Entregado','confirmed'=>'Confirmado','cancelled'=>'Cancelado'])
            @php($next=['pending'=>'in_preparation','in_preparation'=>'delivered','delivered'=>'cancelled'])
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div><span class="text-gray-500">Cliente:</span> <span class="font-medium">{{ $order->client?->name ?? 'Consumidor Final' }}</span></div>
                <div><span class="text-gray-500">Tipo:</span> <span class="font-medium">{{ $order->order_type === 'delivery' ? 'Envío a domicilio' : 'Retiro en local' }}</span></div>
                <div>
                    <span class="text-gray-500">Estado:</span>
                    @if(isset($next[$order->status]) && (($next[$order->status] === 'cancelled' && auth()->user()->can('orders.cancel')) || ($next[$order->status] !== 'cancelled' && auth()->user()->can('orders.update'))))
                        <form method="POST" action="{{ route('orders.status', $order) }}" class="inline"
                            @if($next[$order->status]==='cancelled') onsubmit="return confirm('¿Cancelar este pedido?')" @endif>
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="font-medium px-2 py-1 rounded bg-gray-100 hover:bg-gray-200" title="Click para cambiar estado">
                                {{ $labels[$order->status] ?? $order->status }}
                                <span class="text-xs text-gray-500">(click para avanzar)</span>
                            </button>
                        </form>
                    @else
                        <span class="font-medium">{{ $labels[$order->status] ?? $order->status }}</span>
                    @endif
                    <div class="text-xs text-gray-500 mt-1">Flujo: Pendiente → En preparación → Entregado → Cancelado</div>
                </div>
                <div><span class="text-gray-500">Cargado por:</span> <span class="font-medium">{{ $order->user?->name }}</span></div>
                <div><span class="text-gray-500">Fecha:</span> <span class="font-medium">{{ $order->created_at->format('d/m/Y H:i') }}</span></div>
                <div><span class="text-gray-500">Total:</span> <span class="font-medium">${{ number_format($order->total, 2, ',', '.') }}</span></div>
            </div>
            @if($order->order_type === 'delivery')
                <div class="mt-4 text-sm space-y-1">
                    <div><span class="text-gray-500">Dirección:</span> {{ $order->delivery_address }}</div>
                    <div><span class="text-gray-500">Notas de entrega:</span> {{ $order->delivery_notes ?: '-' }}</div>
                </div>
            @endif
            @if($order->notes)
                <div class="mt-4 text-sm"><span class="text-gray-500">Notas:</span> {{ $order->notes }}</div>
            @endif
        </div>

        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="font-medium text-gray-800 mb-3">Items</h3>
            <table class="min-w-full text-sm">
                <thead><tr class="text-left border-b"><th class="py-2">Producto</th><th class="py-2">Precio unit.</th><th class="py-2">Cantidad</th><th class="py-2">Subtotal</th></tr></thead>
                <tbody>
                @foreach($order->items as $item)
                    <tr class="border-b">
                        <td class="py-2">{{ $item->product_name }}</td>
                        <td class="py-2">${{ number_format($item->unit_price, 2, ',', '.') }}</td>
                        <td class="py-2">{{ $item->quantity }}</td>
                        <td class="py-2">${{ number_format($item->subtotal, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="mt-4 text-right text-sm space-y-1">
                <div>Subtotal: ${{ number_format($order->subtotal, 2, ',', '.') }}</div>
                <div>Envío: ${{ number_format($order->delivery_fee, 2, ',', '.') }}</div>
                <div class="text-lg font-semibold">Total: ${{ number_format($order->total, 2, ',', '.') }}</div>
            </div>
        </div>

        @if($order->sale)
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-start gap-3 mb-3">
                    <h3 class="font-medium text-gray-800">Venta registrada</h3>
                    <a href="{{ route('sales.ticket', $order->sale) }}" target="_blank" class="inline-flex items-center px-3 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Imprimir ticket</a>
                </div>
                @php($pm=['cash'=>'Efectivo','transfer'=>'Transferencia','due'=>'Debe / crédito','mixed'=>'Mixto'])
                @php($ps=['paid'=>'Pagado','partial'=>'Parcial','due'=>'Debe'])
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
                    <div><span class="text-gray-500">Fecha:</span> {{ $order->sale->sold_at->format('d/m/Y H:i') }}</div>
                    <div><span class="text-gray-500">Método:</span> {{ $pm[$order->sale->payment_method] ?? $order->sale->payment_method }}</div>
                    <div><span class="text-gray-500">Estado pago:</span> {{ $ps[$order->sale->payment_status] ?? $order->sale->payment_status }}</div>
                    <div><span class="text-gray-500">Pagado:</span> ${{ number_format($order->sale->amount_paid, 2, ',', '.') }}</div>
                    <div><span class="text-gray-500">Debe:</span> ${{ number_format($order->sale->amount_due, 2, ',', '.') }}</div>
                    <div><span class="text-gray-500">Confirmó:</span> {{ $order->sale->user?->name }}</div>
                </div>
                @if($order->sale->payments->count())
                    <div class="mt-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Pagos</h4>
                        <ul class="text-sm list-disc pl-5">
                            @foreach($order->sale->payments as $p)
                                <li>{{ $pm[$p->method] ?? $p->method }}: ${{ number_format($p->amount, 2, ',', '.') }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @elseif($order->isConfirmable() && auth()->user()->can('orders.confirm'))
            <div class="bg-white shadow-sm sm:rounded-lg p-6" x-data="{ method: @js(old('payment_method','cash')), total: {{ (float) $order->total }}, amountPaid: {{ (float) old('amount_paid', $order->total) }}, cashAmount: {{ (float) old('payments.0.amount', 0) }}, transferAmount: {{ (float) old('payments.1.amount', 0) }}, formatMoney(v){ return '$' + Number(v||0).toLocaleString('es-AR',{minimumFractionDigits:2, maximumFractionDigits:2}); }, get mixedTotal(){ return Number(this.cashAmount||0) + Number(this.transferAmount||0); }, get mixedRemaining(){ return Math.max(0, Number(this.total||0) - this.mixedTotal); }, get singleRemaining(){ return Math.max(0, Number(this.total||0) - Number(this.amountPaid||0)); } }">
                <h3 class="font-medium text-gray-800 mb-3">Confirmar pedido y registrar venta</h3>
                <form method="POST" action="{{ route('orders.confirm', $order) }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="payment_method" value="Método de pago" />
                            <select id="payment_method" name="payment_method" x-model="method" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="cash">Efectivo</option>
                                <option value="transfer">Transferencia</option>
                                <option value="due">Debe / crédito</option>
                                <option value="mixed">Mixto / parcial</option>
                            </select>
                        </div>
                        <div x-show="method === 'cash' || method === 'transfer'">
                            <x-input-label for="amount_paid" value="Monto pagado (vacío = total)" />
                            <input id="amount_paid" name="amount_paid" type="number" step="0.01" min="0" x-model.number="amountPaid" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
                            <p class="text-xs text-gray-500 mt-1">Si cargás menos que el total, queda como pago parcial.</p>
                            <p class="text-xs mt-1 text-amber-700" x-show="singleRemaining > 0">
                                Falta pagar: <span class="font-semibold" x-text="formatMoney(singleRemaining)"></span>
                            </p>
                        </div>
                    </div>

                    <div x-show="method === 'mixed'" class="space-y-3 border rounded p-3 bg-gray-50">
                        <p class="text-sm text-gray-700">Cargá los pagos (efectivo/transferencia). La suma puede ser parcial.</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm text-gray-700">Efectivo</label>
                                <input type="hidden" name="payments[0][method]" value="cash">
                                <input type="number" step="0.01" min="0" name="payments[0][amount]" x-model.number="cashAmount" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-700">Transferencia</label>
                                <input type="hidden" name="payments[1][method]" value="transfer">
                                <input type="number" step="0.01" min="0" name="payments[1][amount]" x-model.number="transferAmount" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                        </div>
                        <div class="text-sm space-y-1">
                            <div>Total ingresado: <span class="font-medium" x-text="formatMoney(mixedTotal)"></span></div>
                            <div x-show="mixedRemaining > 0" class="text-amber-700">
                                Falta pagar: <span class="font-semibold" x-text="formatMoney(mixedRemaining)"></span> (para completar el total)
                            </div>
                            <div x-show="mixedRemaining <= 0" class="text-green-700">
                                Total cubierto.
                            </div>
                        </div>
                    </div>

                    <div>
                        <x-input-label for="notes" value="Notas de venta/pago" />
                        <textarea id="notes" name="notes" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-primary-button>Confirmar y registrar venta</x-primary-button>
                        <span class="text-sm text-gray-500">Total del pedido: ${{ number_format($order->total, 2, ',', '.') }}</span>
                    </div>
                </form>
            </div>
        @endif
    </div></div>
</x-app-layout>
