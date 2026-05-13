@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
    <div class="bg-white shadow-lg rounded-lg p-8 text-center max-w-md">
        <h1 class="text-2xl font-bold mb-4 text-gray-800">
            Facility Not Assigned
        </h1>
        <p class="text-gray-600 mb-6">
            You do not have a facility assigned yet. Please contact the administrator.
        </p>
        <a href="{{ route('visitor.dashboard') }}"
           class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition">
            Back to Dashboard
        </a>
    </div>
</div>
@endsection