<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Panel</title>

    <!-- Tailwind (optional but recommended for your dashboard styling) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900">

    <!-- Navbar -->
    <nav class="bg-white dark:bg-gray-800 shadow-md px-6 py-4 flex flex-wrap items-center justify-between">
        
        <!-- Left Links -->
        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('visitor.dashboard') }}" 
               class="text-blue-600 dark:text-blue-400 font-medium hover:underline">
                Dashboard
            </a>

            <a href="{{ route('visitor.visits') }}" 
               class="text-blue-600 dark:text-blue-400 font-medium hover:underline">
                My Visits
            </a>

            <a href="{{ route('visitor.visitHistory') }}" 
               class="text-blue-600 dark:text-blue-400 font-medium hover:underline">
                Visit History
            </a>

            <a href="{{ route('visitor.book.visit') }}" 
               class="text-blue-600 dark:text-blue-400 font-medium hover:underline">
                Book Visit
            </a>
        </div>

        <!-- Right Side (Logout) -->
        <div>
            <form action="{{ route('visitor.logout') }}" method="POST">
                @csrf
                <button type="submit" 
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="p-6">
        @yield('content')
    </main>

</body>
</html>