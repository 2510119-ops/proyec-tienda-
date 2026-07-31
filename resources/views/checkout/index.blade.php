<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - KDLS Store</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.13/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-neutral text-slate-900 font-sans">
<div class="min-h-screen bg-neutral px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-6xl rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm sm:p-8 lg:p-10">
        <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-primary">Checkout</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Complete your purchase</h1>
            </div>
            <a href="/cart" class="text-sm font-semibold text-secondary transition hover:text-primary">Back to cart</a>
        </div>

        <div class="grid gap-8 lg:grid-cols-[0.95fr_1.05fr]">
            <div class="rounded-[24px] border border-slate-200 bg-slate-50 p-6">
                <h2 class="text-lg font-semibold text-slate-900">Order summary</h2>
                <div class="mt-5 space-y-3">
                    @foreach($items as $item)
                        <div class="flex items-center justify-between border-b border-slate-200 pb-3 text-sm">
                            <span class="text-secondary">{{ $item->product->name }} × {{ $item->quantity }}</span>
                            <span class="font-semibold text-slate-900">$ {{ number_format($item->product->price * $item->quantity, 2) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6 rounded-[20px] bg-white p-4">
                    <div class="flex items-center justify-between text-sm text-secondary">
                        <span>Subtotal USD</span>
                        <span class="font-semibold text-slate-900">$ {{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="mt-2 flex items-center justify-between text-sm text-secondary">
                        <span>Subtotal EUR</span>
                        <span class="font-semibold text-slate-900">€ {{ number_format($eur, 2) }}</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('checkout.process') }}" method="POST" class="space-y-4 rounded-[24px] border border-slate-200 bg-white p-6 shadow-sm">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Payment method</label>
                    <select name="payment_method" class="w-full rounded-[16px] border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                        <option value="transferencia">Bank transfer</option>
                        <option value="paypal">PayPal (simulated)</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Cardholder name</label>
                    <input class="w-full rounded-[16px] border border-slate-200 px-4 py-3 text-sm text-slate-700 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" placeholder="Jane Doe" required>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Email address</label>
                    <input type="email" class="w-full rounded-[16px] border border-slate-200 px-4 py-3 text-sm text-slate-700 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" placeholder="you@example.com" required>
                </div>

                <div class="rounded-[20px] border border-[#2EE59D]/30 bg-[#2EE59D]/10 p-4 text-sm text-slate-700">
                    Your payment will be processed securely and confirmation will be sent to your email.
                </div>

                <button class="w-full rounded-full bg-primary px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">Confirm order</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
