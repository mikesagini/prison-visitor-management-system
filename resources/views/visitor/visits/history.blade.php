@extends('visitor.layout')

@section('content')
<h1>Visit History</h1>

@if($history->count())
    <table>
        <thead style="background-color:#007BFF; color:#fff;">
            <tr>
                <th>ID</th>
                <th>Prisoner</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($history as $visit)
                <tr style="background-color: {{ $loop->even ? '#f9f9f9' : '#ffffff' }}">
                    <td>{{ $visit->id }}</td>
                    <td>{{ $visit->prisoner->name ?? 'N/A' }}</td>
                    <td>{{ ucfirst($visit->status) }}</td>
                    <td>{{ $visit->visit_date }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No visit history found.</p>
@endif
@endsection