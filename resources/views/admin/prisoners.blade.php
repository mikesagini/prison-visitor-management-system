<!DOCTYPE html>
<html>
<head>
    <title>Prisoners</title>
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
    <h1>Prisoners</h1>

    @if($prisoners->isEmpty())
        <p>No prisoners found.</p>
    @else
        <table class="table table-striped mt-3">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Cell Number</th>
                    <th>Registered At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prisoners as $prisoner)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $prisoner->name }}</td>
                        <td>{{ $prisoner->cell_number }}</td>
                        <td>{{ $prisoner->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>
</body>
</html>