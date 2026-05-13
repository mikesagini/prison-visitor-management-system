<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-8">

        <!-- LOGO -->
        <div class="text-center mb-4">
            <img src="{{ asset('media/logo.png') }}" alt="Logo" class="mx-auto h-16 mb-2">
            <h2 class="text-sm text-gray-500">Prison Visitor Management System</h2>
        </div>

        <!-- TITLE -->
        <h1 class="text-xl font-semibold text-center mb-4">
            @yield('title')
        </h1>

        <!-- CONTENT -->
        @yield('content')

    </div>

</body>
</html>