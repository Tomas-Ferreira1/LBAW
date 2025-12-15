<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NewSync</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('css/size.css') }}">
        <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
        @stack('styles')

        <script src="{{ asset('js/app.js') }}" defer></script>
        <script src="{{ asset('js/report.js') }}" defer></script>
        @stack('scripts')
        
    </head>
    <body class="d-flex flex-column min-vh-100">
        
        {{-- HEADER (Fora do main para ocupar a largura toda) --}}
        <header class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <h1 class="m-0">
                <a href="{{ url('/') }}" class="text-decoration-none text-dark">{{ config('app.name', 'NewSync') }}</a>
            </h1>

            <div class="header-actions">
                @can('access-admin')
                    <a href="{{ route('admin-users.show') }}" class="btn btn-outline-warning me-2">
                        Admin Dashboard
                    </a>
                @endcan
                @auth
                    <a href="{{ route('profile.show', Auth::user()) }}" class="fw-bold text-purple text-decoration-none me-2">
                        {{ Auth::user()->name }}
                    </a>
                    <a class="btn btn-outline-purple" href="{{ route('logout') }}">Logout</a>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="btn btn-primary me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>
                @endguest
            </div>
        </header>


        <main>
            <section id="content">
                @if (session('status'))
                    <div style="background: #e6fffa; color: #2c7a7b; padding: 10px; margin-bottom: 20px; border: 1px solid #b2f5ea; border-radius: 4px;">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('success'))
                <div class="alert alert-success m-3">
                    {{ session('success') }}
                </div>
                @endif

                @yield('content')
            </section>
        </main>
        @include('partials.footer')

        @include('partials.report_modal')

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>