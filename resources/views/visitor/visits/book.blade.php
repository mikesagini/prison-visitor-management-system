@extends('visitor.layout')

@section('content')
<h1>Book a Visit</h1>

<form action="{{ route('visitor.storeVisit') }}" method="POST">
    @csrf
    <p>
        <label>Prisoner:</label><br>
        <select name="prisoner_id" required>
            @foreach($prisoners as $prisoner)
                <option value="{{ $prisoner->id }}">{{ $prisoner->name }} (Cell: {{ $prisoner->cell_number ?? 'N/A' }})</option>
            @endforeach
        </select>
    </p>
    <p>
        <label>Visit Date:</label><br>
        <input type="date" name="visit_date" required>
    </p>
    <p>
        <label>Notes:</label><br>
        <textarea name="notes" rows="3"></textarea>
    </p>
    <p>
        <button type="submit">Book Visit</button>
    </p>
</form>
@endsection