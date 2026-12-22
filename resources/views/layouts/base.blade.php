<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <meta name="description"
          content="SMIU Complaint Management System - University Web Engineering Academic Project">

    <title>@yield('title', 'Home') | SMIU CMS</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- Original stylesheet -->
    <link
        href="{{ asset('css/style.css') }}"
        rel="stylesheet">

    <!-- Premium Midnight Blue Theme -->
    <link
        href="{{ asset('css/midnight.css') }}?v=1"
        rel="stylesheet">

    @stack('styles')

</head>

<body class="@yield('body-class', '')">

    @yield('body')

    <!-- Bootstrap JavaScript -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <!-- Existing Application JavaScript -->
    <script src="{{ asset('js/app.js') }}"></script>

    @stack('scripts')

</body>

</html>