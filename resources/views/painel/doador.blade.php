@extends('layouts.app')

@section('title', 'Painel do doador - Solidariza')

@section('content')
    <div class="section-head" style="margin-top: 0">
        <div>
            <h1>Painel do doador</h1>
            <p class="muted">Veja suas ajudas registradas e encontre novas demandas pendentes.</p>
        </div>
        <a class="btn" href="{{ route('necessidades.index') }}">Explorar demandas</a>
    </div>

    @if($bloqueios->count())
        <div class="alert error">
            Voce esta bloqueado em {{ $bloqueios->count() }} ONG(s). Ainda pode doar para outras ONGs.
        </div>
    @endif

    <div class="section-head">
        <h2>Meu historico de doacoes</h2>
    </div>
    @if($doacoes->count())
        <table>
            <thead>
                <tr>
                    <th>Demanda</th>
                    <th>ONG</th>
                    <th>Quantidade</th>
                    <th>Status</th>
                    <th>Data</th>
                    <th>Acao</th>
                </tr>
            </thead>
            <tbody>
                @foreach($doacoes as $doacao)
                    <tr>
                        <td><a href="{{ route('necessidades.show', $doacao->necessidade) }}"><strong>{{ $doacao->necessidade->titulo }}</strong></a></td>
                        <td>{{ $doacao->necessidade->ong->name }}</td>
                        <td>{{ $doacao->quantidade }} {{ $doacao->necessidade->categoria->unidade }}</td>
                        <td>
                            @if($doacao->status === 'recebida')
                                Recebida pela ONG
                                @if($doacao->foto_recebimento)
                                    <br><a class="link" href="{{ asset('storage/' . $doacao->foto_recebimento) }}" target="_blank">Ver foto</a>
                                @endif
                            @else
                                Aguardando confirmacao
                            @endif
                        </td>
                        <td>{{ $doacao->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($doacao->status === 'prometida')
                                <form method="POST" action="{{ route('doacoes.destroy', $doacao) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn secondary small" type="submit">Cancelar</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty">Voce ainda nao registrou doacoes.</div>
    @endif

    <div class="section-head">
        <h2>Bloqueios por ONG</h2>
    </div>
    @if($bloqueios->count())
        <table>
            <thead>
                <tr>
                    <th>ONG</th>
                    <th>Demanda</th>
                    <th>Quantidade</th>
                    <th>Motivo</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bloqueios as $bloqueio)
                    <tr>
                        <td>{{ $bloqueio->ong->name }}</td>
                        <td>{{ $bloqueio->demanda_titulo }}</td>
                        <td>{{ $bloqueio->quantidade }}</td>
                        <td>{{ $bloqueio->motivo }}</td>
                        <td>{{ $bloqueio->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty">Voce nao possui bloqueios por ONG.</div>
    @endif

    <div class="section-head">
        <h2>Demandas abertas</h2>
    </div>
    @include('necessidades.partials.cards', ['necessidades' => $necessidadesDisponiveis])
@endsection
