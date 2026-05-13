@extends('layouts.visitor_guest')

@section('title', 'Forgot Password')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
    <div class="w-full max-w-md bg-white p-6 rounded-lg shadow">

        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
            Forgot Password
        </h2>

        @if (session('status'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('visitor.password.email') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">
                    Email Address
                </label>
                <input type="email" name="email" required
                    class="w-full mt-1 px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-blue-300">
            </div>

            <button type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                Send Reset Link
            </button>
        </form>

        <p class="text-sm text-center mt-4">
            <a href="{{ route('visitor.login') }}" class="text-blue-600 hover:underline">
                Back to Login
            </a>
        </p>

    </div>
</div>

@endsection