<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap & FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Vite Scripts -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>

    <link rel="icon" type="image/png" href="{{ asset('images/logos/logos.png') }}">
</head>

<body class="font-sans antialiased">
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')
        <!-- End Sidebar -->

        <div class="main">
            <!-- Navbar -->
            @include('layouts.navbar')
            <!-- End Navbar -->

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="content px-3 py-2">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            @include('layouts.footer')
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        let autoLogoutTimer;
        let countdown = 30; // seconds
        const countdownDisplay = document.getElementById('logoutCountdown');

        function startLogoutCountdown() {
            clearTimeout(autoLogoutTimer);
            countdown = 30; // reset timer
            updateCountdown();

            autoLogoutTimer = setInterval(() => {
                countdown--;
                updateCountdown();

                if (countdown <= 0) {
                    clearInterval(autoLogoutTimer);
                    document.getElementById('logoutForm').submit();
                }
            }, 1000);
        }

        function updateCountdown() {
            countdownDisplay.textContent = "Auto logout in " + countdown + "s...";
        }

        const logoutModal = document.getElementById('logoutModal');
        logoutModal.addEventListener('shown.bs.modal', startLogoutCountdown);
        logoutModal.addEventListener('hidden.bs.modal', () => {
            clearInterval(autoLogoutTimer);
            countdownDisplay.textContent = ""; // clear text
        });
    </script>
    @stack('scripts')

</body>

</html>
