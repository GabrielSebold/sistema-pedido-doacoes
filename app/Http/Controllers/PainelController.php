<?php

namespace App\Http\Controllers;

use App\Models\Bloqueio;
use App\Models\Doacao;
use App\Models\Necessidade;
use Illuminate\Support\Facades\Auth;

class PainelController extends Controller
{
    public function __invoke()
    {
        $usuario = Auth::user();

        if ($usuario->ehOng()) {
            $necessidades = $usuario->necessidades()
                ->with(['categoria', 'doacoes.doador'])
                ->latest()
                ->get();

            $doacoes = Doacao::query()
                ->whereHas('necessidade', fn ($query) => $query->where('usuario_id', $usuario->id))
                ->with(['necessidade.categoria', 'doador'])
                ->latest()
                ->get();

            return view('painel.ong', [
                'necessidades' => $necessidades,
                'doacoes' => $doacoes,
                'bloqueios' => Bloqueio::with('doador')->where('ong_id', $usuario->id)->latest()->get(),
                'totalPendentes' => $necessidades->where('status', 'pendente')->count(),
                'totalAtendidas' => $necessidades->where('status', 'atendida')->count(),
                'totalRecebido' => $necessidades->sum('quantidade_recebida'),
            ]);
        }

        $doacoes = $usuario->doacoes()
            ->with(['necessidade.ong', 'necessidade.categoria'])
            ->latest()
            ->get();

        $necessidadesDisponiveis = Necessidade::with(['ong', 'categoria'])
            ->where('status', 'pendente')
            ->latest()
            ->take(6)
            ->get();

        return view('painel.doador', [
            'doacoes' => $doacoes,
            'bloqueios' => Bloqueio::with('ong')->where('doador_id', $usuario->id)->latest()->get(),
            'necessidadesDisponiveis' => $necessidadesDisponiveis,
        ]);
    }
}
