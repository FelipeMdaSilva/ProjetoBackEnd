@extends('layouts.app')

@section('titulo', 'Entrar')
@section('cabecalho', ' ')

@section('conteudo')
    <div class="login-panel">
        <div class="login-logo">
            <img src="{{ asset('patinhas/logo.webp') }}" alt="Patinhas Felizes — Pet Shop, Banho e Tosa" width="1254" height="1254">
        </div>
        <div class="login-copy">
            <h1>Entre no painel</h1>
            <p>Acesse a agenda e gerencie os atendimentos do pet shop.</p>
            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <p>
                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required
                           @error('email') aria-invalid="true" aria-describedby="erro-email" @enderror>
                    @error('email')
                        <span id="erro-email" role="alert">{{ $message }}</span>
                    @enderror
                </p>

                <p>
                    <label for="password">Senha</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           @error('password') aria-invalid="true" aria-describedby="erro-senha" @enderror>
                    @error('password')
                        <span id="erro-senha" role="alert">{{ $message }}</span>
                    @enderror
                </p>

                <button class="button button-primary" type="submit">Entrar <span aria-hidden="true">→</span></button>
            </form>
        </div>
    </div>
@endsection
