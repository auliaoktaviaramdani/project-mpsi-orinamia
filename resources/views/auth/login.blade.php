<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - Orinamia Daily Wear (SIMORIN)</title>
  <meta name="description" content="Masuk ke Sistem Informasi Manajemen Operasional Orinamia Daily Wear">
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
  <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
  <meta name="theme-color" content="#6E387A">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Newsreader:opsz,wght@6..72,500;6..72,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/duotone/style.css">
  <script>
    if (localStorage.getItem('orinamia-theme') === 'dark') {
      document.documentElement.classList.add('dark');
    }
  </script>

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #FAF9FC;
      --card: #FFFFFF;
      --tint: #F4EFFA;
      --border: #E4DFEC;
      --text: #2D2B33;
      --muted: #635D73;
      --accent: #6E387A;
      --accent-h: #582B62;
      --danger: #991B1B;
      --danger-bg: #FEF2F2;
      --danger-border: #FECACA;
      --ease-out: cubic-bezier(0.23, 1, 0.32, 1);
    }
    .dark {
      --bg: #141318;
      --card: #1D1B24;
      --tint: #272432;
      --border: #343042;
      --text: #F4F2F7;
      --muted: #B5AFC4;
      --accent: #CFA8F5;
      --accent-h: #DEC0FB;
      --danger: #FCA5A5;
      --danger-bg: rgba(239, 68, 68, 0.14);
      --danger-border: rgba(252, 165, 165, 0.3);
    }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px;
      position: relative;
      overflow-x: hidden;
      transition: background-color 200ms ease, color 200ms ease;
    }
    .font-editorial { font-family: 'Newsreader', Georgia, serif; }
    .font-num { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; font-variant-numeric: tabular-nums lining-nums; letter-spacing: -0.01em; }

    .ribbon {
      position: fixed; top: 0; left: 0; right: 0; height: 3px;
      background: linear-gradient(to right, #6E387A, #AD8EEB, #6E387A);
      z-index: 10;
    }

    .theme-corner {
      position: fixed; top: 18px; right: 20px; z-index: 20;
      min-height: 44px; padding: 8px 14px;
      border-radius: 8px;
      background: var(--card); color: var(--text);
      border: 1px solid var(--border);
      font-family: inherit; font-size: 0.75rem; font-weight: 600;
      display: inline-flex; align-items: center; gap: 6px;
      cursor: pointer;
      transition: background-color 160ms ease, border-color 160ms ease, transform 160ms var(--ease-out);
    }
    .theme-corner:hover { background: var(--tint); border-color: var(--accent); }
    .theme-corner:active { transform: scale(0.97); }

    .card {
      width: 100%; max-width: 420px;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 36px 32px;
      box-shadow: 0 12px 32px -12px rgba(45, 43, 51, 0.12), 0 1px 3px rgba(0,0,0,0.04);
      position: relative;
      z-index: 1;
      transition: border-color 200ms ease;
    }
    .dark .card {
      box-shadow: 0 18px 40px -12px rgba(0, 0, 0, 0.55);
    }

    .logo-wrap {
      display: flex; flex-direction: column; align-items: center;
      gap: 6px; margin-bottom: 28px;
    }
    .brand-text {
      font-size: 1.375rem; font-weight: 700; letter-spacing: 0.14em;
    }
    .brand-text span:first-child { color: #C95BC2; }
    .brand-text span:last-child  { color: #8B65DA; }
    .dark .brand-text span:first-child { color: #F391EC; }
    .dark .brand-text span:last-child  { color: #AD8EEB; }
    .brand-sub {
      font-size: 0.6875rem; letter-spacing: 0.22em; color: var(--muted);
      font-weight: 700; text-transform: uppercase;
    }
    .form-label {
      display: block; font-size: 0.75rem; font-weight: 700;
      color: var(--muted); margin-bottom: 6px; letter-spacing: 0.02em;
    }
    .input-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }
    .input-icon {
      position: absolute;
      left: 12px;
      color: var(--muted);
      font-size: 1.1rem;
      pointer-events: none;
    }
    .form-input {
      width: 100%; min-height: 44px; padding: 10px 14px 10px 38px;
      border: 1px solid var(--border); border-radius: 8px;
      background: var(--bg); color: var(--text);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 0.9rem;
      transition: border-color 160ms ease, box-shadow 160ms ease;
    }
    .form-input.has-toggle {
      padding-right: 48px;
    }
    .form-input:focus {
      outline: none; border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(110, 56, 122, 0.16);
    }
    .dark .form-input:focus {
      box-shadow: 0 0 0 3px rgba(207, 168, 245, 0.2);
    }
    .btn-toggle-pw {
      position: absolute;
      right: 2px;
      top: 50%;
      transform: translateY(-50%);
      width: 44px;
      height: 44px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: transparent;
      border: none;
      border-radius: 6px;
      color: var(--muted);
      cursor: pointer;
      font-size: 1.15rem;
      transition: color 150ms ease, background-color 150ms ease;
    }
    .btn-toggle-pw:hover {
      color: var(--text);
      background: var(--tint);
    }
    .form-group { margin-bottom: 18px; }
    .btn-login {
      width: 100%; min-height: 46px; padding: 10px 16px;
      border-radius: 8px; border: none; cursor: pointer;
      background: var(--accent); color: #FFFFFF;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 0.9rem; font-weight: 700;
      letter-spacing: 0.01em;
      display: inline-flex; align-items: center; justify-content: center; gap: 8px;
      transition: background-color 160ms ease, transform 160ms var(--ease-out);
    }
    .dark .btn-login { color: #141318; }
    .btn-login:hover { background: var(--accent-h); }
    .btn-login:active { transform: scale(0.98); }
    .btn-login:disabled { opacity: 0.65; cursor: not-allowed; }

    .error-msg {
      background: var(--danger-bg); border: 1px solid var(--danger-border);
      border-radius: 8px; padding: 11px 14px;
      font-size: 0.8125rem; color: var(--danger);
      margin-bottom: 18px;
      display: flex; align-items: flex-start; gap: 8px;
    }
    .hint {
      margin-top: 20px; text-align: center;
      font-size: 0.75rem; color: var(--muted);
      padding: 12px; border-radius: 8px;
      background: var(--tint); border: 1px solid var(--border);
    }
    .hint .font-num { font-size: 0.78rem; color: var(--text); font-weight: 600; }
    *:focus-visible {
      outline: 2px solid var(--accent) !important;
      outline-offset: 2px !important;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .spin { animation: spin 0.8s linear infinite; }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { transition-duration: 0.01ms !important; animation-duration: 0.01ms !important; }
    }
  </style>
</head>
<body>
  <div class="ribbon" aria-hidden="true"></div>

  <button type="button" class="theme-corner" id="btn-login-theme" aria-label="Ganti mode tema">
    <i class="ph ph-moon" id="theme-icon" aria-hidden="true"></i>
    <span id="theme-label">Gelap</span>
  </button>

  <main class="card">
    <div class="logo-wrap">
      <div style="width:56px;height:56px;border-radius:50%;background:#FFFFFF;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;">
        <svg width="44" height="44" viewBox="0 0 100 100" fill="none" role="img" aria-label="Logo Orinamia">
          <circle cx="50" cy="50" r="42" stroke="#454547" stroke-width="6.5"/>
          <path d="M50 7 L80 35 L70 50 L58 37 L50 27 L35 42 L41 52 L27 50 L20 35 Z" fill="#F391EC"/>
          <path d="M50 93 L20 65 L30 50 L42 63 L50 73 L65 58 L59 48 L73 50 L80 65 Z" fill="#AD8EEB"/>
          <polygon points="50,43 56,50 50,57 44,50" fill="#AD8EEB"/>
        </svg>
      </div>
      <div class="brand-text"><span>ORI</span><span>NAMIA</span></div>
      <div class="brand-sub">PT Cahaya Binar Berlian</div>
      <h1 class="font-editorial" style="font-size:1.35rem;font-weight:600;color:var(--text);margin-top:6px;">
        Masuk ke Portal SIMORIN
      </h1>
    </div>

    @if($errors->any())
    <div class="error-msg" role="alert">
      <i class="ph ph-warning-circle" style="font-size:1.1rem;flex-shrink:0;margin-top:1px;" aria-hidden="true"></i>
      <div>
        @foreach($errors->all() as $err)
          <p>{{ $err }}</p>
        @endforeach
      </div>
    </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" autocomplete="on" id="login-form">
      @csrf
      <div class="form-group">
        <label for="username" class="form-label">Username</label>
        <div class="input-wrap">
          <i class="ph ph-user input-icon" aria-hidden="true"></i>
          <input
            type="text"
            id="username"
            name="username"
            class="form-input"
            value="{{ old('username') }}"
            autocomplete="username"
            required
            autofocus
            placeholder="Masukkan username Anda"
          >
        </div>
      </div>

      <div class="form-group">
        <label for="password" class="form-label">Password</label>
        <div class="input-wrap">
          <i class="ph ph-lock-simple input-icon" aria-hidden="true"></i>
          <input
            type="password"
            id="password"
            name="password"
            class="form-input has-toggle"
            autocomplete="current-password"
            required
            placeholder="Masukkan password Anda"
          >
          <button
            type="button"
            id="toggle-password"
            class="btn-toggle-pw"
            aria-label="Tampilkan password"
            aria-pressed="false"
            title="Tampilkan atau sembunyikan password"
          >
            <i class="ph ph-eye" id="toggle-password-icon" aria-hidden="true"></i>
          </button>
        </div>
      </div>

      <div style="display:flex;align-items:center;gap:8px;margin-bottom:20px;">
        <input type="checkbox" id="remember" name="remember" style="accent-color:var(--accent);width:18px;height:18px;cursor:pointer;">
        <label for="remember" style="font-size:0.8125rem;color:var(--muted);cursor:pointer;">Ingat sesi masuk di perangkat ini</label>
      </div>

      <button type="submit" class="btn-login" id="btn-login">
        <i class="ph ph-sign-in" id="login-btn-icon" aria-hidden="true"></i>
        <span id="login-btn-text">Masuk ke Sistem</span>
      </button>
    </form>

    <div class="hint">
      <p>Akun uji: <span class="font-num">admin</span> / <span class="font-num">password</span></p>
      <p style="margin-top:4px;">atau <span class="font-num">owner</span> / <span class="font-num">password</span></p>
    </div>

    <div style="text-align:center;margin-top:20px;padding-top:16px;border-top:1px dashed var(--border);">
      <a href="{{ route('home') }}" style="color:var(--accent);text-decoration:none;font-size:0.8125rem;font-weight:600;display:inline-flex;align-items:center;gap:6px;min-height:44px;padding:0 8px;">
        <i class="ph ph-arrow-left" aria-hidden="true"></i>
        Kembali ke Profil PT Cahaya Binar Berlian
      </a>
    </div>
  </main>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      // Theme switcher synced with orinamia-theme
      const themeBtn = document.getElementById('btn-login-theme');
      const themeIcon = document.getElementById('theme-icon');
      const themeLabel = document.getElementById('theme-label');

      function syncThemeUI() {
        const isDark = document.documentElement.classList.contains('dark');
        themeIcon.className = isDark ? 'ph ph-sun' : 'ph ph-moon';
        themeLabel.textContent = isDark ? 'Terang' : 'Gelap';
      }
      syncThemeUI();

      themeBtn?.addEventListener('click', () => {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('orinamia-theme', isDark ? 'dark' : 'light');
        syncThemeUI();
      });

      // DEF-02: Show / Hide Password Toggle with Phosphor Icons
      const pwInput = document.getElementById('password');
      const toggleBtn = document.getElementById('toggle-password');
      const toggleIcon = document.getElementById('toggle-password-icon');

      toggleBtn?.addEventListener('click', () => {
        const showing = pwInput.type === 'text';
        pwInput.type = showing ? 'password' : 'text';
        toggleIcon.className = showing ? 'ph ph-eye' : 'ph ph-eye-slash';
        toggleBtn.setAttribute('aria-label', showing ? 'Tampilkan password' : 'Sembunyikan password');
        toggleBtn.setAttribute('aria-pressed', showing ? 'false' : 'true');
        pwInput.focus();
      });

      // Loading State on Submit (R-27)
      const form = document.getElementById('login-form');
      form?.addEventListener('submit', () => {
        const btn = document.getElementById('btn-login');
        const icon = document.getElementById('login-btn-icon');
        const txt = document.getElementById('login-btn-text');
        if (btn && icon && txt) {
          btn.disabled = true;
          icon.className = 'ph ph-spinner-gap spin';
          txt.textContent = 'Memverifikasi...';
        }
      });
    });
  </script>
</body>
</html>
