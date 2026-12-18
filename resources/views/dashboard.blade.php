<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-slate-500">Resumen general</p>
            <h1 class="mt-1 text-xl font-semibold text-slate-950">Inicio</h1>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-flash-messages />
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-2xl border border-amber-200 bg-gradient-to-br from-amber-50/80 to-white p-5">
                    <p class="text-sm font-medium text-slate-500">Pedidos pendientes</p>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-amber-950">{{ $pendingOrders }}</p>
                </div>
                <div class="rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50/80 to-white p-5">
                    <p class="text-sm font-medium text-slate-500">Ventas de hoy</p>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-emerald-950">{{ $todaySales }}</p>
                </div>
                <div class="rounded-2xl border border-sky-200 bg-gradient-to-br from-sky-50/80 to-white p-5">
                    <p class="text-sm font-medium text-slate-500">Total vendido hoy</p>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-sky-950">${{ number_format($todayTotal, 2, ',', '.') }}</p>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6">
                <div>
                    <h2 class="text-base font-semibold text-slate-950">Acciones rápidas</h2>
                    <p class="mt-1 text-sm text-slate-500">Comenzá una operación frecuente.</p>
                </div>
                <div class="mt-5 flex flex-wrap gap-3">
                    @can('orders.create')
                    <a href="{{ route('orders.create') }}" class="inline-flex items-center rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-900">Nuevo pedido</a>
                    @endcan
                    @can('orders.view')
                    <a href="{{ route('orders.index') }}" class="inline-flex items-center rounded-lg border border-amber-200 bg-amber-50/60 px-4 py-2.5 text-sm font-semibold text-amber-950 transition hover:bg-amber-100">Ver pedidos</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
