<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- Eye Icon (Bootstrap Icons) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        .required-asterisk {
            color: red;
            margin-left: 2px;
        }

        .logo {
            height: 70px;
            object-fit: contain;
        }

        .system-name {
            font-size: 14px;
            color: #6c757d;
            margin-top: 5px;
        }

        /* Position eye icon */
        .password-toggle {
            position: absolute;
            top: 38px;
            right: 10px;
            cursor: pointer;
            color: #6c757d;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <!-- LOGO + TITLE -->
                    <div class="text-center mb-4">
                        <img src="{{ asset('media/logo.png') }}" alt="Logo" class="logo">
                        <div class="system-name">Prison Visitor Management System</div>
                        <h5 class="mt-3">Admin Login</h5>
                    </div>

                    {{-- Success Message (e.g. reset link sent) --}}
                    @if(session('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Validation Errors --}}
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Required fields note --}}
                    <div class="mb-3 text-muted small text-center">
                        Fields marked with <span class="required-asterisk">*</span> are required.
                    </div>

                    <form method="POST" action="{{ route('admin.login.submit') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Email <span class="required-asterisk">*</span>
                            </label>
                            <input type="email" id="email" name="email" 
                                   class="form-control" value="{{ old('email') }}" required autofocus>
                        </div>

                        <div class="mb-3 position-relative">
                            <label for="password" class="form-label">
                                Password <span class="required-asterisk">*</span>
                            </label>
                            <input type="password" id="password" name="password" class="form-control" required>

                            <!-- Eye Icon -->
                            <i class="bi bi-eye-slash password-toggle" id="togglePassword"></i>
                        </div>

                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input type="checkbox" id="remember" name="remember" class="form-check-input">
                                <label for="remember" class="form-check-label">Remember me</label>
                            </div>

                            <!-- ✅ Forgot Password -->
                            <a href="{{ route('admin.password.request') }}" class="text-decoration-none small">
                                Forgot Password?
                            </a>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Toggle Script -->
<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        // Toggle icon
        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash');
    });
</script>

</body>
</html>