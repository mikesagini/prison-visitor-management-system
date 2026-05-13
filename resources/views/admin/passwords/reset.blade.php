<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5 col-md-4">
    <div class="card p-4">
        <h5 class="mb-3 text-center">Reset Password</h5>

        <form method="POST" action="{{ route('admin.password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="New Password" required>
            <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Confirm Password" required>

            <button class="btn btn-success w-100">Reset Password</button>
        </form>
    </div>
</div>

</body>
</html>