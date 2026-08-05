<?php

namespace App\Http\Controllers;

use App\Models\WishlistItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $items = WishlistItem::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('wishlist.index', compact('items'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $existente = WishlistItem::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($existente) {
            $existente->delete();

            return back()->with('status', 'Producto eliminado de tu lista de deseos.');
        }

        WishlistItem::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
        ]);

        return back()->with('status', 'Producto agregado a tu lista de deseos.');
    }
}
