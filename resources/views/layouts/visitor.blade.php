<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Visitor Portal</title>

<script src="https://cdn.tailwindcss.com"></script>

<meta name="csrf-token" content="{{ csrf_token() }}">

</head>

<body class="bg-gray-100">

<!-- NAVBAR -->

<nav class="bg-blue-700 text-white shadow">

<div class="max-w-7xl mx-auto px-6 py-4 flex justify-between">

<div class="font-bold text-lg">
Prison Visitor System
</div>

<div class="flex gap-6">

<a href="{{ route('visitor.dashboard') }}" class="hover:underline">
Dashboard
</a>

<a href="{{ route('visitor.book.visit') }}" class="hover:underline">
Book Visit
</a>

<a href="{{ route('visitor.visitHistory') }}" class="hover:underline">
History
</a>

<form method="POST" action="{{ route('visitor.logout') }}">
@csrf
<button class="hover:underline">Logout</button>
</form>

</div>

</div>

</nav>


<!-- PAGE CONTENT -->

<div class="max-w-7xl mx-auto px-6 py-8">

@if(session('success'))
<div class="mb-6 bg-green-100 text-green-700 p-4 rounded">
{{ session('success') }}
</div>
@endif

@yield('content')

</div>

</body>
</html>