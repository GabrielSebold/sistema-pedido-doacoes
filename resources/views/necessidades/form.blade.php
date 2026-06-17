@extends('layouts.app')

@section('title', ($necessidade->exists ? 'Editar' : 'Nova') . ' demanda - Solidariza')

@section('content')
    <section class="form-box">
        <h1>{{ $necessidade->exists ? 'Editar demanda' : 'Cadastrar necessidade' }}</h1>
        <p class="muted">Informe a quantidade necessaria para que o painel acompanhe o que falta receber.</p>

        <form method="POST" action="{{ $necessidade->exists ? route('necessidades.update', $necessidade) : route('necessidades.store') }}">
            @csrf
            @if($necessidade->exists)
                @method('PUT')
            @endif
            <div class="field">
                <label for="titulo">Titulo</label>
                <input id="titulo" name="titulo" value="{{ old('titulo', $necessidade->titulo) }}" required>
            </div>
            <div class="two">
                <div class="field">
                    <label for="categoria_id">Categoria</label>
                    <select id="categoria_id" name="categoria_id" required>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected((string) old('categoria_id', $necessidade->categoria_id) === (string) $categoria->id)>
                                {{ $categoria->nome }} ({{ $categoria->unidade }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="quantidade_necessaria">Quantidade necessaria</label>
                    <input id="quantidade_necessaria" name="quantidade_necessaria" type="number" min="1" value="{{ old('quantidade_necessaria', $necessidade->quantidade_necessaria) }}" required>
                </div>
            </div>
            <div class="two">
                <div class="field">
                    <label for="prazo">Prazo</label>
                    <input id="prazo" name="prazo" type="date" value="{{ old('prazo', optional($necessidade->prazo)->format('Y-m-d')) }}">
                </div>
                <div class="field">
                    <label for="endereco_entrega">Local de entrega</label>
                    <input id="endereco_entrega" name="endereco_entrega" value="{{ old('endereco_entrega', $necessidade->endereco_entrega) }}">
                </div>
            </div>
            <div class="field">
                <label for="descricao">Descricao</label>
                <textarea id="descricao" name="descricao" required>{{ old('descricao', $necessidade->descricao) }}</textarea>
            </div>
            @if($necessidade->exists)
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="pendente" @selected(old('status', $necessidade->status) === 'pendente')>Pendente</option>
                        <option value="atendida" @selected(old('status', $necessidade->status) === 'atendida')>Atendida</option>
                    </select>
                </div>
            @endif
            <div class="actions">
                <button class="btn" type="submit">Salvar</button>
                <a class="btn secondary" href="{{ route('dashboard') }}">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
