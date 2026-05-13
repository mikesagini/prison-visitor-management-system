@extends('admin.layouts.app')

@section('title', 'Edit Visitor')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Visitor</h1>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.visitors.update', $visitor->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Name --}}
        <div class="mb-3">
            <label for="name" class="form-label">
                Name <span class="text-danger">*</span>
            </label>
            <input 
                type="text" 
                name="name" 
                id="name" 
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $visitor->name) }}" 
                required
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Phone --}}
        <div class="mb-3">
            <label for="phone" class="form-label">
                Phone <span class="text-danger">*</span>
            </label>
            <input 
                type="text" 
                name="phone" 
                id="phone" 
                class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone', $visitor->phone) }}" 
                required
            >
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input 
                type="email" 
                name="email" 
                id="email" 
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $visitor->email) }}"
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Notes --}}
        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea 
                name="notes" 
                id="notes" 
                rows="4"
                class="form-control @error('notes') is-invalid @enderror"
            >{{ old('notes', $visitor->notes) }}</textarea>
            @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- STATUS (IMPORTANT FIX FOR YOUR ERROR) --}}
        @if(isset($visitor->status) || true)
        <div class="mb-3">
            <label for="status" class="form-label">
                Status <span class="text-danger">*</span>
            </label>
            <select 
                name="status" 
                id="status" 
                class="form-control @error('status') is-invalid @enderror"
                required
            >
                <option value="">-- Select Status --</option>
                <option value="pending" {{ old('status', $visitor->status ?? '') == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>
                <option value="approved" {{ old('status', $visitor->status ?? '') == 'approved' ? 'selected' : '' }}>
                    Approved
                </option>
                <option value="rejected" {{ old('status', $visitor->status ?? '') == 'rejected' ? 'selected' : '' }}>
                    Rejected
                </option>
            </select>

            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        @endif

        {{-- Buttons --}}
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Update Visitor
            </button>

            <a href="{{ route('admin.visitors.show', $visitor->id) }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection