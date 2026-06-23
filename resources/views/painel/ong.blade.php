@extends('layouts.app')

@section('title', 'Painel da ONG - Solidariza')

@section('content')
    <div class="section-head" style="margin-top: 0">
        <div>
            <h1>Painel da ONG</h1>
            <p class="muted">Acompanhe demandas cadastradas, pendencias e doacoes recebidas.</p>
        </div>
        <div class="actions">
            <button class="btn secondary" type="button" onclick="history.back()">Voltar</button>
            <a class="btn" href="{{ route('necessidades.create') }}">Nova demanda</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat"><strong>{{ $totalDemandasAbertas }}</strong><span>Demandas abertas</span></div>
        <div class="stat"><strong>{{ $totalDemandasAtendidas }}</strong><span>Demandas atendidas</span></div>
        <div class="stat"><strong>{{ $totalDoacoesPendentes }}</strong><span>Doacoes pendentes</span></div>
        <div class="stat"><strong>{{ $totalDoacoesRecebidas }}</strong><span>Doacoes recebidas</span></div>
        <div class="stat"><strong>{{ $totalRecebido }}</strong><span>Itens recebidos</span></div>
    </div>

    <div class="section-head">
        <h2>Minhas demandas</h2>
    </div>
    @include('necessidades.partials.cards', ['necessidades' => $necessidades])

    <div class="section-head">
        <h2>Historico de doacoes</h2>
    </div>
    @if($doacoes->count())
        <table>
            <thead>
                <tr>
                    <th>Demanda</th>
                    <th>Doador</th>
                    <th>Quantidade</th>
                    <th>Status</th>
                    <th>Acao</th>
                </tr>
            </thead>
            <tbody>
                @foreach($doacoes as $doacao)
                    <tr>
                        <td>
                            <a href="{{ route('necessidades.show', $doacao->necessidade) }}"><strong>{{ $doacao->necessidade->titulo }}</strong></a><br>
                            <span class="muted">{{ $doacao->necessidade->categoria->nome }}</span>
                        </td>
                        <td>
                            {{ $doacao->doador->name }}<br>
                            <span class="muted">{{ $doacao->doador->email }}</span><br>
                            <span class="muted">CPF: {{ $doacao->doador->cpf ?: '-' }}</span>
                        </td>
                        <td>{{ $doacao->quantidade }} {{ $doacao->necessidade->categoria->unidade }}</td>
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
                        <td>
                            @if($doacao->status === 'prometida')
                                <form method="POST" action="{{ route('doacoes.confirmar', $doacao) }}" enctype="multipart/form-data" style="margin-bottom: 8px">
                                    @csrf
                                    @method('PATCH')
                                    <input name="foto_recebimento" type="file" accept="image/*" style="margin-bottom: 8px">
                                    <button class="btn small" type="submit">Confirmar recebimento</button>
                                </form>
                                <form method="POST" action="{{ route('doacoes.nao_compareceu', $doacao) }}" style="margin-bottom: 8px">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn danger small" type="submit">Nao compareceu e bloquear</button>
                                </form>
                                <form method="POST" action="{{ route('doacoes.destroy', $doacao) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn secondary small" type="submit">Excluir pendente</button>
                                </form>
                            @else
                                <span class="muted">{{ optional($doacao->recebida_em)->format('d/m/Y H:i') }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty">Ainda nao ha doacoes registradas para suas demandas.</div>
    @endif

    <div class="section-head">
        <h2>Doadores bloqueados nesta ONG</h2>
    </div>
    @if($bloqueios->count())
        <table>
            <thead>
                <tr>
                    <th>Doador</th>
                    <th>Demanda</th>
                    <th>Quantidade</th>
                    <th>Motivo</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bloqueios as $bloqueio)
                    <tr>
                        <td>
                            {{ $bloqueio->doador->name }}<br>
                            <span class="muted">{{ $bloqueio->doador->email }}</span><br>
                            <span class="muted">CPF: {{ $bloqueio->doador->cpf ?: '-' }}</span>
                        </td>
                        <td>{{ $bloqueio->demanda_titulo }}</td>
                        <td>{{ $bloqueio->quantidade }}</td>
                        <td>{{ $bloqueio->motivo }}</td>
                        <td>{{ $bloqueio->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty">Nenhum doador bloqueado nesta ONG.</div>
    @endif
@endsection
