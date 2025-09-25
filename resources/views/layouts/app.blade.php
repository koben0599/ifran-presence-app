<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'IFran Presence') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Custom Styles -->
    @include('partials.styles')

</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <!-- Navigation -->
        @include('partials.navigation')

        <!-- Sidebar (visible only for authenticated users) -->
        @auth
            @include('partials.sidebar')
        @endauth

        <!-- Page Content -->
        <main class="@auth md:ml-64 @endauth pt-20 min-h-screen bg-white rounded-tl-3xl shadow-lg px-2 md:px-8 pb-8">
            <!-- Page Header -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Main Content -->
            @yield('content')
        </main>

        <!-- Notifications Dropdown -->
        @include('partials.notifications-dropdown')
    </div>

    <!-- Notifications Toast -->


    <!-- Scripts -->
    @include('partials.scripts')
    @stack('scripts')
</body>
</html>

