<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Google-like Facebook font -->
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700" rel="stylesheet">

    <!-- Vite (Bootstrap included inside app.scss) -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            background-color: #f0f2f5;
        }

        .fb-navbar {
            background: #ffffff;
            border-bottom: 1px solid #e4e6eb;
            height: 60px;
        }

        .fb-brand {
            font-size: 32px;
            font-weight: 700;
            color: #1877f2;
            font-family: Arial, sans-serif;
        }

        .content-wrapper {
            margin-top: 90px;
        }
    </style>
</head>

<body>
    <div id="app">

        <!-- NAVBAR -->
        @auth
        <nav class="navbar navbar-expand-md shadow-sm fb-navbar fixed-top">
            <div class="container">

                <!-- <a class="navbar-brand fb-brand" href="{{ url('/') }}">
                    Ecommerce
                </a> -->

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">

                    <ul class="navbar-nav me-auto"></ul>

                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle fw-semibold"
                                href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Log Out
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
        @endauth

        <!-- END NAVBAR -->

        <main class="content-wrapper">
            @yield('content')
        </main>

    </div>
</body>

</html>