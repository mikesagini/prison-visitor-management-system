<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>
    
    <!-- Tailwind CSS via Vite -->
    @vite('resources/css/app.css')

    <style>
        /* Fade-in animation for cards */
        .animate-fadeIn {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-white shadow px-6 py-4 flex justify-between items-center">
        <div class="text-xl font-bold text-gray-700">
            Admin Panel
        </div>
        <div class="flex items-center space-x-4">
            <span class="text-gray-600">{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="flex">

        <!-- Sidebar -->
        <aside class="hidden md:block w-64 bg-white shadow h-screen p-6">
            <ul class="space-y-4">
                <li>
                    <a href="{{ route('admin.dashboard') }}" 
                       class="{{ request()->routeIs('admin.dashboard') ? 'text-blue-500 font-bold' : 'text-gray-700' }} hover:text-blue-500 font-medium">
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.visits.index') }}" 
                       class="{{ request()->routeIs('admin.visits.*') ? 'text-blue-500 font-bold' : 'text-gray-700' }} hover:text-blue-500 font-medium">
                        Visits
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.prisoners.index') }}" 
                       class="{{ request()->routeIs('admin.prisoners.*') ? 'text-blue-500 font-bold' : 'text-gray-700' }} hover:text-blue-500 font-medium">
                        Prisoners
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.visitors.index') }}" 
                       class="{{ request()->routeIs('admin.visitors.*') ? 'text-blue-500 font-bold' : 'text-gray-700' }} hover:text-blue-500 font-medium">
                        Visitors
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Page Content -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

    <!-- Optional: Add Alpine.js for interactivity -->
    @vite('resources/js/app.js')
</body>
</html>