<x-app-layout>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

        {{-- Encabezado --}}
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-cielo-600 dark:text-cielo-300">Carrito</p>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                    Tus celulares seleccionados
                </h1>
            </div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-cielo-600 dark:text-slate-400 dark:hover:text-cielo-300">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5m6 6-6-6 6-6"></path>
                </svg>
                Seguir comprando
            </a>
        </div>

        @if ($items->isEmpty())

            {{-- Estado vacío --}}
            <div class="rounded-[24px] border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm dark:border-tinta-700 dark:bg-tinta-900">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-cielo-50 text-cielo-500 dark:bg-tinta-800 dark:text-cielo-300">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="20" r="1.5"></circle><circle cx="18" cy="20" r="1.5"></circle>
                        <path d="M2 3h2.2l2.3 12.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 2-1.55L21 8H5.3"></path>
                    </svg>
                </div>
                <h2 class="mt-5 text-lg font-bold text-slate-900 dark:text-white">Tu carrito está vacío</h2>
                <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                    Explora el catálogo y agrega el celular que estás buscando para iniciar tu compra.
                </p>
                <a href="{{ route('home') }}" class="mt-6 inline-flex items-center rounded-full bg-cielo-500 px-6 py-3 text-sm font-bold text-white transition hover:bg-cielo-600">
                    Ver catálogo
                </a>
            </div>

        @else

            <div class="grid gap-6 lg:grid-cols-3">

                {{-- Columna izquierda: productos --}}
                <div class="space-y-4 lg:col-span-2">
                    @foreach ($items as $item)
                        @continue(! $item->product)
                        <article class="flex flex-col gap-4 rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-tinta-700 dark:bg-tinta-900 sm:flex-row sm:items-center">

                            {{-- Miniatura --}}
                            <div class="h-20 w-20 shrink-0 overflow-hidden rounded-[18px] bg-gradient-to-br from-cielo-50 to-lila-50 dark:from-tinta-800 dark:to-tinta-800">
                                @if ($item->product->image_url)
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover" loading="lazy">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-sm font-extrabold uppercase text-cielo-600 dark:text-cielo-300">
                                        {{ mb_substr($item->product->brand, 0, 2) }}
                                    </div>
                                @endif
                            </div>

                            {{-- Datos --}}
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold uppercase tracking-wider text-lila-600 dark:text-lila-300">{{ $item->product->brand }}</p>
                                <h2 class="mt-1 truncate text-base font-bold text-slate-900 dark:text-white">{{ $item->product->name }}</h2>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                    Cantidad: <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $item->quantity }}</span>
                                    <span class="mx-1.5 text-slate-300 dark:text-slate-600">·</span>
                                    {{ precio($item->product->price) }} c/u
                                </p>
                            </div>

                            {{-- Importe + eliminar --}}
                            <div class="flex items-center justify-between gap-4 border-t border-slate-100 pt-4 dark:border-tinta-700 sm:border-0 sm:pt-0">
                                <div class="sm:text-right">
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Subtotal</p>
                                    <p class="text-lg font-extrabold text-slate-900 dark:text-white">
                                        {{ precio($item->product->price * $item->quantity) }}
                                    </p>
                                </div>

                                <form action="{{ route('cart.remove', $item) }}" method="POST">
                                    @csrf
                                    <button type="submit" aria-label="Eliminar {{ $item->product->name }} del carrito"
                                            class="flex h-10 w-10 items-center justify-center rounded-full text-slate-400 transition hover:bg-rose-50 hover:text-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-300 dark:hover:bg-rose-950/50 dark:hover:text-rose-400">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 7h16M10 11v6m4-6v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4h6v3"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Columna derecha: resumen --}}
                <aside class="lg:col-span-1">
                    <div class="rounded-[24px] border border-slate-200/80 bg-white p-6 shadow-sm dark:border-tinta-700 dark:bg-tinta-900 lg:sticky lg:top-24">
                        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Resumen de la orden</h2>

                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex items-center justify-between">
                                <dt class="text-slate-500 dark:text-slate-400">Artículos</dt>
                                <dd class="font-semibold text-slate-900 dark:text-white">{{ $items->sum('quantity') }}</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-slate-500 dark:text-slate-400">Subtotal</dt>
                                <dd class="font-semibold text-slate-900 dark:text-white">{{ precio($subtotal) }}</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-slate-500 dark:text-slate-400">Envío</dt>
                                <dd class="font-semibold text-menta-700 dark:text-menta-300">Gratis</dd>
                            </div>
                        </dl>

                        <div class="mt-5 rounded-[20px] bg-crema p-4 dark:bg-tinta-800">
                            <div class="flex items-end justify-between">
                                <span class="text-sm font-semibold text-slate-500 dark:text-slate-400">Total estimado</span>
                                <span class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ precio($subtotal) }}</span>
                            </div>
                        </div>

                        @auth
                            <a href="{{ route('checkout') }}"
                               class="mt-6 flex w-full items-center justify-center gap-2 rounded-full bg-menta-700 px-4 py-3.5 text-sm font-bold text-white transition hover:bg-menta-800 focus:outline-none focus:ring-2 focus:ring-menta-500 focus:ring-offset-2 dark:bg-menta-500 dark:text-menta-950 dark:hover:bg-menta-400 dark:focus:ring-offset-tinta-900">
                                Proceder al pago
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14m-6-6 6 6-6 6"></path>
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="mt-6 flex w-full items-center justify-center gap-2 rounded-full bg-menta-700 px-4 py-3.5 text-sm font-bold text-white transition hover:bg-menta-800 focus:outline-none focus:ring-2 focus:ring-menta-500 focus:ring-offset-2 dark:bg-menta-500 dark:text-menta-950 dark:hover:bg-menta-400 dark:focus:ring-offset-tinta-900">
                                Inicia sesión para pagar
                            </a>
                            <p class="mt-3 text-center text-xs text-slate-500 dark:text-slate-400">
                                Necesitas una cuenta para completar la compra.
                            </p>
                        @endauth

                        <p class="mt-4 flex items-center justify-center gap-1.5 text-xs text-slate-400 dark:text-slate-500">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="10" width="16" height="10" rx="2"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                            </svg>
                            Pago protegido por transferencia verificada
                        </p>
                    </div>
                </aside>
            </div>
        @endif
    </section>

</x-app-layout>
