<x-app-layout>
    <x-slot name="header"><div><p class="text-sm text-slate-500">Historial</p><h1 class="mt-1 text-xl font-semibold text-slate-950">Ventas</h1></div></x-slot>
    <div class="py-8"><div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"><div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <x-flash-messages />
        @php($pm=['cash'=>'Efectivo','transfer'=>'Transferencia','due'=>'Debe / crédito','mixed'=>'Mixto'])
        @php($ps=['paid'=>'Pagado','partial'=>'Parcial','due'=>'Debe'])
        <div class="overflow-x-auto"><table class="min-w-full text-sm">
            <thead><tr class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <th class="px-5 py-3">#</th><th class="px-5 py-3">Pedido</th><th class="px-5 py-3">Cliente</th><th class="px-5 py-3">Fecha</th><th class="px-5 py-3">Método</th><th class="px-5 py-3">Estado</th><th class="px-5 py-3">Total</th><th class="px-5 py-3"></th>
            </tr></thead>
            <tbody>
            @forelse($sales as $sale)
                <tr class="border-b border-slate-100 hover:bg-slate-50/70">
                    <td class="px-5 py-4 text-slate-500">{{ $sale->id }}</td>
                    <td class="px-5 py-4 font-medium text-slate-900">#{{ $sale->order_id }}</td>
                    <td class="px-5 py-4 text-slate-700">{{ $sale->order?->client?->name ?? 'Consumidor Final' }}</td>
                    <td class="px-5 py-4 text-slate-600">{{ $sale->sold_at->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-4 text-slate-600">{{ $pm[$sale->payment_method] ?? $sale->payment_method }}</td>
                    <td class="px-5 py-4 text-slate-600">{{ $ps[$sale->payment_status] ?? $sale->payment_status }}</td>
                    <td class="px-5 py-4 font-medium text-slate-900">${{ number_format($sale->total, 2, ',', '.') }}</td>
                    <td class="px-5 py-4"><a class="font-medium text-slate-700 hover:text-slate-950" href="{{ route('sales.show', $sale) }}">Ver</a></td>
                </tr>
            @empty
                <tr><td class="py-4" colspan="8">No hay ventas registradas.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $sales->links() }}</div>
    </div></div></div>
</x-app-layout>
