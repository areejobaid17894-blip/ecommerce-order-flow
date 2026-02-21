<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen flex items-center justify-center">

    <div class="bg-white rounded-2xl shadow-xl p-10 max-w-xl w-full text-center animate-fadeIn">
        <!-- Logo / Icon -->
        <div class="mb-6">
            <svg class="w-16 h-16 mx-auto text-indigo-600" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 0L15.09 7.36L23.18 8.63L17 14.14L18.18 22.27L12 18.77L5.82 22.27L7 14.14L0.82 8.63L8.91 7.36L12 0Z" />
            </svg>
        </div>

        <!-- Title -->
        <h1 class="text-4xl font-bold text-indigo-600 mb-4">Welcome to Our Platform</h1>

        <!-- Subtitle / Description -->
        <p class="text-gray-700 mb-8">
            Manage your account, track your orders, and explore our services. 
            Get started by logging in or registering a new account.
        </p>

        <!-- Buttons -->
        <div class="flex justify-center gap-4">
            <a href="{{ url('/login') }}" 
               class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-xl shadow hover:bg-indigo-500 transition transform hover:-translate-y-1">
               Login
            </a>
            <a href="{{ url('/register') }}" 
               class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-xl shadow hover:bg-gray-300 transition transform hover:-translate-y-1">
               Register
            </a>
        </div>
    </div>

    <!-- Optional animation -->
    <style>
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn {
            animation: fadeIn 1s ease-out;
        }
    </style>
</body>
</html>
