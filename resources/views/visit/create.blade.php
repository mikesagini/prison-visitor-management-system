@extends('layouts.guest')

@section('title', 'Book a Visit')

@section('content')
<h2>Book a Visit</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('visit.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Select Inmate</label>
        <select name="inmate_id" class="form-control">
            @foreach($inmates as $inmate)
                <option value="{{ $inmate->id }}">{{ $inmate->name }} ({{ $inmate->prison_id }})</option>
            @endforeach
        </select>
        @error('inmate_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label>Visit Date</label>
        <input type="date" name="visit_date" class="form-control">
        @error('visit_date') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <button type="submit" class="btn btn-primary">Book Visit</button>
</form>
@endsection