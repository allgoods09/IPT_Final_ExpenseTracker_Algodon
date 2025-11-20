@extends('layouts.app')

@section('title','Welcome')

@section('content')
<div class="p-5 mb-4 bg-dark rounded-3 shadow-lg border-info border-start border-5">
    <div class="container-fluid py-5">
        <h1 class="display-4 fw-bold text-white">ExpenseFlow Activated! ⚡</h1>
        <p class="col-md-8 fs-5 text-light">Track expenses with speed, manage accounts, and categorize spending in this futuristic financial portal. We bring the lively professional look you asked for!</p>
        <hr class="my-4 border-light">
        @auth
            <p class="fs-5 text-info">Ready for takeoff, {{ auth()->user()->name }}?</p>
            <a class="btn btn-primary btn-lg" href="{{ route('expenses.index') }}"><i class="bi bi-speedometer me-2"></i> Launch Dashboard</a>
        @else
            <p class="fs-5 text-info">Experience next-level finance management.</p>
            <a class="btn btn-success btn-lg me-2" href="{{ route('register') }}"><i class="bi bi-star-fill me-2"></i> Register for Free</a>
            <a class="btn btn-outline-info btn-lg" href="{{ route('login') }}">Login <i class="bi bi-box-arrow-in-right"></i></a>
        @endauth
    </div>
</div>
@endsection