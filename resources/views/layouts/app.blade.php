<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NewSync</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

        <link rel="stylesheet" href="{{ asset('css/milligram.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        @stack('styles')

        <script src="{{ asset('js/app.js') }}" defer></script>
        @stack('scripts')
        
    </head>
    <body>
        
        {{-- HEADER (Fora do main para ocupar a largura toda) --}}
        <header>
            {{-- Link para a Home (Raiz) --}}
            <h1><a href="{{ url('/') }}">{{ config('app.name', 'NewSync') }}</a></h1>

            <div class="header-actions">
                @auth
                    {{-- Link para o Perfil --}}
                    <a href="{{ route('profile.show') }}" style="font-weight: bold; text-decoration: none; color: #8e44ad;">
                        {{ Auth::user()->name }}
                    </a>

                    {{-- Botão Logout --}}
                    <a class="button button-outline" href="{{ route('logout') }}" style="margin: 0; border-color: #8e44ad; color: #8e44ad;">Logout</a> 
                @endauth
            </div>
        </header>

        <main>
            <section id="content">
                {{-- Mensagens de Sucesso --}}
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