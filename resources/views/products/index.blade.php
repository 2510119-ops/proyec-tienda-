<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KDLS Store</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.13/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-neutral text-slate-900 font-sans">
<div class="min-h-screen bg-neutral">
    <nav class="border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
            <a href="/" class="text-xl font-semibold tracking-tight text-slate-900">KDLS Store</a>
            <div class="flex items-center gap-4 text-sm text-secondary">
                @auth
                    <a href="/cart" class="transition hover:text-primary">Carrito</a>
                    @if(auth()->user()->is_admin)
                        <a href="/admin/products" class="transition hover:text-primary">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="transition hover:text-primary">Cerrar sesión</button>
                    </form>
                @else
                    <a href="/login" class="transition hover:text-primary">Iniciar sesión</a>
                    <a href="/register" class="transition hover:text-primary">Registro</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        @if(session('status'))
            <div class="mb-6 rounded-xl border border-[#2EE59D]/30 bg-[#2EE59D]/10 px-4 py-3 text-sm font-medium text-slate-700">
                {{ session('status') }}
            </div>
        @endif

        <section class="grid gap-6 rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm lg:grid-cols-[1.1fr_0.9fr] lg:p-10">
            <div class="flex flex-col justify-center">
                <span class="mb-4 inline-flex w-fit items-center rounded-full bg-[#2EE59D]/15 px-3 py-1 text-sm font-medium text-slate-700">New Arrival</span>
                <h1 class="text-4xl font-semibold tracking-tight text-slate-900 sm:text-5xl">Fresh tech for your everyday life</h1>
                <p class="mt-4 max-w-xl text-lg leading-8 text-secondary">Discover premium smartphones with elegant design, powerful performance and fast delivery.</p>
                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="#catalog" class="rounded-full bg-primary px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Shop Now</a>
                    <a href="/cart" class="text-sm font-semibold text-slate-700 transition hover:text-primary">View Cart</a>
                </div>
            </div>
            <div class="flex items-center justify-center rounded-[24px] bg-slate-50 p-6">
                <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=900&q=80" alt="Smartphone showcase" class="h-[320px] w-full max-w-[420px] rounded-[24px] object-cover shadow-lg">
            </div>
        </section>

        <section id="catalog" class="mt-10">
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-primary">Latest Devices</p>
                    <h2 class="mt-2 text-2xl font-semibold text-slate-900">Explore our curated collection</h2>
                </div>
                <div class="flex items-center gap-2 rounded-full border border-slate-200 bg-white p-1 shadow-sm">
                    <button class="rounded-full bg-primary px-3 py-2 text-sm font-medium text-white">Grid</button>
                    <button class="rounded-full px-3 py-2 text-sm font-medium text-secondary">List</button>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach($products as $product)
                    <article class="group overflow-hidden rounded-[24px] border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="relative p-5">
                            <span class="absolute right-5 top-5 rounded-full bg-[#2EE59D]/15 px-3 py-1 text-xs font-semibold text-slate-700">New</span>
                            <div class="flex h-44 items-center justify-center rounded-[20px] bg-slate-50">
                                <div class="text-center">
                                    <div class="text-sm font-semibold uppercase tracking-[0.2em] text-secondary">{{ $product->brand }}</div>
                                    <div class="mt-2 text-lg font-semibold text-slate-900">{{ $product->name }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="px-5 pb-5">
                            <p class="text-sm leading-6 text-secondary">{{ Str::limit($product->description, 90) }}</p>
                            <div class="mt-4 flex items-center justify-between">
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-[0.24em] text-primary">From</div>
                                    <div class="text-xl font-semibold text-slate-900">$ {{ number_format($product->price, 2) }}</div>
                                </div>
                                <form action="/cart/add" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button class="rounded-full bg-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">Add</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </main>
</div>
</body>
</html>
