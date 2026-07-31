<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito - KDLS Store</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.13/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-neutral text-slate-900 font-sans">
<div class="min-h-screen bg-neutral px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-primary">Shopping cart</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Your selected devices</h1>
            </div>
            <a href="/" class="text-sm font-semibold text-secondary transition hover:text-primary">Continue shopping</a>
        </div>

        @if(session('status'))
            <div class="mb-6 rounded-[20px] border border-[#2EE59D]/30 bg-[#2EE59D]/10 px-4 py-3 text-sm font-medium text-slate-700">
                {{ session('status') }}
            </div>
        @endif

        @if($items->isEmpty())
            <div class="rounded-[24px] border border-slate-200 bg-white p-10 text-center shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Your cart is empty</h2>
                <p class="mt-2 text-secondary">Add a device to start your purchase.</p>
            </div>
        @else
            <div class="grid gap-6 lg:grid-cols-[1.4fr_0.6fr]">
                <div class="space-y-4">
                    @foreach($items as $item)
                        <div class="flex flex-col gap-4 rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-4">
                                <div class="flex h-16 w-16 items-center justify-center rounded-[16px] bg-slate-50 text-sm font-semibold uppercase text-secondary">
                                    {{ substr($item->product->brand, 0, 2) }}
                                </div>
                                <div>
                                    <h2 class="text-lg font-semibold text-slate-900">{{ $item->product->name }}</h2>
                                    <p class="text-sm text-secondary">Qty: {{ $item->quantity }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="text-right">
                                    <p class="text-sm text-secondary">Subtotal</p>
                                    <p class="text-lg font-semibold text-slate-900">$ {{ number_format($item->product->price * $item->quantity, 2) }}</p>
                                </div>
                                <form action="{{ route('cart.remove', $item) }}" method="POST">
                                    @csrf
                                    <button class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:text-red-600">Remove</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <aside class="rounded-[24px] border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Order summary</h2>
                    <div class="mt-5 space-y-3 text-sm text-secondary">
                        <div class="flex items-center justify-between">
                            <span>Subtotal USD</span>
                            <span class="font-semibold text-slate-900">$ {{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Subtotal EUR</span>
                            <span class="font-semibold text-slate-900">€ {{ number_format($eur, 2) }}</span>
                        </div>
                    </div>
                    <div class="mt-6 rounded-[20px] bg-slate-50 p-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-secondary">Estimated total</span>
                            <span class="text-lg font-semibold text-slate-900">$ {{ number_format($subtotal, 2) }}</span>
                        </div>
                    </div>
                    <a href="/checkout" class="mt-6 inline-flex w-full items-center justify-center rounded-full bg-primary px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Proceed to payment</a>
                </aside>
            </div>
        @endif
    </div>
</div>
</body>
</html>
