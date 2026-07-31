<x-app-layout>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

        {{-- Encabezado --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-lila-600 dark:text-lila-300">Administración</p>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                    Gestión del catálogo
                </h1>
            </div>
            <a href="{{ route('admin.products.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-full bg-menta-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-menta-800 focus:outline-none focus:ring-2 focus:ring-menta-500 focus:ring-offset-2 dark:bg-menta-500 dark:text-menta-950 dark:hover:bg-menta-400 dark:focus:ring-offset-tinta-950">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg>
                Nuevo producto
            </a>
        </div>

        {{-- Métricas --}}
        @php
            $valorInventario = $products->sum(fn ($p) => $p->price * $p->stock);
            $sinStock = $products->where('stock', '<=', 0)->count();
        @endphp
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-[20px] border border-slate-200/80 bg-white p-5 shadow-sm dark:border-tinta-700 dark:bg-tinta-900">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Productos</p>
                <p class="mt-1.5 text-2xl font-extrabold text-slate-900 dark:text-white">{{ $products->count() }}</p>
            </div>
            <div class="rounded-[20px] border border-slate-200/80 bg-white p-5 shadow-sm dark:border-tinta-700 dark:bg-tinta-900">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Valor del inventario</p>
                <p class="mt-1.5 text-2xl font-extrabold text-menta-700 dark:text-menta-300">{{ precio($valorInventario) }}</p>
            </div>
            <div class="rounded-[20px] border border-slate-200/80 bg-white p-5 shadow-sm dark:border-tinta-700 dark:bg-tinta-900">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sin existencias</p>
                <p class="mt-1.5 text-2xl font-extrabold {{ $sinStock > 0 ? 'text-durazno-600 dark:text-durazno-300' : 'text-slate-900 dark:text-white' }}">{{ $sinStock }}</p>
            </div>
        </div>

        @if ($products->isEmpty())

            <div class="rounded-[24px] border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm dark:border-tinta-700 dark:bg-tinta-900">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-lila-50 text-lila-500 dark:bg-tinta-800 dark:text-lila-300">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="6" y="2" width="12" height="20" rx="3"></rect><path d="M11 18h2"></path>
                    </svg>
                </div>
                <h2 class="mt-5 text-lg font-bold text-slate-900 dark:text-white">Todavía no hay productos</h2>
                <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500 dark:text-slate-400">
                    Publica tu primer celular para que aparezca en el catálogo de la tienda.
                </p>
                <a href="{{ route('admin.products.create') }}" class="mt-6 inline-flex items-center rounded-full bg-menta-700 px-6 py-3 text-sm font-bold text-white transition hover:bg-menta-800 dark:bg-menta-500 dark:text-menta-950">
                    Agregar producto
                </a>
            </div>

        @else

            <div class="overflow-hidden rounded-[24px] border border-slate-200/80 bg-white shadow-sm dark:border-tinta-700 dark:bg-tinta-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left">
                        <thead class="bg-crema dark:bg-tinta-800">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Producto</th>
                                <th scope="col" class="px-5 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Marca</th>
                                <th scope="col" class="px-5 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Precio</th>
                                <th scope="col" class="px-5 py-3.5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Stock</th>
                                <th scope="col" class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-tinta-700">
                            @foreach ($products as $product)
                                <tr class="transition hover:bg-crema dark:hover:bg-tinta-800/60">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-11 w-11 shrink-0 overflow-hidden rounded-xl bg-gradient-to-br from-cielo-50 to-lila-50 dark:from-tinta-800 dark:to-tinta-800">
                                                @if ($product->image_url)
                                                    <img src="{{ $product->image_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                                                @else
                                                    <div class="flex h-full w-full items-center justify-center text-xs font-extrabold uppercase text-cielo-600 dark:text-cielo-300">
                                                        {{ mb_substr($product->brand, 0, 2) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $product->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-slate-500 dark:text-slate-400">{{ $product->brand }}</td>
                                    <td class="px-5 py-4 text-sm font-bold text-slate-900 dark:text-white">{{ precio($product->price) }}</td>
                                    <td class="px-5 py-4">
                                        @if ($product->stock <= 0)
                                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600 dark:bg-tinta-700 dark:text-slate-300">Agotado</span>
                                        @elseif ($product->stock <= 3)
                                            <span class="inline-flex rounded-full bg-durazno-100 px-2.5 py-1 text-xs font-bold text-durazno-800 dark:bg-durazno-950 dark:text-durazno-300">{{ $product->stock }} restantes</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-menta-100 px-2.5 py-1 text-xs font-bold text-menta-800 dark:bg-menta-950 dark:text-menta-300">{{ $product->stock }} unidades</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.products.edit', $product) }}"
                                               class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 px-3.5 py-2 text-xs font-bold text-slate-600 transition hover:border-cielo-300 hover:bg-cielo-50 hover:text-cielo-700 dark:border-tinta-600 dark:text-slate-300 dark:hover:border-cielo-600 dark:hover:bg-cielo-950/40 dark:hover:text-cielo-300">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                                                </svg>
                                                Editar
                                            </a>

                                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                                  onsubmit="return confirm('¿Eliminar «{{ $product->name }}» del catálogo? Esta acción no se puede deshacer.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 px-3.5 py-2 text-xs font-bold text-slate-600 transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-700 dark:border-tinta-600 dark:text-slate-300 dark:hover:border-rose-700 dark:hover:bg-rose-950/40 dark:hover:text-rose-400">
                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M4 7h16M10 11v6m4-6v6M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12M9 7V4h6v3"></path>
                                                    </svg>
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>

</x-app-layout>
