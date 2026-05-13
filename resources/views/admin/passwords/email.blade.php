<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5 col-md-4">
    <div class="card p-4">
        <h5 class="mb-3 text-center">Forgot Password</h5>

        @if(session('status'))
            <div class="alert alert-success">
                Reset Link: <br>
                <a href="{{ session('status') }}">{{ session('status') }}</a>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.password.email') }}">
            @csrf
            <input type="email" name="email" class="form-control mb-3" placeholder="Enter email" required>
            <button class="btn btn-primary w-100">Send Reset Link</button>
        </form>
    </div>
</div>

</body>
</html>