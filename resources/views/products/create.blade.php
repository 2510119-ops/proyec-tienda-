<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear producto</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.13/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded shadow">
        <h1 class="text-2xl font-semibold mb-6">Agregar celular al catálogo</h1>
        <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-1">Nombre</label>
                <input name="name" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block mb-1">Marca</label>
                <input name="brand" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block mb-1">Precio</label>
                <input type="number" step="0.01" name="price" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block mb-1">Stock</label>
                <input type="number" name="stock" class="w-full border p-2 rounded" required>
            </div>
            <div>
                <label class="block mb-1">Descripción</label>
                <textarea name="description" class="w-full border p-2 rounded"></textarea>
            </div>
            <div>
                <label class="block mb-1">URL de imagen</label>
                <input name="image_url" class="w-full border p-2 rounded">
            </div>
            <button class="bg-slate-900 text-white px-4 py-2 rounded">Guardar</button>
        </form>
    </div>
</body>
</html>
