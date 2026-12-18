<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-amber-100 bg-white/95 backdrop-blur">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex min-w-0 items-center gap-6">
                <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-400 text-xs font-bold text-slate-950 shadow-sm shadow-amber-900/10">PE</span>
                    <span class="hidden text-sm font-semibold text-slate-900 md:block">Pastas Elena</span>
                </a>
                <div class="hidden items-center gap-1 lg:flex">
                    <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-amber-50 text-amber-900' : 'text-slate-600 hover:bg-amber-50/70 hover:text-amber-900' }}">Inicio</a>
                    @can('orders.view')<a href="{{ route('orders.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('orders.*') ? 'bg-amber-50 text-amber-900' : 'text-slate-600 hover:bg-amber-50/70 hover:text-amber-900' }}">Pedidos</a>@endcan
                    @can('products.view')<a href="{{ route('products.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('products.*') ? 'bg-amber-50 text-amber-900' : 'text-slate-600 hover:bg-amber-50/70 hover:text-amber-900' }}">Productos</a>@endcan
                    @can('rubros.view')<a href="{{ route('rubros.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('rubros.*') ? 'bg-amber-50 text-amber-900' : 'text-slate-600 hover:bg-amber-50/70 hover:text-amber-900' }}">Rubros</a>@endcan
                    @can('clients.view')<a href="{{ route('clients.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('clients.*') ? 'bg-amber-50 text-amber-900' : 'text-slate-600 hover:bg-amber-50/70 hover:text-amber-900' }}">Clientes</a>@endcan
                    @can('sales.view')<a href="{{ route('sales.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('sales.*') ? 'bg-amber-50 text-amber-900' : 'text-slate-600 hover:bg-amber-50/70 hover:text-amber-900' }}">Ventas</a>@endcan
                    @role('admin')<a href="{{ route('users.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('users.*') ? 'bg-amber-50 text-amber-900' : 'text-slate-600 hover:bg-amber-50/70 hover:text-amber-900' }}">Usuarios</a>@endrole
                </div>
            </div>
            <div class="flex items-center gap-2">
                <div class="hidden sm:block">
                    <x-dropdown align="right" width="56" contentClasses="py-2 bg-white">
                        <x-slot name="trigger">
                            <button type="button" class="inline-flex items-center gap-2 rounded-xl border border-transparent px-2 py-1.5 text-sm text-slate-600 transition hover:border-amber-200 hover:bg-amber-50/60 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-amber-300">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-100 text-xs font-bold text-amber-900">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                <span class="max-w-28 truncate font-medium">{{ Auth::user()->name }}</span>
                                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <div class="border-b border-slate-100 px-4 pb-3">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                                <p class="truncate text-xs text-slate-500">{{ Auth::user()->email }}</p>
                            </div>
                            <div class="pt-1">
                                <x-dropdown-link :href="route('profile.edit')" class="text-slate-700 hover:bg-amber-50 hover:text-amber-900">
                                    Mi perfil
                                </x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" class="text-red-600 hover:bg-red-50 hover:text-red-700" onclick="event.preventDefault(); this.closest('form').submit();">
                                        Cerrar sesión
                                    </x-dropdown-link>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                </div>
                <button @click="open = ! open" class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 lg:hidden" :aria-expanded="open">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
    </div>
    <div x-show="open" x-cloak class="border-t border-slate-100 bg-white lg:hidden">
        <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6">
            <div class="grid gap-1">
                <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-amber-50 hover:text-amber-900">Inicio</a>
                @can('orders.view')<a href="{{ route('orders.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-amber-50 hover:text-amber-900">Pedidos</a>@endcan
                @can('products.view')<a href="{{ route('products.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-amber-50 hover:text-amber-900">Productos</a>@endcan
                @can('rubros.view')<a href="{{ route('rubros.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-amber-50 hover:text-amber-900">Rubros</a>@endcan
                @can('clients.view')<a href="{{ route('clients.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-amber-50 hover:text-amber-900">Clientes</a>@endcan
                @can('sales.view')<a href="{{ route('sales.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-amber-50 hover:text-amber-900">Ventas</a>@endcan
                @role('admin')<a href="{{ route('users.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-amber-50 hover:text-amber-900">Usuarios</a>@endrole
                <div class="mt-2 border-t border-slate-100 pt-2">
                    <p class="px-3 py-2 text-xs font-medium text-slate-500">{{ Auth::user()->email }}</p>
                    <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-amber-50 hover:text-amber-900">Mi perfil</a>
                    <form method="POST" action="{{ route('logout') }}" class="grid">
                        @csrf
                        <button class="rounded-lg px-3 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50">Cerrar sesión</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
