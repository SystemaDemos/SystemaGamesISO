<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Nexus Dashboard') | Sistema de Gestión</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('admincss/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-systema.png') }}">
</head>

<body>

    <div class="dashboard">
        <!-- HEADER -->
        @include('admin.header')

        <!-- MAIN CONTENT -->
        <main class="main">
            @yield('content')
        </main>

        <!-- FOOTER -->
        @include('admin.footer')
    </div>

</body>

</html>
