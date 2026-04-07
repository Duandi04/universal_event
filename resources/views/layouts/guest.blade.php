<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SI-MEP') }} | Authentication</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #f8fafc;
            }
            .auth-card {
                max-width: 400px;
                width: 100%;
                border: none;
                box-shadow: 0 10px 25px rgba(0,0,0,0.05);
                border-radius: 1rem;
            }
            .brand-logo {
                width: 60px;
                height: 60px;
                background-color: #0d6efd;
                border-radius: 1rem;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1.5rem;
                color: #fff;
                font-size: 1.5rem;
                font-weight: 800;
                box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/js/app.js'])
    </head>
    <body class="d-flex align-items-center min-vh-100 py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 d-flex flex-column align-items-center">
                    <div class="text-center mb-4">
                        <div class="brand-logo">U</div>
                        <h3 class="fw-bold text-dark mb-1">SI-MEP UVERS</h3>
                        <p class="text-secondary small text-uppercase fw-bold ls-widest">Sistem Informasi Event</p>
                    </div>

                    <div class="card auth-card p-4 p-md-5">
                        {{ $slot }}
                    </div>

                    <div class="text-center mt-4">
                        <small class="text-secondary">&copy; {{ date('Y') }} Tim IT UVERS</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap 5 JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
