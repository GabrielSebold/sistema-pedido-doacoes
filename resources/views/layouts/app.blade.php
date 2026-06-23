<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Solidariza')</title>
    <style>
        :root {
            --bg: #f6f7f4;
            --surface: #ffffff;
            --line: #dfe4dc;
            --text: #18211b;
            --muted: #66736a;
            --primary: #176b4d;
            --primary-strong: #0f5139;
            --accent: #c94c32;
            --soft: #e8f3ed;
            --warn: #f7ead6;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.5;
        }
        a { color: inherit; text-decoration: none; }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .wrap { width: min(1120px, calc(100% - 32px)); margin: 0 auto; }
        .nav { display: flex; align-items: center; justify-content: space-between; min-height: 68px; gap: 16px; }
        .brand { font-weight: 800; font-size: 1.15rem; color: var(--primary-strong); }
        .links { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .link { color: var(--muted); font-weight: 700; font-size: .92rem; padding: 8px 6px; }
        .link:hover { color: var(--primary); }
        .usuario-logado { color: var(--primary-strong); font-weight: 800; font-size: .9rem; }
        .btn, button.btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--primary);
            background: var(--primary);
            color: white;
            min-height: 40px;
            padding: 9px 14px;
            border-radius: 6px;
            font-weight: 800;
            cursor: pointer;
        }
        .btn.secondary { background: transparent; color: var(--primary); }
        .btn.danger { background: var(--accent); border-color: var(--accent); }
        .btn.small { min-height: 34px; padding: 6px 10px; font-size: .88rem; }
        .page { padding: 28px 0 48px; }
        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1.25fr) minmax(280px, .75fr);
            gap: 24px;
            align-items: stretch;
            padding: 28px 0 18px;
        }
        .hero h1 { font-size: clamp(2rem, 5vw, 4rem); line-height: 1; margin: 0 0 16px; max-width: 760px; }
        .lead { color: var(--muted); font-size: 1.08rem; max-width: 720px; }
        .panel, .card, .form-box {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
        }
        .panel { padding: 20px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; }
        .stat { background: var(--soft); border-radius: 8px; padding: 16px; }
        .stat strong { display: block; font-size: 1.8rem; color: var(--primary-strong); }
        .section-head { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin: 30px 0 14px; }
        h2 { margin: 0; font-size: 1.45rem; }
        h3 { margin: 0 0 8px; font-size: 1.05rem; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
        .card { padding: 16px; display: flex; flex-direction: column; gap: 12px; }
        .badge { display: inline-flex; width: fit-content; border-radius: 999px; padding: 4px 9px; font-size: .78rem; font-weight: 800; background: var(--soft); color: var(--primary-strong); }
        .badge.warn { background: var(--warn); color: #80551e; }
        .muted { color: var(--muted); }
        .progress { height: 10px; background: #edf0ea; border-radius: 999px; overflow: hidden; }
        .progress span { display: block; height: 100%; background: var(--primary); }
        .meta { display: flex; gap: 12px; flex-wrap: wrap; color: var(--muted); font-size: .9rem; }
        .form-box { padding: 22px; max-width: 780px; }
        .field { margin-bottom: 14px; }
        label { display: block; font-weight: 800; margin-bottom: 6px; }
        input, select, textarea {
            width: 100%;
            border: 1px solid #cfd7d0;
            border-radius: 6px;
            min-height: 42px;
            padding: 10px 12px;
            background: white;
            color: var(--text);
        }
        textarea { min-height: 120px; resize: vertical; }
        .two { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; border: 1px solid var(--line); background: white; }
        .alert.success { background: #e7f5ec; border-color: #badbc7; }
        .alert.error { background: #fff0ed; border-color: #ecc3b8; }
        table { width: 100%; border-collapse: collapse; background: white; border: 1px solid var(--line); border-radius: 8px; overflow: hidden; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid var(--line); vertical-align: top; }
        th { background: #eef2ec; font-size: .88rem; }
        tr:last-child td { border-bottom: 0; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .empty { padding: 26px; background: white; border: 1px dashed #c7d0c8; border-radius: 8px; color: var(--muted); }
        .filters { display: grid; grid-template-columns: 1fr 1fr auto; gap: 10px; align-items: end; margin-bottom: 18px; }
        .filter-actions { display: flex; gap: 8px; align-items: center; }
        .auth-shell { min-height: calc(100vh - 69px); display: grid; place-items: center; padding: 28px 0; }
        .auth-card { width: min(520px, 100%); }
        @media (max-width: 820px) {
            .hero, .grid, .stats, .two, .filters { grid-template-columns: 1fr; }
            .filter-actions { align-items: stretch; flex-direction: column; }
            .nav { align-items: flex-start; flex-direction: column; padding: 14px 0; }
            .section-head { align-items: flex-start; flex-direction: column; }
            table { display: block; overflow-x: auto; white-space: nowrap; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="wrap nav">
            <a class="brand" href="{{ route('home') }}">Solidariza</a>
            <nav class="links">
                @auth
                    @if(! auth()->user()->ehOng())
                        <a class="link" href="{{ route('necessidades.index') }}">Demandas</a>
                    @endif
                    <a class="usuario-logado" href="{{ route('perfil') }}">{{ auth()->user()->name }}</a>
                    <a class="link" href="{{ route('dashboard') }}">Painel</a>
                    @if(auth()->user()->ehOng())
                        <a class="btn small" href="{{ route('necessidades.create') }}">Nova demanda</a>
                    @endif
                    <form method="POST" action="{{ route('sair') }}">
                        @csrf
                        <button class="btn secondary small" type="submit">Sair</button>
                    </form>
                @else
                    <a class="link" href="{{ route('necessidades.index') }}">Demandas</a>
                    <a class="link" href="{{ route('login') }}">Entrar</a>
                    <a class="btn small" href="{{ route('cadastro') }}">Cadastrar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="page">
        <div class="wrap">
            @if(session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            @yield('content')
        </div>
    </main>
</body>
</html>
