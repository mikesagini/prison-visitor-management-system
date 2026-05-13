@extends('layouts.visitor_guest')

@section('title', 'Visitor Registration')

@section('content')

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

@if($errors->any())
    <div class="bg-red-100 text-red-700 rounded p-3 mb-4">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('visitor.register.submit') }}" method="POST" class="flex flex-col space-y-4">
    @csrf
    <div>
        <label for="name" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Full Name <span class="text-red-500">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full p-3 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div>
        <label for="email" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Email <span class="text-red-500">*</span></label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required class="w-full p-3 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div>
        <label for="phone" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Phone Number <span class="text-red-500">*</span></label>
        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required class="w-full p-3 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Required for identity verification and visit updates</p>
    </div>

    <div class="relative">
        <label for="password" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Password <span class="text-red-500">*</span></label>
        <input type="password" id="password" name="password" required class="w-full p-3 pr-10 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <i class="bi bi-eye-slash absolute right-3 top-11 cursor-pointer text-gray-600" id="togglePassword"></i>
    </div>

    <div class="relative">
        <label for="password_confirmation" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Confirm Password <span class="text-red-500">*</span></label>
        <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full p-3 pr-10 rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <i class="bi bi-eye-slash absolute right-3 top-11 cursor-pointer text-gray-600" id="toggleConfirmPassword"></i>
    </div>

    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded transition transform hover:scale-105">Register</button>
</form>

<p class="mt-4 text-center text-gray-600 dark:text-gray-300 text-sm">
    Already have an account? <a href="{{ route('visitor.login') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Login here</a>
</p>

<!-- Toggle Script -->
<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash');
    });

    const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
    const confirmPassword = document.querySelector('#password_confirmation');

    toggleConfirmPassword.addEventListener('click', function () {
        const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmPassword.setAttribute('type', type);

        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash');
    });
</script>

@endsection