<!DOCTYPE html>
<html>
<head>
    <title>All Visits</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
        <div class="d-flex">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn btn-outline-light" type="submit">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h1>All Visits</h1>

    @if($visits->isEmpty())
        <p>No visits found.</p>
    @else
        <table class="table table-striped mt-3">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Visitor</th>
                    <th>Prisoner</th>
                    <th>Scheduled At</th>
                    <th>Status</th>
                    <th>Actions</th> <!-- NEW -->
                </tr>
            </thead>
            <tbody>
                @foreach($visits as $visit)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $visit->visitor->name ?? 'Unknown' }}</td>
                        <td>{{ $visit->prisoner->name ?? 'Unknown' }}</td>
                        <td>{{ $visit->scheduled_at->format('d M Y, H:i') }}</td>

                        <!-- STATUS WITH BADGE -->
                        <td>
                            @if($visit->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($visit->status === 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($visit->status === 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @elseif($visit->status === 'cancelled')
                                <span class="badge bg-secondary">Cancelled</span>
                            @else
                                <span class="badge bg-info">{{ ucfirst($visit->status) }}</span>
                            @endif
                        </td>

                        <!-- ACTIONS COLUMN -->
                        <td>
                            @if($visit->status === 'pending')
                                <form action="{{ route('admin.visits.approve', $visit->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Approve</button>
                                </form>

                                <form action="{{ route('admin.visits.reject', $visit->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-danger btn-sm">Reject</button>
                                </form>
                            @else
                                <span class="text-muted">No action</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- PAGINATION -->
        <div class="mt-3">
            {{ $visits->links() }}
        </div>
    @endif

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>
</body>
</html>