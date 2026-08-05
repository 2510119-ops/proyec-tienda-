<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\WishlistItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = trim((string) $request->query('q', ''));
        $marca = trim((string) $request->query('marca', ''));
        $precioMin = $request->query('precio_min');
        $precioMax = $request->query('precio_max');

        $products = Product::query()
            ->when($busqueda !== '', function ($query) use ($busqueda) {
                $query->where(function ($filtro) use ($busqueda) {
                    $filtro->where('name', 'like', "%{$busqueda}%")
                        ->orWhere('brand', 'like', "%{$busqueda}%")
                        ->orWhere('description', 'like', "%{$busqueda}%");
                });
            })
            ->when($marca !== '', fn ($query) => $query->where('brand', $marca))
            ->when(is_numeric($precioMin), fn ($query) => $query->where('price', '>=', (float) $precioMin))
            ->when(is_numeric($precioMax), fn ($query) => $query->where('price', '<=', (float) $precioMax))
            ->latest()
            ->get();

        $marcas = Product::query()->distinct()->orderBy('brand')->pluck('brand');

        $favoritos = Auth::check()
            ? WishlistItem::where('user_id', Auth::id())->pluck('product_id')
            : collect();

        return view('products.index', compact('products', 'busqueda', 'marca', 'marcas', 'precioMin', 'precioMax', 'favoritos'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url|max:2048',
            'image' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $datos['image_url'] = Storage::disk('public')->url(
                $request->file('image')->store('products', 'public')
            );
        }

        unset($datos['image']);

        Product::create([
            ...$datos,
            'user_id' => Auth::id(),
        ]);

        return redirect('/admin/products')->with('status', 'Producto creado correctamente.');
    }

    public function create()
    {
        return view('products.create');
    }

    public function adminIndex()
    {
        // Los celulares se listan de mayor a menor precio para priorizar
        // la revisión del inventario de gama alta.
        $products = Product::orderByDesc('price')->get();

        return view('products.admin', compact('products'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url|max:2048',
            'image' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image_url && str_contains($product->image_url, '/storage/products/')) {
                Storage::disk('public')->delete('products/'.basename($product->image_url));
            }

            $datos['image_url'] = Storage::disk('public')->url(
                $request->file('image')->store('products', 'public')
            );
        }

        unset($datos['image']);

        $product->update($datos);

        return redirect('/admin/products')->with('status', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect('/admin/products')->with('status', 'Producto eliminado del catálogo.');
    }
}
