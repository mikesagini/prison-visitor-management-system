<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 text-white hidden md:block">
        <div class="p-4 text-lg font-bold border-b border-gray-700">
            Admin Panel
        </div>

        <nav class="mt-4">

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}"
               class="block py-2 px-4 hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : '' }}">
                Dashboard
            </a>

            <!-- Visits (ONE PAGE SYSTEM) -->
            <a href="{{ route('admin.visits.index') }}"
               class="block py-2 px-4 hover:bg-gray-700 {{ request()->routeIs('admin.visits.*') ? 'bg-gray-700' : '' }}">
                Visits
            </a>

            <!-- ❌ REMOVED Manage Visits (caused 404) -->

            <!-- Prisoners -->
            <a href="{{ route('admin.prisoners') }}"
               class="block py-2 px-4 hover:bg-gray-700 {{ request()->routeIs('admin.prisoners.*') ? 'bg-gray-700' : '' }}">
                Prisoners
            </a>

            <!-- Users (still safely commented) -->
            {{-- 
            <a href="{{ route('admin.users.index') }}"
               class="block py-2 px-4 hover:bg-gray-700 {{ request()->routeIs('admin.users.*') ? 'bg-gray-700' : '' }}">
               Users
            </a>
            --}}

            <!-- Logout -->
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-4">
                @csrf
                <button type="submit"
                        class="w-full text-left py-2 px-4 hover:bg-gray-700">
                    Logout
                </button>
            </form>

        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 p-6">

        <!-- Page Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                @yield('title', 'Admin Dashboard')
            </h1>
        </div>

        <!-- Page Content -->
        <div class="bg-white p-4 rounded shadow">
            {{ $slot }}
        </div>

    </div>

</div>

</body>
</html>