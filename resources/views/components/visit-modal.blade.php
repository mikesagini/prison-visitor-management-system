@props(['id','type','visit','title'=>'','submitLabel'=>''])

<div id="visit-modal-{{ $type }}-{{ $id }}" class="hidden fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <!-- Header -->
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-700">{{ $title }}</h3>
            <button type="button" onclick="closeVisitModal('{{ $type }}', {{ $id }})" class="text-gray-500 hover:text-gray-700 text-2xl leading-none">&times;</button>
        </div>

        @if($type==='reschedule')
            <form action="{{ route('visitor.reschedule.visit', $visit->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH') <!-- PATCH is correct -->

                <!-- Date -->
                <div>
                    <label class="block text-gray-600 mb-1">New Date</label>
                    <input type="date" name="reschedule_date" value="{{ old('reschedule_date', $visit->effective_scheduled_at->format('Y-m-d')) }}" class="border rounded w-full px-3 py-2" required>
                    @error('reschedule_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Time -->
                <div>
                    <label class="block text-gray-600 mb-1">New Time</label>
                    <select name="reschedule_time" class="border rounded w-full px-3 py-2" required>
                        <option value="" disabled>Select Time</option>
                        @foreach(['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00'] as $time)
                            <option value="{{ $time }}" {{ old('reschedule_time', $visit->effective_scheduled_at->format('H:i')) === $time ? 'selected' : '' }}>{{ $time }}</option>
                        @endforeach
                    </select>
                    @error('reschedule_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeVisitModal('reschedule', {{ $id }})" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">{{ $submitLabel }}</button>
                </div>
            </form>

        @elseif($type==='cancel')
            <form action="{{ route('visitor.cancel.visit', $visit->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH') <!-- PATCH is correct -->

                <!-- Reason -->
                <div>
                    <label class="block text-gray-600 mb-1">Reason (optional)</label>
                    <textarea name="reason" rows="3" class="border rounded w-full px-3 py-2">{{ old('reason') }}</textarea>
                    @error('reason') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeVisitModal('cancel', {{ $id }})" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Close</button>
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">{{ $submitLabel }}</button>
                </div>
            </form>
        @endif
    </div>
</div>

<!-- JS for opening and closing modals -->
<script>
    function openVisitModal(type, id) {
        const modal = document.getElementById(`visit-modal-${type}-${id}`);
        if(modal) modal.classList.remove('hidden');
    }

    function closeVisitModal(type, id) {
        const modal = document.getElementById(`visit-modal-${type}-${id}`);
        if(modal) modal.classList.add('hidden');
    }

    // Optional: ESC key closes all modals
    document.addEventListener('keydown', e => {
        if(e.key === 'Escape') {
            document.querySelectorAll('[id^="visit-modal-"]').forEach(modal => modal.classList.add('hidden'));
        }
    });
</script>