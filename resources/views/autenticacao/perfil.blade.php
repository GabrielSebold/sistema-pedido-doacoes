@extends('layouts.app')

@section('title', 'Meu perfil - Solidariza')

@section('content')
    <section class="form-box">
        <div class="section-head" style="margin-top: 0">
            <div>
                <h1>Meu perfil</h1>
                <p class="muted">Dados usados para identificar participantes nas doacoes.</p>
            </div>
            <button class="btn secondary" type="button" onclick="history.back()">Voltar</button>
        </div>

        <table>
            <tbody>
                <tr><th>Nome</th><td>{{ $usuario->name }}</td></tr>
                <tr><th>E-mail</th><td>{{ $usuario->email }}</td></tr>
                <tr><th>Tipo</th><td>{{ $usuario->ehOng() ? 'ONG' : 'Doador ou voluntario' }}</td></tr>
                <tr><th>{{ $usuario->ehOng() ? 'CNPJ' : 'CPF' }}</th><td>{{ $usuario->documento() }}</td></tr>
                <tr><th>Telefone</th><td>{{ $usuario->telefone ?: '-' }}</td></tr>
                <tr><th>Cidade</th><td>{{ $usuario->cidade ?: '-' }}</td></tr>
                <tr><th>Descricao</th><td>{{ $usuario->descricao ?: '-' }}</td></tr>
            </tbody>
        </table>
    </section>
@endsection
