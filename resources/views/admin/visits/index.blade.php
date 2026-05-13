@extends('admin.layout')

@section('content')
<h1 class="text-3xl font-bold mb-6">Visit Requests</h1>

<!-- Desktop Table -->
<div class="overflow-x-auto bg-white rounded shadow">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3">#</th>
                <th class="px-6 py-3">Visitor</th>
                <th class="px-6 py-3">Prisoner</th>
                <th class="px-6 py-3">Visit Date</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($visits as $visit)
            @php
                $status = strtolower($visit->status);

                $rowClasses = [
                    'pending' => 'bg-yellow-50',
                    'approved' => 'bg-green-50',
                    'rejected' => 'bg-red-50',
                    'cancelled' => 'bg-gray-50',
                    'reschedule_requested' => 'bg-blue-50',
                    'completed' => 'bg-purple-50',
                ];

                $statusIcons = [
                    'pending' => '⏳',
                    'approved' => '✔️',
                    'rejected' => '❌',
                    'cancelled' => '⚪',
                    'reschedule_requested' => '🔄',
                    'completed' => '🏁',
                ];

                $statusClasses = [
                    'pending' => 'text-yellow-800 bg-yellow-100',
                    'approved' => 'text-green-800 bg-green-100',
                    'rejected' => 'text-red-800 bg-red-100',
                    'cancelled' => 'text-gray-800 bg-gray-100',
                    'reschedule_requested' => 'text-blue-800 bg-blue-100',
                    'completed' => 'text-purple-800 bg-purple-100',
                ];
            @endphp

            <tr class="{{ $rowClasses[$status] ?? '' }}">
                <td class="px-6 py-4">{{ $loop->iteration }}</td>
                <td class="px-6 py-4">{{ $visit->visitor->name ?? 'N/A' }}</td>
                <td class="px-6 py-4">{{ $visit->prisoner->name ?? 'N/A' }}</td>

                <td class="px-6 py-4">
                    {{ $visit->effective_scheduled_at?->format('d M Y H:i') ?? 'N/A' }}

                    @if($visit->isRescheduleRequested())
                        <div class="text-xs text-blue-600 mt-1">
                            Requested: {{ $visit->new_requested_at?->format('d M Y H:i') }}
                        </div>
                    @endif
                </td>

                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded font-semibold flex items-center space-x-1 {{ $statusClasses[$status] ?? '' }}">
                        <span>{{ $statusIcons[$status] ?? 'ℹ️' }}</span>
                        <span>{{ ucfirst(str_replace('_',' ', $visit->status)) }}</span>
                    </span>
                </td>

                <td class="px-6 py-4 flex flex-wrap gap-2">

                    {{-- NORMAL APPROVAL --}}
                    @if($status === 'pending')
                        <form action="{{ route('admin.visits.approve', $visit->id) }}" method="POST">
                            @csrf
                            <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                                Approve
                            </button>
                        </form>

                        <form action="{{ route('admin.visits.reject', $visit->id) }}" method="POST">
                            @csrf
                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                Reject
                            </button>
                        </form>
                    @endif

                    {{-- RESCHEDULE APPROVAL --}}
                    @if($status === 'reschedule_requested')
                        <form action="{{ route('admin.visits.reschedule.approve', $visit->id) }}" method="POST">
                            @csrf
                            <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">
                                Approve Change
                            </button>
                        </form>

                        <form action="{{ route('admin.visits.reschedule.reject', $visit->id) }}" method="POST">
                            @csrf
                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                Reject Change
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('admin.visits.show', $visit->id) }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded">
                        View
                    </a>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="6" class="text-center py-4 text-gray-500">No visits found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection