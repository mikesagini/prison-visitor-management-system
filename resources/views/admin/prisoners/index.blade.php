@extends('admin.layout')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Prisoners</h1>

    <a href="{{ route('admin.prisoners.create') }}"
       class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded shadow transition">
        + Add Prisoner
    </a>
</div>

<!-- FILTERS -->
<form method="GET" class="mb-6 flex flex-wrap gap-2">

    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Search prisoner..."
           class="border rounded px-3 py-2 w-64">

    <select name="status" class="border rounded px-3 py-2">
        <option value="">All Status</option>
        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
            Active
        </option>
        <option value="released" {{ request('status') == 'released' ? 'selected' : '' }}>
            Released
        </option>
    </select>

    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
        Filter
    </button>

    <a href="{{ route('admin.prisoners.index') }}"
       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
        Reset
    </a>

</form>

<!-- Flash Message -->
@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded shadow">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-4 p-4 bg-red-100 text-red-800 rounded shadow">
        {{ session('error') }}
    </div>
@endif

<!-- TABLE -->
<div class="overflow-x-auto bg-white shadow rounded-lg">

    <table class="min-w-full divide-y divide-gray-200">

        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prisoner No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Facility</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cell Block</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>

        <tbody class="bg-white divide-y divide-gray-200">

            @forelse($prisoners as $prisoner)
                <tr>

                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $loop->iteration + ($prisoners->currentPage() - 1) * $prisoners->perPage() }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $prisoner->prisoner_number }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $prisoner->name }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $prisoner->facility->name ?? '-' }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $prisoner->cell_block }}
                    </td>

                    <!-- STATUS -->
                    <td class="px-6 py-4 whitespace-nowrap">

                        @if($prisoner->status === 'active')
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-sm">
                                Active
                            </span>
                        @else
                            <span class="px-2 py-1 bg-gray-200 text-gray-700 rounded text-sm">
                                Released
                            </span>
                        @endif

                    </td>

                    <!-- ACTIONS -->
                    <td class="px-6 py-4 whitespace-nowrap text-right">

                        <a href="{{ route('admin.prisoners.show', $prisoner) }}"
                           class="text-blue-600 hover:text-blue-900 mr-2">
                            View
                        </a>

                        <a href="{{ route('admin.prisoners.edit', $prisoner) }}"
                           class="text-yellow-600 hover:text-yellow-900 mr-2">
                            Edit
                        </a>

                        <!-- ⚡ RELEASE BUTTON -->
                        @if($prisoner->status === 'active')
                            <form action="{{ route('admin.prisoners.release', $prisoner) }}"
                                  method="POST"
                                  class="inline-block mr-2">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to release this prisoner?')"
                                        class="text-purple-600 hover:text-purple-900">
                                    Release
                                </button>

                            </form>
                        @endif

                        <form action="{{ route('admin.prisoners.destroy', $prisoner) }}"
                              method="POST"
                              class="inline-block"
                              onsubmit="return confirm('Are you sure?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="text-red-600 hover:text-red-900">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>
            @empty

                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                        No prisoners found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<!-- Pagination -->
<div class="mt-4">
    {{ $prisoners->links() }}
</div>

@endsection