<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Prison Visitor System') }}</title>

    <!-- CSRF Token (for AJAX/JS safety and 419 prevention) -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

<!-- Navbar -->
<nav class="bg-blue-600 text-white shadow mb-6">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{ route('visitor.dashboard') }}" class="font-bold text-xl">{{ config('app.name', 'Prison Visitor System') }}</a>

        <div class="space-x-4">

            {{-- Visitor Authenticated --}}
            @auth('visitor')
                <a href="{{ route('visitor.dashboard') }}" class="hover:underline">Dashboard</a>
                <a href="{{ route('visitor.visits') }}" class="hover:underline">My Visits</a>
                <a href="{{ route('visitor.visitHistory') }}" class="hover:underline">Visit History</a>

                <form action="{{ route('visitor.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 px-3 py-1 rounded hover:bg-red-600">
                        Logout
                    </button>
                </form>
            @endauth

            {{-- Visitor Guest --}}
            @guest('visitor')
                <a href="{{ route('visitor.login') }}" class="hover:underline">Login</a>
                <a href="{{ route('visitor.register') }}" class="hover:underline">Register</a>
            @endguest

        </div>
    </div>
</nav>

<!-- Flash Messages (centralized, single source) -->
<div class="container mx-auto px-4">
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
            {{ $errors->first() }}
        </div>
    @endif
</div>

<!-- Main Content -->
<main class="container mx-auto px-4">
    @yield('content')
</main>

<!-- Footer -->
<footer class="mt-12 bg-white shadow py-4 text-center text-gray-600">
    &copy; {{ date('Y') }} {{ config('app.name', 'Prison Visitor System') }}. All rights reserved.
</footer>
@yield('scripts')
</body>
</html>