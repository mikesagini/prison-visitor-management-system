@extends('admin.layout')

@section('content')
<h1 class="text-3xl font-bold mb-6">Visit Details</h1>

<div class="bg-white rounded shadow p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Visitor Name -->
        <div>
            <h2 class="text-gray-500 font-semibold">Visitor Name</h2>
            <p class="text-lg">{{ $visit->visitor->name ?? 'N/A' }}</p>
        </div>

        <!-- Prisoner Name -->
        <div>
            <h2 class="text-gray-500 font-semibold">Prisoner Name</h2>
            <p class="text-lg">{{ $visit->prisoner->name ?? 'N/A' }}</p>
        </div>

        <!-- Visit Date -->
        <div>
            <h2 class="text-gray-500 font-semibold">Visit Date</h2>
            <p class="text-lg">{{ $visit->scheduled_at?->format('d M Y') ?? 'N/A' }}</p>
        </div>

        <!-- Status -->
        <div>
            <h2 class="text-gray-500 font-semibold">Status</h2>
            @if($visit->status === 'pending')
                <span class="px-2 py-1 rounded text-yellow-800 bg-yellow-100 font-semibold">Pending</span>
            @elseif($visit->status === 'approved')
                <span class="px-2 py-1 rounded text-green-800 bg-green-100 font-semibold">Approved</span>
            @elseif($visit->status === 'rejected')
                <span class="px-2 py-1 rounded text-red-800 bg-red-100 font-semibold">Rejected</span>
            @else
                <span class="px-2 py-1 rounded text-gray-800 bg-gray-100 font-semibold">{{ ucfirst($visit->status) }}</span>
            @endif
        </div>

        <!-- Notes -->
        <div class="md:col-span-2">
            <h2 class="text-gray-500 font-semibold">Notes</h2>
            <p class="text-lg">{{ $visit->notes ?? 'No additional notes' }}</p>
        </div>

    </div>
</div>

<!-- Actions -->
<div class="flex space-x-4">
    @if($visit->status === 'pending')
    <form action="{{ route('admin.visits.approve', $visit->id) }}" method="POST">
        @csrf
        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Approve</button>
    </form>

    <form action="{{ route('admin.visits.reject', $visit->id) }}" method="POST">
        @csrf
        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Reject</button>
    </form>
    @endif

    <a href="{{ route('admin.visits.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Back to Visits</a>
</div>
@endsection