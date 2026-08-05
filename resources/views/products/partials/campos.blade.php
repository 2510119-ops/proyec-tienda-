@php
    $clasesInput = 'w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-menta-500 focus:ring-2 focus:ring-menta-500 dark:border-tinta-700 dark:bg-tinta-800 dark:text-white dark:placeholder:text-slate-500';
    $clasesEtiqueta = 'mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200';
@endphp

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="name" class="{{ $clasesEtiqueta }}">Nombre del modelo</label>
        <input id="name" name="name" type="text" required
               value="{{ old('name', $product?->name) }}"
               placeholder="iPhone 15 Pro"
               class="{{ $clasesInput }}">
        @error('name')
            <p class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="brand" class="{{ $clasesEtiqueta }}">Marca</label>
        <input id="brand" name="brand" type="text" required
               value="{{ old('brand', $product?->brand) }}"
               placeholder="Apple"
               class="{{ $clasesInput }}">
        @error('brand')
            <p class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="price" class="{{ $clasesEtiqueta }}">Precio ({{ config('tienda.moneda') }})</label>
        <input id="price" name="price" type="number" step="0.01" min="0" required
               value="{{ old('price', $product?->price) }}"
               placeholder="999.00"
               class="{{ $clasesInput }}">
        @error('price')
            <p class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="stock" class="{{ $clasesEtiqueta }}">Unidades en stock</label>
        <input id="stock" name="stock" type="number" min="0" required
               value="{{ old('stock', $product?->stock) }}"
               placeholder="10"
               class="{{ $clasesInput }}">
        @error('stock')
            <p class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label for="description" class="{{ $clasesEtiqueta }}">Descripción</label>
    <textarea id="description" name="description" rows="4"
              placeholder="Pantalla AMOLED de 6.1″, 256 GB, carga rápida de 45 W…"
              class="{{ $clasesInput }}">{{ old('description', $product?->description) }}</textarea>
    @error('description')
        <p class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="image" class="{{ $clasesEtiqueta }}">
        Foto del celular <span class="font-normal text-slate-400">(opcional)</span>
    </label>

    @if ($product?->image_url)
        <div class="mb-3 h-24 w-24 overflow-hidden rounded-2xl bg-slate-100 dark:bg-tinta-800">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
        </div>
    @endif

    <input id="image" name="image" type="file" accept="image/*"
           class="block w-full rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-3 text-sm text-slate-600 file:mr-4 file:rounded-full file:border-0 file:bg-menta-100 file:px-4 file:py-2 file:text-sm file:font-bold file:text-menta-800 hover:file:bg-menta-200 dark:border-tinta-700 dark:bg-tinta-800 dark:text-slate-300 dark:file:bg-menta-950 dark:file:text-menta-300">
    <p class="mt-2 text-xs text-slate-400 dark:text-slate-500">
        Sube una foto real del celular. Reemplaza la imagen actual si ya existe una.
    </p>
    @error('image')
        <p class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
    @enderror

    <div class="mt-4">
        <label for="image_url" class="{{ $clasesEtiqueta }}">
            O bien, URL de la imagen <span class="font-normal text-slate-400">(opcional)</span>
        </label>
        <input id="image_url" name="image_url" type="url"
               value="{{ old('image_url', $product?->image_url) }}"
               placeholder="https://ejemplo.com/celular.jpg"
               class="{{ $clasesInput }}">
        <p class="mt-2 text-xs text-slate-400 dark:text-slate-500">
            Si subes una foto, este campo se actualizará automáticamente. Si la dejas vacía y sin foto, se mostrará una miniatura con las iniciales de la marca.
        </p>
        @error('image_url')
            <p class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-400">{{ $message }}</p>
        @enderror
    </div>
</div>
