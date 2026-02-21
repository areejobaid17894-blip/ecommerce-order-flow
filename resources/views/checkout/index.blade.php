<script src="https://cdn.tailwindcss.com"></script>


<div class="min-h-screen bg-gray-100 py-10">
    <div class="max-w-5xl mx-auto bg-white shadow-xl rounded-2xl p-8">

        <h1 class="text-3xl font-bold text-gray-800 mb-6">🛒 Checkout</h1>

        @if(count($items ?? []) === 0)
            <div class="text-center py-16">
                <p class="text-gray-500 text-lg mb-6">Your cart is empty.</p>
                <a href="/products"
                   class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg shadow hover:bg-blue-700 transition">
                    Browse Products
                </a>
            </div>
        @else
            <div class="divide-y divide-gray-200">
                @foreach($items as $item)
                <div class="flex items-center justify-between py-6">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">{{ $item['name'] }}</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            ${{ number_format($item['price'], 2) }} × {{ $item['quantity'] }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-gray-900 mb-3">
                            ${{ number_format($item['subtotal'], 2) }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-8 border-t pt-6 flex justify-between items-center">
                <span class="text-xl font-semibold text-gray-700">Total</span>
                <span class="text-2xl font-bold text-gray-900">${{ number_format($total, 2) }}</span>
            </div>

            <form action="{{ route('checkout') }}" method="POST" class="mt-8">
                @csrf
                <button type="submit"
                        class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                    Place Order (Cash on Delivery)
                </button>
            </form>
        @endif

    </div>
</div>
