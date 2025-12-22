<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'NewSync') }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/size.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/notifications.css') }}">
    @stack('styles')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/report.js') }}" defer></script>
    
    @auth
        <script>
            window.authUserId = {{ Auth::id() }};
        </script>
    @endauth
    
    @vite(['resources/js/app.js'])
    @stack('scripts')
</head>

<body class="d-flex flex-column min-vh-100">

    <div class="offcanvas offcanvas-start" tabindex="-1" id="followOffCanvas" aria-labelledby="followOffCanvasLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="followOffCanvasLabel">Following</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <h6 class="text-muted">Tags</h6>
            @if (isset($followedTags) && $followedTags->isNotEmpty())
                <ul class="list-group mb-4">
                    @foreach ($followedTags as $tag)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ route('home', ['tags[]' => $tag->id]) }}" class="text-decoration-none">
                                {{ $tag->name }}
                            </a>
                            <form action="{{ route('tags.toggleFollow') }}" method="POST">
                                @csrf
                                <input type="hidden" name="tag_name" value="{{ $tag->name }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Unfollow</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="small text-muted mb-4">You are not following any tags yet.</p>
            @endif

            <h6 class="text-muted">Users</h6>
            @if (isset($followedUsers) && $followedUsers->isNotEmpty())
                <ul class="list-group">
                    @foreach ($followedUsers as $user)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ route('profile.show', $user->id) }}"
                                class="text-decoration-none d-flex align-items-center">
                                <img src="{{ $user->profilepicture ? asset('storage/images/profile/' . $user->profilepicture) : asset('images/default-profile.png') }}"
                                    alt="{{ $user->name }}" class="rounded-circle me-2 border"
                                    style="width: 32px; height: 32px; object-fit: cover;">
                                <span>{{ $user->name }}</span>
                            </a>
                            <form action="{{ route('profile.unfollow', $user->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Unfollow</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="small text-muted">You are not following any users yet.</p>
            @endif
        </div>
    </div>

    <nav class="navbar navbar-light bg-light border-bottom p-3 sticky-top" style="z-index: 1040;">
        <div class="container-fluid position-relative px-0">
            
            <div class="d-flex justify-content-between align-items-center w-100">

                <div class="d-flex align-items-center">
                    @auth
                        <button class="btn btn-light border" type="button" data-bs-toggle="offcanvas" data-bs-target="#followOffCanvas"
                            aria-controls="followOffCanvas">
                            <i class="bi bi-person-plus"></i> <span class="d-none d-sm-inline ms-1">Following</span>
                        </button>
                    @endauth
                    @guest
                         <span style="width: 1px;"></span>
                    @endguest
                </div>

                <a class="navbar-brand position-absolute start-50 translate-middle-x fw-bold fs-3 text-dark m-0" href="{{ url('/') }}">
                    {{ config('app.name', 'NewSync') }}
                </a>

                <div class="d-flex align-items-center gap-2">
                    
                    @auth
                        @if(view()->exists('partials.notifications'))
                            <div class="position-relative"> 
                                @include('partials.notifications')
                            </div>
                        @endif
                    @endauth

                    <div class="d-none d-md-flex align-items-center gap-2">
                        @auth
                            {{-- Admin --}}
                            @can('access-admin')
                                <a href="{{ route('admin-users.show') }}" class="btn btn-primary btn-sm d-flex align-items-center">
                                    <i class="bi bi-sliders2 me-1"></i> <span class="ms-1">Admin</span>
                                </a>
                            @endcan

                            <a href="{{ route('profile.show', Auth::user()) }}" class="btn btn-outline-primary border-0 text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-person-fill"></i> {{ Auth::user()->name }}
                            </a>

                            <a href="{{ route('logout') }}" class="btn btn-outline-danger btn-sm d-flex align-items-center" title="Logout">
                                <i class="bi bi-door-closed-fill"></i> <span class="ms-1">Logout</span>
                            </a>
                        @endauth

                        @guest
                            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>
                        @endguest
                    </div>

                    <button class="navbar-toggler d-md-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContentMobile"
                        aria-controls="navbarContentMobile" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                </div>
            </div>

            <div class="collapse navbar-collapse" id="navbarContentMobile">
                <div class="d-md-none p-3 mt-2 bg-white border-top">
                    @auth
                        @can('access-admin')
                            <a href="{{ route('admin-users.show') }}" class="btn btn-primary w-100 mb-2 text-start">
                                <i class="bi bi-sliders2 me-2"></i> Admin Dashboard
                            </a>
                        @endcan

                        <a href="{{ route('profile.show', Auth::user()) }}" class="btn btn-outline-dark border-0 w-100 mb-2 text-start">
                            <i class="bi bi-person-fill me-2"></i> My Profile ({{ Auth::user()->name }})
                        </a>

                        <a href="{{ route('logout') }}" class="btn btn-outline-danger w-100 text-start">
                            <i class="bi bi-door-closed-fill me-2"></i> Logout
                        </a>
                    @endauth

                    @guest
                        <div class="d-grid gap-2">
                            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>
                        </div>
                    @endguest
                </div>
            </div>

        </div>
    </nav>

    <main>
        <section id="content">
            @if (session('status'))
                <div class="alert alert-info m-3">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success m-3">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger m-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger m-3">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
            
            @if(view()->exists('partials.notification'))
                @include('partials.notification') 
            @endif
        </section>
    </main>

    @include('partials.report_modal')
    
    @if(view()->exists('partials.report_comment_modal'))
        @include('partials.report_comment_modal')
    @endif
    
    @include('partials.footer')

</body>
</html>