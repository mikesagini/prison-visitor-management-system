<div id="cancel-modal-{{ $visit->id }}" class="hidden fixed inset-0 z-50 items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-700">Cancel Visit</h3>
            <button type="button" onclick="closeCancelModal({{ $visit->id }})" class="text-gray-500 hover:text-gray-700">&times;</button>
        </div>

        <form action="{{ route('visitor.cancel.visit', $visit->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="cancel_reason_{{ $visit->id }}" class="block text-gray-600 mb-1">Reason (optional)</label>
                <textarea name="reason" id="cancel_reason_{{ $visit->id }}" rows="3"
                          class="border rounded w-full px-3 py-2" placeholder="Enter reason for cancellation"></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeCancelModal({{ $visit->id }})" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition">Close</button>
                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition">Cancel Visit</button>
            </div>
        </form>
    </div>
</div>