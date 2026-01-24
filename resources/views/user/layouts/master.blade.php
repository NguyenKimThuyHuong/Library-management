{{--
    Master Layout for User Views
    
    This consolidates all the duplicate header files into one master layout.
    Child views extend this using @extends('user.layouts.master')
    
    Usage:
    @extends('user.layouts.master')
    
    @section('title', 'Page Title')
    
    @push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    @endpush
    
    @section('content')
    Your content here
    @endsection
    
    @push('scripts')
    <script src="{{ asset('js/custom.js') }}"></script>
    @endpush
--}}
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Thư viện Tri Thức') - Thư viện Hiện đại</title>

    <!-- Base CSS -->
    <link rel="stylesheet" href="{{ asset('css/styleguide.css') }}">
    <link rel="stylesheet" href="{{ asset('css/globals.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-homepage-user.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer_login-admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    
    <!-- Page-specific CSS -->
    @stack('styles')
</head>

<body>
    <div class="page-container">
        <!-- Header -->
        @include('user.layouts.partials.header')

        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>

        <!-- Footer -->
        @include('user.layouts.partials.footer')
    </div>

    <!-- Base Scripts -->
    @include('user.layouts.partials.scripts')
    
    <!-- Page-specific Scripts -->
    @stack('scripts')
</body>

</html>
