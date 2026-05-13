<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Visitors</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg flex flex-col justify-between">
        <div>
            <div class="p-6 text-blue-600 font-bold text-lg">
                Prison Admin
            </div>

            <nav class="mt-4 space-y-2 px-4">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-blue-50 rounded-lg">Dashboard</a>
                <a href="{{ route('admin.visitors.index') }}" class="block px-4 py-2 bg-blue-100 rounded-lg font-semibold">Visitors</a>
                <a href="{{ route('admin.prisoners.index') }}" class="block px-4 py-2 hover:bg-blue-50 rounded-lg">Prisoners</a>
                <a href="{{ route('admin.visits.index') }}" class="block px-4 py-2 hover:bg-blue-50 rounded-lg">Visit Requests</a>
            </nav>
        </div>

        <div class="p-4">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <main class="flex-1 p-6 overflow-auto">

        <h1 class="text-2xl font-semibold mb-6">Visitors</h1>

        <!-- Filters -->
        <form method="GET" class="mb-6 flex flex-wrap gap-4 items-center">
            <input type="text" name="search" placeholder="Search name/email"
                   value="{{ request('search') }}"
                   class="border p-2 rounded w-full md:w-1/3">

            <select name="facility_id" class="border p-2 rounded">
                <option value="">All Facilities</option>
                @foreach($facilities as $facility)
                    <option value="{{ $facility->id }}"
                        {{ request('facility_id') == $facility->id ? 'selected' : '' }}>
                        {{ $facility->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                Filter
            </button>
        </form>

        <!-- Visitors Table -->
        <div class="bg-white rounded-xl shadow p-4 overflow-x-auto">

            <table class="w-full table-auto">
                <thead>
                    <tr class="border-b text-left bg-gray-100">
                        <th class="p-3">#</th>
                        <th class="p-3">Name</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Facility</th>
                        <th class="p-3 text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($visitors as $visitor)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $loop->iteration }}</td>
                            <td class="p-3">{{ $visitor->name }}</td>
                            <td class="p-3">{{ $visitor->email }}</td>
                            <td class="p-3">
                                {{ optional($visitor->facility)->name ?? 'N/A' }}
                            </td>
                            <td class="p-3 text-center">
                                <a href="{{ route('admin.visitors.show', $visitor->id) }}"
                                   class="inline-block bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition text-sm">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center p-6 text-gray-500">
                                No visitors found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $visitors->withQueryString()->links() }}
            </div>

        </div>

    </main>
</div>

</body>
</html>