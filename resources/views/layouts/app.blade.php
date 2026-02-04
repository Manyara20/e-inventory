<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Inventory Management Systsem') }}</title>
        <!-- Favicon -->
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('vendor/img/favicon/android-chrome-192x192.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('vendor/img/favicon/android-chrome-512x512.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('vendor/img/favicon/favicon-16x16.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('vendor/img/favicon/apple-touch-icon.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('vendor/img/favicon/favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('vendor/img/favicon/favicon.ico') }}">
        <link rel="manifest" href="{{ URL::asset('vendor/img/favicon/site.webmanifest') }}">
        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,600,700,800" rel="stylesheet" />
        <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css" rel="stylesheet">
        

        <!-- Icons -->
        <link rel="stylesheet" type="text/css" href="{{ URL::asset('vendor/css/nucleo-icons.css') }}">
        <!-- CSS -->
        <link rel="stylesheet" href="{{ asset('vendor/css/black-dashboard.css') }}">
        {{-- <link href="{{ URL::asset('vendor/css/black-dashboard.css') }}" rel="stylesheet" /> --}}
        <link href="{{ asset('vendor/css/theme.css') }}" rel="stylesheet" />
    </head>
    <body class="{{ $class ?? '' }}">
        @auth()
            <div class="wrapper">
                    @include('layouts.navbars.sidebar')
                <div class="main-panel">
                    @include('layouts.navbars.navbar')

                    <div class="content">
                        @yield('content')
                    </div>

                    @include('layouts.footer')
                </div>
            </div>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        @else
            @include('layouts.navbars.navbar')
            <div class="wrapper wrapper-full-page">
                <div class="full-page {{ $contentClass ?? '' }}">
                    <div class="content">
                        <div class="container">
                            @yield('content')
                        </div>
                    </div>
                    @include('layouts.footer')
                </div>
            </div>
        @endauth
        <div class="fixed-plugin">
            
        </div>
        {{-- <script src="{{ URL::asset('vendor/js/core/jquery.min.js') }}"></script> --}}
        <script src="{{ asset('vendor/js/core/popper.min.js') }}"></script>
        {{-- <script src="{{ URL::asset('vendor/js/core/bootstrap.min.js') }}"></script> --}}
        <script src="{{ asset('vendor/js/plugins/perfect-scrollbar.jquery.min.js') }}"></script>
        <!--  Google Maps Plugin    -->
        <!-- Place this tag in your head or just before your close body tag. -->
        {{-- <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script> --}}
        <!-- Chart JS -->
        {{-- <script src="{{ asset('black') }}/js/plugins/chartjs.min.js"></script> --}}
        <!--  Notifications Plugin    -->
        <script src="{{ asset('vendor/js/plugins/bootstrap-notify.js') }}"></script>

        <script src="{{ asset('vendor/js/black-dashboard.min.js') }}"></script>
        {{-- <script src="{{ URL::asset('vendor/js/theme.js') }}"></script> --}}



        
        @if(session('error'))
            <script>
                toastr.error('{{ session('error') }}');
                window.location.href = "{{ route('login') }}";
            </script>
        @endif
    </body>
</html>
