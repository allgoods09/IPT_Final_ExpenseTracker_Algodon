@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-dark text-white text-center border-bottom border-info">
                <h3 class="mb-0 text-info" style="text-shadow: 0 0 8px rgba(0, 200, 255, 0.5);">🔐 ACCESS REQUIRED</h3>
            </div>
            <div class="card-body p-4">

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-floating mb-3">
                        <input name="email" type="email" class="form-control" id="emailInput" value="{{ old('email') }}" placeholder="" required autofocus>
                        <label for="emailInput"><i class="bi bi-envelope-fill me-1"></i> Email Address</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input name="password" type="password" class="form-control" id="passwordInput" placeholder="" required>
                        <label for="passwordInput"><i class="bi bi-lock-fill me-1"></i> Password</label>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="rememberCheck">
                        <label class="form-check-label text-light" for="rememberCheck">Keep me signed in</label>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button class="btn btn-primary btn-lg">LOGIN TO DASHBOARD</button>
                    </div>

                    <p class="mt-4 text-center text-light">
                        Need an account? <a href="{{ route('register') }}" class="text-info text-decoration-none fw-bold">Sign Up Here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection