@if($necessidades->count())
    <div class="grid">
        @foreach($necessidades as $necessidade)
            <article class="card">
                <div class="actions">
                    <span class="badge">{{ $necessidade->categoria->nome }}</span>
                    <span class="badge {{ $necessidade->status === 'atendida' ? '' : 'warn' }}">{{ $necessidade->status === 'atendida' ? 'Atendida' : 'Pendente' }}</span>
                </div>
                <div>
                    <h3>{{ $necessidade->titulo }}</h3>
                    <p class="muted">{{ Str::limit($necessidade->descricao, 120) }}</p>
                </div>
                <div class="progress"><span style="width: {{ $necessidade->percentualProgresso() }}%"></span></div>
                <div class="meta">
                    <span>{{ $necessidade->quantidade_recebida }}/{{ $necessidade->quantidade_necessaria }} {{ $necessidade->categoria->unidade }}</span>
                    <span>{{ $necessidade->ong->name }}</span>
                </div>
                <a class="btn secondary small" href="{{ route('necessidades.show', $necessidade) }}">Detalhes</a>
            </article>
        @endforeach
    </div>
@else
    <div class="empty">Nenhuma demanda encontrada.</div>
@endif
