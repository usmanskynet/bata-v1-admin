<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', config('app.name')) | Hando - Responsive Admin Dashboard Template</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A fully featured admin theme which can be used to build CRM, CMS, etc."/>
    <meta name="author" content="Zoyothemes"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ asset('assets/js/head.js') }}"></script>
    <style>
        .account-page .account-page-bg {
            position: relative;
            min-height: calc(100vh - 1.5rem);
            overflow: hidden;
        }

        .account-page .auth-user-review {
            left: 0;
            right: 0;
        }
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')

    @include('layouts.partials.scripts')
    @stack('scripts')
</body>
</html>
