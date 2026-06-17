@extends('layouts.app')

@section('title', 'Demandas - Solidariza')

@section('content')
    <div class="section-head">
        <div>
            <h1>Demandas de doacao</h1>
            <p class="muted">Filtre por categoria ou acompanhe o status das solicitacoes.</p>
        </div>
        @auth
            @if(auth()->user()->ehOng())
                <a class="btn" href="{{ route('necessidades.create') }}">Nova demanda</a>
            @endif
        @endauth
    </div>

    <form class="filters" method="GET" action="{{ route('necessidades.index') }}">
        <div class="field">
            <label for="categoria">Categoria</label>
            <select id="categoria" name="categoria">
                <option value="">Todas</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected((string) request('categoria') === (string) $categoria->id)>{{ $categoria->nome }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Todos</option>
                <option value="pendente" @selected(request('status') === 'pendente')>Pendentes</option>
                <option value="atendida" @selected(request('status') === 'atendida')>Atendidas</option>
            </select>
        </div>
        <button class="btn" type="submit">Filtrar</button>
    </form>

    @include('necessidades.partials.cards', ['necessidades' => $necessidades])

    <div style="margin-top: 18px">
        {{ $necessidades->links() }}
    </div>
@endsection
