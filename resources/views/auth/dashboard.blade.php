<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Top Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-indigo-600">
                E-Commerce Flow
            </h1>

            <div class="flex items-center space-x-6">
                <!-- Added Quick Nav Links -->
                <a href="{{ url('/products') }}" class="text-gray-600 hover:text-indigo-600 font-medium">Products</a>
                <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-indigo-600 font-medium">Cart</a>
                
                <span class="text-gray-400">|</span>

                <span class="text-gray-800 font-semibold">
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ url('/logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition font-medium">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-6 py-10">

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-800 px-4 py-3 rounded-lg mb-6 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Welcome Card -->
        <div class="bg-white shadow-lg rounded-xl p-8 border-t-4 border-indigo-600">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">
                Welcome back, {{ auth()->user()->name }} 👋
            </h2>

            <p class="text-gray-600">
                You are logged in as a <strong>{{ ucfirst($user->role) }}</strong>. 
                Use the cards below to navigate your system.
            </p>
        </div>

        <!-- Dynamic Stats Section -->
        @if($user->role === 'admin')
            <div class="grid md:grid-cols-3 gap-6 mt-8">
                
                <!-- Admin: Users -->
                <div class="bg-white shadow-md rounded-xl p-6 border-b-4 border-indigo-400">
                    <h3 class="text-gray-500 text-sm font-semibold uppercase">Total Users</h3>
                    <p class="text-3xl font-bold text-indigo-600 mt-2">
                        {{ $stats['total_users'] }}
                    </p>
                </div>

                <!-- Admin: Products Link -->
                <a href="{{ url('/products') }}" class="group bg-white shadow-md rounded-xl p-6 border-b-4 border-green-400 hover:shadow-xl transition-all transform hover:-translate-y-1">
                    <h3 class="text-gray-500 text-sm font-semibold uppercase">Total Products</h3>
                    <div class="flex justify-between items-end">
                        <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['total_products'] }}</p>
                        <span class="text-green-500 text-sm font-medium group-hover:underline">Manage &rarr;</span>
                    </div>
                </a>

                <!-- Admin: Orders Link -->
                <a href="{{ url('/admin/orders') }}" class="group bg-white shadow-md rounded-xl p-6 border-b-4 border-purple-400 hover:shadow-xl transition-all transform hover:-translate-y-1">
                    <h3 class="text-gray-500 text-sm font-semibold uppercase">Total Orders</h3>
                    <div class="flex justify-between items-end">
                        <p class="text-3xl font-bold text-purple-600 mt-2">{{ $stats['total_orders'] }}</p>
                        <span class="text-purple-500 text-sm font-medium group-hover:underline">View All &rarr;</span>
                    </div>
                </a>
            </div>
        @else
            <div class="grid md:grid-cols-2 gap-6 mt-8">
                
                <!-- Customer: My Orders Link -->
                <a href="{{ url('/dashboard') }}" class="group bg-white shadow-md rounded-xl p-6 border-b-4 border-indigo-400 hover:shadow-xl transition-all transform hover:-translate-y-1">
                    <h3 class="text-gray-500 text-sm font-semibold uppercase">My Orders</h3>
                    <div class="flex justify-between items-end">
                        <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $stats['my_orders'] }}</p>
                        <span class="text-indigo-500 text-sm font-medium group-hover:underline">History &rarr;</span>
                    </div>
                </a>

                <!-- Customer: My Cart Link -->
                <a href="{{ route('cart.index') }}" class="group bg-white shadow-md rounded-xl p-6 border-b-4 border-green-400 hover:shadow-xl transition-all transform hover:-translate-y-1">
                    <h3 class="text-gray-500 text-sm font-semibold uppercase">My Cart Items</h3>
                    <div class="flex justify-between items-end">
                        <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['my_cart_items'] }}</p>
                        <span class="text-green-500 text-sm font-medium group-hover:underline">Checkout &rarr;</span>
                    </div>
                </a>
            </div>
        @endif    

    </div>

</body>
</html>