<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="KDLS Store — Tienda de celulares: los últimos modelos con envío rápido y garantía.">

    <title>@yield('titulo', 'KDLS Store · Celulares de última generación')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Aplica el tema guardado ANTES de pintar para evitar el parpadeo blanco. --}}
    <script>
        (function () {
            var tema = localStorage.getItem('tema');
            var prefiereOscuro = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (tema === 'oscuro' || (!tema && prefiereOscuro)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <style>[x-cloak]{display:none !important;}</style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Store global de Alpine: se registra antes de Alpine.start() del bundle diferido. --}}
    <script>
        document.addEventListener('alpine:init', function () {
            Alpine.store('tema', {
                oscuro: document.documentElement.classList.contains('dark'),
                alternar() {
                    this.oscuro = !this.oscuro;
                    document.documentElement.classList.toggle('dark', this.oscuro);
                    localStorage.setItem('tema', this.oscuro ? 'oscuro' : 'claro');
                },
            });
        });
    </script>
</head>

<body class="min-h-screen bg-crema font-sans text-slate-700 antialiased transition-colors duration-300 dark:bg-tinta-950 dark:text-slate-200">

<a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[60] focus:rounded-full focus:bg-menta-300 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-menta-950">
    Saltar al contenido
</a>

<header x-data="{ menuAbierto: false }" class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/85 backdrop-blur-md dark:border-tinta-700 dark:bg-tinta-900/85">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center gap-4 lg:h-[72px]">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-cielo-300 to-menta-300 shadow-suave">
                    <svg class="h-5 w-5 text-cielo-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="6" y="2" width="12" height="20" rx="3"></rect>
                        <path d="M11 18h2"></path>
                    </svg>
                </span>
                <span class="hidden text-lg font-extrabold tracking-tight text-slate-800 dark:text-white sm:block">
                    KDLS<span class="text-cielo-500 dark:text-cielo-300">Store</span>
                </span>
            </a>

            {{-- Buscador amplio (escritorio) --}}
            <form action="{{ route('home') }}" method="GET" role="search" class="hidden flex-1 justify-center lg:flex">
                <label for="buscador" class="sr-only">Buscar celulares</label>
                <div class="relative w-full max-w-2xl">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path>
                        </svg>
                    </span>
                    <input id="buscador" type="search" name="q" value="{{ request('q') }}"
                           placeholder="Busca por modelo o marca: iPhone, Samsung, Xiaomi…"
                           class="w-full rounded-full border-slate-200 bg-crema py-2.5 pl-12 pr-28 text-sm text-slate-700 placeholder:text-slate-400 focus:border-cielo-300 focus:bg-white focus:ring-2 focus:ring-cielo-200 dark:border-tinta-700 dark:bg-tinta-800 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-cielo-500 dark:focus:bg-tinta-800 dark:focus:ring-cielo-900">
                    <button type="submit" class="absolute inset-y-1 right-1 rounded-full bg-cielo-500 px-5 text-sm font-semibold text-white transition hover:bg-cielo-600 focus:outline-none focus:ring-2 focus:ring-cielo-300 dark:bg-cielo-600 dark:hover:bg-cielo-500">
                        Buscar
                    </button>
                </div>
            </form>

            <div class="ms-auto flex items-center gap-1.5 sm:gap-2">

                {{-- Toggle modo claro / oscuro --}}
                <button type="button" x-on:click="$store.tema.alternar()"
                        x-bind:aria-label="$store.tema.oscuro ? 'Activar modo claro' : 'Activar modo oscuro'"
                        title="Cambiar tema"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 transition hover:border-cielo-200 hover:text-cielo-600 focus:outline-none focus:ring-2 focus:ring-cielo-200 dark:border-tinta-700 dark:bg-tinta-800 dark:text-slate-300 dark:hover:text-menta-300">
                    <svg x-show="!$store.tema.oscuro" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"></path>
                    </svg>
                    <svg x-show="$store.tema.oscuro" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"></path>
                    </svg>
                </button>

                {{-- Carrito --}}
                <a href="{{ route('cart.index') }}" aria-label="Ver carrito de compras"
                   class="relative flex h-10 items-center gap-2 rounded-full border border-slate-200 bg-white px-3 text-slate-600 transition hover:border-menta-300 hover:text-menta-700 focus:outline-none focus:ring-2 focus:ring-menta-200 dark:border-tinta-700 dark:bg-tinta-800 dark:text-slate-200 dark:hover:border-menta-500 dark:hover:text-menta-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="20" r="1.5"></circle><circle cx="18" cy="20" r="1.5"></circle>
                        <path d="M2 3h2.2l2.3 12.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 2-1.55L21 8H5.3"></path>
                    </svg>
                    <span class="hidden text-sm font-semibold sm:block">Carrito</span>
                    @if (($totalCarrito ?? 0) > 0)
                        <span class="absolute -right-1 -top-1 flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-durazno-400 px-1 text-[11px] font-bold text-durazno-950">
                            {{ $totalCarrito > 99 ? '99+' : $totalCarrito }}
                        </span>
                    @endif
                </a>

                {{-- Autenticación --}}
                @auth
                    <div x-data="{ abierto: false }" class="relative hidden sm:block">
                        <button type="button" x-on:click="abierto = !abierto" x-bind:aria-expanded="abierto" aria-haspopup="true"
                                class="flex h-10 items-center gap-2 rounded-full border border-slate-200 bg-white px-3 text-sm font-semibold text-slate-700 transition hover:border-cielo-200 focus:outline-none focus:ring-2 focus:ring-cielo-200 dark:border-tinta-700 dark:bg-tinta-800 dark:text-slate-100">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-lila-200 text-xs font-bold text-lila-900 dark:bg-lila-500 dark:text-white">
                                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[9rem] truncate">{{ auth()->user()->name }}</span>
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.3 7.3a1 1 0 0 1 1.4 0L10 10.6l3.3-3.3a1 1 0 1 1 1.4 1.4l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 0 1 0-1.4Z" clip-rule="evenodd"/>
                            </svg>
                        </button>

                        <div x-show="abierto" x-cloak x-on:click.outside="abierto = false" x-transition.origin.top.right
                             class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-slate-200 bg-white py-2 shadow-elevada dark:border-tinta-700 dark:bg-tinta-800">
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 text-sm text-slate-600 transition hover:bg-cielo-50 hover:text-cielo-700 dark:text-slate-200 dark:hover:bg-tinta-700">Mi panel</a>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-slate-600 transition hover:bg-cielo-50 hover:text-cielo-700 dark:text-slate-200 dark:hover:bg-tinta-700">Mi perfil</a>
                            @if (auth()->user()->is_admin)
                                <a href="{{ route('admin.products') }}" class="block px-4 py-2.5 text-sm font-semibold text-lila-700 transition hover:bg-lila-50 dark:text-lila-300 dark:hover:bg-tinta-700">Administrar catálogo</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 dark:border-tinta-700">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2.5 text-left text-sm text-durazno-600 transition hover:bg-durazno-50 dark:text-durazno-300 dark:hover:bg-tinta-700">Cerrar sesión</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden h-10 items-center rounded-full px-4 text-sm font-semibold text-slate-600 transition hover:text-cielo-600 dark:text-slate-300 dark:hover:text-cielo-300 sm:flex">
                        Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}" class="hidden h-10 items-center rounded-full bg-cielo-500 px-4 text-sm font-semibold text-white shadow-suave transition hover:bg-cielo-600 focus:outline-none focus:ring-2 focus:ring-cielo-300 dark:bg-cielo-600 dark:hover:bg-cielo-500 sm:flex">
                        Crear cuenta
                    </a>
                @endauth

                {{-- Botón menú móvil --}}
                <button type="button" x-on:click="menuAbierto = !menuAbierto" aria-label="Abrir menú"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 transition dark:border-tinta-700 dark:bg-tinta-800 dark:text-slate-200 sm:hidden">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path x-show="!menuAbierto" d="M4 7h16M4 12h16M4 17h16"></path>
                        <path x-show="menuAbierto" x-cloak d="M6 6l12 12M18 6 6 18"></path>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Buscador móvil / tablet --}}
        <form action="{{ route('home') }}" method="GET" role="search" class="pb-3 lg:hidden">
            <label for="buscador-movil" class="sr-only">Buscar celulares</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path>
                    </svg>
                </span>
                <input id="buscador-movil" type="search" name="q" value="{{ request('q') }}" placeholder="Busca tu próximo celular…"
                       class="w-full rounded-full border-slate-200 bg-crema py-2.5 pl-12 pr-4 text-sm placeholder:text-slate-400 focus:border-cielo-300 focus:ring-2 focus:ring-cielo-200 dark:border-tinta-700 dark:bg-tinta-800 dark:text-slate-100 dark:placeholder:text-slate-500">
            </div>
        </form>

        {{-- Menú móvil desplegable --}}
        <div x-show="menuAbierto" x-cloak x-transition class="border-t border-slate-100 py-3 dark:border-tinta-700 sm:hidden">
            @auth
                <p class="px-1 pb-2 text-sm font-semibold text-slate-800 dark:text-white">{{ auth()->user()->name }}</p>
                <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-600 hover:bg-cielo-50 dark:text-slate-200 dark:hover:bg-tinta-800">Mi panel</a>
                <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-600 hover:bg-cielo-50 dark:text-slate-200 dark:hover:bg-tinta-800">Mi perfil</a>
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.products') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-lila-700 hover:bg-lila-50 dark:text-lila-300 dark:hover:bg-tinta-800">Administrar catálogo</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-sm text-durazno-600 hover:bg-durazno-50 dark:text-durazno-300 dark:hover:bg-tinta-800">Cerrar sesión</button>
                </form>
            @else
                <div class="flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 rounded-full border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 dark:border-tinta-700 dark:text-slate-200">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="flex-1 rounded-full bg-cielo-500 px-4 py-2.5 text-center text-sm font-semibold text-white">Crear cuenta</a>
                </div>
            @endauth
        </div>
    </div>
</header>

@isset($header)
    <div class="border-b border-slate-200/70 bg-white dark:border-tinta-700 dark:bg-tinta-900">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            {{ $header }}
        </div>
    </div>
@endisset

<main id="contenido">
    @if (session('status'))
        <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3 rounded-2xl border border-menta-200 bg-menta-50 px-4 py-3 text-sm font-medium text-menta-900 dark:border-menta-800 dark:bg-menta-950/60 dark:text-menta-200">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"></circle><path d="m8.5 12.5 2.5 2.5 4.5-5"></path>
                </svg>
                {{ session('status') }}
            </div>
        </div>
    @endif

    {{ $slot ?? '' }}
    @yield('contenido')
</main>

<footer class="mt-16 border-t border-slate-200/70 bg-white dark:border-tinta-700 dark:bg-tinta-900">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-3 lg:px-8">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-cielo-300 to-menta-300">
                    <svg class="h-4 w-4 text-cielo-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <rect x="6" y="2" width="12" height="20" rx="3"></rect><path d="M11 18h2"></path>
                    </svg>
                </span>
                <span class="text-base font-extrabold text-slate-800 dark:text-white">KDLS<span class="text-cielo-500 dark:text-cielo-300">Store</span></span>
            </div>
            <p class="mt-3 max-w-xs text-sm leading-6 text-slate-500 dark:text-slate-400">
                Celulares de última generación con garantía oficial y envío a todo el país.
            </p>
        </div>
        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800 dark:text-white">Comprar</h3>
            <ul class="mt-3 space-y-2 text-sm text-slate-500 dark:text-slate-400">
                <li><a href="{{ route('home') }}" class="transition hover:text-cielo-600 dark:hover:text-cielo-300">Catálogo completo</a></li>
                <li><a href="{{ route('cart.index') }}" class="transition hover:text-cielo-600 dark:hover:text-cielo-300">Mi carrito</a></li>
            </ul>
        </div>
        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-800 dark:text-white">Compra protegida</h3>
            <ul class="mt-3 space-y-2 text-sm text-slate-500 dark:text-slate-400">
                <li>Pago por transferencia verificada</li>
                <li>Garantía de 12 meses</li>
                <li>Devoluciones sin costo (30 días)</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-slate-100 py-5 text-center text-xs text-slate-400 dark:border-tinta-800 dark:text-slate-500">
        © {{ date('Y') }} KDLS Store · Proyecto académico
    </div>
</footer>

</body>
</html>
