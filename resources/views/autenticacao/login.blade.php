@extends('layouts.app')

@section('title', 'Entrar - Solidariza')

@section('content')
    <div class="auth-shell">
        <section class="form-box auth-card">
            <h1>Entrar</h1>
            <p class="muted">Acesse como ONG ou doador para gerenciar suas ações.</p>
            <form method="POST" action="{{ route('login.salvar') }}">
                @csrf
                <div class="field">
                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Senha</label>
                    <input id="password" name="password" type="password" required>
                </div>
                <label class="actions" style="font-weight: 400; margin-bottom: 16px">
                    <input style="width: auto; min-height: auto" type="checkbox" name="remember" value="1">
                    Lembrar acesso
                </label>
                <div class="actions">
                    <button class="btn" type="submit">Entrar</button>
                    <a class="btn secondary" href="{{ route('cadastro') }}">Criar cadastro</a>
                    <a class="btn secondary" href="{{ route('home') }}">Voltar</a>
                </div>
            </form>
        </section>
    </div>
@endsection
