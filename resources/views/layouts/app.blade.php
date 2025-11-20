<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Expense Tracker')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    html, body {
        height: 100%;
        background-color: #1a1a2e;
        color: #e4e4f0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        display: flex;
        flex-direction: column;
    }

    main {
        flex: 1 0 auto;
    }


    .card, .shadow-lg, .p-5.mb-4.bg-white {
        background-color: #272744 !important; 
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: box-shadow 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
    }

    .card:hover, .shadow-lg:hover {
        box-shadow: 0 0 30px rgba(71, 151, 237, 0.5);
    }

    .btn-primary {
        background-color: #4797ed;
        border-color: #4797ed;
        transition: all 0.2s ease;
    }

    .btn-primary:hover {
        background-color: #6aabf5;
        border-color: #6aabf5;
        box-shadow: 0 0 15px rgba(71, 151, 237, 0.8);
    }

    .btn-danger {
        background-color: #e94560;
        border-color: #e94560;
    }

    .btn-danger:hover {
        box-shadow: 0 0 15px rgba(233, 69, 96, 0.8);
    }

    .form-control, .form-select, .form-control-color {
        background-color: #383856;
        border: 1px solid #4a4a70;
        color: #e4e4f0;
    }

    .form-control::placeholder {
        color: #aaaab8 !important;
        opacity: 0.7;
    }

    .form-control:focus, .form-select:focus {
        background-color: #383856;
        border-color: #4797ed;
        box-shadow: 0 0 0 0.25rem rgba(71, 151, 237, 0.4);
        color: #e4e4f0;
    }

    .form-floating > label {
        color: #aaaab8;
    }

    .table {
        --bs-table-bg: #272744;
        --bs-table-color: #e4e4f0;
    }

    .table-hover > tbody > tr {
        transition: background-color 0.2s ease;
    }

    .table-hover > tbody > tr:hover {
        --bs-table-bg: #383856;
        cursor: pointer;
    }

    .table-dark thead th {
        border-bottom-color: #4a4a70;
    }

    .navbar-nav .nav-link.active {
        color: #8bff6e !important;
        text-shadow: 0 0 8px rgba(139, 255, 110, 0.8);
    }

    .alert-success {
        --bs-alert-bg: #1e392a;
        --bs-alert-color: #c3e6cb;
        --bs-alert-border-color: #4a8661;
        box-shadow: 0 0 15px rgba(139, 255, 110, 0.4);
    }

.fixed-alert-container {
    position: fixed;
    top: 15px;
    z-index: 1050;
    width: 100%;
    

    display: flex;
    justify-content: center;
}


.fixed-alert-container .alert {
    max-width: 600px;
    width: 90%;
    margin-bottom: 0;
}
    </style>
</head>
<body>
@include('partials.navbar')

<div class="fixed-alert-container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-lg" role="alert" id="success-alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>

<main class="container py-5">
    @yield('content')
</main>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.getElementById('success-alert');

        if (successAlert) {
            const duration = 4000; 

            setTimeout(() => {
                if (window.bootstrap && successAlert) {
                    const alert = bootstrap.Alert.getInstance(successAlert) || new bootstrap.Alert(successAlert);
                    alert.close();
                }
            }, duration);
        }
    });
</script>
</body>
</html>