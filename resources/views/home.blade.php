@extends('layouts.app')

@section('title', 'Solidariza - Pedidos de doacao')

@section('content')
    <section class="hero">
        <div>
            <span class="badge">Universidade Solidaria</span>
            <h1>Conecte ONGs, doadores e voluntarios em uma unica plataforma.</h1>
            <p class="lead">ONGs cadastram necessidades reais, doadores encontram demandas por categoria e o painel acompanha quantidades pendentes, recebidas e atendidas.</p>
            <div class="actions" style="margin-top: 20px">
                <a class="btn" href="{{ route('necessidades.index') }}">Ver demandas</a>
                <a class="btn secondary" href="{{ route('cadastro') }}">Criar cadastro</a>
            </div>
        </div>
        <aside class="panel">
            <h2>Resumo social</h2>
            <p class="muted">Indicadores atualizados pelas doacoes confirmadas.</p>
            <div class="stats">
                <div class="stat"><strong>{{ $totalPendentes }}</strong><span>Pendentes</span></div>
                <div class="stat"><strong>{{ $totalAtendidas }}</strong><span>Atendidas</span></div>
                <div class="stat"><strong>{{ $categorias->count() }}</strong><span>Categorias</span></div>
            </div>
        </aside>
    </section>

    <div class="section-head">
        <h2>Demandas recentes</h2>
        <a class="btn secondary small" href="{{ route('necessidades.index') }}">Ver todas</a>
    </div>

    @include('necessidades.partials.cards', ['necessidades' => $necessidadesRecentes])
@endsection
