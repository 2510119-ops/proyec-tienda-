<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - KDLS Store</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.13/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-neutral text-slate-900 font-sans">
<div class="min-h-screen bg-neutral px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-primary">Catalog management</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Manage your devices</h1>
            </div>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center rounded-full bg-primary px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Create product</a>
        </div>

        <div class="overflow-hidden rounded-[24px] border border-slate-200">
            <table class="min-w-full divide-y divide-slate-200 text-left">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-sm font-semibold text-slate-700">Product</th>
                        <th class="px-4 py-3 text-sm font-semibold text-slate-700">Brand</th>
                        <th class="px-4 py-3 text-sm font-semibold text-slate-700">Price</th>
                        <th class="px-4 py-3 text-sm font-semibold text-slate-700">Stock</th>
                        <th class="px-4 py-3 text-sm font-semibold text-slate-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @foreach($products as $product)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $product->name }}</td>
                            <td class="px-4 py-3 text-sm text-secondary">{{ $product->brand }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900">$ {{ number_format($product->price, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-slate-900">{{ $product->stock }}</td>
                            <td class="px-4 py-3 text-sm">
                                <div class="flex items-center gap-2">
                                    <button class="rounded-full border border-slate-200 px-3 py-2 text-slate-700 transition hover:border-primary hover:text-primary">Edit</button>
                                    <button class="rounded-full border border-slate-200 px-3 py-2 text-slate-700 transition hover:border-red-300 hover:text-red-600">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
