@extends('admin.layout')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow rounded p-6">

    <h1 class="text-3xl font-bold mb-6">Edit Prisoner</h1>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded shadow">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.prisoners.update', $prisoner->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">Name *</label>
            <input type="text" name="name"
                   value="{{ old('name', $prisoner->name) }}"
                   class="w-full border rounded px-3 py-2" required>
        </div>

        <!-- Prisoner Number -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">Prisoner Number *</label>
            <input type="text" name="prisoner_number"
                   value="{{ old('prisoner_number', $prisoner->prisoner_number) }}"
                   class="w-full border rounded px-3 py-2" required>
        </div>

        <!-- Cell Block -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">Cell Block *</label>
            <input type="text" name="cell_block"
                   value="{{ old('cell_block', $prisoner->cell_block) }}"
                   class="w-full border rounded px-3 py-2" required>
        </div>

        <!-- Notes -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">Notes</label>
            <textarea name="notes" rows="3"
                      class="w-full border rounded px-3 py-2">{{ old('notes', $prisoner->notes) }}</textarea>
        </div>

        <!-- Status (FIXED - REQUIRED FIELD) -->
        <div class="mb-4">
            <label class="block font-semibold mb-1">Status *</label>

            <select name="status"
                    class="w-full border rounded px-3 py-2"
                    required>

                <option value="">-- Select Status --</option>

                <option value="active"
                    {{ old('status', $prisoner->status) == 'active' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="released"
                    {{ old('status', $prisoner->status) == 'released' ? 'selected' : '' }}>
                    Released
                </option>

            </select>
        </div>

        <!-- Submit -->
        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">
                Update Prisoner
            </button>

            <a href="{{ route('admin.prisoners.index') }}"
               class="bg-gray-500 text-white px-6 py-2 rounded">
                Cancel
            </a>
        </div>

    </form>

</div>
@endsection