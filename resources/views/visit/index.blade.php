@extends('visitor.layout')

@section('content')
<h1>My Upcoming Visits</h1>

@if($visits->count())
    <table>
        <thead style="background-color:#007BFF; color:#fff;">
            <tr>
                <th>ID</th>
                <th>Prisoner</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($visits as $visit)
                <tr style="background-color: {{ $loop->even ? '#f9f9f9' : '#ffffff' }}">
                    <td>{{ $visit->id }}</td>
                    <td>{{ $visit->prisoner->name ?? 'N/A' }}</td>
                    <td>{{ ucfirst($visit->status) }}</td>
                    <td>{{ $visit->visit_date }}</td>
                    <td>
                        @if($visit->status == 'pending' || $visit->status == 'approved')
                            <form action="{{ route('visitor.cancelVisit', $visit->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PUT')
                                <button type="submit">Cancel</button>
                            </form>
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No upcoming visits found.</p>
@endif
@endsection