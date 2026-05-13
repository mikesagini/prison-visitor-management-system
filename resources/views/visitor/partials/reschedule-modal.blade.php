<div id="reschedule-modal-{{ $visit->id }}" class="hidden fixed inset-0 z-50 items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-700">Reschedule Visit</h3>
            <button type="button" onclick="closeRescheduleModal({{ $visit->id }})" class="text-gray-500 hover:text-gray-700">&times;</button>
        </div>

        <form action="{{ route('visitor.reschedule.visit', $visit->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="reschedule_date_{{ $visit->id }}" class="block text-gray-600 mb-1">New Date</label>
                <input type="date" name="reschedule_date" id="reschedule_date_{{ $visit->id }}"
                       class="reschedule-date-input border rounded w-full px-3 py-2"
                       data-visit-id="{{ $visit->id }}" required>
            </div>

            <div class="mb-4">
                <label for="reschedule_time_{{ $visit->id }}" class="block text-gray-600 mb-1">New Time</label>
                <select name="reschedule_time" id="reschedule-time-{{ $visit->id }}" class="border rounded w-full px-3 py-2" required>
                    <option value="" disabled selected>Select Time</option>
                    @foreach(['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00'] as $time)
                        <option value="{{ $time }}">{{ $time }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeRescheduleModal({{ $visit->id }})" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">
                    {{ $visit->isPending() ? 'Reschedule' : 'Request' }}
                </button>
            </div>
        </form>
    </div>
</div>