@extends('admin.layout')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow rounded p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Prisoner Details</h1>

        <div class="flex space-x-2">

            <a href="{{ route('admin.prisoners.edit', $prisoner->id) }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded shadow transition">
               Edit
            </a>

            <form action="{{ route('admin.prisoners.destroy', $prisoner->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this prisoner?');">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded shadow transition">
                    Delete
                </button>
            </form>

            <a href="{{ route('admin.prisoners.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow transition">
               Back
            </a>

        </div>
    </div>

    <!-- PRISONER INFO -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

        <div>
            <h2 class="text-gray-500 font-semibold">Name</h2>
            <p class="text-lg font-medium text-gray-700">{{ $prisoner->name }}</p>
        </div>

        <div>
            <h2 class="text-gray-500 font-semibold">Prisoner Number</h2>
            <p class="text-lg font-medium text-gray-700">{{ $prisoner->prisoner_number }}</p>
        </div>

        <div>
            <h2 class="text-gray-500 font-semibold">Cell Block</h2>
            <p class="text-lg font-medium text-gray-700">{{ $prisoner->cell_block }}</p>
        </div>

        <div>
            <h2 class="text-gray-500 font-semibold">Facility</h2>
            <p class="text-lg font-medium text-gray-700">
                {{ $prisoner->facility->name ?? 'Not Assigned' }}
            </p>
        </div>

        <!-- STATUS -->
        <div class="md:col-span-2">
            <h2 class="text-gray-500 font-semibold">Status</h2>

            @if($prisoner->status === 'active')
                <span class="px-3 py-1 bg-green-200 text-green-800 rounded-full text-sm font-semibold">
                    Active
                </span>
            @else
                <span class="px-3 py-1 bg-gray-300 text-gray-800 rounded-full text-sm font-semibold">
                    Released
                </span>
            @endif
        </div>

        <!-- NOTES -->
        <div class="md:col-span-2">
            <h2 class="text-gray-500 font-semibold">Notes</h2>
            <p class="text-lg text-gray-700">
                {{ $prisoner->notes ?? 'No additional notes' }}
            </p>
        </div>

    </div>

    <!-- 🧠 TIMELINE (UPGRADED PROFESSIONAL VERSION) -->
    <div class="mt-10">

        <h2 class="text-xl font-bold mb-6 text-gray-800">
            Prisoner Timeline
        </h2>

        @if(isset($logs) && $logs->count() > 0)

            <div class="relative border-l-2 border-blue-500 ml-3 space-y-6">

                @foreach($logs as $log)

                    <div class="ml-6 relative">

                        <!-- DOT -->
                        <span class="absolute -left-3 top-1 w-3 h-3 bg-blue-500 rounded-full"></span>

                        <div class="bg-gray-50 border rounded-lg p-4 shadow-sm">

                            <div class="flex justify-between items-center">

                                <span class="font-semibold capitalize text-blue-700">
                                    {{ $log->action }}
                                </span>

                                <span class="text-xs text-gray-500">
                                    {{ $log->created_at->format('d M Y • H:i') }}
                                </span>

                            </div>

                            <p class="text-gray-600 text-sm mt-1">
                                {{ $log->description }}
                            </p>

                            <p class="text-xs text-gray-400 mt-2">
                                By: {{ $log->admin->name ?? 'System' }}
                            </p>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <p class="text-gray-500">No activity recorded yet.</p>

        @endif

    </div>

</div>
@endsection