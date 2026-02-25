<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Basket | Watamu Rattan Furniture</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-50 text-gray-800">

    <nav class="bg-white shadow-sm p-6">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <a href="{{ route('welcome') }}" class="text-[10px] font-black uppercase tracking-widest text-teal-700">← Back to Shop</a>
            <h1 class="text-xl font-black uppercase italic">Your Basket</h1>
            <div class="w-20"></div> {{-- Spacer --}}
        </div>
    </nav>

    <main class="max-w-5xl mx-auto py-12 px-6">
        @if(session('cart') && count(session('cart')) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- Items List --}}
            <div class="lg:col-span-2 space-y-4">
                @php $total = 0; @endphp
                @foreach(session('cart') as $id => $details)
                @php $total += $details['price'] * $details['quantity']; @endphp
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-6">
                    <img src="{{ asset('uploads/images/' . $details['image']) }}" class="w-20 h-20 object-cover rounded-xl">
                    <div class="flex-grow">
                        <h3 class="font-bold text-lg">{{ $details['name'] }}</h3>
                        <p class="text-sm text-gray-500">KSH {{ number_format($details['price']) }} x {{ $details['quantity'] }}</p>
                    </div>
                    <form action="{{ route('cart.remove') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{ $id }}">
                        <button type="submit" class="text-red-400 hover:text-red-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>

            {{-- Summary & Payment --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 h-fit">
                <h3 class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-6">Order Summary</h3>
                <div class="flex justify-between mb-4">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-bold">KSH {{ number_format($total) }}</span>
                </div>
                <div class="flex justify-between mb-8 pb-4 border-b">
                    <span class="text-gray-600">Delivery</span>
                    <span class="text-[10px] font-black text-teal-600 uppercase">Calculated on Call</span>
                </div>
                <div class="flex justify-between mb-8">
                    <span class="text-xl font-black uppercase">Total</span>
                    <span class="text-xl font-black text-teal-700">KSH {{ number_format($total) }}</span>
                </div>

                {{-- M-Pesa Form --}}
                <form action="{{ route('pay.mpesa') }}" method="POST">
                    @csrf
                    <input type="hidden" name="amount" value="{{ $total }}">
                    <div class="mb-4">
                        <label class="block text-[10px] font-black uppercase text-gray-400 mb-2">M-Pesa Number</label>
                        <input type="text" name="phone" placeholder="2547..." required class="w-full p-4 bg-stone-50 border border-stone-100 rounded-xl outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    <button type="submit" class="w-full bg-[#24af52] text-white font-black py-4 rounded-xl uppercase text-sm shadow-md hover:bg-[#1e8e42] transition flex items-center justify-center gap-2">
                        <i class="fas fa-mobile-alt"></i> Pay via M-Pesa
                    </button>
                </form>

                <p class="text-[9px] text-gray-400 text-center mt-4 uppercase font-bold tracking-tighter">
                    Secure STK Push Payment Powered by Daraja
                </p>
            </div>

        </div>
        @else
        <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-gray-200">
            <p class="text-gray-400 italic mb-6">Your basket is currently empty.</p>
            <a href="{{ route('welcome') }}" class="bg-teal-700 text-white px-8 py-3 rounded-xl font-black uppercase text-[10px]">Start Shopping</a>
        </div>
        @endif
    </main>

</body>

</html>