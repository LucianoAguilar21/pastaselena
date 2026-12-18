<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Venta #{{ $sale->id }}</h2>
            <a href="{{ route('sales.ticket', $sale) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                Imprimir ticket
            </a>
        </div>
    </x-slot>
    <div class="py-6"><div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            @php($pm=['cash'=>'Efectivo','transfer'=>'Transferencia','due'=>'Debe / crédito','mixed'=>'Mixto'])
            @php($ps=['paid'=>'Pagado','partial'=>'Parcial','due'=>'Debe'])
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
                <div><span class="text-gray-500">Pedido:</span> <a class="text-indigo-600" href="{{ route('orders.show', $sale->order) }}">#{{ $sale->order_id }}</a></div>
                <div><span class="text-gray-500">Cliente:</span> {{ $sale->order?->client?->name ?? 'Consumidor Final' }}</div>
                <div><span class="text-gray-500">Fecha:</span> {{ $sale->sold_at->format('d/m/Y H:i') }}</div>
                <div><span class="text-gray-500">Método:</span> {{ $pm[$sale->payment_method] ?? $sale->payment_method }}</div>
                <div><span class="text-gray-500">Estado:</span> {{ $ps[$sale->payment_status] ?? $sale->payment_status }}</div>
                <div><span class="text-gray-500">Confirmó:</span> {{ $sale->user?->name }}</div>
                <div><span class="text-gray-500">Total:</span> ${{ number_format($sale->total, 2, ',', '.') }}</div>
                <div><span class="text-gray-500">Pagado:</span> ${{ number_format($sale->amount_paid, 2, ',', '.') }}</div>
                <div><span class="text-gray-500">Debe:</span> ${{ number_format($sale->amount_due, 2, ',', '.') }}</div>
            </div>
            @if($sale->notes)<div class="mt-3 text-sm"><span class="text-gray-500">Notas:</span> {{ $sale->notes }}</div>@endif
        </div>
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="font-medium mb-3">Items</h3>
            <table class="min-w-full text-sm">
                <thead><tr class="text-left border-b"><th class="py-2">Producto</th><th class="py-2">Precio</th><th class="py-2">Cant.</th><th class="py-2">Subtotal</th></tr></thead>
                <tbody>
                @foreach($sale->order->items as $item)
                    <tr class="border-b"><td class="py-2">{{ $item->product_name }}</td><td class="py-2">${{ number_format($item->unit_price,2,',','.') }}</td><td class="py-2">{{ $item->quantity }}</td><td class="py-2">${{ number_format($item->subtotal,2,',','.') }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @if($sale->payments->count())
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="font-medium mb-3">Pagos</h3>
            <ul class="text-sm list-disc pl-5">
                @foreach($sale->payments as $p)
                    <li>{{ $pm[$p->method] ?? $p->method }} - ${{ number_format($p->amount,2,',','.') }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <a href="{{ route('sales.index') }}" class="inline-block px-4 py-2 bg-gray-200 rounded-md text-sm">Volver</a>
    </div></div>
</x-app-layout>
