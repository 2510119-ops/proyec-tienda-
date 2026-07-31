<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CurrencyConverter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function checkout(CurrencyConverter $converter)
    {
        $items = \App\Models\CartItem::with('product')->where('user_id', Auth::id())->get();
        $subtotal = $items->sum(fn ($item) => $item->product?->price * $item->quantity);
        $eur = $converter->convert($subtotal, 'USD', 'EUR');

        return view('checkout.index', compact('items', 'subtotal', 'eur'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string',
        ]);

        $items = \App\Models\CartItem::with('product')->where('user_id', Auth::id())->get();
        $productIds = $items->pluck('product_id')->toArray();
        $total = $items->sum(fn ($item) => $item->product?->price * $item->quantity);

        Order::create([
            'user_id' => Auth::id(),
            'product_ids' => $productIds,
            'total_amount' => $total,
            'currency' => 'USD',
            'status' => 'paid',
        ]);

        \App\Models\CartItem::where('user_id', Auth::id())->delete();

        return redirect('/')->with('status', 'Pedido confirmado correctamente.');
    }
}
