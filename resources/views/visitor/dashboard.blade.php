@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 px-4 py-6">
    <div class="max-w-6xl mx-auto">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
            <h1 class="text-xl md:text-2xl font-semibold text-gray-800">Visitor Dashboard</h1>
            <div class="flex gap-2 w-full md:w-auto">
                <input id="searchInput" type="text" placeholder="Search..." class="border px-3 py-1 rounded-lg text-sm flex-1">
                <a href="{{ route('visitor.book.visit') }}" class="bg-blue-600 text-white px-4 py-1 rounded-lg text-sm">+ Book</a>
            </div>
        </div>

        <!-- ANALYTICS CARDS -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3 mb-6">
            @php
                $statusCards = [
                    'Pending' => ['count' => $statistics->pending ?? 0, 'color' => '#facc15'],
                    'Approved' => ['count' => $statistics->approved ?? 0, 'color' => '#22c55e'],
                    'Reschedule Requests' => ['count' => $statistics->reschedule_requested ?? 0, 'color' => '#6366f1'],
                    'Completed' => ['count' => $statistics->completed ?? 0, 'color' => '#6b7280'],
                    'Expired' => ['count' => $statistics->expired ?? 0, 'color' => '#000000'],
                    'Cancelled / Rejected' => ['count' => ($statistics->cancelled ?? 0) + ($statistics->rejected ?? 0), 'color' => '#ef4444'],
                ];
            @endphp

            @foreach($statusCards as $label => $data)
            <div class="rounded-lg p-3 text-white shadow flex flex-col items-center justify-center
                @if($label === 'Expired') expired-card @endif"
                style="background-color: {{ $data['color'] }}">
                <p class="text-xs mb-1 font-medium">{{ $label }}</p>
                <p class="text-lg font-bold">{{ $data['count'] }}</p>
            </div>
            @endforeach
        </div>

        <!-- VISITS TABLE -->
        <div class="bg-white p-4 rounded-lg shadow mb-6 overflow-x-auto">
            <h2 class="font-medium mb-3 text-gray-800">My Visits</h2>

            @if($visits->count())
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-gray-700 text-left">
                    <tr>
                        <th class="p-2">ID</th>
                        <th class="p-2">Prisoner</th>
                        <th class="p-2">Status</th>
                        <th class="p-2">Scheduled Date</th>
                        <th class="p-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($visits as $visit)
                    <tr class="border-b hover:bg-gray-50 visit-row
                        @if($visit->status === 'expired') expired-row @endif">

                        <td class="p-2 font-medium">{{ $visit->id }}</td>
                        <td class="p-2">{{ $visit->prisoner->name ?? 'N/A' }}</td>

                        <td class="p-2">
                            @php
                                $status = $visit->status;
                                $colors = [
                                    'pending' => 'yellow',
                                    'approved' => 'green',
                                    'completed' => 'gray',
                                    'reschedule_requested' => 'indigo',
                                    'cancelled' => 'gray',
                                    'rejected' => 'red',
                                    'expired' => 'black',
                                ];
                            @endphp

                            <span class="bg-{{ $colors[$status] ?? 'gray' }}-100 text-{{ $colors[$status] ?? 'gray' }}-700 px-2 py-0.5 rounded-full text-xs">
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </span>
                        </td>

                        <td class="p-2">
                            {{ optional($visit->scheduled_at)->format('d M Y, H:i') }}
                        </td>

                        <td class="p-2 flex flex-col gap-1">

                            @if($visit->canBeCancelled())
                                <form action="{{ route('visitor.cancel.visit', $visit->id) }}" method="POST" class="flex flex-col gap-1">
                                    @csrf
                                    @method('DELETE')
                                    <input type="text" name="cancel_reason" placeholder="Reason" class="border rounded px-2 py-1 text-xs" required>
                                    <button class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs">
                                        Cancel
                                    </button>
                                </form>
                            @endif

                            @if($visit->canRequestReschedule())
                                <form action="{{ route('visitor.reschedule.visit', $visit->id) }}" method="POST" class="flex flex-col gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="date" name="new_date" class="border rounded px-2 py-1 text-xs" required>
                                    <select name="new_time" class="border rounded px-2 py-1 text-xs" required>
                                        <option value="">Select Time</option>
                                        @foreach(['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00'] as $time)
                                            <option value="{{ $time }}">{{ $time }}</option>
                                        @endforeach
                                    </select>
                                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs">
                                        Request Reschedule
                                    </button>
                                </form>
                            @endif

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @else
            <div class="p-6 text-center text-gray-500">
                <p class="text-sm">No visits found.</p>
                <a href="{{ route('visitor.book.visit') }}"
                   class="inline-block mt-2 bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                   Book a Visit
                </a>
            </div>
            @endif
        </div>

        <!-- CHARTS -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
            <div class="bg-white p-4 rounded-lg shadow">
                <h2 class="font-medium mb-2">Visits Trend</h2>
                <canvas id="trendChart" style="height:250px;"></canvas>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <h2 class="font-medium mb-2">Visit Status Distribution</h2>
                <canvas id="visitStatusChart" style="height:250px;"></canvas>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* 🔴 Expired highlight animation */
@keyframes flashRed {
    0% { background-color: rgba(239, 68, 68, 0.3); }
    100% { background-color: transparent; }
}

.expired-row {
    animation: flashRed 2s ease-in-out 3;
}

.expired-card {
    animation: flashRed 2s ease-in-out 3;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const stats = {
        pending: {{ $statistics->pending ?? 0 }},
        approved: {{ $statistics->approved ?? 0 }},
        reschedule: {{ $statistics->reschedule_requested ?? 0 }},
        completed: {{ $statistics->completed ?? 0 }},
        expired: {{ $statistics->expired ?? 0 }},
        cancelled: {{ ($statistics->cancelled ?? 0) + ($statistics->rejected ?? 0) }}
    };

    // ✅ PIE CHART (SAFE + FIXED)
    new Chart(document.getElementById('visitStatusChart'), {
        type: 'pie',
        data: {
            labels: [
                'Pending',
                'Approved',
                'Reschedule Requests',
                'Completed',
                'Expired',
                'Cancelled / Rejected'
            ],
            datasets: [{
                data: Object.values(stats),
                backgroundColor: [
                    '#facc15',
                    '#22c55e',
                    '#6366f1',
                    '#6b7280',
                    '#000000',
                    '#ef4444'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // LINE CHART
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($trendLabels ?? []) !!},
            datasets: [{
                data: {!! json_encode($trendData ?? []) !!},
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59,130,246,0.2)',
                fill: true
            }]
        }
    });

    // SEARCH FILTER
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const val = this.value.toLowerCase();
        document.querySelectorAll('.visit-row').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(val) ? '' : 'none';
        });
    });

});
</script>
@endsection