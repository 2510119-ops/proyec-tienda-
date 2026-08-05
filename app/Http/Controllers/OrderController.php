<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(function (Order $order) {
                $order->setRelation(
                    'productos',
                    Product::whereIn('id', $order->product_ids ?? [])->get()
                );

                return $order;
            });

        return view('orders.index', compact('orders'));
    }
}
