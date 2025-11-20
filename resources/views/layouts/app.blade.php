<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Reddit Clone</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

        <link rel="stylesheet" href="{{ asset('css/milligram.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        @stack('styles')

        <script src="{{ asset('js/app.js') }}" defer></script>
        @stack('scripts')
        
        <style>
            /* Remove as margens brancas padrão do navegador */
            body {
                margin: 0 !important;
                padding: 0 !important;
                width: 100vw;
            }

            /* Configuração do Header para ir de ponta a ponta */
            header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                width: 100%;
                padding: 20px 30px;
                margin: 0;
                background-color: #d4bce9; /* Roxo claro */
                border-bottom: 1px solid #cbbfe0;
            }

            header h1 { margin: 0; }
            
            /* Estilo do Título do Site */
            header h1 a {
                color: #8e44ad; /* Roxo escuro */
                text-decoration: none;
                font-size: 3.0rem;
            }

            .header-actions {
                display: flex;
                align-items: center;
                gap: 15px;
            }

            /* O Main fica com o conteúdo, mantendo o espaçamento lateral */
            main {
                padding: 40px 30px;
                max-width: 100%;
            }
        </style>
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