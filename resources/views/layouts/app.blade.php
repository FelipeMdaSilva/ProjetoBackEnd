<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') | Patinhas Felizes</title>
</head>
<body>
    @auth
    <nav>
        <a href="{{ route('tutores.index') }}">Tutores</a> |
        <a href="{{ route('pets.index') }}">Pets</a> |
        <a href="{{ route('catalogo.index') }}">Catálogo</a> |
        <a href="{{ route('agendamentos.index') }}">Agenda</a>
    </nav>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Sair</button>
    </form>
    @endauth

    @if (session('sucesso'))
        <p role="status">{{ session('sucesso') }}</p>
    @endif

    @if (session('erro'))
        <p role="alert">{{ session('erro') }}</p>
    @endif

    <main>
        <h1>@yield('titulo')</h1>

        @yield('conteudo')
    </main>
</body>
</html>
