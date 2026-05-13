@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 px-4 py-8">
    <div class="max-w-2xl mx-auto">

        {{-- HEADER --}}
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Book a Visit</h1>
            <p class="text-gray-500 mt-2 text-sm">
                Schedule your visit during official visiting hours (Weekdays only)
            </p>
        </div>

        {{-- FLASH --}}
        @include('components.flash')

        {{-- FORM --}}
        <div class="bg-white rounded-xl shadow p-6">
            <form method="POST" action="{{ route('visitor.store.visit') }}">
                @csrf

                {{-- FACILITY (readonly) --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Facility
                    </label>
                    <input type="text"
                           class="w-full border rounded-lg px-4 py-2 bg-gray-100 cursor-not-allowed"
                           value="{{ auth()->guard('visitor')->user()->facility->name ?? 'N/A' }}"
                           readonly>
                </div>

                {{-- PRISONER --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Select Prisoner
                    </label>
                    <select name="prisoner_id"
                            class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400"
                            required>
                        <option value="">-- Choose Prisoner --</option>
                        @foreach($prisoners as $prisoner)
                            <option value="{{ $prisoner->id }}"
                                {{ old('prisoner_id') == $prisoner->id ? 'selected' : '' }}>
                                {{ $prisoner->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('prisoner_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- DATE --}}
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Select Date
                    </label>
                    <input type="date"
                           name="visit_date"
                           id="visit_date"
                           value="{{ old('visit_date') ?? request()->get('visit_date') ?? now()->format('Y-m-d') }}"
                           min="{{ now()->format('Y-m-d') }}"
                           class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400"
                           required>
                    @error('visit_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TIME SLOT --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Select Time Slot
                    </label>

                    @php
                        $times = ['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00'];
                        $selectedDate = old('visit_date') ?? request()->get('visit_date') ?? now()->format('Y-m-d');
                        $facilityId = auth()->guard('visitor')->user()->facility_id;
                    @endphp

                    <select name="visit_time"
                            id="visit_time"
                            class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400"
                            required>
                        <option value="">-- Choose Time --</option>

                        @foreach($times as $time)
                            @php
                                $dateTime = \Carbon\Carbon::parse($selectedDate . ' ' . $time);
                                $count = \App\Models\Visit::where('facility_id', $facilityId)
                                    ->where('scheduled_at', $dateTime)
                                    ->whereIn('status', ['pending','approved'])
                                    ->count();
                                $isFull = $count >= 10;
                            @endphp

                            <option value="{{ $time }}"
                                {{ old('visit_time') == $time ? 'selected' : '' }}
                                {{ $isFull ? 'disabled' : '' }}>
                                {{ $time }} {{ $isFull ? '(Full)' : '' }}
                            </option>
                        @endforeach
                    </select>

                    @error('visit_time')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                    <p class="text-xs text-gray-500 mt-2">
                        Visiting hours: 08:00 AM – 04:00 PM
                    </p>
                </div>

                {{-- ACTIONS --}}
                <div class="flex justify-between items-center">
                    <a href="{{ route('visitor.dashboard') }}"
                       class="text-gray-600 text-sm hover:underline">
                        ← Back
                    </a>

                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                        Book Visit
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    const dateInput = document.getElementById('visit_date');

    // Prevent weekends
    dateInput.addEventListener('input', function () {
        const selected = new Date(this.value);
        if ([0,6].includes(selected.getDay())) {
            alert('Weekends are not allowed.');
            this.value = '';
        } else {
            // Reload page to refresh slot availability but preserve old input
            const url = new URL(window.location.href);
            url.searchParams.set('visit_date', this.value);
            window.location.href = url.toString();
        }
    });
</script>
@endsection