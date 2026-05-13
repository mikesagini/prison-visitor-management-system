@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 px-4 py-8">
    <div class="max-w-7xl mx-auto">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">My Upcoming Visits</h1>
                <p class="text-gray-500 text-sm mt-1">View and manage your scheduled visits</p>
            </div>
            <a href="{{ route('visitor.book.visit') }}"
               class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-lg shadow hover:bg-blue-700 transition font-medium">
                + Book New Visit
            </a>
        </div>

        {{-- ANALYTICS CARDS --}}
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
            @php
                $statusMap = [
                    'Pending' => 'bg-yellow-100 text-yellow-700',
                    'Approved' => 'bg-green-100 text-green-700',
                    'Reschedule Requests' => 'bg-blue-100 text-blue-700',
                    'Completed' => 'bg-gray-300 text-gray-800',
                    'Cancelled / Rejected' => 'bg-red-100 text-red-700',
                ];
            @endphp
            @foreach($statusCounts as $label => $count)
                <div class="rounded-lg shadow p-4 text-center {{ $statusMap[$label] ?? 'bg-gray-100 text-gray-700' }}">
                    <h5 class="text-sm font-medium">{{ $label }}</h5>
                    <p class="text-2xl font-bold">{{ $count }}</p>
                </div>
            @endforeach
        </div>

        {{-- PIE CHART + VISITS TABLE --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- PIE CHART --}}
            <div class="bg-white rounded-xl shadow p-4">
                <h4 class="font-semibold text-gray-700 mb-4">Visit Statistics</h4>
                <canvas id="visitPieChart"></canvas>
            </div>

            {{-- VISITS TABLE --}}
            <div class="bg-white rounded-xl shadow overflow-hidden">
                @if($visits->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-6 py-3 text-left">#</th>
                                    <th class="px-6 py-3 text-left">Prisoner</th>
                                    <th class="px-6 py-3 text-left">Facility</th>
                                    <th class="px-6 py-3 text-left">Date</th>
                                    <th class="px-6 py-3 text-left">Status</th>
                                    <th class="px-6 py-3 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($visits as $index => $visit)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 font-medium text-gray-800">{{ $visit->prisoner->name ?? 'Unknown' }}</td>
                                        <td class="px-6 py-4 text-gray-600">{{ $visit->facility->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-gray-600">{{ $visit->effective_scheduled_at->format('M d, Y • H:i') }}</td>

                                        {{-- STATUS --}}
                                        <td class="px-6 py-4">
                                            @php
                                                $statusClassMap = [
                                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                                    'approved' => 'bg-green-100 text-green-700',
                                                    'rejected' => 'bg-red-100 text-red-700',
                                                    'cancelled' => 'bg-gray-200 text-gray-600',
                                                    'reschedule_requested' => 'bg-blue-100 text-blue-700',
                                                    'completed' => 'bg-gray-300 text-gray-800',
                                                ];
                                            @endphp
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $statusClassMap[$visit->status] ?? 'bg-gray-100 text-gray-600' }}">
                                                {{ str_replace('_', ' ', ucfirst($visit->status)) }}
                                            </span>
                                        </td>

                                        {{-- ACTIONS --}}
                                        <td class="px-6 py-4 text-center space-x-2">
                                            @if($visit->canBeCancelled())
                                                <button onclick="openVisitModal('cancel', {{ $visit->id }})"
                                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded text-xs transition">
                                                    Cancel
                                                </button>
                                            @endif

                                            @if($visit->canRequestReschedule())
                                                <button onclick="openVisitModal('reschedule', {{ $visit->id }})"
                                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded text-xs transition">
                                                    {{ $visit->status === 'pending' ? 'Reschedule' : 'Request' }}
                                                </button>
                                            @endif

                                            @if(!$visit->canBeCancelled() && !$visit->canRequestReschedule())
                                                <span class="text-gray-400 text-sm">—</span>
                                            @endif
                                        </td>
                                    </tr>

                                    {{-- MODALS --}}
                                    <x-visit-modal
                                        :id="$visit->id"
                                        type="reschedule"
                                        :visit="$visit"
                                        title="{{ $visit->isPending() ? 'Reschedule Visit' : 'Request Reschedule' }}"
                                        submit-label="{{ $visit->isPending() ? 'Reschedule' : 'Request' }}"
                                    />
                                    <x-visit-modal
                                        :id="$visit->id"
                                        type="cancel"
                                        :visit="$visit"
                                        title="Cancel Visit"
                                        submit-label="Cancel Visit"
                                    />

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-16">
                        <p class="text-gray-500 mb-4">You have no upcoming visits.</p>
                        <a href="{{ route('visitor.book.visit') }}" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition">
                            Book Your First Visit
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-8 text-center">
            {{ $visits->links() }}
        </div>

        {{-- LINK TO FULL HISTORY --}}
        <div class="mt-4 text-center">
            <a href="{{ route('visitor.visitHistory') }}" class="text-sm text-gray-600 hover:text-gray-800 underline transition">
                View Full Visit History
            </a>
        </div>

    </div>
</div>
@endsection

@section('scripts')
@include('visitor.dashboard-scripts') {{-- Reuse your existing modal + JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('visitPieChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: {!! json_encode(array_keys($statusCounts)) !!},
            datasets: [{
                data: {!! json_encode(array_values($statusCounts)) !!},
                backgroundColor: [
                    '#facc15', // Pending
                    '#22c55e', // Approved
                    '#3b82f6', // Reschedule Requests
                    '#6b7280', // Completed
                    '#ef4444'  // Cancelled/Rejected
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endsection