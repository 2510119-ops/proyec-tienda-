<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CurrencyConverter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index(CurrencyConverter $converter)
    {
        $items = CartItem::with('product')
            ->where(function ($query) {
                $query->where('user_id', Auth::id())
                    ->orWhere('session_id', session()->getId());
            })
            ->get();

        $subtotal = $items->sum(fn ($item) => $item->product?->price * $item->quantity);
        $eur = $converter->convert($subtotal, 'USD', 'EUR');

        return view('cart.index', compact('items', 'subtotal', 'eur'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $item = CartItem::firstOrNew([
            'product_id' => $request->product_id,
            'user_id' => Auth::id(),
            'session_id' => Auth::check() ? null : session()->getId(),
        ]);

        $item->quantity += $request->quantity;
        $item->user_id = Auth::id();
        $item->session_id = Auth::check() ? null : session()->getId();
        $item->save();

        return redirect('/cart')->with('status', 'Producto agregado al carrito.');
    }

    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();

        return redirect('/cart')->with('status', 'Producto eliminado del carrito.');
    }
}
