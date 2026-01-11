<!DOCTYPE html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'CRM Dashboard')</title>
    <meta name="theme-style-mode" content="1">

    <!-- Place favicon.ico in the root directory -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <!-- CSS here -->
    <link rel="stylesheet" href="{{ url('assets/app/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/app/css/meanmenu.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/app/css/animate.css') }}">
    <link rel="stylesheet" href="{{ url('assets/app/css/metisMenu.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/app/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/app/css/slick.css') }}">
    <link rel="stylesheet" href="{{ url('assets/app/css/backtotop.css') }}">
    <link rel="stylesheet" href="{{ url('assets/app/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ url('assets/app/css/flaticon_expovent.css') }}">
    <link rel="stylesheet" href="{{ url('assets/app/css/fontawesome-pro.css') }}">
    <link rel="stylesheet" href="{{ url('assets/app/css/spacing.css') }}">
    <link rel="stylesheet" href="{{ url('assets/app/css/main.css') }}">
    @stack('styles')
</head>

<body class="body-area">
    {{-- Start Preload --}}

    {{-- @include('layouts._preload') --}}

    {{-- End Preload --}}

    <div class="page__full-wrapper">
        {{-- Start Sidebar --}}

        @include('layouts._sidebar')

        {{-- End Sidebar --}}

        <div class="page__body-wrapper">
            {{-- Start Header --}}

            @include('layouts._header')

            {{-- End Header --}}

            <div class="app__slide-wrapper">
                {{-- Start Body --}}

                @yield('content')
                
                {{-- End Body --}}
            </div>
        </div>
    </div>

    <!-- JS here -->
   <script src="{{ asset('assets/app/js/jquery-3.6.0.min.js') }}"></script>
   <script src="{{ asset('assets/app/js/waypoints.min.js') }}"></script>
   <script src="{{ asset('assets/app/js/bootstrap.bundle.min.js') }}"></script>
   <script src="{{ asset('assets/app/js/apexcharts.min.js') }}"></script>
   <script src="{{ asset('assets/app/js/metisMenu.min.js') }}"></script>
   <script src="{{ asset('assets/app/js/meanmenu.min.js') }}"></script>
   <script src="{{ asset('assets/app/js/swiper-bundle.min.js') }}"></script>
   <script src="{{ asset('assets/app/js/slick.min.js') }}"></script>
   <script src="{{ asset('assets/app/js/magnific-popup.min.js') }}"></script>
   <script src="{{ asset('assets/app/js/backtotop.js') }}"></script>
   <script src="{{ asset('assets/app/js/counterup.js') }}"></script>
   <script src="{{ asset('assets/app/js/wow.min.js') }}"></script>
   <script src="{{ asset('assets/app/js/countdown.js') }}"></script>
   <script src="{{ asset('assets/app/js/smooth-scrollbar.js') }}"></script>
   <script src="{{ asset('assets/app/js/ajax-form.js') }}"></script>
   <script src="{{ asset('assets/app/js/custom.js') }}"></script>
   <script src="{{ asset('assets/app/js/main.js') }}"></script>
   @stack('scripts')
</body>

</html>
