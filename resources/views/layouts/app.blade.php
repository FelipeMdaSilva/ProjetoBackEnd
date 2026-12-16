<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#382417">
    <title>@yield('titulo') | Patinhas Felizes</title>
    <link rel="stylesheet" href="{{ asset('patinhas/painel.css') }}?v={{ md5_file(public_path('patinhas/painel.css')) }}">
</head>
<body>
    <a class="skip-link" href="#conteudo">Ir para o conteúdo</a>
    <div class="page-paws" aria-hidden="true">
        <div class="paw-trail">
            <span class="brand-mark"><i></i></span>
            <span class="brand-mark"><i></i></span>
            <span class="brand-mark"><i></i></span>
        </div>
        <div class="paw-trail">
            <span class="brand-mark"><i></i></span>
            <span class="brand-mark"><i></i></span>
            <span class="brand-mark"><i></i></span>
        </div>
    </div>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('agendamentos.index') }}">
                <span class="brand-logo"><img src="{{ asset('patinhas/logo.webp') }}" alt=""></span>
                <span>Patinhas Felizes<small>Pet Care</small></span>
            </a>

            @auth
                <nav class="site-nav" aria-label="Menu principal">
                    @foreach (['agendamentos' => 'Agenda', 'pets' => 'Pets', 'tutores' => 'Tutores', 'catalogo' => 'Catálogo'] as $secao => $rotulo)
                        <a href="{{ route($secao.'.index') }}"
                           @class(['is-active' => request()->routeIs($secao.'.*')])
                           @if (request()->routeIs($secao.'.index')) aria-current="page" @endif>{{ $rotulo }}</a>
                    @endforeach
                </nav>
                <form class="logout" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="button button-quiet" type="submit">Sair</button>
                </form>
            @endauth

            @guest
                <span class="staff-label">Acesso da equipe</span>
            @endguest
        </div>
    </header>

    <main id="conteudo" @class(['page', 'page-wide' => request()->routeIs('*.index', 'login')])>
        @if (session('sucesso'))
            <p class="notice notice-success" role="status">{{ session('sucesso') }}</p>
        @endif

        @if (session('erro'))
            <p class="notice notice-error" role="alert">{{ session('erro') }}</p>
        @endif

        @if (View::hasSection('cabecalho'))
            @yield('cabecalho')
        @else
            <div class="page-heading">
                <h1>@yield('titulo')</h1>
            </div>
        @endif

        <div @class(['page-content', 'detail-panel' => !request()->routeIs('*.index', 'login')])>
            {{-- O yield insere aqui a seção conteudo da página atual. O menu continua no layout comum. --}}
            @yield('conteudo')
        </div>
    </main>

    <footer class="site-footer">
        <span>© {{ now()->year }} Patinhas Felizes Pet Care</span>
    </footer>
</body>
</html>
