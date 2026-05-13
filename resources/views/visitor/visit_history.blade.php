@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 px-4 py-8">
    <div class="max-w-7xl mx-auto">

        {{-- HEADER --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Visit History</h1>
            <p class="text-gray-500 text-sm mt-1">Review all your past visits</p>
        </div>

        {{-- ANALYTICS CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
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
                <h2 class="text-lg font-medium text-gray-800 mb-4">Visit Status Distribution</h2>
                <canvas id="visitPieChart" class="w-full h-64"></canvas>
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
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($visits as $index => $visit)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 font-medium text-gray-800">{{ $visit->prisoner->name ?? 'Unknown' }}</td>
                                        <td class="px-6 py-4 text-gray-600">{{ $visit->facility->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-gray-600">{{ $visit->effective_scheduled_at->format('M d, Y • H:i') }}</td>
                                        <td class="px-6 py-4">
                                            @php
                                                $statusMapTable = [
                                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                                    'approved' => 'bg-green-100 text-green-700',
                                                    'rejected' => 'bg-red-100 text-red-700',
                                                    'cancelled' => 'bg-gray-200 text-gray-600',
                                                    'reschedule_requested' => 'bg-blue-100 text-blue-700',
                                                    'completed' => 'bg-gray-300 text-gray-800',
                                                ];
                                            @endphp
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $statusMapTable[$visit->status] ?? 'bg-gray-100 text-gray-600' }}">
                                                {{ str_replace('_', ' ', ucfirst($visit->status)) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-16">
                        <p class="text-gray-500 mb-4">No visits found in your history.</p>
                        <a href="{{ route('visitor.book.visit') }}" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition">
                            Book Your First Visit
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('visitor.dashboard') }}" class="text-sm text-gray-600 hover:text-gray-800 underline transition">
                Back to Dashboard
            </a>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('visitPieChart').getContext('2d');
    const visitPieChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: @json(array_keys($statusCounts)),
            datasets: [{
                data: @json(array_values($statusCounts)),
                backgroundColor: [
                    '#FEF3C7', // Pending - yellow
                    '#DCFCE7', // Approved - green
                    '#BFDBFE', // Reschedule - blue
                    '#E5E7EB', // Completed - gray
                    '#FEE2E2'  // Cancelled / Rejected - red
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        boxWidth: 20
                    }
                }
            }
        }
    });
</script>
@endsection