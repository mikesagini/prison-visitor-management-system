<x-admin-layout>
    <div class="max-w-6xl mx-auto mt-10 p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-semibold mb-6 text-center">Manage Visits</h2>

        <table class="w-full border-collapse border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2">Visitor</th>
                    <th class="border px-4 py-2">Profile / ID</th>
                    <th class="border px-4 py-2">Inmate</th>
                    <th class="border px-4 py-2">Date</th>
                    <th class="border px-4 py-2">Status</th>
                    <th class="border px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visits as $visit)
                    <tr class="text-center">
                        <td class="border px-4 py-2">{{ $visit->visitor->name }}</td>

                        <!-- Profile + ID Modal Trigger -->
                        <td class="border px-4 py-2">
                            <button onclick="openModal('modal-{{ $visit->id }}')" class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                                View
                            </button>

                            <!-- Modal -->
                            <div id="modal-{{ $visit->id }}" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
                                <div class="bg-white rounded shadow-lg w-96 max-w-full p-6 relative">
                                    <h3 class="text-xl font-semibold mb-4 text-center">Visitor Verification</h3>

                                    <div class="flex flex-col items-center space-y-4">
                                        <!-- Profile Photo -->
                                        @if($visit->visitor->profile_photo)
                                            <div>
                                                <p class="text-sm text-gray-600 mb-1 text-center">Profile Photo</p>
                                                <img src="{{ asset('storage/' . $visit->visitor->profile_photo) }}" alt="Photo" class="w-32 h-32 rounded object-cover border mx-auto">
                                            </div>
                                        @endif

                                        <!-- ID Scan -->
                                        @if($visit->visitor->id_scan)
                                            <div>
                                                <p class="text-sm text-gray-600 mb-1 text-center">ID Scan</p>
                                                @if(Str::endsWith($visit->visitor->id_scan, ['.pdf']))
                                                    <a href="{{ asset('storage/' . $visit->visitor->id_scan) }}" target="_blank" class="px-3 py-1 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">View PDF</a>
                                                @else
                                                    <img src="{{ asset('storage/' . $visit->visitor->id_scan) }}" alt="ID" class="w-32 h-32 rounded object-cover border mx-auto">
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Approve / Reject -->
                                    @if($visit->status == 'pending')
                                        <div class="mt-6 flex justify-center space-x-4">
                                            <form method="POST" action="{{ route('admin.visits.approve', $visit->id) }}">
                                                @csrf
                                                <button class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Approve</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.visits.reject', $visit->id) }}">
                                                @csrf
                                                <button class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Reject</button>
                                            </form>
                                        </div>
                                    @endif

                                    <!-- Close Button -->
                                    <button onclick="closeModal('modal-{{ $visit->id }}')" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 font-bold text-xl">&times;</button>
                                </div>
                            </div>
                        </td>

                        <td class="border px-4 py-2">{{ $visit->inmate->name }}</td>
                        <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($visit->scheduled_at)->format('d M Y') }}</td>
                        <td class="border px-4 py-2">
                            @if($visit->status == 'pending')
                                <span class="px-2 py-1 rounded bg-yellow-200 text-yellow-800">Pending</span>
                            @elseif($visit->status == 'approved')
                                <span class="px-2 py-1 rounded bg-green-200 text-green-800">Approved</span>
                            @elseif($visit->status == 'rejected')
                                <span class="px-2 py-1 rounded bg-red-200 text-red-800">Rejected</span>
                            @elseif($visit->status == 'cancelled')
                                <span class="px-2 py-1 rounded bg-gray-200 text-gray-800">Cancelled</span>
                            @endif
                        </td>

                        <td class="border px-4 py-2">
                            <span class="text-gray-500">N/A</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border px-4 py-2 text-center">No visits found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal Scripts -->
    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }
    </script>
</x-admin-layout>