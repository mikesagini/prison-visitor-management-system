@extends('layouts.visitor_guest')

@section('title', 'Visitor Login')

@section('content')

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

@if($errors->any())
    <div class="bg-red-100 text-red-700 rounded p-3 mb-4 text-sm">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<p class="text-sm text-gray-500 mb-4 text-center">
    Fields marked with <span class="text-red-500">*</span> are required.
</p>

<form action="{{ route('visitor.login.submit') }}" method="POST" class="space-y-4">
    @csrf

    <div>
        <label class="text-sm">Email <span class="text-red-500">*</span></label>
        <input type="email" name="email" value="{{ old('email') }}" required
            class="w-full mt-1 p-3 border rounded bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div class="relative">
        <label class="text-sm">Password <span class="text-red-500">*</span></label>
        <input type="password" id="password" name="password" required
            class="w-full mt-1 p-3 border rounded bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10">

        <!-- Eye Icon -->
        <i class="bi bi-eye-slash absolute right-3 top-10 cursor-pointer text-gray-600" id="togglePassword"></i>
    </div>

    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <input type="checkbox" name="remember" class="mr-2">
            <label class="text-sm">Remember me</label>
        </div>

        <a href="{{ route('visitor.password.request') }}" 
           class="text-sm text-blue-600 hover:underline">
            Forgot Password?
        </a>
    </div>

    <button type="submit"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded font-semibold">
        Login
    </button>
</form>

<p class="mt-4 text-center text-sm">
    Don’t have an account?
    <a href="{{ route('visitor.register') }}" class="text-blue-600 hover:underline">
        Register here
    </a>
</p>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash');
    });
</script>

@endsection