<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SAP Gate Entry')</title>
    <link rel="icon" type="image/png"
      href="{{ asset('assets/pnb_logo.JPG') }}?v=1">

<link rel="manifest" href="/manifest.webmanifest">

<meta name="theme-color" content="#0d6efd">
<meta name="mobile-web-app-capable" content="yes">

<link rel="shortcut icon"
      href="{{ asset('assets/pnb_logo.JPG') }}?v=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: #f3f6fb;
            font-family: Arial, sans-serif;
        }

        .brand-color {
            background: #173c65;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            border: 0;
            border-radius: 18px;
        }

        .form-control {
            min-height: 46px;
        }

        .btn-primary {
            background: #173c65;
            border-color: #173c65;
            min-height: 46px;
        }

        .btn-primary:hover {
            background: #102b49;
        }
    </style>

    @stack('styles')
</head>
<body>
    @yield('content')

    @stack('scripts')
</body>
</html>
