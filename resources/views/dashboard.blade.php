<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard - Pastas Elena
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash-messages />
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Pedidos pendientes</div>
                    <div class="text-3xl font-semibold text-gray-800">{{ $pendingOrders }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Ventas de hoy</div>
                    <div class="text-3xl font-semibold text-gray-800">{{ $todaySales }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total vendido hoy</div>
                    <div class="text-3xl font-semibold text-gray-800">${{ number_format($todayTotal, 2, ',', '.') }}</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-700">Usá el menú superior para gestionar rubros, productos, clientes, pedidos y ventas.</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @can('orders.create')
                    <a href="{{ route('orders.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">Nuevo pedido</a>
                    @endcan
                    @can('orders.view')
                    <a href="{{ route('orders.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">Ver pedidos</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
