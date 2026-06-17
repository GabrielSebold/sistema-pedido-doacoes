<?php

use App\Http\Controllers\AutenticacaoController;
use App\Http\Controllers\DoacaoController;
use App\Http\Controllers\NecessidadeController;
use App\Http\Controllers\PainelController;
use App\Models\Categoria;
use App\Models\Necessidade;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'categorias' => Categoria::orderBy('nome')->get(),
        'necessidadesRecentes' => Necessidade::with(['ong', 'categoria'])->where('status', 'pendente')->latest()->take(6)->get(),
        'totalPendentes' => Necessidade::where('status', 'pendente')->count(),
        'totalAtendidas' => Necessidade::where('status', 'atendida')->count(),
    ]);
})->name('home');

Route::get('/entrar', [AutenticacaoController::class, 'mostrarLogin'])->name('login');
Route::post('/entrar', [AutenticacaoController::class, 'login'])->name('login.salvar');
Route::get('/cadastro', [AutenticacaoController::class, 'mostrarCadastro'])->name('cadastro');
Route::post('/cadastro', [AutenticacaoController::class, 'cadastrar'])->name('cadastro.salvar');
Route::post('/sair', [AutenticacaoController::class, 'sair'])->middleware('auth')->name('sair');

Route::get('/demandas', [NecessidadeController::class, 'index'])->name('necessidades.index');
Route::get('/demandas/{necessidade}', [NecessidadeController::class, 'show'])->name('necessidades.show');

Route::middleware('auth')->group(function () {
    Route::get('/painel', PainelController::class)->name('dashboard');
    Route::get('/perfil', [AutenticacaoController::class, 'perfil'])->name('perfil');
    Route::get('/demandas/criar/nova', [NecessidadeController::class, 'create'])->name('necessidades.create');
    Route::post('/demandas', [NecessidadeController::class, 'store'])->name('necessidades.store');
    Route::get('/demandas/{necessidade}/editar', [NecessidadeController::class, 'edit'])->name('necessidades.edit');
    Route::put('/demandas/{necessidade}', [NecessidadeController::class, 'update'])->name('necessidades.update');
    Route::delete('/demandas/{necessidade}', [NecessidadeController::class, 'destroy'])->name('necessidades.destroy');
    Route::post('/demandas/{necessidade}/doar', [DoacaoController::class, 'store'])->name('doacoes.store');
    Route::patch('/doacoes/{doacao}/confirmar', [DoacaoController::class, 'confirmar'])->name('doacoes.confirmar');
    Route::patch('/doacoes/{doacao}/nao-compareceu', [DoacaoController::class, 'naoCompareceu'])->name('doacoes.nao_compareceu');
    Route::delete('/doacoes/{doacao}', [DoacaoController::class, 'destroy'])->name('doacoes.destroy');
});
