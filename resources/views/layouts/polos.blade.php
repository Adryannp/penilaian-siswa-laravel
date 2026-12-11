<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    <title>@yield('title') · {{ config('app.name') }}</title>
</head>
<body>
@yield('content')
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
