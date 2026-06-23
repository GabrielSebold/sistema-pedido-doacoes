@extends('layouts.app')

@section('title', $necessidade->titulo . ' - Solidariza')

@section('content')
    <section class="panel">
        <div class="section-head" style="margin-top: 0">
            <div>
                <span class="badge">{{ $necessidade->categoria->nome }}</span>
                <h1>{{ $necessidade->titulo }}</h1>
                <p class="muted">{{ $necessidade->ong->name }}{{ $necessidade->ong->cidade ? ' - ' . $necessidade->ong->cidade : '' }}</p>
            </div>
            <div class="actions">
                <button class="btn secondary" type="button" onclick="history.back()">Voltar</button>
                @auth
                    @if(auth()->user()->ehOng() && auth()->id() === $necessidade->usuario_id)
                        <a class="btn secondary" href="{{ route('necessidades.edit', $necessidade) }}">Editar</a>
                        <form method="POST" action="{{ route('necessidades.destroy', $necessidade) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn danger" type="submit">Remover</button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>

        <p>{{ $necessidade->descricao }}</p>
        <div class="progress"><span style="width: {{ $necessidade->percentualProgresso() }}%"></span></div>
        <div class="meta" style="margin-top: 10px">
            <span>{{ $necessidade->quantidade_recebida }}/{{ $necessidade->quantidade_necessaria }} {{ $necessidade->categoria->unidade }}</span>
            <span>{{ $necessidade->quantidadeRestante() }} restantes</span>
            @if($necessidade->prazo)<span>Prazo: {{ $necessidade->prazo->format('d/m/Y') }}</span>@endif
            @if($necessidade->endereco_entrega)<span>Entrega: {{ $necessidade->endereco_entrega }}</span>@endif
        </div>
    </section>

    @auth
        @if(auth()->user()->ehDoador() && $bloqueadoNestaOng)
            <div class="alert error" style="margin-top: 18px">
                Voce esta bloqueado para registrar novas doacoes nesta ONG.
            </div>
        @elseif(auth()->user()->ehDoador() && ! $necessidade->estaAtendida())
            <section class="form-box" style="margin-top: 18px">
                <h2>Quero ajudar</h2>
                <form method="POST" action="{{ route('doacoes.store', $necessidade) }}">
                    @csrf
                    <div class="two">
                        <div class="field">
                            <label for="quantidade">Quantidade</label>
                            <input id="quantidade" name="quantidade" type="number" min="1" max="{{ $necessidade->quantidadeRestante() }}" value="{{ old('quantidade', 1) }}" required>
                        </div>
                        <div class="field">
                            <label>Unidade</label>
                            <input value="{{ $necessidade->categoria->unidade }}" disabled>
                        </div>
                    </div>
                    <div class="field">
                        <label for="mensagem">Mensagem para a ONG</label>
                        <textarea id="mensagem" name="mensagem">{{ old('mensagem') }}</textarea>
                    </div>
                    <button class="btn" type="submit">Registrar ajuda</button>
                </form>
            </section>
        @endif
    @else
        <div class="alert" style="margin-top: 18px">
            Entre ou cadastre-se como doador para registrar ajuda nessa demanda.
        </div>
    @endauth

    <div class="section-head">
        <h2>Historico de doacoes</h2>
    </div>
    @if($necessidade->doacoes->count())
        <table>
            <thead>
                <tr>
                    <th>Doador</th>
                    <th>Quantidade</th>
                    <th>Status</th>
                    <th>Mensagem</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @foreach($necessidade->doacoes as $doacao)
                    <tr>
                        <td>{{ $doacao->doador->name }}</td>
                        <td>{{ $doacao->quantidade }} {{ $necessidade->categoria->unidade }}</td>
                        <td>
                            @if($doacao->status === 'recebida')
                                Recebida
                                @if($doacao->foto_recebimento)
                                    <br><a class="link" href="{{ asset('storage/' . $doacao->foto_recebimento) }}" target="_blank">Ver foto</a>
                                @endif
                            @else
                                Prometida
                            @endif
                        </td>
                        <td>{{ $doacao->mensagem ?: '-' }}</td>
                        <td>{{ $doacao->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty">Ainda nao ha doacoes registradas para esta demanda.</div>
    @endif
@endsection
