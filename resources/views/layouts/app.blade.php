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
        @stack('styles')

        <script src="{{ asset('js/app.js') }}" defer></script>
        @stack('scripts')
        
    </head>
    <body>
        
        {{-- HEADER (Fora do main para ocupar a largura toda) --}}
        <header class="d-flex justify-content-between align-items-center p-3 border-bottom mb-4">
            <h1 class="m-0">
                <a href="{{ url('/') }}" class="text-decoration-none text-dark">{{ config('app.name', 'NewSync') }}</a>
            </h1>

            <div class="header-actions">
                @can('access-admin')
                    <a href="{{ route('admin.show') }}" class="btn btn-outline-warning me-2">
                        Admin Dashboard
                    </a>
                @endcan
                @auth
                    <a href="{{ route('profile.show', Auth::user()->id) }}" class="fw-bold text-purple text-decoration-none me-2">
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


        @auth
        <main>
            <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top shadow-sm border-bottom">
                <div class="container">
            
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSearch">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSearch">
                        <form id="search-form" class="d-flex my-2 my-lg-0" style="min-width: 300px;" action="{{ route('home') }}" method="GET">
                            <div class="input-group">
                                <input class="form-control" type="search" name="search" id="search-input" 
                                    placeholder="Search posts..." 
                                    value="{{ request('search') }}"> 
                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </form>

                        <div class="d-flex align-items-center ms-3 flex-grow-1 overflow-hidden">
                            <div class="d-flex gap-2 overflow-x-auto" style="scrollbar-width: none; -ms-overflow-style: none;">
                            @if(isset($tags))
                                @foreach($tags as $tag)
                                    <a href="{{ route('home', ['tag' => $tag->name]) }}" 
                                    class="btn btn-sm {{ request('tag') == $tag->name ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill text-nowrap">
                                        {{ $tag->name }}
                                    </a>
                                @endforeach
                            @endif
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
            @endauth
            <section id="content">
                @if (session('status'))
                    <div style="background: #e6fffa; color: #2c7a7b; padding: 10px; margin-bottom: 20px; border: 1px solid #b2f5ea; border-radius: 4px;">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </section>
        </main>
    </body>
</html>