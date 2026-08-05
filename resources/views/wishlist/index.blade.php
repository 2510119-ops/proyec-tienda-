<x-app-layout>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

        {{-- Encabezado --}}
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-lila-600 dark:text-lila-300">Favoritos</p>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                    Tu lista de deseos
                </h1>
            </div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-cielo-600 dark:text-slate-400 dark:hover:text-cielo-300">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5m6 6-6-6 6-6"></path>
                </svg>
                Seguir explorando
            </a>
        </div>

        @if (session('status'))
            <div class="mb-6 rounded-2xl bg-menta-50 px-5 py-3 text-sm font-semibold text-menta-800 dark:bg-menta-950/40 dark:text-menta-300">
                {{ session('status') }}
            </div>
        @endif

        @if ($items->isEmpty())

            {{-- Estado vacío --}}
            <div class="rounded-[24px] border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm dark:border-tinta-700 dark:bg-tinta-900">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-lila-50 text-lila-500 dark:bg-tinta-800 dark:text-lila-300">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.6Z"></path>
                    </svg>
                </div>
                <h2 class="mt-5 text-lg font-bold text-slate-900 dark:text-white">Aún no tienes favoritos</h2>
                <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                    Marca los celulares que te interesan desde el catálogo para encontrarlos aquí fácilmente.
                </p>
                <a href="{{ route('home') }}" class="mt-6 inline-flex items-center rounded-full bg-lila-500 px-6 py-3 text-sm font-bold text-white transition hover:bg-lila-600">
                    Ver catálogo
                </a>
            </div>

        @else

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($items as $item)
                    @continue(! $item->product)
                    <article class="group flex flex-col overflow-hidden rounded-[24px] border border-slate-200/80 bg-white shadow-suave transition duration-300 hover:-translate-y-1 hover:border-lila-200 hover:shadow-elevada dark:border-tinta-700 dark:bg-tinta-900 dark:hover:border-lila-700">

                        <div class="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-cielo-50 to-lila-50 dark:from-tinta-800 dark:to-tinta-900">
                            @if ($item->product->image_url)
                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" loading="lazy"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center">
                                    <div class="h-28 w-16 rounded-[14px] border-4 border-white bg-gradient-to-br from-cielo-200 to-menta-200 shadow-suave dark:border-tinta-700"></div>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <p class="text-xs font-bold uppercase tracking-wider text-lila-600 dark:text-lila-300">{{ $item->product->brand }}</p>
                            <h3 class="mt-1.5 text-base font-bold leading-snug text-slate-800 dark:text-white">{{ $item->product->name }}</h3>

                            <div class="mt-4 flex items-end justify-between border-t border-slate-100 pt-4 dark:border-tinta-700">
                                <p class="text-xl font-extrabold text-slate-800 dark:text-white">{{ precio($item->product->price) }}</p>
                            </div>

                            <div class="mt-4 flex gap-2">
                                <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" @disabled($item->product->stock <= 0)
                                            class="flex w-full items-center justify-center rounded-full bg-menta-300 px-4 py-2.5 text-xs font-bold text-menta-950 transition hover:bg-menta-400 disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-400 dark:bg-menta-400 dark:hover:bg-menta-300">
                                        {{ $item->product->stock > 0 ? 'Agregar al carrito' : 'Sin existencias' }}
                                    </button>
                                </form>

                                <form action="{{ route('wishlist.toggle') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                    <button type="submit" aria-label="Quitar de favoritos"
                                            class="flex h-10 w-10 items-center justify-center rounded-full text-rose-500 transition hover:bg-rose-50 dark:hover:bg-rose-950/40">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s-6.7-4.35-9.3-8.1C.9 10.3 1.4 6.9 4.2 5.3c2.4-1.4 5.1-.6 6.6 1.2l1.2 1.5 1.2-1.5c1.5-1.8 4.2-2.6 6.6-1.2 2.8 1.6 3.3 5 1.5 7.6C18.7 16.65 12 21 12 21Z"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

</x-app-layout>
