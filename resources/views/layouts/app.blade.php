<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>NewSync</title>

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
            @if ($followedTags->isNotEmpty())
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
                <p>You are not following any tags yet.</p>
            @endif

            <h6 class="text-muted">Users</h6>
            @if ($followedUsers->isNotEmpty())
                <ul class="list-group">
                    @foreach ($followedUsers as $user)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ route('profile.show', $user->id) }}"
                                class="text-decoration-none d-flex align-items-center">
                                <img src="{{ $user->getProfilePicture() }}"
                                    alt="{{ $user->name }}'s profile picture" class="rounded-circle me-2"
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
                <p>You are not following any users yet.</p>
            @endif
        </div>
    </div>

    <header class="d-flex align-items-center p-3 border-bottom position-relative">
        @auth
            <button class="btn btn-light me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#followOffCanvas"
                aria-controls="followOffCanvas">
                <i class="bi bi-person-plus"></i>
            </button>
        @endauth

        <h1 class="m-0 position-absolute start-50 translate-middle-x">
            <a href="{{ url('/') }}"
                class="text-decoration-none text-dark">{{ config('app.name', 'NewSync') }}</a>
        </h1>

        <div class="header-actions d-flex align-items-center ms-auto gap-2">
            @auth
                @include('partials.notifications')
            @endauth
            @can('access-admin')
                <a href="{{ route('admin-users.show') }}" class="btn btn-primary me-2">
                    <i class="bi bi-sliders2"></i> Admin Dashboard
                </a>
            @endcan
            @auth
                <a href="{{ route('profile.show', Auth::user()) }}" class="btn btn-primary me-2 text-decoration-none">
                    <i class="bi bi-person-fill"></i> {{ Auth::user()->name }}
                </a>
                <a class="btn btn-outline-primary text-decoration-none" href="{{ route('logout') }}"><i
                        class="bi bi-door-closed-fill"></i> Logout</a>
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
                <div
                    style="background: #e6fffa; color: #2c7a7b; padding: 10px; margin-bottom: 20px; border: 1px solid #b2f5ea; border-radius: 4px;">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success m-3">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
            @include('partials.notification')
        </section>
    </main>
    @include('partials.report_modal')
    @include('partials.report_comment_modal')
    @include('partials.footer')
</body>

</html>
