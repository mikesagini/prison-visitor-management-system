@extends('admin.layouts.app') <!-- Your admin layout -->

@section('title', 'Visitor Details')

@section('content')
<div class="container mt-4">
    <h1>Visitor Details</h1>

    <div class="card mt-3">
        <div class="card-body">
            <p><strong>Name:</strong> {{ $visitor->name }}</p>
            <p><strong>Email:</strong> {{ $visitor->email ?? 'N/A' }}</p>
            <p><strong>Phone:</strong> {{ $visitor->phone }}</p>
            <p><strong>Visit Date:</strong> {{ $visitor->visit_date ?? 'N/A' }}</p>
            <p><strong>Prisoner to Visit:</strong> {{ $visitor->prisoner_name ?? 'N/A' }}</p>
            <p><strong>Notes:</strong> {{ $visitor->notes ?? 'None' }}</p>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('admin.visitors.index') }}" class="btn btn-secondary">Back to Visitors</a>
        <a href="{{ route('admin.visitors.edit', $visitor->id) }}" class="btn btn-primary">Edit Visitor</a>

        <!-- Delete button -->
        <form action="{{ route('admin.visitors.destroy', $visitor->id) }}" method="POST" class="d-inline-block" 
              onsubmit="return confirm('Are you sure you want to delete this visitor?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete Visitor</button>
        </form>
    </div>
</div>
@endsection