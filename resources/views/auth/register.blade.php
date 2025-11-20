@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-dark text-white text-center border-bottom border-success">
                <h3 class="mb-0 text-success" style="text-shadow: 0 0 8px rgba(139, 255, 110, 0.5);">✨ JOIN THE FLOW</h3>
            </div>
            <div class="card-body p-4">

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-floating mb-3">
                        <input name="name" class="form-control" id="nameInput" value="{{ old('name') }}" placeholder="" required>
                        <label for="nameInput"><i class="bi bi-person-fill me-1"></i> Name</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input name="email" type="email" class="form-control" id="emailInput" value="{{ old('email') }}" placeholder="" required>
                        <label for="emailInput"><i class="bi bi-envelope-fill me-1"></i> Email Address</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input name="password" type="password" class="form-control" id="passwordInput" placeholder="" required>
                        <label for="passwordInput"><i class="bi bi-lock-fill me-1"></i> Password</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input name="password_confirmation" type="password" class="form-control" id="confirmPasswordInput" placeholder="" required>
                        <label for="confirmPasswordInput"><i class="bi bi-shield-lock-fill me-1"></i> Confirm Password</label>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button class="btn btn-success btn-lg">REGISTER ACCOUNT</button>
                    </div>

                    <p class="mt-4 text-center text-white">
                        Already flowing? <a href="{{ route('login') }}" class="text-success text-decoration-none fw-bold">Login</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection