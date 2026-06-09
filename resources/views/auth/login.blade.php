<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion — UPF Université Privée de Fès</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; margin: 0; padding: 0; }

        /* ── PHOTO SIDE ── */
        .photo-side {
            position: relative;
            overflow: hidden;
            background: #071528;
        }
        .photo-slide {
            position: absolute; inset: 0;
            opacity: 0;
            transition: opacity 1.4s ease;
        }
        .photo-slide.active { opacity: 1; }
        .photo-slide img {
            width: 100%; height: 100%;
            object-fit: cover;
        }
        .photo-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(
                135deg,
                rgba(7,21,40,.80) 0%,
                rgba(15,43,91,.55) 50%,
                rgba(26,143,216,.20) 100%
            );
        }
        .photo-content {
            position: absolute; inset: 0;
            display: flex; flex-direction: column;
            justify-content: space-between;
            padding: 40px;
            z-index: 2;
        }

        /* Dots */
        .dot {
            width: 8px; height: 8px; border-radius: 50%;
            border: 2px solid rgba(255,255,255,.5);
            background: rgba(255,255,255,.2);
            cursor: pointer;
            transition: all .3s;
        }
        .dot.active {
            background: #fff;
            transform: scale(1.3);
            border-color: #fff;
        }

        /* ── FLOATING PARTICLES ── */
        .particle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            animation: floatUp linear infinite;
            opacity: 0;
        }
        @keyframes floatUp {
            0%   { transform: translateY(100%) translateX(0); opacity: 0; }
            10%  { opacity: .4; }
            90%  { opacity: .2; }
            100% { transform: translateY(-100vh) translateX(30px); opacity: 0; }
        }

        /* ── FORM SIDE ── */
        .form-side {
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        /* Inputs */
        .input-field {
            width: 100%;
            padding: .75rem 1rem .75rem 2.75rem;
            border: 1.5px solid #e2e8f0;
            border-radius: .875rem;
            font-size: .875rem;
            color: #1e293b;
            background: #f8faff;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        .input-field:focus {
            border-color: #254ab3;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37,74,179,.10);
        }
        .input-field::placeholder { color: #94a3b8; }

        /* Role tabs */
        .role-tab {
            flex: 1; padding: .5rem .75rem; border-radius: .625rem;
            font-size: .8rem; font-weight: 600; cursor: pointer;
            transition: all .25s; color: #64748b; background: transparent;
            border: none;
        }
        .role-tab.active {
            background: #254ab3; color: #fff;
            box-shadow: 0 4px 12px rgba(37,74,179,.25);
        }
        .role-tab:not(.active):hover { color: #254ab3; background: #eef2ff; }

        /* Submit button */
        .btn-login {
            width: 100%;
            padding: .875rem 1.5rem;
            background: linear-gradient(135deg, #254ab3, #1a8fd8);
            color: #fff; font-weight: 700; font-size: .9rem;
            border: none; border-radius: .875rem; cursor: pointer;
            transition: all .3s; display: flex; align-items: center; justify-content: center; gap: 8px;
            box-shadow: 0 6px 20px rgba(37,74,179,.30);
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #1a3585, #0e7490);
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(37,74,179,.35);
        }
        .btn-login:active { transform: translateY(0); }

        /* Demo pills */
        .demo-pill {
            padding: .375rem .875rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 999px;
            font-size: .75rem; font-weight: 600;
            color: #475569; background: #f8faff;
            cursor: pointer; transition: all .2s;
        }
        .demo-pill:hover {
            border-color: #254ab3; color: #254ab3;
            background: #eef2ff;
        }

        /* Reveal animation */
        .fade-up {
            opacity: 0; transform: translateY(20px);
            animation: fadeUp .6s ease forwards;
        }
        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }
        .delay-1 { animation-delay: .08s; }
        .delay-2 { animation-delay: .16s; }
        .delay-3 { animation-delay: .24s; }
        .delay-4 { animation-delay: .32s; }
        .delay-5 { animation-delay: .40s; }
        .delay-6 { animation-delay: .48s; }
        .delay-7 { animation-delay: .56s; }
    </style>
</head>
<body>
<div style="display:grid; grid-template-columns:1fr 1fr; min-height:100vh;">

    <!-- ══════════════════════════════════
         LEFT — Photo slider UPF
    ══════════════════════════════════════ -->
    <div class="photo-side" style="display:none;" id="photo-side">

        <!-- Slides -->
        @php $photos = [
            ['src' => 'https://www.upf.ac.ma/photos/news/1_20265148259_ddf26.png',
             'title' => 'Fès Design Days 2026',
             'sub'   => 'Architecture durable & Intelligence Artificielle'],
            ['src' => 'https://www.upf.ac.ma/photos/news/1_202651414118_codingmaxresdefault.jpg',
             'title' => 'UPF Coding Challenge',
             'sub'   => '9ème édition — 30+ équipes internationales'],
            ['src' => 'https://www.upf.ac.ma/photos/news/1_202611914539_cer2026.png',
             'title' => 'Cérémonie des Diplômes 2026',
             'sub'   => 'Célébration de l\'excellence académique'],
            ['src' => 'https://www.upf.ac.ma/photos/news/1_20261273630_aleja.png',
             'title' => 'Conférence Inaugurale',
             'sub'   => 'Alejandro Aravena — Prix Pritzker 2016'],
            ['src' => 'https://www.upf.ac.ma/photos/news/1_20264981751_UPFakalay.jpg',
             'title' => 'Patrimoine & Architecture',
             'sub'   => 'Recherche & Innovation au Maroc'],
        ]; @endphp

        @foreach($photos as $i => $photo)
        <div class="photo-slide {{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}">
            <img src="{{ $photo['src'] }}" alt="{{ $photo['title'] }}"
                 onerror="this.parentElement.style.background='linear-gradient(135deg,#071528,#163A7A)';this.style.display='none'">
        </div>
        @endforeach

        <div class="photo-overlay"></div>

        <!-- Floating particles -->
        <div id="particles-container" style="position:absolute;inset:0;pointer-events:none;z-index:1;overflow:hidden"></div>

        <!-- Photo content overlay -->
        <div class="photo-content">

            <!-- Top: Logo + back link -->
            <div style="display:flex;align-items:center;justify-content:space-between">
                <div style="display:flex;align-items:center;gap:12px">
                    <div style="width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,.15);backdrop-filter:blur(8px);display:flex;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,.2)">
                        <svg style="width:24px;height:24px;color:#fff" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 16l5-2.73v3.72z"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-weight:900;font-size:1.25rem;color:#fff;letter-spacing:.05em">UPF</div>
                        <div style="font-size:.65rem;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:.12em">Université Privée de Fès</div>
                    </div>
                </div>
                <a href="{{ route('home') }}"
                   style="display:flex;align-items:center;gap:6px;font-size:.75rem;font-weight:600;color:rgba(255,255,255,.7);text-decoration:none;background:rgba(255,255,255,.12);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.18);padding:6px 14px;border-radius:999px;transition:all .2s"
                   onmouseover="this.style.color='#fff';this.style.background='rgba(255,255,255,.2)'"
                   onmouseout="this.style.color='rgba(255,255,255,.7)';this.style.background='rgba(255,255,255,.12)'">
                    <svg style="width:14px;height:14px" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Accueil
                </a>
            </div>

            <!-- Center: Stats band -->
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">
                @foreach([['5000+','Étudiants'],['4','Facultés'],['100+','Enseignants']] as $stat)
                <div style="background:rgba(255,255,255,.10);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,.15);border-radius:16px;padding:16px;text-align:center">
                    <div style="font-size:1.6rem;font-weight:900;color:#fff;line-height:1">{{ $stat[0] }}</div>
                    <div style="font-size:.7rem;color:rgba(255,255,255,.65);margin-top:4px;font-weight:500">{{ $stat[1] }}</div>
                </div>
                @endforeach
            </div>

            <!-- Bottom: Slide info + dots -->
            <div>
                <div id="slide-info" style="margin-bottom:16px">
                    <div id="slide-title" style="font-size:1.35rem;font-weight:900;color:#fff;margin-bottom:4px">{{ $photos[0]['title'] }}</div>
                    <div id="slide-sub"   style="font-size:.8rem;color:rgba(255,255,255,.65)">{{ $photos[0]['sub'] }}</div>
                </div>
                <div style="display:flex;align-items:center;gap:8px">
                    @foreach($photos as $i => $p)
                    <button class="dot {{ $i===0 ? 'active' : '' }}" data-dot="{{ $i }}" onclick="goSlide({{ $i }})"></button>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <!-- ══════════════════════════════════
         RIGHT — Login form
    ══════════════════════════════════════ -->
    <div class="form-side" id="form-side" style="grid-column:1/3">
        <div style="width:100%;max-width:440px;padding:32px 24px">

            <!-- Mobile logo -->
            <div class="fade-up" style="display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:32px" id="mobile-logo">
                <div style="width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,#254ab3,#1a8fd8);display:flex;align-items:center;justify-content:center">
                    <svg style="width:22px;height:22px;color:#fff" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 16l5-2.73v3.72z"/>
                    </svg>
                </div>
                <div>
                    <div style="font-weight:900;font-size:1.1rem;color:#1e293b;letter-spacing:.05em">UPF</div>
                    <div style="font-size:.6rem;color:#94a3b8;text-transform:uppercase;letter-spacing:.1em">Université Privée de Fès</div>
                </div>
            </div>

            <!-- Heading -->
            <div class="fade-up delay-1" style="margin-bottom:28px">
                <h1 style="font-size:1.75rem;font-weight:900;color:#1e293b;margin:0 0 6px">Bon retour 👋</h1>
                <p style="font-size:.875rem;color:#64748b;margin:0">Connectez-vous à votre espace personnel UPF</p>
            </div>

            <!-- Role tabs -->
            <div class="fade-up delay-2" style="display:flex;background:#f1f5ff;padding:4px;border-radius:12px;gap:4px;margin-bottom:24px">
                @foreach(['Étudiant','Professeur','Admin'] as $role)
                <button class="role-tab {{ $loop->first ? 'active' : '' }}" onclick="setRole(this)">
                    {{ $role }}
                </button>
                @endforeach
            </div>

            <!-- Session status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="fade-up delay-3" style="margin-bottom:16px">
                    <label style="display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:6px">
                        Adresse email
                    </label>
                    <div style="position:relative">
                        <div style="position:absolute;left:12px;top:50%;transform:translateY(-50%);pointer-events:none">
                            <svg style="width:18px;height:18px;color:#94a3b8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input id="email" type="email" name="email"
                               value="{{ old('email', 'votre@univ.ma') }}"
                               required autofocus autocomplete="username"
                               class="input-field"
                               placeholder="votre@univ.ma">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="fade-up delay-4" style="margin-bottom:20px">
                    <label style="display:block;font-size:.8rem;font-weight:600;color:#374151;margin-bottom:6px">
                        Mot de passe
                    </label>
                    <div style="position:relative">
                        <div style="position:absolute;left:12px;top:50%;transform:translateY(-50%);pointer-events:none">
                            <svg style="width:18px;height:18px;color:#94a3b8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input id="password" type="password" name="password"
                               value="password"
                               required autocomplete="current-password"
                               class="input-field"
                               style="padding-right:3rem"
                               placeholder="••••••••">
                        <!-- Toggle visibility -->
                        <button type="button"
                                onclick="togglePwd()"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:0;color:#94a3b8"
                                id="pwd-toggle">
                            <svg id="eye-icon" style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember + Forgot -->
                <div class="fade-up delay-5" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                        <input id="remember_me" name="remember" type="checkbox"
                               style="width:16px;height:16px;accent-color:#254ab3;border-radius:4px">
                        <span style="font-size:.8rem;color:#64748b">Se souvenir de moi</span>
                    </label>
                    @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       style="font-size:.8rem;font-weight:600;color:#254ab3;text-decoration:none"
                       onmouseover="this.style.color='#1a3585'"
                       onmouseout="this.style.color='#254ab3'">
                        Mot de passe oublié ?
                    </a>
                    @endif
                </div>

                <!-- Submit -->
                <div class="fade-up delay-6">
                    <button type="submit" class="btn-login">
                        Se connecter
                        <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Divider -->
            <div class="fade-up delay-7" style="display:flex;align-items:center;gap:12px;margin:24px 0">
                <div style="flex:1;height:1px;background:#e2e8f0"></div>
                <span style="font-size:.75rem;color:#94a3b8;font-weight:500">Accès démo rapide</span>
                <div style="flex:1;height:1px;background:#e2e8f0"></div>
            </div>

            <!-- Demo pills -->
            <div class="fade-up delay-7" style="display:flex;gap:8px;justify-content:center;flex-wrap:wrap">
                <button class="demo-pill" onclick="fillDemo('etudiant@univ.ma','password','Étudiant')">
                    🎓 Étudiant
                </button>
                <button class="demo-pill" onclick="fillDemo('prof@univ.ma','password','Professeur')">
                    📚 Professeur
                </button>
                <button class="demo-pill" onclick="fillDemo('admin@univ.ma','password','Admin')">
                    ⚙️ Admin
                </button>
            </div>

            <!-- Back to site -->
            <div class="fade-up delay-7" style="text-align:center;margin-top:28px">
                <a href="{{ route('home') }}"
                   style="font-size:.8rem;color:#94a3b8;text-decoration:none;display:inline-flex;align-items:center;gap:5px;transition:color .2s"
                   onmouseover="this.style.color='#254ab3'"
                   onmouseout="this.style.color='#94a3b8'">
                    <svg style="width:14px;height:14px" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Retour au site
                </a>
            </div>

        </div>
    </div>

</div>

<script>
// ══ RESPONSIVE: show photo side only on large screens ══
function checkLayout() {
    const photoSide = document.getElementById('photo-side');
    const formSide  = document.getElementById('form-side');
    const mobileLogo = document.getElementById('mobile-logo');

    if (window.innerWidth >= 900) {
        photoSide.style.display = 'block';
        formSide.style.gridColumn = '2/3';
        mobileLogo.style.display = 'none';
    } else {
        photoSide.style.display = 'none';
        formSide.style.gridColumn = '1/3';
        mobileLogo.style.display = 'flex';
    }
}
checkLayout();
window.addEventListener('resize', checkLayout);

// ══ SLIDER ══
const photosData = @json(array_map(fn($p) => ['title'=>$p['title'],'sub'=>$p['sub']], $photos));
let currentSlide = 0;

function goSlide(n) {
    document.querySelectorAll('.photo-slide').forEach((s, i) => {
        s.classList.toggle('active', i === n);
    });
    document.querySelectorAll('.dot').forEach((d, i) => {
        d.classList.toggle('active', i === n);
    });
    document.getElementById('slide-title').textContent = photosData[n].title;
    document.getElementById('slide-sub').textContent   = photosData[n].sub;
    currentSlide = n;
}

setInterval(() => {
    goSlide((currentSlide + 1) % {{ count($photos) }});
}, 5000);

// ══ ROLE TABS ══
const demoEmails = {
    'Étudiant':   'etudiant@univ.ma',
    'Professeur': 'prof@univ.ma',
    'Admin':      'admin@univ.ma',
};
function setRole(btn) {
    document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    const email = demoEmails[btn.textContent.trim()];
    if (email) {
        document.getElementById('email').value    = email;
        document.getElementById('password').value = 'password';
    }
}

function fillDemo(email, pwd, role) {
    document.getElementById('email').value    = email;
    document.getElementById('password').value = pwd;
    document.querySelectorAll('.role-tab').forEach(t => {
        t.classList.toggle('active', t.textContent.trim() === role);
    });
}

// ══ TOGGLE PASSWORD ══
function togglePwd() {
    const inp = document.getElementById('password');
    inp.type = inp.type === 'password' ? 'text' : 'password';
}

// ══ FLOATING PARTICLES ══
(function spawnParticles() {
    const container = document.getElementById('particles-container');
    if (!container) return;
    const colors = ['rgba(96,165,250,.5)','rgba(52,211,153,.4)','rgba(167,139,250,.4)','rgba(255,255,255,.3)'];
    for (let i = 0; i < 18; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        const size = 4 + Math.random() * 10;
        p.style.cssText = `
            width:${size}px; height:${size}px;
            left:${Math.random()*100}%;
            bottom:${Math.random()*20}%;
            background:${colors[Math.floor(Math.random()*colors.length)]};
            animation-duration:${6+Math.random()*10}s;
            animation-delay:${Math.random()*8}s;
        `;
        container.appendChild(p);
    }
})();
</script>
</body>
</html>
