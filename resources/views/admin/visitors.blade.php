<x-admin-layout>

    <h2 class="text-2xl font-semibold mb-4">Visitor Management</h2>

    <table class="min-w-full bg-white border border-gray-200">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2 border">#</th>
                <th class="px-4 py-2 border">Full Name</th>
                <th class="px-4 py-2 border">Email</th>
                <th class="px-4 py-2 border">National ID</th>
                <th class="px-4 py-2 border">Phone</th>
                <th class="px-4 py-2 border">Photo</th>
                <th class="px-4 py-2 border">ID Scan</th>
                <th class="px-4 py-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($visitors as $index => $visitor)
                <tr class="text-center">
                    <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                    <td class="px-4 py-2 border">{{ $visitor->name }}</td>
                    <td class="px-4 py-2 border">{{ $visitor->email }}</td>
                    <td class="px-4 py-2 border">{{ $visitor->national_id }}</td>
                    <td class="px-4 py-2 border">{{ $visitor->phone }}</td>

                    <!-- Profile Photo -->
                    <td class="px-4 py-2 border">
                        @if($visitor->profile_photo)
                            <img src="{{ asset('storage/' . $visitor->profile_photo) }}" alt="Visitor Photo" width="80" class="rounded border">
                        @else
                            N/A
                        @endif
                    </td>

                    <!-- ID Scan -->
                    <td class="px-4 py-2 border">
                        @if($visitor->id_scan)
                            <a href="{{ asset('storage/' . $visitor->id_scan) }}" target="_blank" class="text-blue-600 underline">View ID</a>
                        @else
                            N/A
                        @endif
                    </td>

                    <!-- Actions -->
                    <td class="px-4 py-2 border">
                        @if($visitor->visit_status == 'pending')
                            <form action="{{ route('admin.visits.approve', $visitor->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded">Approve</button>
                            </form>
                            <form action="{{ route('admin.visits.reject', $visitor->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Reject</button>
                            </form>
                        @else
                            <span class="text-gray-600">{{ ucfirst($visitor->visit_status) }}</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</x-admin-layout>