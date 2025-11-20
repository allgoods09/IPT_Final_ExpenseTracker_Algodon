@extends('layouts.app')

@section('title','About')

@section('content')
<div class="card shadow-lg border-0">
    <div class="card-header bg-dark border-bottom border-warning">
        <h3 class="card-title mb-0 text-warning"><i class="bi bi-code-slash me-2"></i> APPLICATION MANIFEST</h3>
    </div>
    <div class="card-body p-5">
        <p class="lead text-light">This is the **ExpenseFlow** application, built on the robust **Laravel** framework.</p>
        <p class="text-light">The user interface is crafted using **Blade** templates and enhanced with a customized **Bootstrap 5** theme to deliver a dynamic, dark, and highly responsive user experience, featuring lively hover effects and a professional aesthetic.</p>
        <ul class="list-group list-group-flush mt-4">
            <li class="list-group-item bg-transparent text-light border-secondary"><i class="bi bi-check-circle-fill text-success me-2"></i> Framework: Laravel</li>
            <li class="list-group-item bg-transparent text-light border-secondary"><i class="bi bi-check-circle-fill text-success me-2"></i> Styling: Custom Dark Theme with Bootstrap 5</li>
            <li class="list-group-item bg-transparent text-light border-secondary"><i class="bi bi-check-circle-fill text-success me-2"></i> Features: Glowing Cards, Bouncy Buttons, Hover Effects</li>
        </ul>
        <div class="mt-4">
            <a href="{{ route('expenses.index') }}" class="btn btn-warning btn-lg text-dark">Access Portal</a>
        </div>
    </div>
</div>
@endsection