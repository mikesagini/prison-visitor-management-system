@extends('visitor.layout') 

@section('content')

<div class="p-6">

    <!-- Title -->
    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        My Upcoming Visits
    </h1>

    <!-- Table Card -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden">

        @if($visits->count())

        <table class="w-full text-left border-collapse">

            <!-- Header -->
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Prisoner</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Scheduled Date</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <!-- Body -->
            <tbody>

                @foreach($visits as $visit)
                <tr class="border-b hover:bg-gray-50 transition">

                    <td class="p-4">{{ $visit->id }}</td>

                    <td class="p-4">{{ $visit->prisoner->name ?? 'N/A' }}</td>

                    <!-- Status Badge -->
                    <td class="p-4">
                        @if($visit->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">Pending</span>
                        @elseif($visit->status == 'approved')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Approved</span>
                        @elseif($visit->status == 'rejected')
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">Rejected</span>
                        @elseif($visit->status == 'cancelled')
                            <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm">Cancelled</span>
                        @else
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">Reschedule Requested</span>
                        @endif
                    </td>

                    <!-- Date -->
                    <td class="p-4">
                        {{ optional($visit->effective_scheduled_at)->format('d M Y, H:i') }}
                    </td>

                    <!-- Actions -->
                    <td class="p-4 space-x-2">

                        {{-- Cancel Form --}}
                        @if($visit->canBeCancelled())
                            <form action="{{ route('visitor.cancel.visit', $visit->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <input type="text" name="cancel_reason" placeholder="Reason for cancellation" required
                                       class="border rounded px-2 py-1 text-sm mb-1">
                                @error('cancel_reason')
                                    <p class="text-red-500 text-xs mb-1">{{ $message }}</p>
                                @enderror
                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                    Cancel
                                </button>
                            </form>
                        @endif

                        {{-- Reschedule Form --}}
                        @if($visit->canBeRescheduled())
                            <form action="{{ route('visitor.reschedule.visit', $visit->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <input type="date" name="new_date" required class="border rounded px-2 py-1 text-sm mb-1">
                                <select name="new_time" required class="border rounded px-2 py-1 text-sm mb-1">
                                    <option value="">Select Time</option>
                                    <option value="08:00">08:00</option>
                                    <option value="09:00">09:00</option>
                                    <option value="10:00">10:00</option>
                                    <option value="11:00">11:00</option>
                                    <option value="12:00">12:00</option>
                                    <option value="13:00">13:00</option>
                                    <option value="14:00">14:00</option>
                                    <option value="15:00">15:00</option>
                                </select>
                                @error('new_date')
                                    <p class="text-red-500 text-xs mb-1">{{ $message }}</p>
                                @enderror
                                @error('new_time')
                                    <p class="text-red-500 text-xs mb-1">{{ $message }}</p>
                                @enderror
                                <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                    Reschedule
                                </button>
                            </form>
                        @endif

                        {{-- Fallback --}}
                        @if(!$visit->canBeCancelled() && !$visit->canBeRescheduled())
                            <span class="text-gray-400 text-sm">N/A</span>
                        @endif

                    </td>

                </tr>
                @endforeach

            </tbody>
        </table>

        <!-- Pagination -->
        <div class="p-4">
            {{ $visits->links() }}
        </div>

        @else

        <!-- Empty State -->
        <div class="p-10 text-center text-gray-500">
            <p class="text-lg">No upcoming visits found.</p>
            <a href="{{ route('visitor.book.visit') }}"
               class="inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Book a Visit
            </a>
        </div>

        @endif

    </div>

</div>

@endsection