<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pedidos</h2>
            @can('orders.create')
            <a href="{{ route('orders.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Nuevo pedido</a>
            @endcan
        </div>
    </x-slot>
    <div class="py-6"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white shadow-sm sm:rounded-lg p-6">
        <x-flash-messages />
        <form method="GET" class="mb-4 flex flex-wrap gap-2 items-end">
            <div><label class="block text-sm text-gray-700">Estado</label>
                <select name="status" class="border-gray-300 rounded-md shadow-sm">
                    <option value="">Todos</option>
                    @foreach(['pending'=>'Pendiente','in_preparation'=>'En preparación','delivered'=>'Entregado','confirmed'=>'Confirmado','cancelled'=>'Cancelado'] as $k=>$v)
                        <option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="block text-sm text-gray-700">Tipo</label>
                <select name="order_type" class="border-gray-300 rounded-md shadow-sm">
                    <option value="">Todos</option>
                    <option value="pickup" @selected(request('order_type')==='pickup')>Retiro</option>
                    <option value="delivery" @selected(request('order_type')==='delivery')>Envío</option>
                </select>
            </div>
            <button class="px-4 py-2 bg-gray-200 rounded-md text-sm">Filtrar</button>
        </form>
        <table class="min-w-full text-sm">
            <thead><tr class="text-left border-b">
                <th class="py-2">#</th><th class="py-2">Cliente</th><th class="py-2">Tipo</th><th class="py-2">Estado</th><th class="py-2">Total</th><th class="py-2">Fecha</th><th class="py-2">Acciones</th>
            </tr></thead>
            <tbody>
            @forelse($orders as $order)
                <tr class="border-b">
                    <td class="py-2">{{ $order->id }}</td>
                    <td class="py-2">{{ $order->client?->name ?? 'Consumidor Final' }}</td>
                    <td class="py-2">{{ $order->order_type === 'delivery' ? 'Envío' : 'Retiro' }}</td>
                    <td class="py-2">
                        @php($labels=['pending'=>'Pendiente','in_preparation'=>'En preparación','delivered'=>'Entregado','confirmed'=>'Confirmado','cancelled'=>'Cancelado'])
                        {{ $labels[$order->status] ?? $order->status }}
                    </td>
                    <td class="py-2">${{ number_format($order->total, 2, ',', '.') }}</td>
                    <td class="py-2">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="py-2 flex gap-2">
                        <a class="text-indigo-600" href="{{ route('orders.show', $order) }}">Ver</a>
                        @can('orders.update')
                            @if($order->status !== 'confirmed')
                            <a class="text-amber-600" href="{{ route('orders.edit', $order) }}">Editar</a>
                            @endif
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td class="py-4" colspan="7">No hay pedidos.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $orders->links() }}</div>
    </div></div></div>
</x-app-layout>
