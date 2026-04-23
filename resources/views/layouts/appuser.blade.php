<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <link rel="stylesheet" href="/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="/plugins/fontawesome-free/css/all.min.css">
</head>
<body class="hold-transition sidebar-mini">

<div class="wrapper">

    {{-- NAVBAR --}}
    @include('layouts.user.navbar')

    {{-- SIDEBAR --}}
    @if(session('role') == 'admin')
        @include('layouts.user.sidebaradmin')
    @else
        @include('layouts.user.sidebarpetugas')
    @endif

    {{-- CONTENT --}}
    <div class="content-wrapper p-3">
        @yield('content')
    </div>

    {{-- FOOTER --}}
    @include('layouts.user.footer')

</div>

<script src="/plugins/jquery/jquery.min.js"></script>
<script src="/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/dist/js/adminlte.min.js"></script>

</body>
</html>