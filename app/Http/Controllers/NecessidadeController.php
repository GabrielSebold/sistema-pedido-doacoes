<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Necessidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class NecessidadeController extends Controller
{
    public function index()
    {
        if (Auth::user()?->ehOng()) {
            return redirect()->route('dashboard')->with('success', 'ONGs acompanham as demandas pelo proprio painel.');
        }

        $necessidades = Necessidade::query()
            ->with(['ong', 'categoria'])
            ->when(request('categoria'), fn ($query, $categoria) => $query->where('categoria_id', $categoria))
            ->when(request('status'), fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('necessidades.index', [
            'necessidades' => $necessidades,
            'categorias' => Categoria::orderBy('nome')->get(),
        ]);
    }

    public function create()
    {
        $this->garantirOng();

        return view('necessidades.form', [
            'necessidade' => new Necessidade,
            'categorias' => Categoria::orderBy('nome')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->garantirOng();

        $dados = $this->dadosValidados($request);
        $dados['usuario_id'] = Auth::id();

        Necessidade::create($dados);

        return redirect()->route('dashboard')->with('success', 'Necessidade cadastrada.');
    }

    public function show(Necessidade $necessidade)
    {
        $necessidade->load(['ong', 'categoria', 'doacoes.doador']);

        $bloqueadoNestaOng = Auth::user()?->ehDoador()
            ? Auth::user()->bloqueiosRecebidos()->where('ong_id', $necessidade->usuario_id)->exists()
            : false;

        return view('necessidades.show', [
            'necessidade' => $necessidade,
            'bloqueadoNestaOng' => $bloqueadoNestaOng,
        ]);
    }

    public function edit(Necessidade $necessidade)
    {
        $this->autorizarDonoDaNecessidade($necessidade);

        return view('necessidades.form', [
            'necessidade' => $necessidade,
            'categorias' => Categoria::orderBy('nome')->get(),
        ]);
    }

    public function update(Request $request, Necessidade $necessidade)
    {
        $this->autorizarDonoDaNecessidade($necessidade);

        $necessidade->update($this->dadosValidados($request));
        $necessidade->atualizarStatus();

        return redirect()->route('necessidades.show', $necessidade)->with('success', 'Necessidade atualizada.');
    }

    public function destroy(Necessidade $necessidade)
    {
        $this->autorizarDonoDaNecessidade($necessidade);
        $necessidade->delete();

        return redirect()->route('dashboard')->with('success', 'Necessidade removida.');
    }

    private function dadosValidados(Request $request): array
    {
        return $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'titulo' => ['required', 'string', 'max:180'],
            'descricao' => ['required', 'string', 'max:2000'],
            'quantidade_necessaria' => ['required', 'integer', 'min:1', 'max:100000'],
            'prazo' => ['nullable', 'date'],
            'endereco_entrega' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['pendente', 'atendida'])],
        ]);
    }

    private function garantirOng(): void
    {
        abort_unless(Auth::user()?->ehOng(), 403, 'Apenas ONGs podem cadastrar necessidades.');
    }

    private function autorizarDonoDaNecessidade(Necessidade $necessidade): void
    {
        abort_unless(Auth::user()?->ehOng() && $necessidade->usuario_id === Auth::id(), 403);
    }
}
