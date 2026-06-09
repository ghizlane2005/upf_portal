<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Accès non autorisé · UPF</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet"/>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(145deg, #071528 0%, #0F2B5B 50%, #163A7A 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            padding: 24px;
        }
        .card {
            background: rgba(255,255,255,.08);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 28px;
            padding: 56px 48px;
            text-align: center;
            max-width: 480px;
            width: 100%;
        }
        .code {
            font-size: 6rem;
            font-weight: 900;
            line-height: 1;
            background: linear-gradient(90deg, #60a5fa, #34d399);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 12px;
        }
        h1 { font-size: 1.5rem; font-weight: 800; margin-bottom: 12px; }
        p  { color: rgba(255,255,255,.65); font-size: .95rem; line-height: 1.6; margin-bottom: 32px; }

        .role-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 999px;
            padding: 6px 16px;
            font-size: .8rem; font-weight: 700;
            color: #93c5fd;
            margin-bottom: 32px;
        }
        .role-dot { width: 8px; height: 8px; border-radius: 50%; background: #34d399; }

        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 14px 28px;
            background: linear-gradient(135deg, #254ab3, #1a8fd8);
            color: #fff; font-weight: 700; font-size: .9rem;
            border: none; border-radius: 14px; cursor: pointer;
            text-decoration: none;
            transition: all .2s;
            box-shadow: 0 8px 24px rgba(37,74,179,.35);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(37,74,179,.45); }

        .btn-secondary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 24px;
            background: rgba(255,255,255,.10);
            border: 1px solid rgba(255,255,255,.2);
            color: rgba(255,255,255,.8); font-weight: 600; font-size: .875rem;
            border-radius: 14px; cursor: pointer;
            text-decoration: none;
            transition: all .2s;
            margin-top: 12px;
        }
        .btn-secondary:hover { background: rgba(255,255,255,.18); color: #fff; }

        .actions { display: flex; flex-direction: column; align-items: center; gap: 4px; }
        .divider { color: rgba(255,255,255,.3); font-size: .8rem; margin: 8px 0; }
    </style>
</head>
<body>
    <div class="card">

        <!-- Logo -->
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

        <!-- Error code -->
        <div class="code">403</div>

        <h1>Accès non autorisé</h1>

        @auth
        @php $user = auth()->user(); $role = ucfirst($user->role->value ?? 'utilisateur'); @endphp
        <p>Vous êtes connecté en tant que <strong>{{ $user->name }}</strong> avec le rôle <strong>{{ $role }}</strong>.<br>
        Cette page n'est pas accessible pour votre rôle.</p>

        <div class="role-badge">
            <span class="role-dot"></span>
            Connecté · {{ $role }}
        </div>

        <div class="actions">
            <a href="{{ route($user->dashboardRoute()) }}" class="btn-primary">
                <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Aller à mon espace {{ $role }}
            </a>
            <span class="divider">ou</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="btn-secondary">
                    <svg style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Se déconnecter et changer de compte
                </button>
            </form>
        </div>

        @else
        <p>Vous devez être connecté avec les droits appropriés pour accéder à cette page.</p>
        <div class="actions">
            <a href="{{ route('login') }}" class="btn-primary">
                <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Se connecter
            </a>
        </div>
        @endauth

    </div>
</body>
</html>
