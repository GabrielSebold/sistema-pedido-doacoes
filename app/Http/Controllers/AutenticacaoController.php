<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AutenticacaoController extends Controller
{
    public function mostrarLogin()
    {
        return view('autenticacao.login');
    }

    public function login(Request $request)
    {
        $credenciais = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credenciais, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))->with('success', 'Login realizado com sucesso.');
        }

        return back()->withErrors([
            'email' => 'E-mail ou senha incorretos.',
        ])->onlyInput('email');
    }

    public function mostrarCadastro()
    {
        return view('autenticacao.register');
    }

    public function cadastrar(Request $request)
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'tipo' => ['required', Rule::in(['ong', 'doador'])],
            'cpf' => ['nullable', 'required_if:tipo,doador', 'string', 'max:20', 'unique:users,cpf'],
            'cnpj' => ['nullable', 'required_if:tipo,ong', 'string', 'max:25', 'unique:users,cnpj'],
            'telefone' => ['nullable', 'string', 'max:30'],
            'cidade' => ['nullable', 'string', 'max:120'],
            'descricao' => ['nullable', 'string', 'max:1000'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        $usuario = User::create([
            ...$dados,
            'password' => Hash::make($dados['password']),
        ]);

        Auth::login($usuario);

        return redirect()->route('dashboard')->with('success', 'Cadastro criado com sucesso.');
    }

    public function sair(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Voce saiu do sistema.');
    }

    public function perfil()
    {
        return view('autenticacao.perfil', [
            'usuario' => Auth::user(),
        ]);
    }
}
