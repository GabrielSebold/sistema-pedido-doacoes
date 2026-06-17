<?php

namespace App\Http\Controllers;

use App\Models\Bloqueio;
use App\Models\Doacao;
use App\Models\Necessidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DoacaoController extends Controller
{
    public function store(Request $request, Necessidade $necessidade)
    {
        abort_unless(Auth::user()?->ehDoador(), 403, 'Apenas doadores podem registrar ajuda.');
        abort_if(
            Bloqueio::where('ong_id', $necessidade->usuario_id)->where('doador_id', Auth::id())->exists(),
            403,
            'Voce esta bloqueado para registrar novas doacoes nesta ONG.'
        );
        abort_if($necessidade->status === 'atendida', 422, 'Essa demanda ja foi atendida.');

        $dados = $request->validate([
            'quantidade' => ['required', 'integer', 'min:1', 'max:'.max(1, $necessidade->quantidadeRestante())],
            'mensagem' => ['nullable', 'string', 'max:1000'],
        ]);

        $necessidade->doacoes()->create([
            'usuario_id' => Auth::id(),
            'quantidade' => $dados['quantidade'],
            'mensagem' => $dados['mensagem'] ?? null,
        ]);

        return redirect()->route('necessidades.show', $necessidade)->with('success', 'Sua ajuda foi registrada. A ONG podera confirmar quando receber.');
    }

    public function confirmar(Request $request, Doacao $doacao)
    {
        $doacao->load('necessidade');
        abort_unless(Auth::user()?->ehOng() && $doacao->necessidade->usuario_id === Auth::id(), 403);
        abort_if($doacao->status === 'recebida', 422, 'Doacao ja confirmada.');
        abort_unless($doacao->status === 'prometida', 422, 'Apenas doacoes prometidas podem ser confirmadas.');

        $dados = $request->validate([
            'foto_recebimento' => ['nullable', 'image', 'max:4096'],
        ]);

        DB::transaction(function () use ($doacao, $dados, $request) {
            $necessidade = $doacao->necessidade()->lockForUpdate()->first();
            $quantidade = min($doacao->quantidade, $necessidade->quantidadeRestante());

            abort_if($quantidade < 1, 422, 'Essa demanda ja esta totalmente atendida.');

            $foto = $doacao->foto_recebimento;

            if ($request->hasFile('foto_recebimento')) {
                $foto = $dados['foto_recebimento']->store('doacoes-recebidas', 'public');
            }

            $doacao->update([
                'status' => 'recebida',
                'quantidade' => $quantidade,
                'foto_recebimento' => $foto,
                'recebida_em' => now(),
            ]);

            $necessidade->increment('quantidade_recebida', $quantidade);
            $necessidade->refresh();
            $necessidade->atualizarStatus();
        });

        return back()->with('success', 'Doacao confirmada e quantidade recebida atualizada.');
    }

    public function naoCompareceu(Doacao $doacao)
    {
        $doacao->load(['necessidade', 'doador']);
        abort_unless(Auth::user()?->ehOng() && $doacao->necessidade->usuario_id === Auth::id(), 403);
        abort_unless($doacao->status === 'prometida', 422, 'Apenas doacoes prometidas podem gerar bloqueio.');

        Bloqueio::updateOrCreate([
            'ong_id' => $doacao->necessidade->usuario_id,
            'doador_id' => $doacao->usuario_id,
        ], [
            'demanda_titulo' => $doacao->necessidade->titulo,
            'quantidade' => $doacao->quantidade,
            'motivo' => 'Nao compareceu para entregar a doacao prometida.',
        ]);

        $doacao->delete();

        return back()->with('success', 'Doador bloqueado nesta ONG e tentativa de doacao excluida.');
    }

    public function destroy(Doacao $doacao)
    {
        $doacao->load('necessidade');

        $podeExcluirComoDoador = Auth::user()?->ehDoador()
            && $doacao->usuario_id === Auth::id()
            && $doacao->status === 'prometida';

        $podeExcluirComoOng = Auth::user()?->ehOng()
            && $doacao->necessidade->usuario_id === Auth::id()
            && $doacao->status === 'prometida';

        abort_unless($podeExcluirComoDoador || $podeExcluirComoOng, 403);

        $doacao->delete();

        return back()->with('success', 'Doacao pendente removida.');
    }
}
