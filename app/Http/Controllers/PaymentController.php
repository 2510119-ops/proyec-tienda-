<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function checkout()
    {
        $items = \App\Models\CartItem::with('product')->where('user_id', Auth::id())->get();

        // Catálogo capturado en la moneda de la tienda (MXN): sin conversión.
        $subtotal = $items->sum(fn ($item) => $item->product?->price * $item->quantity);

        return view('checkout.index', compact('items', 'subtotal'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string|in:transferencia,paypal',
            'nombre_titular' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $items = \App\Models\CartItem::with('product')->where('user_id', Auth::id())->get();

        // Evita generar pedidos vacíos por $0 si el carrito se vació en otra pestaña.
        if ($items->isEmpty()) {
            return redirect('/cart')->with('status', 'Tu carrito está vacío, agrega un celular antes de pagar.');
        }

        $productIds = $items->pluck('product_id')->toArray();
        $total = $items->sum(fn ($item) => $item->product?->price * $item->quantity);

        Order::create([
            'user_id' => Auth::id(),
            'product_ids' => $productIds,
            'total_amount' => $total,
            'currency' => config('tienda.moneda', 'MXN'),
            'status' => 'paid',
        ]);

        \App\Models\CartItem::where('user_id', Auth::id())->delete();

        return redirect('/')->with('status', 'Pedido confirmado correctamente.');
    }
}
