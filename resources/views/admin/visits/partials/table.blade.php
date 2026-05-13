<div class="overflow-x-auto">
    <table class="min-w-full border-collapse border border-gray-200">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2 border">#</th>
                <th class="px-4 py-2 border">Visitor</th>
                <th class="px-4 py-2 border">Prisoner</th>
                <th class="px-4 py-2 border">Date</th>
                <th class="px-4 py-2 border">Status</th>
                <th class="px-4 py-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($visits as $visit)
                <tr id="visit-row-{{ $visit->id }}" class="border-t">
                    <td class="px-4 py-2 border">
                        {{ $loop->iteration + ($visits->currentPage()-1)*$visits->perPage() }}
                    </td>
                    <td class="px-4 py-2 border">{{ $visit->visitor->name ?? 'N/A' }}</td>
                    <td class="px-4 py-2 border">{{ $visit->prisoner->name ?? 'N/A' }}</td>
                    <td class="px-4 py-2 border">{{ \Carbon\Carbon::parse($visit->scheduled_at)->format('d M Y') }}</td>
                    <td class="px-4 py-2 border status-cell">
                        <span class="px-2 py-1 rounded text-sm
                            @if($visit->status=='pending') bg-yellow-200 text-yellow-800
                            @elseif($visit->status=='approved') bg-green-200 text-green-800
                            @elseif($visit->status=='rejected') bg-red-200 text-red-800
                            @elseif($visit->status=='cancelled') bg-gray-200 text-gray-800
                            @endif">
                            {{ ucfirst($visit->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-2 border actions-cell space-x-2">
                        @if($visit->status == 'pending')
                            <button data-id="{{ $visit->id }}" class="approve-btn px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600">Approve</button>
                            <button data-id="{{ $visit->id }}" class="reject-btn px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Reject</button>
                        @else
                            <span class="text-gray-400">No action</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-gray-500">No visits found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $visits->links() }}
    </div>
</div>