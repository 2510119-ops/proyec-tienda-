@php
    $busqueda = $busqueda ?? request('q', '');

    $promociones = [
        [
            'etiqueta'  => 'Oferta de temporada',
            'titulo'    => 'Hasta 30% en gama alta',
            'texto'     => 'Pantalla AMOLED, carga rápida y cámara profesional. Los buques insignia del año a precio de temporada.',
            'boton'     => 'Ver catálogo',
            'fondo'     => 'from-cielo-100 via-cielo-50 to-lila-100 dark:from-cielo-950 dark:via-tinta-900 dark:to-lila-950',
            'acento'    => 'bg-cielo-200 text-cielo-900 dark:bg-cielo-900 dark:text-cielo-200',
            'pantalla'  => 'from-cielo-300 to-lila-300',
        ],
        [
            'etiqueta'  => 'Envío gratis',
            'titulo'    => 'Recíbelo en 24 horas',
            'texto'     => 'Envío sin costo en todos los pedidos superiores a $500 MXN. Empaque asegurado y rastreo en tiempo real.',
            'boton'     => 'Comprar ahora',
            'fondo'     => 'from-menta-100 via-menta-50 to-cielo-100 dark:from-menta-950 dark:via-tinta-900 dark:to-cielo-950',
            'acento'    => 'bg-menta-200 text-menta-900 dark:bg-menta-900 dark:text-menta-200',
            'pantalla'  => 'from-menta-300 to-cielo-300',
        ],
        [
            'etiqueta'  => 'Meses sin intereses',
            'titulo'    => 'Hasta 12 pagos fijos',
            'texto'     => 'Estrena hoy y paga poco a poco. Sin comisiones ocultas y con garantía oficial de 12 meses.',
            'boton'     => 'Conocer más',
            'fondo'     => 'from-durazno-100 via-durazno-50 to-lila-100 dark:from-durazno-950 dark:via-tinta-900 dark:to-lila-950',
            'acento'    => 'bg-durazno-200 text-durazno-900 dark:bg-durazno-900 dark:text-durazno-200',
            'pantalla'  => 'from-durazno-300 to-lila-300',
        ],
    ];
@endphp

<x-app-layout>

    {{-- ========================= CARRUSEL DE OFERTAS ========================= --}}
    <section class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8"
             x-data="{
                actual: 0,
                total: {{ count($promociones) }},
                reloj: null,
                iniciar() { this.detener(); this.reloj = setInterval(() => this.siguiente(), 6000); },
                detener() { if (this.reloj) { clearInterval(this.reloj); this.reloj = null; } },
                siguiente() { this.actual = (this.actual + 1) % this.total; },
                anterior() { this.actual = (this.actual - 1 + this.total) % this.total; },
                ir(i) { this.actual = i; this.iniciar(); }
             }"
             x-init="iniciar()"
             x-on:mouseenter="detener()"
             x-on:mouseleave="iniciar()"
             x-on:keydown.right.window="siguiente()"
             x-on:keydown.left.window="anterior()"
             aria-roledescription="carrusel"
             aria-label="Promociones destacadas">

        <div class="relative overflow-hidden rounded-[28px] shadow-suave">

            {{-- Riel deslizante: una sola transformación mueve todas las diapositivas. --}}
            <div class="flex transition-transform duration-700 ease-out"
                 x-bind:style="'transform: translateX(-' + (actual * 100) + '%)'">

            @foreach ($promociones as $i => $promo)
                <div class="h-[430px] w-full shrink-0 bg-gradient-to-br {{ $promo['fondo'] }} sm:h-[380px] lg:h-[420px]"
                     role="group"
                     x-bind:aria-hidden="actual !== {{ $i }}"
                     aria-label="Promoción {{ $i + 1 }} de {{ count($promociones) }}">

                    <div class="mx-auto grid h-full max-w-5xl grid-cols-1 items-center gap-6 px-7 py-8 sm:px-12 md:grid-cols-2">
                        <div class="text-center md:text-left">
                            <span class="inline-flex items-center rounded-full px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider {{ $promo['acento'] }}">
                                {{ $promo['etiqueta'] }}
                            </span>
                            <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-slate-800 dark:text-white sm:text-4xl lg:text-[2.75rem]">
                                {{ $promo['titulo'] }}
                            </h2>
                            <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-slate-600 dark:text-slate-300 sm:text-base md:mx-0">
                                {{ $promo['texto'] }}
                            </p>
                            <a href="#catalogo"
                               class="mt-6 inline-flex items-center gap-2 rounded-full bg-menta-300 px-6 py-3 text-sm font-bold text-menta-950 shadow-suave transition hover:-translate-y-0.5 hover:bg-menta-400 hover:shadow-elevada focus:outline-none focus:ring-2 focus:ring-menta-500 dark:bg-menta-400 dark:hover:bg-menta-300">
                                {{ $promo['boton'] }}
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14m-6-6 6 6-6 6"></path>
                                </svg>
                            </a>
                        </div>

                        {{-- Maqueta decorativa de celular --}}
                        <div class="hidden justify-center md:flex" aria-hidden="true">
                            <div class="relative h-60 w-32 rotate-6 rounded-[28px] border-[6px] border-white bg-white shadow-elevada transition-transform duration-500 hover:rotate-0 dark:border-tinta-700 dark:bg-tinta-700 lg:h-72 lg:w-40">
                                <div class="absolute left-1/2 top-2 h-1.5 w-10 -translate-x-1/2 rounded-full bg-slate-200 dark:bg-tinta-600"></div>
                                <div class="mt-5 h-[calc(100%-2.25rem)] rounded-[20px] bg-gradient-to-br {{ $promo['pantalla'] }} opacity-90"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            </div>

            {{-- Controles --}}
            <button type="button" x-on:click="anterior(); iniciar()" aria-label="Promoción anterior"
                    class="absolute left-3 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/80 text-slate-700 shadow-suave backdrop-blur transition hover:bg-white focus:outline-none focus:ring-2 focus:ring-cielo-400 dark:bg-tinta-800/80 dark:text-white dark:hover:bg-tinta-800">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"></path></svg>
            </button>
            <button type="button" x-on:click="siguiente(); iniciar()" aria-label="Siguiente promoción"
                    class="absolute right-3 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/80 text-slate-700 shadow-suave backdrop-blur transition hover:bg-white focus:outline-none focus:ring-2 focus:ring-cielo-400 dark:bg-tinta-800/80 dark:text-white dark:hover:bg-tinta-800">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"></path></svg>
            </button>

            {{-- Indicadores --}}
            <div class="absolute bottom-4 left-1/2 z-10 flex -translate-x-1/2 gap-2">
                @foreach ($promociones as $i => $promo)
                    <button type="button" x-on:click="ir({{ $i }})" aria-label="Ir a la promoción {{ $i + 1 }}"
                            class="h-2.5 rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-cielo-400"
                            x-bind:class="actual === {{ $i }} ? 'w-8 bg-slate-700 dark:bg-white' : 'w-2.5 bg-slate-400/60 hover:bg-slate-500 dark:bg-white/40'"></button>
                @endforeach
            </div>
        </div>

        {{-- Barra de confianza --}}
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
            @php
                $ventajas = [
                    ['t' => 'Envío en 24 h',      'd' => 'Pedidos +$500 MXN',      'c' => 'text-menta-600 dark:text-menta-300'],
                    ['t' => 'Garantía 12 meses',  'd' => 'Cobertura oficial',  'c' => 'text-cielo-600 dark:text-cielo-300'],
                    ['t' => 'Pago seguro',        'd' => 'Transferencia',      'c' => 'text-lila-600 dark:text-lila-300'],
                    ['t' => 'Devolución 30 días', 'd' => 'Sin preguntas',      'c' => 'text-durazno-600 dark:text-durazno-300'],
                ];
            @endphp
            @foreach ($ventajas as $v)
                <div class="rounded-2xl border border-slate-200/80 bg-white px-4 py-3 text-center shadow-suave dark:border-tinta-700 dark:bg-tinta-900 sm:text-left">
                    <p class="text-sm font-bold {{ $v['c'] }}">{{ $v['t'] }}</p>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ $v['d'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ========================= CATÁLOGO ========================= --}}
    <section id="catalogo" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-12 sm:px-6 lg:px-8">

        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-cielo-600 dark:text-cielo-300">Catálogo</p>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-800 dark:text-white sm:text-3xl">
                    @if ($busqueda !== '')
                        Resultados para «{{ $busqueda }}»
                    @else
                        Celulares disponibles
                    @endif
                </h2>
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                {{ $products->count() }} {{ $products->count() === 1 ? 'modelo encontrado' : 'modelos encontrados' }}
                @if ($busqueda !== '' || $marca !== '' || $precioMin || $precioMax)
                    · <a href="{{ route('home') }}" class="font-semibold text-cielo-600 hover:underline dark:text-cielo-300">Limpiar filtros</a>
                @endif
            </p>
        </div>

        {{-- Filtros dinámicos --}}
        <form method="GET" action="{{ route('home') }}#catalogo"
              class="mb-8 grid grid-cols-1 gap-3 rounded-[24px] border border-slate-200/80 bg-white p-5 shadow-sm dark:border-tinta-700 dark:bg-tinta-900 sm:grid-cols-4">
            @if ($busqueda !== '')
                <input type="hidden" name="q" value="{{ $busqueda }}">
            @endif

            <div>
                <label for="marca" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Marca</label>
                <select id="marca" name="marca" onchange="this.form.submit()"
                        class="w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 focus:border-cielo-500 focus:ring-cielo-500 dark:border-tinta-700 dark:bg-tinta-800 dark:text-white">
                    <option value="">Todas las marcas</option>
                    @foreach ($marcas as $m)
                        <option value="{{ $m }}" @selected($marca === $m)>{{ $m }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="precio_min" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Precio mínimo</label>
                <input id="precio_min" name="precio_min" type="number" min="0" step="1" value="{{ $precioMin }}" placeholder="0"
                       class="w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 focus:border-cielo-500 focus:ring-cielo-500 dark:border-tinta-700 dark:bg-tinta-800 dark:text-white">
            </div>

            <div>
                <label for="precio_max" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Precio máximo</label>
                <input id="precio_max" name="precio_max" type="number" min="0" step="1" value="{{ $precioMax }}" placeholder="Sin límite"
                       class="w-full rounded-xl border-slate-200 bg-white text-sm text-slate-900 focus:border-cielo-500 focus:ring-cielo-500 dark:border-tinta-700 dark:bg-tinta-800 dark:text-white">
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="w-full rounded-full bg-cielo-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-cielo-700 dark:bg-cielo-500 dark:hover:bg-cielo-400">
                    Filtrar
                </button>
            </div>
        </form>

        @if ($products->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $product)
                    <article class="group flex flex-col overflow-hidden rounded-[24px] border border-slate-200/80 bg-white shadow-suave transition duration-300 hover:-translate-y-1 hover:border-cielo-200 hover:shadow-elevada dark:border-tinta-700 dark:bg-tinta-900 dark:hover:border-cielo-700">

                        {{-- Imagen --}}
                        <div class="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-cielo-50 to-lila-50 dark:from-tinta-800 dark:to-tinta-900">
                            @if ($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center">
                                    <div class="h-28 w-16 rounded-[14px] border-4 border-white bg-gradient-to-br from-cielo-200 to-menta-200 shadow-suave dark:border-tinta-700"></div>
                                </div>
                            @endif

                            @if ($product->stock <= 0)
                                <span class="absolute left-3 top-3 rounded-full bg-slate-700/90 px-3 py-1 text-xs font-bold text-white">Agotado</span>
                            @elseif ($product->stock <= 3)
                                <span class="absolute left-3 top-3 rounded-full bg-durazno-200 px-3 py-1 text-xs font-bold text-durazno-900">¡Últimas {{ $product->stock }}!</span>
                            @else
                                <span class="absolute left-3 top-3 rounded-full bg-menta-200 px-3 py-1 text-xs font-bold text-menta-900">Disponible</span>
                            @endif
                        </div>

                        {{-- Datos --}}
                        <div class="flex flex-1 flex-col p-5">
                            <p class="text-xs font-bold uppercase tracking-wider text-lila-600 dark:text-lila-300">{{ $product->brand }}</p>
                            <h3 class="mt-1.5 text-base font-bold leading-snug text-slate-800 dark:text-white">{{ $product->name }}</h3>

                            @if ($product->description)
                                <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">
                                    {{ \Illuminate\Support\Str::limit($product->description, 72) }}
                                </p>
                            @endif

                            <div class="mt-4 flex items-end justify-between border-t border-slate-100 pt-4 dark:border-tinta-700">
                                <div>
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Precio</p>
                                    <p class="text-xl font-extrabold text-slate-800 dark:text-white">
                                        {{ precio($product->price) }}
                                    </p>
                                </div>
                                <span class="text-xs text-slate-400 dark:text-slate-500">{{ $product->stock }} en stock</span>
                            </div>

                            {{-- Agregar al carrito / favoritos --}}
                            <div class="mt-4 flex gap-2">
                                <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" @disabled($product->stock <= 0)
                                            class="flex w-full items-center justify-center gap-2 rounded-full bg-menta-300 px-4 py-3 text-sm font-bold text-menta-950 transition hover:bg-menta-400 focus:outline-none focus:ring-2 focus:ring-menta-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:bg-slate-200 disabled:text-slate-400 dark:bg-menta-400 dark:hover:bg-menta-300 dark:focus:ring-offset-tinta-900 dark:disabled:bg-tinta-700 dark:disabled:text-slate-500">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="9" cy="20" r="1.5"></circle><circle cx="18" cy="20" r="1.5"></circle>
                                            <path d="M2 3h2.2l2.3 12.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 2-1.55L21 8H5.3"></path>
                                        </svg>
                                        {{ $product->stock > 0 ? 'Agregar al carrito' : 'Sin existencias' }}
                                    </button>
                                </form>
                                @auth
                                    @php $enFavoritos = $favoritos->contains($product->id); @endphp
                                    <form action="{{ route('wishlist.toggle') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" aria-label="{{ $enFavoritos ? 'Quitar de favoritos' : 'Agregar a favoritos' }}"
                                                class="flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 transition hover:border-rose-300 hover:bg-rose-50 dark:border-tinta-600 dark:hover:border-rose-700 dark:hover:bg-rose-950/40 {{ $enFavoritos ? 'text-rose-500' : 'text-slate-400' }}">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="{{ $enFavoritos ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                                                <path d="M12 21s-6.7-4.35-9.3-8.1C.9 10.3 1.4 6.9 4.2 5.3c2.4-1.4 5.1-.6 6.6 1.2l1.2 1.5 1.2-1.5c1.5-1.8 4.2-2.6 6.6-1.2 2.8 1.6 3.3 5 1.5 7.6C18.7 16.65 12 21 12 21Z"></path>
                                            </svg>
                                        </button>
                                    </form>
                                @endauth
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            {{-- Estado vacío --}}
            <div class="rounded-[24px] border border-dashed border-slate-300 bg-white px-6 py-16 text-center dark:border-tinta-700 dark:bg-tinta-900">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-cielo-50 text-cielo-500 dark:bg-tinta-800 dark:text-cielo-300">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path>
                    </svg>
                </div>
                <h3 class="mt-5 text-lg font-bold text-slate-800 dark:text-white">
                    @if ($busqueda !== '')
                        No encontramos celulares para «{{ $busqueda }}»
                    @else
                        Aún no hay celulares en el catálogo
                    @endif
                </h3>
                <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                    @if ($busqueda !== '')
                        Revisa la ortografía o explora todo el catálogo disponible.
                    @else
                        El administrador todavía no ha publicado productos. Vuelve pronto.
                    @endif
                </p>
                @if ($busqueda !== '')
                    <a href="{{ route('home') }}" class="mt-6 inline-flex items-center rounded-full bg-cielo-500 px-6 py-3 text-sm font-bold text-white transition hover:bg-cielo-600">
                        Ver todo el catálogo
                    </a>
                @endif
            </div>
        @endif
    </section>

</x-app-layout>
