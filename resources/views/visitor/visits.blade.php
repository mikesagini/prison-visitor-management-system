{{-- resources/views/visitor/visits.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 px-4 py-6">
    <div class="max-w-5xl mx-auto">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-semibold">My Scheduled Visits</h1>
            <form method="POST" action="{{ route('visitor.logout') }}">
                @csrf
                <button type="submit"
                        class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition">
                    Logout
                </button>
            </form>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Visits Table --}}
        <div class="bg-white shadow rounded-lg p-6">
            @if($visits->isEmpty())
                <p class="text-gray-600">You have no scheduled visits.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">#</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Prisoner Name</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Scheduled At</th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Status</th>
                                <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($visits as $visit)
                                <tr>
                                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-2">{{ $visit->prisoner->name ?? 'Unknown' }}</td>
                                    <td class="px-4 py-2">{{ $visit->scheduled_at->format('F j, Y H:i') }}</td>
                                    <td class="px-4 py-2 capitalize">{{ $visit->status }}</td>
                                    <td class="px-4 py-2 text-center">
                                        @if($visit->status === 'pending')
                                            <form action="{{ route('visitor.cancelVisit', $visit->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit"
                                                        class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
                                                    Cancel
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-500">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Back Button --}}
        <div class="mt-4">
            <a href="{{ route('visitor.dashboard') }}"
               class="inline-block px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 transition">
               Back to Dashboard
            </a>
        </div>

    </div>
</div>
@endsection