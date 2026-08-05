<x-app-layout>

    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">

        <div class="mb-8">
            <a href="{{ route('admin.products') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-cielo-600 dark:text-slate-400 dark:hover:text-cielo-300">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5m6 6-6-6 6-6"></path>
                </svg>
                Volver al catálogo
            </a>
            <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-3xl">
                Editar «{{ $product->name }}»
            </h1>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Los cambios se reflejan de inmediato en el catálogo.
            </p>
        </div>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
              class="space-y-5 rounded-[24px] border border-slate-200/80 bg-white p-6 shadow-sm dark:border-tinta-700 dark:bg-tinta-900 sm:p-8">
            @csrf
            @method('PUT')

            @include('products.partials.campos')

            <div class="flex flex-col gap-3 pt-2 sm:flex-row-reverse">
                <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-full bg-menta-700 px-4 py-3.5 text-sm font-bold text-white transition hover:bg-menta-800 focus:outline-none focus:ring-2 focus:ring-menta-500 focus:ring-offset-2 dark:bg-menta-500 dark:text-menta-950 dark:hover:bg-menta-400 dark:focus:ring-offset-tinta-900 sm:w-auto sm:px-8">
                    Guardar cambios
                </button>
                <a href="{{ route('admin.products') }}"
                   class="flex w-full items-center justify-center rounded-full border border-slate-200 px-4 py-3.5 text-sm font-bold text-slate-600 transition hover:bg-crema dark:border-tinta-600 dark:text-slate-300 dark:hover:bg-tinta-800 sm:w-auto sm:px-8">
                    Cancelar
                </a>
            </div>
        </form>
    </section>

</x-app-layout>
