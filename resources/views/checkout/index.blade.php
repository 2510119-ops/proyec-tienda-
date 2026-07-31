<x-app-layout>

    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">

        {{-- Encabezado --}}
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-cielo-600 dark:text-cielo-300">Pago</p>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                    Completa tu compra
                </h1>
            </div>
            <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-cielo-600 dark:text-slate-400 dark:hover:text-cielo-300">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5m6 6-6-6 6-6"></path>
                </svg>
                Volver al carrito
            </a>
        </div>

        @if ($items->isEmpty())

            {{-- Sin artículos no hay nada que pagar --}}
            <div class="rounded-[24px] border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm dark:border-tinta-700 dark:bg-tinta-900">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-durazno-50 text-durazno-500 dark:bg-tinta-800 dark:text-durazno-300">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle><path d="M12 8v5m0 3h.01"></path>
                    </svg>
                </div>
                <h2 class="mt-5 text-lg font-bold text-slate-900 dark:text-white">No hay nada que pagar</h2>
                <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                    Tu carrito está vacío. Agrega al menos un celular para continuar con el pago.
                </p>
                <a href="{{ route('home') }}" class="mt-6 inline-flex items-center rounded-full bg-cielo-500 px-6 py-3 text-sm font-bold text-white transition hover:bg-cielo-600">
                    Ver catálogo
                </a>
            </div>

        @else

            <div class="grid gap-6 lg:grid-cols-5">

                {{-- Formulario de pago --}}
                <form action="{{ route('checkout.process') }}" method="POST"
                      x-data="{ metodo: '{{ old('payment_method', 'transferencia') }}' }"
                      class="space-y-5 rounded-[24px] border border-slate-200/80 bg-white p-6 shadow-sm dark:border-tinta-700 dark:bg-tinta-900 lg:col-span-3 lg:p-8">
                    @csrf

                    <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Datos de pago</h2>

                    {{-- Método de pago --}}
                    <fieldset>
                        <legend class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Método de pago</legend>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border p-4 transition"
                                   x-bind:class="metodo === 'transferencia'
                                        ? 'border-menta-500 bg-menta-50 dark:border-menta-500 dark:bg-menta-950/40'
                                        : 'border-slate-200 hover:border-slate-300 dark:border-tinta-700 dark:hover:border-tinta-600'">
                                <input type="radio" name="payment_method" value="transferencia" x-model="metodo"
                                       class="mt-0.5 h-4 w-4 border-slate-300 text-menta-600 focus:ring-menta-500 dark:border-tinta-600 dark:bg-tinta-800">
                                <span>
                                    <span class="block text-sm font-bold text-slate-900 dark:text-white">Transferencia</span>
                                    <span class="mt-0.5 block text-xs text-slate-500 dark:text-slate-400">Depósito bancario (simulado)</span>
                                </span>
                            </label>

                            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border p-4 transition"
                                   x-bind:class="metodo === 'paypal'
                                        ? 'border-cielo-500 bg-cielo-50 dark:border-cielo-500 dark:bg-cielo-950/40'
                                        : 'border-slate-200 hover:border-slate-300 dark:border-tinta-700 dark:hover:border-tinta-600'">
                                <input type="radio" name="payment_method" value="paypal" x-model="metodo"
                                       class="mt-0.5 h-4 w-4 border-slate-300 text-cielo-600 focus:ring-cielo-500 dark:border-tinta-600 dark:bg-tinta-800">
                                <span>
                                    <span class="block text-sm font-bold text-slate-900 dark:text-white">PayPal</span>
                                    <span class="mt-0.5 block text-xs text-slate-500 dark:text-slate-400">Pago en línea (simulado)</span>
                                </span>
                            </label>
                        </div>
                        @error('payment_method')
                            <p class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    {{-- Titular --}}
                    <div>
                        <label for="nombre_titular" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                            Nombre del titular
                        </label>
                        <input id="nombre_titular" name="nombre_titular" type="text" required
                               value="{{ old('nombre_titular', auth()->user()->name) }}"
                               placeholder="Como aparece en tu cuenta bancaria"
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-menta-500 focus:ring-2 focus:ring-menta-500 dark:border-tinta-700 dark:bg-tinta-800 dark:text-white dark:placeholder:text-slate-500">
                        @error('nombre_titular')
                            <p class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Correo --}}
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                            Correo de confirmación
                        </label>
                        <input id="email" name="email" type="email" required
                               value="{{ old('email', auth()->user()->email) }}"
                               placeholder="tucorreo@ejemplo.com"
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-menta-500 focus:ring-2 focus:ring-menta-500 dark:border-tinta-700 dark:bg-tinta-800 dark:text-white dark:placeholder:text-slate-500">
                        @error('email')
                            <p class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Datos de transferencia (solo si aplica) --}}
                    <div x-show="metodo === 'transferencia'" x-cloak
                         class="rounded-2xl border border-cielo-200 bg-cielo-50 p-4 dark:border-cielo-900 dark:bg-cielo-950/40">
                        <p class="text-sm font-bold text-cielo-900 dark:text-cielo-200">Datos para la transferencia</p>
                        <dl class="mt-3 space-y-1.5 text-xs">
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">Banco</dt>
                                <dd class="font-semibold text-slate-900 dark:text-white">Banco Demo KDLS</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">CLABE</dt>
                                <dd class="font-mono font-semibold text-slate-900 dark:text-white">0123 4567 8901 2345 67</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-slate-500 dark:text-slate-400">Beneficiario</dt>
                                <dd class="font-semibold text-slate-900 dark:text-white">KDLS Store S.A. de C.V.</dd>
                            </div>
                        </dl>
                        <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                            Estos datos son de demostración: el pedido se registra sin cargo real.
                        </p>
                    </div>

                    <button type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-full bg-menta-700 px-4 py-3.5 text-sm font-bold text-white transition hover:bg-menta-800 focus:outline-none focus:ring-2 focus:ring-menta-500 focus:ring-offset-2 dark:bg-menta-500 dark:text-menta-950 dark:hover:bg-menta-400 dark:focus:ring-offset-tinta-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m5 13 4 4L19 7"></path>
                        </svg>
                        Confirmar pedido · {{ precio($subtotal) }}
                    </button>

                    <p class="text-center text-xs text-slate-400 dark:text-slate-500">
                        Al confirmar aceptas los términos de compra de KDLS Store.
                    </p>
                </form>

                {{-- Resumen lateral --}}
                <aside class="lg:col-span-2">
                    <div class="rounded-[24px] border border-slate-200/80 bg-white p-6 shadow-sm dark:border-tinta-700 dark:bg-tinta-900 lg:sticky lg:top-24">
                        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white">Tu pedido</h2>

                        <ul class="mt-5 divide-y divide-slate-100 dark:divide-tinta-700">
                            @foreach ($items as $item)
                                @continue(! $item->product)
                                <li class="flex items-start justify-between gap-3 py-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $item->product->name }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                            {{ $item->product->brand }} · {{ $item->quantity }} × {{ precio($item->product->price) }}
                                        </p>
                                    </div>
                                    <span class="shrink-0 text-sm font-bold text-slate-900 dark:text-white">
                                        {{ precio($item->product->price * $item->quantity) }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>

                        <dl class="mt-4 space-y-2.5 border-t border-slate-100 pt-4 text-sm dark:border-tinta-700">
                            <div class="flex justify-between">
                                <dt class="text-slate-500 dark:text-slate-400">Subtotal</dt>
                                <dd class="font-semibold text-slate-900 dark:text-white">{{ precio($subtotal) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-500 dark:text-slate-400">Envío</dt>
                                <dd class="font-semibold text-menta-700 dark:text-menta-300">Gratis</dd>
                            </div>
                        </dl>

                        <div class="mt-4 flex items-end justify-between rounded-[20px] bg-crema p-4 dark:bg-tinta-800">
                            <span class="text-sm font-semibold text-slate-500 dark:text-slate-400">Total</span>
                            <span class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ precio($subtotal) }}</span>
                        </div>

                        <ul class="mt-5 space-y-2 text-xs text-slate-500 dark:text-slate-400">
                            <li class="flex items-center gap-2">
                                <svg class="h-4 w-4 shrink-0 text-menta-700 dark:text-menta-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4L19 7"></path></svg>
                                Garantía oficial de 12 meses
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="h-4 w-4 shrink-0 text-menta-700 dark:text-menta-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4L19 7"></path></svg>
                                Devoluciones sin costo por 30 días
                            </li>
                        </ul>
                    </div>
                </aside>
            </div>
        @endif
    </section>

</x-app-layout>
