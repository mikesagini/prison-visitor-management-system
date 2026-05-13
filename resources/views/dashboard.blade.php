@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2 class="text-2xl font-bold mb-4">
    Welcome, {{ Auth::guard('visitor')->user()->name ?? 'Visitor' }}
</h2>

{{-- Flash Messages --}}
@include('components.flash')

<p class="mb-4">From here, you can:</p>
<ul class="list-disc ml-6">
    <li class="mb-2">
        <a href="{{ route('book.visit') }}" class="bg-green-600 text-white px-4 py-2 rounded inline-block">
            Book a Visit
        </a>
    </li>
    <li>
        <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded inline-block">
            View Visit History
        </a>
        <!-- You can add a proper route later for visit history -->
    </li>
</ul>

<form method="POST" action="{{ route('visitor.logout') }}" class="mt-6">
    @csrf
    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Logout</button>
</form>

{{-- Remove the old inline session block to prevent duplicate messages --}}
{{-- @if(session('success'))
    <div class="bg-green-500 text-white p-3 rounded mt-4">
        {{ session('success') }}
    </div>
@endif --}}
@endsection