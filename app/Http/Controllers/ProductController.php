<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $busqueda = trim((string) $request->query('q', ''));

        $products = Product::query()
            ->when($busqueda !== '', function ($query) use ($busqueda) {
                $query->where(function ($filtro) use ($busqueda) {
                    $filtro->where('name', 'like', "%{$busqueda}%")
                        ->orWhere('brand', 'like', "%{$busqueda}%")
                        ->orWhere('description', 'like', "%{$busqueda}%");
                });
            })
            ->latest()
            ->get();

        return view('products.index', compact('products', 'busqueda'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        Product::create([
            'name' => $request->name,
            'brand' => $request->brand,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image_url' => $request->image_url,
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
        $products = Product::latest()->get();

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
        ]);

        $product->update($datos);

        return redirect('/admin/products')->with('status', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect('/admin/products')->with('status', 'Producto eliminado del catálogo.');
    }
}
