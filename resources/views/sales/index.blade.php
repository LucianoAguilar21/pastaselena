<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Ventas</h2></x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-sm sm:rounded-lg p-6">
        <x-flash-messages />
        @php($pm=['cash'=>'Efectivo','transfer'=>'Transferencia','due'=>'Debe / crédito','mixed'=>'Mixto'])
        @php($ps=['paid'=>'Pagado','partial'=>'Parcial','due'=>'Debe'])
        <table class="min-w-full text-sm">
            <thead><tr class="text-left border-b">
                <th class="py-2">#</th><th class="py-2">Pedido</th><th class="py-2">Cliente</th><th class="py-2">Fecha</th><th class="py-2">Método</th><th class="py-2">Estado</th><th class="py-2">Total</th><th class="py-2"></th>
            </tr></thead>
            <tbody>
            @forelse($sales as $sale)
                <tr class="border-b">
                    <td class="py-2">{{ $sale->id }}</td>
                    <td class="py-2">#{{ $sale->order_id }}</td>
                    <td class="py-2">{{ $sale->order?->client?->name ?? 'Consumidor Final' }}</td>
                    <td class="py-2">{{ $sale->sold_at->format('d/m/Y H:i') }}</td>
                    <td class="py-2">{{ $pm[$sale->payment_method] ?? $sale->payment_method }}</td>
                    <td class="py-2">{{ $ps[$sale->payment_status] ?? $sale->payment_status }}</td>
                    <td class="py-2">${{ number_format($sale->total, 2, ',', '.') }}</td>
                    <td class="py-2"><a class="text-indigo-600" href="{{ route('sales.show', $sale) }}">Ver</a></td>
                </tr>
            @empty
                <tr><td class="py-4" colspan="8">No hay ventas registradas.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $sales->links() }}</div>
    </div></div></div>
</x-app-layout>
