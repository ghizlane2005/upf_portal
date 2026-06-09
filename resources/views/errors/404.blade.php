<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 — Page introuvable · UPF</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet"/>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(145deg, #071528 0%, #0F2B5B 50%, #163A7A 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            color: #fff; padding: 24px;
        }
        .card {
            background: rgba(255,255,255,.08);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 28px;
            padding: 56px 48px;
            text-align: center;
            max-width: 480px; width: 100%;
        }
        .code {
            font-size: 6rem; font-weight: 900; line-height: 1;
            background: linear-gradient(90deg, #f59e0b, #ef4444);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text; margin-bottom: 12px;
        }
        h1  { font-size: 1.5rem; font-weight: 800; margin-bottom: 12px; }
        p   { color: rgba(255,255,255,.65); font-size: .95rem; line-height: 1.6; margin-bottom: 32px; }
        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 14px 28px;
            background: linear-gradient(135deg, #254ab3, #1a8fd8);
            color: #fff; font-weight: 700; font-size: .9rem;
            border: none; border-radius: 14px; cursor: pointer;
            text-decoration: none; transition: all .2s;
            box-shadow: 0 8px 24px rgba(37,74,179,.35);
        }
        .btn-primary:hover { transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="card">
        <div style="display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:32px">
            <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#254ab3,#1a8fd8);display:flex;align-items:center;justify-content:center">
                <svg style="width:24px;height:24px;color:#fff" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 16l5-2.73v3.72z"/>
                </svg>
            </div>
            <div style="text-align:left">
                <div style="font-weight:900;font-size:1.1rem;letter-spacing:.05em">UPF</div>
                <div style="font-size:.65rem;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.1em">Université Privée de Fès</div>
            </div>
        </div>
        <div class="code">404</div>
        <h1>Page introuvable</h1>
        <p>La page que vous cherchez n'existe pas ou a été déplacée.</p>
        @auth
        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="btn-primary">
            <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Retour à mon tableau de bord
        </a>
        @else
        <a href="{{ route('home') }}" class="btn-primary">Retour à l'accueil</a>
        @endauth
    </div>
</body>
</html>
