@extends('layouts.app')

@section('titulo', 'Entrar')

@section('conteudo')
    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <p>
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
            @error('email')
                <span role="alert">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="password">Senha</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')
                <span role="alert">{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Entrar</button>
    </form>
@endsection
