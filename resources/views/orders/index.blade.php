<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div><p class="text-sm text-slate-500">Operaciones</p><h1 class="mt-1 text-xl font-semibold text-slate-950">Pedidos</h1></div>
            @can('orders.create')
            <a href="{{ route('orders.create') }}" class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Nuevo pedido</a>
            @endcan
        </div>
    </x-slot>
    <div class="py-8"><div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"><div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <x-flash-messages />
        <form method="GET" class="flex flex-wrap gap-3 border-b border-slate-200 p-4 sm:p-5 items-end">
            <div><label class="block text-sm font-medium text-slate-700">Estado</label>
                <select name="status" class="mt-1 rounded-lg border-slate-300 text-sm shadow-sm focus:border-slate-500 focus:ring-slate-500">
                    <option value="">Todos</option>
                    @foreach(['pending'=>'Pendiente','in_preparation'=>'En preparación','delivered'=>'Entregado','confirmed'=>'Confirmado','cancelled'=>'Cancelado'] as $k=>$v)
                        <option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="block text-sm font-medium text-slate-700">Tipo</label>
                <select name="order_type" class="mt-1 rounded-lg border-slate-300 text-sm shadow-sm focus:border-slate-500 focus:ring-slate-500">
                    <option value="">Todos</option>
                    <option value="pickup" @selected(request('order_type')==='pickup')>Retiro</option>
                    <option value="delivery" @selected(request('order_type')==='delivery')>Envío</option>
                </select>
            </div>
            <button class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Filtrar</button>
        </form>
        <div class="overflow-x-auto"><table class="min-w-full text-sm">
            <thead><tr class="border-b border-slate-200 bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <th class="px-5 py-3">#</th><th class="px-5 py-3">Cliente</th><th class="px-5 py-3">Tipo</th><th class="px-5 py-3">Estado</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Fecha</th><th class="px-5 py-3 text-right">Acciones</th>
            </tr></thead>
            <tbody>
            @forelse($orders as $order)
                <tr class="border-b border-slate-100 hover:bg-slate-50/70">
                    <td class="px-5 py-4 text-slate-500">{{ $order->id }}</td>
                    <td class="px-5 py-4 font-medium text-slate-900">{{ $order->client?->name ?? 'Consumidor Final' }}</td>
                    <td class="px-5 py-4 text-slate-600">{{ $order->order_type === 'delivery' ? 'Envío' : 'Retiro' }}</td>
                    <td class="px-5 py-4 text-slate-600">
                        @php($labels=['pending'=>'Pendiente','in_preparation'=>'En preparación','delivered'=>'Entregado','confirmed'=>'Confirmado','cancelled'=>'Cancelado'])
                        {{ $labels[$order->status] ?? $order->status }}
                    </td>
                    <td class="px-5 py-4 font-medium text-slate-900">${{ number_format($order->total, 2, ',', '.') }}</td>
                    <td class="px-5 py-4 text-slate-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-4"><div class="flex justify-end gap-3">
                        <a class="text-indigo-600" href="{{ route('orders.show', $order) }}">Ver</a>
                        @can('orders.update')
                            @if($order->status !== 'confirmed')
                            <a class="text-amber-600" href="{{ route('orders.edit', $order) }}">Editar</a>
                            @endif
                        @endcan
                    </div></td>
                </tr>
            @empty
                <tr><td class="py-4" colspan="7">No hay pedidos.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="border-t border-slate-100 px-5 py-4">{{ $orders->links() }}</div>
    </div></div></div>
</x-app-layout>
