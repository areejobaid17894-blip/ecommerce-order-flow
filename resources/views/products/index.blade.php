
<script src="https://cdn.tailwindcss.com"></script>

<div class="min-h-screen bg-gray-100 py-10">
    <div class="max-w-6xl mx-auto px-6">

        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Products</h1>

            <a href="/cart"
               class="bg-blue-600 text-white px-5 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                🛒 Cart ({{ collect(session('cart', []))->sum('quantity') }})
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 border border-green-300 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            @foreach($products as $product)
                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">

                    <h3 class="text-xl font-semibold text-gray-800 mb-2">
                        {{ $product->name }}
                    </h3>

                    <p class="text-gray-500 text-sm mb-4">
                        {{ $product->description ?? 'No description available' }}
                    </p>

                    <div class="mb-4">
                        <span class="text-2xl font-bold text-gray-900">
                            ${{ number_format($product->price, 2) }}
                        </span>
                    </div>

                    <p class="text-sm text-gray-500 mb-4">
                        Stock: {{ $product->stock_quantity }}
                    </p>

                    <form action="{{ route('cart.add') }}" method="POST" class="space-y-3">
                        @csrf

                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <input type="number"
                               name="quantity"
                               value="1"
                               min="1"
                               max="{{ $product->stock_quantity }}"
                               class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">

                        <button type="submit"
                            class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                            Add to Cart
                        </button>
                    </form>

                </div>
            @endforeach

        </div>

    </div>
</div>

