@extends('layouts.app')

@section('title', 'Cadastro - Solidariza')

@section('content')
    <div class="auth-shell">
        <section class="form-box auth-card">
            <h1>Criar cadastro</h1>
            <p class="muted">Selecione o tipo de perfil para liberar o painel correto.</p>
            <form method="POST" action="{{ route('cadastro.salvar') }}">
                @csrf
                <div class="field">
                    <label for="tipo">Tipo de cadastro</label>
                    <select id="tipo" name="tipo" required>
                        <option value="doador" @selected(old('tipo') === 'doador')>Doador ou voluntario</option>
                        <option value="ong" @selected(old('tipo') === 'ong')>ONG</option>
                    </select>
                </div>
                <div class="field">
                    <label for="name">Nome</label>
                    <input id="name" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="two">
                    <div class="field">
                        <label for="cpf">CPF do doador</label>
                        <input id="cpf" name="cpf" value="{{ old('cpf') }}" placeholder="Obrigatorio para doador">
                    </div>
                    <div class="field">
                        <label for="cnpj">CNPJ da ONG</label>
                        <input id="cnpj" name="cnpj" value="{{ old('cnpj') }}" placeholder="Obrigatorio para ONG">
                    </div>
                </div>
                <div class="two">
                    <div class="field">
                        <label for="email">E-mail</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required>
                    </div>
                    <div class="field">
                        <label for="telefone">Telefone</label>
                        <input id="telefone" name="telefone" value="{{ old('telefone') }}">
                    </div>
                </div>
                <div class="field">
                    <label for="cidade">Cidade</label>
                    <input id="cidade" name="cidade" value="{{ old('cidade') }}">
                </div>
                <div class="field">
                    <label for="descricao">Descricao</label>
                    <textarea id="descricao" name="descricao">{{ old('descricao') }}</textarea>
                </div>
                <div class="two">
                    <div class="field">
                        <label for="password">Senha</label>
                        <input id="password" name="password" type="password" required>
                    </div>
                    <div class="field">
                        <label for="password_confirmation">Confirmar senha</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required>
                    </div>
                </div>
                <div class="actions">
                    <button class="btn" type="submit">Cadastrar</button>
                    <a class="btn secondary" href="{{ route('login') }}">Ja tenho conta</a>
                    <a class="btn secondary" href="{{ route('home') }}">Voltar</a>
                </div>
            </form>
        </section>
    </div>
@endsection
