<x-app-layout>

    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">

        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-cielo-600 dark:text-cielo-300">Mi cuenta</p>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                    Historial de pedidos
                </h1>
            </div>
            <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-cielo-600 dark:text-slate-400 dark:hover:text-cielo-300">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5m6 6-6-6 6-6"></path>
                </svg>
                Volver a mi perfil
            </a>
        </div>

        @if ($orders->isEmpty())
            <div class="rounded-[24px] border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm dark:border-tinta-700 dark:bg-tinta-900">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-cielo-50 text-cielo-500 dark:bg-tinta-800 dark:text-cielo-300">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="7" width="18" height="14" rx="2"></rect><path d="M8 7V5a4 4 0 0 1 8 0v2"></path>
                    </svg>
                </div>
                <h2 class="mt-5 text-lg font-bold text-slate-900 dark:text-white">Todavía no tienes pedidos</h2>
                <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                    Cuando completes una compra, aparecerá aquí con el detalle de cada celular.
                </p>
                <a href="{{ route('home') }}" class="mt-6 inline-flex items-center rounded-full bg-cielo-500 px-6 py-3 text-sm font-bold text-white transition hover:bg-cielo-600">
                    Ver catálogo
                </a>
            </div>
        @else
            <div class="space-y-5">
                @foreach ($orders as $order)
                    <article class="rounded-[24px] border border-slate-200/80 bg-white p-6 shadow-sm dark:border-tinta-700 dark:bg-tinta-900">
                        <div class="flex flex-col gap-2 border-b border-slate-100 pb-4 dark:border-tinta-700 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pedido #{{ $order->id }}</p>
                                <p class="text-sm text-slate-500 dark:text-slate-400">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center rounded-full bg-menta-100 px-3 py-1 text-xs font-bold uppercase text-menta-800 dark:bg-menta-950 dark:text-menta-300">
                                    {{ $order->status === 'paid' ? 'Pagado' : $order->status }}
                                </span>
                                <span class="text-lg font-extrabold text-slate-900 dark:text-white">{{ precio($order->total_amount) }}</span>
                            </div>
                        </div>

                        <ul class="mt-4 space-y-2">
                            @foreach ($order->productos as $producto)
                                <li class="flex items-center justify-between text-sm">
                                    <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $producto->name }}</span>
                                    <span class="text-slate-500 dark:text-slate-400">{{ precio($producto->price) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

</x-app-layout>
