<!DOCTYPE html>
<html lang="id"
      x-data="{
        dark: localStorage.getItem('orinamia-theme') === 'dark',
        mobileMenu: false,
        masterOpen: false
      }"
      x-init="$watch('dark', v => { document.documentElement.classList.toggle('dark', v); localStorage.setItem('orinamia-theme', v ? 'dark' : 'light'); })"
      :class="{ 'dark': dark }">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Orinamia Daily Wear') - SIMORIN</title>
  <meta name="description" content="Sistem Informasi Manajemen Operasional Orinamia Daily Wear (PT Cahaya Binar Berlian)">
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
  <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
  <meta name="theme-color" content="#6E387A">

  <!-- Prevent theme flash before Alpine mounts -->
  <script>
    if (localStorage.getItem('orinamia-theme') === 'dark') {
      document.documentElement.classList.add('dark');
    }
  </script>

  <!-- Fonts: Newsreader (Editorial) + Plus Jakarta Sans (UI & User-Friendly Tabular Numerals) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;1,6..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Phosphor Icons (Regular & Duotone) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/duotone/style.css">

  <!-- Alpine.js & Collapse Plugin -->
  <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <!-- Motion Stack (ERP ENERGY 1: GSAP 3 + Anime.js, Composite-Only & Zero Scroll-Jack) -->
  <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    /* Native Cross-Document View Transition between ERP pages (off main thread) */
    @view-transition { navigation: auto; }
    ::view-transition-old(root),
    ::view-transition-new(root) {
      animation-duration: 280ms;
      animation-timing-function: cubic-bezier(0.23, 1, 0.32, 1);
    }
    [x-cloak] { display: none !important; }

    :root {
      --bg:             #FAF9FC;
      --card:           #FFFFFF;
      --tint:           #F4EFFA;
      --border:         #E4DFEC;
      --border-strong:  #CEC5DC;
      --text:           #24222A;
      --muted:          #5E586E;
      --accent:         #6E387A;
      --accent-h:       #582B62;
      --accent-fg:      #FFFFFF;
      --accent-soft:    rgba(110, 56, 122, 0.08);
      --lavender:       #AD8EEB;
      --success:        #047857;
      --success-bg:     #ECFDF5;
      --success-border: #A7F3D0;
      --danger:         #B91C1C;
      --danger-bg:      #FEF2F2;
      --danger-border:  #FECACA;
      --warning:        #92400E;
      --warning-bg:     #FFFBEB;
      --warning-border: #FDE68A;
      --info:           #1D4ED8;
      --info-bg:        #EFF6FF;
      --info-border:    #BFDBFE;
      --shadow-sm:      0 1px 2px rgba(36, 34, 42, 0.05);
      --shadow-md:      0 8px 24px -8px rgba(36, 34, 42, 0.12);
      --ease-out:       cubic-bezier(0.23, 1, 0.32, 1);
    }

    .dark {
      --bg:             #141318;
      --card:           #1D1B24;
      --tint:           #262331;
      --border:         #343042;
      --border-strong:  #49435C;
      --text:           #F4F2F7;
      --muted:          #B5AFC4;
      --accent:         #CFA8F5;
      --accent-h:       #DEC0FB;
      --accent-fg:      #141318;
      --accent-soft:    rgba(207, 168, 245, 0.14);
      --lavender:       #AD8EEB;
      --success:        #6EE7B7;
      --success-bg:     rgba(16, 185, 129, 0.14);
      --success-border: rgba(110, 231, 183, 0.28);
      --danger:         #FCA5A5;
      --danger-bg:      rgba(239, 68, 68, 0.14);
      --danger-border:  rgba(252, 165, 165, 0.28);
      --warning:        #FDE68A;
      --warning-bg:     rgba(245, 158, 11, 0.14);
      --warning-border: rgba(253, 230, 138, 0.28);
      --info:           #93C5FD;
      --info-bg:        rgba(59, 130, 246, 0.14);
      --info-border:    rgba(147, 197, 253, 0.28);
      --shadow-sm:      0 1px 2px rgba(0, 0, 0, 0.25);
      --shadow-md:      0 12px 28px -8px rgba(0, 0, 0, 0.55);
    }

    html { scroll-behavior: smooth; }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      overflow-x: clip;
      -webkit-font-smoothing: antialiased;
    }

    /* Typography: Clean Humanist Sans + Tabular Numerals (zero slashed zeros) */
    .font-editorial { font-family: 'Newsreader', Georgia, serif; }
    .font-num {
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      font-variant-numeric: tabular-nums lining-nums;
      letter-spacing: -0.01em;
      white-space: nowrap;
    }
    input[type="number"].no-spinner::-webkit-inner-spin-button,
    input[type="number"].no-spinner::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }
    input[type="number"].no-spinner {
      -moz-appearance: textfield;
    }

    /* Surfaces (ENERGY 1 / RHYTHM 2 / MOTION 1: Calm Editorial Atelier) */
    .panel, .surface {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 10px;
      position: relative;
      box-shadow: var(--shadow-sm);
      transition: border-color 180ms ease, box-shadow 180ms ease;
    }
    @media (hover: hover) and (pointer: fine) {
      .panel.interactive:hover {
        border-color: var(--border-strong);
        box-shadow: var(--shadow-md);
      }
    }

    /* Thread Divider */
    .thread-divider { border-top: 1.5px dashed var(--border-strong); }

    /* Status Badges (WCAG AA compliant in Light & Dark Mode) */
    .badge-belum { background: var(--danger-bg); color: var(--danger); border: 1px solid var(--danger-border); }
    .badge-dp    { background: var(--warning-bg); color: var(--warning); border: 1px solid var(--warning-border); }
    .badge-lunas { background: var(--success-bg); color: var(--success); border: 1px solid var(--success-border); }
    .badge-kirim { background: var(--info-bg); color: var(--info); border: 1px solid var(--info-border); }

    /* Buttons (Tactile 160ms ease-out press scale, >=44px mobile safe) */
    .btn-primary {
      position: relative;
      overflow: hidden;
      display: inline-flex; align-items: center; justify-content: center; gap: 7px;
      min-height: 44px; padding: 8px 18px;
      border-radius: 8px;
      background: var(--accent); color: var(--accent-fg);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 0.8125rem; font-weight: 600;
      border: 1px solid transparent; cursor: pointer;
      text-decoration: none; white-space: nowrap;
      transition: transform 180ms var(--ease-out), background-color 180ms ease;
    }
    @media (hover: hover) and (pointer: fine) {
      .btn-primary:hover:not(:disabled) { background: var(--accent-h); }
    }
    .btn-primary:active:not(:disabled) { transform: scale(0.97); }
    .btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }

    .btn-outline {
      position: relative;
      overflow: hidden;
      display: inline-flex; align-items: center; justify-content: center; gap: 6px;
      min-height: 40px; padding: 6px 14px;
      border-radius: 8px;
      background: var(--card); color: var(--text);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 0.8125rem; font-weight: 600;
      border: 1px solid var(--border); cursor: pointer;
      text-decoration: none; white-space: nowrap;
      transition: transform 180ms var(--ease-out), background-color 180ms ease, border-color 180ms ease, color 180ms ease;
    }
    @media (hover: hover) and (pointer: fine) {
      .btn-outline:hover:not(:disabled) { background: var(--tint); border-color: var(--border-strong); }
    }
    .btn-outline:active:not(:disabled) { transform: scale(0.97); }
    .btn-outline:disabled { opacity: 0.45; cursor: not-allowed; }

    .btn-danger {
      position: relative;
      overflow: hidden;
      display: inline-flex; align-items: center; justify-content: center; gap: 6px;
      min-height: 40px; padding: 6px 14px;
      border-radius: 8px;
      background: var(--danger-bg); color: var(--danger);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 0.8125rem; font-weight: 600;
      border: 1px solid var(--danger-border); cursor: pointer;
      text-decoration: none; white-space: nowrap;
      transition: transform 180ms var(--ease-out), background-color 180ms ease;
    }

    /* Tactile Origin-Aware Ink Ripple (GPU composite only) */
    .ink-ripple {
      position: absolute;
      border-radius: 50%;
      pointer-events: none;
      transform: translate(-50%, -50%) scale(0);
      opacity: 0.24;
      background: currentColor;
      animation: inkRippleExpand 520ms var(--ease-out) forwards;
    }
    @keyframes inkRippleExpand {
      to {
        transform: translate(-50%, -50%) scale(1);
        opacity: 0;
      }
    }

    /* Global Submit Top Progress Line */
    #erp-submit-bar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: var(--accent);
      transform-origin: left center;
      transform: scaleX(0);
      opacity: 0;
      z-index: 9999;
      pointer-events: none;
    }

    /* Animated SVG Checkmark Stroke Draw (Sonner-style toast & celebration) */
    .check-draw-circle {
      stroke-dasharray: 66;
      stroke-dashoffset: 66;
      animation: strokeDraw 420ms var(--ease-out) 60ms forwards;
    }
    .check-draw-tick {
      stroke-dasharray: 24;
      stroke-dashoffset: 24;
      animation: strokeDraw 320ms var(--ease-out) 300ms forwards;
    }
    @keyframes strokeDraw {
      to { stroke-dashoffset: 0; }
    }

    /* Toast Auto-Dismiss Progress Line */
    .toast-timer-bar {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 2.5px;
      background: currentColor;
      opacity: 0.35;
      transform-origin: left center;
      animation: toastTimerShrink 6s linear forwards;
    }
    .flash-banner:hover .toast-timer-bar,
    .celebration-toast:hover .toast-timer-bar {
      animation-play-state: paused;
    }
    @keyframes toastTimerShrink {
      from { transform: scaleX(1); }
      to { transform: scaleX(0); }
    }

    /* Celebration Verification Toast (Payment / Lunas / Terkirim) */
    .celebration-toast {
      position: fixed;
      right: 22px;
      bottom: 22px;
      z-index: 95;
      width: min(370px, calc(100vw - 32px));
      background: var(--card);
      border: 1px solid var(--border-strong);
      border-radius: 12px;
      padding: 16px 18px;
      box-shadow: 0 18px 40px -12px rgba(36, 34, 42, 0.24);
      overflow: hidden;
      opacity: 1;
      transform: translateY(0) scale(1);
      transition: transform 340ms var(--ease-out), opacity 260ms ease;
    }
    .dark .celebration-toast {
      box-shadow: 0 20px 44px -10px rgba(0, 0, 0, 0.65);
    }
    @starting-style {
      .celebration-toast {
        opacity: 0;
        transform: translateY(16px) scale(0.95);
      }
    }
    #atelier-confetti-canvas {
      position: fixed;
      inset: 0;
      width: 100vw;
      height: 100vh;
      pointer-events: none;
      z-index: 9998;
    }
    @media (hover: hover) and (pointer: fine) {
      .btn-danger:hover:not(:disabled) { filter: brightness(0.95); }
    }
    .btn-danger:active:not(:disabled) { transform: scale(0.97); }
    .btn-danger:disabled { opacity: 0.45; cursor: not-allowed; }

    .btn-icon-input {
      position: absolute;
      right: 2px;
      top: 50%;
      transform: translateY(-50%);
      width: 40px;
      height: 40px;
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
    .btn-icon-input:hover { color: var(--text); background: var(--tint); }

    /* Inputs */
    .form-input {
      width: 100%; min-height: 44px;
      padding: 8px 12px;
      border-radius: 8px;
      border: 1px solid var(--border);
      background: var(--bg);
      color: var(--text);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 0.875rem;
      transition: border-color 160ms ease, box-shadow 160ms ease;
    }
    .form-input:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px var(--accent-soft);
    }
    .form-label {
      display: block; font-size: 0.75rem;
      font-weight: 700; color: var(--muted);
      margin-bottom: 5px;
    }

    /* Tables */
    .tbl { width: 100%; border-collapse: collapse; }
    .tbl th {
      padding: 11px 16px; font-size: 0.7rem;
      font-weight: 700; text-transform: uppercase;
      letter-spacing: 0.06em; color: var(--muted);
      background: var(--tint);
      border-bottom: 1px solid var(--border);
      white-space: nowrap;
      text-align: left;
    }
    .tbl td {
      padding: 13px 16px; font-size: 0.8375rem;
      border-bottom: 1px solid var(--border);
      vertical-align: middle;
    }
    .tbl tbody tr { transition: background-color 140ms ease; }
    .tbl tbody tr:hover { background: var(--tint); }
    .tbl tbody tr.row-selected { background: var(--accent-soft); }
    .tbl tbody tr:last-child td { border-bottom: none; }

    /* Focus visible (WCAG AA keyboard navigation) */
    *:focus-visible {
      outline: 2px solid var(--accent) !important;
      outline-offset: 2px !important;
    }

    /* Skip Link */
    .skip-link {
      position: absolute; top: -48px; left: 16px; z-index: 100;
      background: var(--accent); color: var(--accent-fg);
      padding: 10px 16px; border-radius: 8px; font-weight: 700; font-size: 0.8125rem;
      text-decoration: none;
      transition: top 160ms var(--ease-out);
    }
    .skip-link:focus { top: 12px; }

    /* Nav items & dropdown (Sliding hover highlight indicator) */
    .erp-nav-bar {
      position: relative;
      display: flex;
      align-items: center;
      gap: 4px;
      background: var(--bg);
      padding: 4px;
      border-radius: 10px;
      border: 1px solid var(--border);
    }
    .nav-hover-indicator {
      position: absolute;
      top: 4px;
      left: 0;
      height: calc(100% - 8px);
      border-radius: 7px;
      background: var(--tint);
      border: 1px solid var(--border);
      pointer-events: none;
      opacity: 0;
      z-index: 0;
      transition: transform 280ms var(--ease-out), width 280ms var(--ease-out), opacity 180ms ease;
    }
    .nav-pill {
      position: relative;
      z-index: 1;
      min-height: 40px; padding: 6px 14px;
      border-radius: 7px; font-size: 0.8125rem;
      font-weight: 600; cursor: pointer;
      border: 1px solid transparent;
      text-decoration: none;
      display: inline-flex; align-items: center; gap: 6px;
      white-space: nowrap;
      transition: color 150ms ease, border-color 150ms ease, background-color 150ms ease, transform 150ms var(--ease-out);
    }
    .nav-pill:active { transform: scale(0.97); }
    .nav-pill-active {
      background: var(--card);
      color: var(--accent);
      border-color: var(--border);
      box-shadow: var(--shadow-sm);
    }
    .nav-pill-inactive {
      background: transparent;
      color: var(--muted);
    }
    @media (hover: hover) and (pointer: fine) {
      .nav-pill-inactive:hover { color: var(--text); }
    }

    .nav-dropdown-panel {
      position: absolute;
      top: calc(100% + 8px);
      left: 0;
      min-width: 220px;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 6px;
      box-shadow: var(--shadow-md);
      z-index: 60;
      transform-origin: top left;
    }
    .nav-dropdown-item {
      display: flex; align-items: center; gap: 10px;
      padding: 9px 12px; min-height: 40px;
      border-radius: 7px;
      text-decoration: none;
      color: var(--text); font-size: 0.8125rem; font-weight: 600;
      transition: background-color 140ms ease, color 140ms ease;
    }
    .nav-dropdown-item:hover, .nav-dropdown-item.active {
      background: var(--tint);
      color: var(--accent);
    }

    /* Master sub-tabs */
    .subtab-strip {
      display: inline-flex;
      flex-wrap: wrap;
      gap: 6px;
      padding: 5px;
      background: var(--tint);
      border: 1px solid var(--border);
      border-radius: 10px;
    }
    .subtab-link {
      display: inline-flex; align-items: center; gap: 7px;
      min-height: 40px; padding: 6px 14px;
      border-radius: 7px;
      font-size: 0.8125rem; font-weight: 600;
      text-decoration: none; color: var(--muted);
      transition: background-color 150ms ease, color 150ms ease;
    }
    .subtab-link:hover { color: var(--text); }
    .subtab-link.active {
      background: var(--card);
      color: var(--accent);
      box-shadow: var(--shadow-sm);
    }

    /* Modal overlay & scale-from-0.96 @starting-style entrance (GPU composite only) */
    .modal-overlay {
      position: fixed; inset: 0; z-index: 70;
      background: rgba(15, 13, 20, 0.56);
      backdrop-filter: blur(3px);
      display: flex; align-items: center; justify-content: center;
      padding: 16px;
      opacity: 1;
      transition: opacity 260ms ease;
    }
    @starting-style {
      .modal-overlay { opacity: 0; }
    }
    .modal-box {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 24px;
      width: 100%; max-width: 480px;
      max-height: 90vh; overflow-y: auto;
      position: relative;
      box-shadow: var(--shadow-md);
      transform-origin: center;
      opacity: 1;
      transform: scale(1) translateY(0);
      transition: transform 280ms var(--ease-out), opacity 240ms ease;
    }
    @starting-style {
      .modal-box {
        opacity: 0;
        transform: scale(0.96) translateY(8px);
      }
    }

    /* Flash Toast Banner subtle slide-in */
    .flash-banner {
      opacity: 1;
      transform: translateY(0);
      transition: transform 320ms var(--ease-out), opacity 240ms ease;
    }
    @starting-style {
      .flash-banner {
        opacity: 0;
        transform: translateY(-8px);
      }
    }

    /* Spinner & Reduced Motion */
    @keyframes spin { to { transform: rotate(360deg); } }
    .spin { animation: spin 0.8s linear infinite; display: inline-block; }

    /* Brand ribbon */
    .brand-ribbon {
      height: 3px;
      background: linear-gradient(to right, #6E387A, #AD8EEB, #6E387A);
      flex-shrink: 0;
    }

    /* Pagination */
    .page-link {
      display: inline-flex; align-items: center; justify-content: center;
      min-width: 40px; height: 40px; padding: 0 10px;
      border-radius: 8px; font-size: 0.8125rem; font-weight: 600;
      border: 1px solid var(--border);
      color: var(--text); background: var(--card);
      text-decoration: none;
      transition: background-color 150ms ease, border-color 150ms ease;
    }
    .page-link:hover { background: var(--tint); }
    .page-link.active { background: var(--accent); color: var(--accent-fg); border-color: var(--accent); }
    .page-link.disabled { opacity: 0.4; pointer-events: none; }

    /* Responsive utilities */
    @media (max-width: 1024px) {
      .desktop-only { display: none !important; }
    }
    @media (min-width: 1025px) {
      .mobile-only { display: none !important; }
    }
    @media (max-width: 640px) {
      .main-pad { padding: 16px !important; }
      .header-pad { padding: 0 14px !important; }
      .btn-primary, .btn-outline, .btn-danger { min-height: 44px; }
    }

    /* Reduced Motion */
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        transition-duration: 0.01ms !important;
        animation-duration: 0.01ms !important;
        scroll-behavior: auto !important;
      }
      ::view-transition-old(root),
      ::view-transition-new(root) {
        animation: none !important;
      }
    }

    /* Print */
    @media print {
      .no-print { display: none !important; }
      body { background: #FFFFFF !important; color: #24222A !important; }
    }
  </style>

  @stack('styles')
</head>
<body>

  <a href="#main-content" class="skip-link no-print">Lewati ke Konten Utama</a>

  <!-- Global Submit Progress Line -->
  <div id="erp-submit-bar" class="no-print" aria-hidden="true"></div>

  <!-- Brand Ribbon -->
  <div class="brand-ribbon no-print" aria-hidden="true"></div>

  <!-- Header -->
  <header class="no-print" style="position:sticky;top:0;z-index:40;background:var(--card);border-bottom:1px solid var(--border);">
    <div class="header-pad" style="max-width:1520px;margin:0 auto;padding:0 24px;height:68px;display:flex;align-items:center;justify-content:space-between;gap:12px;">

      <!-- Logo + Brand -->
      <a href="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:12px;text-decoration:none;flex-shrink:0;">
        <div style="width:40px;height:40px;border-radius:50%;background:#FFFFFF;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;padding:2px;">
          <svg width="32" height="32" viewBox="0 0 100 100" fill="none" role="img" aria-label="Logo Orinamia">
            <circle cx="50" cy="50" r="42" stroke="#454547" stroke-width="6.5"/>
            <path d="M50 7 L80 35 L70 50 L58 37 L50 27 L35 42 L41 52 L27 50 L20 35 Z" fill="#F391EC"/>
            <path d="M50 93 L20 65 L30 50 L42 63 L50 73 L65 58 L59 48 L73 50 L80 65 Z" fill="#AD8EEB"/>
            <polygon points="50,43 56,50 50,57 44,50" fill="#AD8EEB"/>
          </svg>
        </div>
        <div>
          <div style="font-size:1.05rem;font-weight:700;letter-spacing:0.12em;line-height:1.1;">
            <span style="color:#C95BC2;">ORI</span><span style="color:#8B65DA;">NAMIA</span>
          </div>
          <div style="font-size:0.6rem;letter-spacing:0.26em;color:var(--muted);font-weight:700;">SIMORIN ERP</div>
        </div>
      </a>

      <!-- Desktop Nav (Sliding Hover Indicator) -->
      <nav class="desktop-only erp-nav-bar" id="erp-desktop-nav" aria-label="Menu Utama">
        <span class="nav-hover-indicator" id="nav-hover-pill" aria-hidden="true"></span>
        <a href="{{ route('dashboard') }}"
           class="nav-pill {{ request()->routeIs('dashboard') ? 'nav-pill-active' : 'nav-pill-inactive' }}">
          <i class="ph ph-squares-four" aria-hidden="true"></i>
          Dashboard
        </a>
        <a href="{{ route('penjualan.index') }}"
           class="nav-pill {{ request()->routeIs('penjualan.*') ? 'nav-pill-active' : 'nav-pill-inactive' }}">
          <i class="ph ph-receipt" aria-hidden="true"></i>
          Penjualan
        </a>
        @can('owner')
        <a href="{{ route('pembelian.index') }}"
           class="nav-pill {{ request()->routeIs('pembelian.*') ? 'nav-pill-active' : 'nav-pill-inactive' }}">
          <i class="ph ph-shopping-bag" aria-hidden="true"></i>
          Pembelian
        </a>
        @endcan

        <!-- Data Master Dropdown Menu (Admin: Pelanggan | Owner: Supplier & Bahan Baku) -->
        <div style="position:relative;" @click.outside="masterOpen = false" @keydown.escape.window="masterOpen = false">
          <button type="button"
                  id="nav-data-master"
                  @click="masterOpen = !masterOpen"
                  :aria-expanded="masterOpen ? 'true' : 'false'"
                  aria-haspopup="menu"
                  class="nav-pill {{ request()->routeIs('master.*') ? 'nav-pill-active' : 'nav-pill-inactive' }}">
            <i class="ph ph-database" aria-hidden="true"></i>
            Data Master
            <i class="ph ph-caret-down" style="font-size:0.75rem;transition:transform 160ms var(--ease-out);" :style="masterOpen ? 'transform:rotate(180deg)' : ''" aria-hidden="true"></i>
          </button>

          <div x-show="masterOpen"
               x-cloak
               x-transition:enter="transition ease-out duration-150"
               x-transition:enter-start="opacity-0 scale-95"
               x-transition:enter-end="opacity-100 scale-100"
               x-transition:leave="transition ease-in duration-100"
               x-transition:leave-start="opacity-100 scale-100"
               x-transition:leave-end="opacity-0 scale-95"
               class="nav-dropdown-panel"
               role="menu"
               aria-label="Submenu Data Master">
            @can('admin')
            <a href="{{ route('master.pelanggan.index') }}"
               class="nav-dropdown-item {{ request()->routeIs('master.pelanggan.*') ? 'active' : '' }}"
               role="menuitem">
              <i class="ph-duotone ph-buildings" style="font-size:1.1rem;color:var(--accent);" aria-hidden="true"></i>
              <div>
                <div>Master Pelanggan</div>
                <div style="font-size:0.7rem;font-weight:400;color:var(--muted);">Instansi, RS &amp; Mitra</div>
              </div>
            </a>
            @endcan
            @can('owner')
            <a href="{{ route('master.supplier.index') }}"
               class="nav-dropdown-item {{ request()->routeIs('master.supplier.*') ? 'active' : '' }}"
               role="menuitem">
              <i class="ph-duotone ph-truck" style="font-size:1.1rem;color:var(--accent);" aria-hidden="true"></i>
              <div>
                <div>Master Supplier</div>
                <div style="font-size:0.7rem;font-weight:400;color:var(--muted);">Pemasok Kain &amp; Aksesoris</div>
              </div>
            </a>
            <a href="{{ route('master.bahan.index') }}"
               class="nav-dropdown-item {{ request()->routeIs('master.bahan.*') ? 'active' : '' }}"
               role="menuitem">
              <i class="ph-duotone ph-swatches" style="font-size:1.1rem;color:var(--accent);" aria-hidden="true"></i>
              <div>
                <div>Katalog Bahan Baku</div>
                <div style="font-size:0.7rem;font-weight:400;color:var(--muted);">Daftar Kain &amp; Harga Acuan</div>
              </div>
            </a>
            @endcan
          </div>
        </div>

        <a href="{{ route('laporan.index') }}"
           class="nav-pill {{ request()->routeIs('laporan.*') ? 'nav-pill-active' : 'nav-pill-inactive' }}">
          <i class="ph ph-chart-line-up" aria-hidden="true"></i>
          Laporan
        </a>

        @can('owner')
        <a href="{{ route('akun.index') }}"
           class="nav-pill {{ request()->routeIs('akun.*') ? 'nav-pill-active' : 'nav-pill-inactive' }}">
          <i class="ph ph-users" aria-hidden="true"></i>
          Akun
        </a>
        @endcan

        <a href="{{ route('home') }}"
           class="nav-pill nav-pill-inactive" title="Halaman Depan Profil PT Cahaya Binar Berlian" target="_blank"
           style="color:var(--accent);border-left:1px dashed var(--border);padding-left:12px;margin-left:2px;">
          <i class="ph ph-globe" aria-hidden="true"></i>
          Web Profil PT
        </a>
      </nav>

      <!-- Right Controls -->
      <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
        <span class="desktop-only" style="font-size:0.75rem;color:var(--muted);padding-right:4px;">
          <strong style="color:var(--text);">{{ auth()->user()->name }}</strong>
          &bull; <span style="text-transform:capitalize;">{{ auth()->user()->role }}</span>
        </span>

        <!-- Theme toggle -->
        <button @click="dark = !dark" type="button" class="btn-outline" id="btn-theme-toggle"
                style="min-height:40px;padding:6px 12px;" title="Ganti tema Terang atau Gelap" aria-label="Ganti tema">
          <i class="ph ph-moon" x-show="!dark" style="font-size:1rem;" aria-hidden="true"></i>
          <i class="ph ph-sun" x-show="dark" x-cloak style="font-size:1rem;" aria-hidden="true"></i>
          <span x-text="dark ? 'Terang' : 'Gelap'" style="font-size:0.75rem;"></span>
        </button>

        <!-- Logout -->
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
          @csrf
          <button type="submit" class="btn-outline" id="btn-logout" style="min-height:40px;padding:6px 12px;font-size:0.75rem;">
            <i class="ph ph-sign-out" style="font-size:0.95rem;" aria-hidden="true"></i>
            <span>Keluar</span>
          </button>
        </form>

        <!-- Mobile menu toggle -->
        <button @click="mobileMenu = !mobileMenu" type="button" class="mobile-only btn-outline"
                style="min-height:44px;min-width:44px;padding:6px 10px;"
                :aria-expanded="mobileMenu ? 'true' : 'false'"
                aria-label="Buka menu navigasi">
          <i :class="mobileMenu ? 'ph ph-x' : 'ph ph-list'" style="font-size:1.2rem;" aria-hidden="true"></i>
        </button>
      </div>
    </div>

    <!-- Mobile nav -->
    <div x-show="mobileMenu" x-cloak x-collapse class="mobile-only" style="background:var(--bg);border-top:1px solid var(--border);padding:14px 16px;">
      <div style="font-size:0.75rem;color:var(--muted);margin-bottom:10px;padding-bottom:8px;border-bottom:1px dashed var(--border);">
        Masuk sebagai <strong style="color:var(--text);">{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->role) }})
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
        <a href="{{ route('dashboard') }}" class="btn-outline" style="justify-content:flex-start;font-size:0.8rem;">
          <i class="ph ph-squares-four" aria-hidden="true"></i> Dashboard
        </a>
        <a href="{{ route('penjualan.index') }}" class="btn-outline" style="justify-content:flex-start;font-size:0.8rem;">
          <i class="ph ph-receipt" aria-hidden="true"></i> Penjualan
        </a>
        @can('owner')
        <a href="{{ route('pembelian.index') }}" class="btn-outline" style="justify-content:flex-start;font-size:0.8rem;">
          <i class="ph ph-shopping-bag" aria-hidden="true"></i> Pembelian
        </a>
        @endcan
        <a href="{{ route('laporan.index') }}" class="btn-outline" style="justify-content:flex-start;font-size:0.8rem;">
          <i class="ph ph-chart-line-up" aria-hidden="true"></i> Laporan
        </a>
        @can('admin')
        <a href="{{ route('master.pelanggan.index') }}" class="btn-outline" style="justify-content:flex-start;font-size:0.8rem;">
          <i class="ph ph-buildings" aria-hidden="true"></i> Pelanggan
        </a>
        @endcan
        @can('owner')
        <a href="{{ route('master.supplier.index') }}" class="btn-outline" style="justify-content:flex-start;font-size:0.8rem;">
          <i class="ph ph-truck" aria-hidden="true"></i> Supplier
        </a>
        <a href="{{ route('master.bahan.index') }}" class="btn-outline" style="justify-content:flex-start;font-size:0.8rem;">
          <i class="ph ph-swatches" aria-hidden="true"></i> Bahan Baku
        </a>
        <a href="{{ route('akun.index') }}" class="btn-outline" style="justify-content:flex-start;font-size:0.8rem;">
          <i class="ph ph-users" aria-hidden="true"></i> Akun
        </a>
        @endcan
        <a href="{{ route('home') }}" class="btn-outline" target="_blank" style="grid-column:span 2;justify-content:center;font-size:0.8rem;color:var(--accent);">
          <i class="ph ph-globe" aria-hidden="true"></i> Web Profil PT Cahaya Binar Berlian
        </a>
      </div>
    </div>
  </header>

  <!-- Flash & Validation Messages (Animated Checkmark Draw & Error Shake) -->
  @if(session('success'))
  <div class="no-print flash-banner" style="max-width:1520px;width:100%;margin:0 auto;padding:16px 24px 0;"
       x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6200)" x-transition>
    <div role="status" style="position:relative;overflow:hidden;background:var(--success-bg);border:1px solid var(--success-border);border-radius:10px;padding:12px 16px;display:flex;align-items:center;justify-content:space-between;gap:12px;color:var(--success);">
      <div style="display:flex;align-items:center;gap:10px;">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" style="flex-shrink:0;" aria-hidden="true">
          <circle class="check-draw-circle" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
          <path class="check-draw-tick" d="M7.5 12.5 L10.5 15.5 L16.5 9" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span style="font-size:0.8375rem;font-weight:600;">{{ session('success') }}</span>
      </div>
      <button type="button" @click="show = false" aria-label="Tutup notifikasi"
              style="background:none;border:none;cursor:pointer;color:var(--success);width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;">
        <i class="ph ph-x" aria-hidden="true"></i>
      </button>
      <div class="toast-timer-bar" aria-hidden="true"></div>
    </div>
  </div>
  @endif

  @if(session('error'))
  <div class="no-print flash-banner erp-error-shake" style="max-width:1520px;width:100%;margin:0 auto;padding:16px 24px 0;"
       x-data="{ show: true }" x-show="show" x-transition>
    <div role="alert" style="background:var(--danger-bg);border:1px solid var(--danger-border);border-radius:10px;padding:12px 16px;display:flex;align-items:center;justify-content:space-between;gap:12px;">
      <div style="display:flex;align-items:center;gap:10px;color:var(--danger);">
        <i class="ph-duotone ph-warning-circle" style="font-size:1.25rem;flex-shrink:0;" aria-hidden="true"></i>
        <span style="font-size:0.8375rem;font-weight:600;">{{ session('error') }}</span>
      </div>
      <button type="button" @click="show = false" aria-label="Tutup pesan kesalahan"
              style="background:none;border:none;cursor:pointer;color:var(--danger);width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;">
        <i class="ph ph-x" aria-hidden="true"></i>
      </button>
    </div>
  </div>
  @endif

  @if($errors->any())
  <div class="no-print flash-banner erp-error-shake" style="max-width:1520px;width:100%;margin:0 auto;padding:16px 24px 0;"
       x-data="{ show: true }" x-show="show" x-transition>
    <div role="alert" style="background:var(--danger-bg);border:1px solid var(--danger-border);border-radius:10px;padding:12px 16px;display:flex;align-items:flex-start;justify-content:space-between;gap:12px;">
      <div style="display:flex;align-items:flex-start;gap:10px;color:var(--danger);">
        <i class="ph-duotone ph-warning-octagon" style="font-size:1.25rem;flex-shrink:0;margin-top:2px;" aria-hidden="true"></i>
        <div style="font-size:0.8375rem;">
          <strong style="display:block;margin-bottom:4px;">Periksa kembali isian formulir:</strong>
          <ul style="padding-left:18px;display:flex;flex-direction:column;gap:2px;">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      </div>
      <button type="button" @click="show = false" aria-label="Tutup daftar kesalahan"
              style="background:none;border:none;cursor:pointer;color:var(--danger);width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;">
        <i class="ph ph-x" aria-hidden="true"></i>
      </button>
    </div>
  </div>
  @endif

  @if(session('celebration'))
  @php $cel = session('celebration'); @endphp
  <div class="no-print celebration-toast"
       id="erp-celebration-toast"
       data-celebration-type="{{ $cel['type'] ?? 'payment' }}"
       x-data="{ open: true }"
       x-show="open"
       x-init="setTimeout(() => open = false, 6000)"
       @keydown.escape.window="open = false"
       role="status"
       aria-live="polite"
       style="color:{{ ($cel['type'] ?? '') === 'terkirim' ? 'var(--info)' : 'var(--success)' }};">
    <div style="display:flex;align-items:flex-start;gap:12px;">
      <div style="width:42px;height:42px;border-radius:10px;background:{{ ($cel['type'] ?? '') === 'terkirim' ? 'var(--info-bg)' : 'var(--success-bg)' }};border:1px solid {{ ($cel['type'] ?? '') === 'terkirim' ? 'var(--info-border)' : 'var(--success-border)' }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <circle class="check-draw-circle" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
          <path class="check-draw-tick" d="M7.5 12.5 L10.5 15.5 L16.5 9" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div style="flex:1;min-width:0;">
        <div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;opacity:0.85;">
          {{ ($cel['type'] ?? '') === 'lunas' ? 'VERIFIKASI LUNAS' : (($cel['type'] ?? '') === 'terkirim' ? 'PENGIRIMAN SELESAI' : 'PEMBAYARAN TERCATAT') }}
        </div>
        <div style="font-size:0.95rem;font-weight:700;color:var(--text);margin-top:2px;">{{ $cel['title'] ?? 'Berhasil' }}</div>
        <div style="font-size:0.78rem;color:var(--muted);margin-top:2px;">{{ $cel['subtitle'] ?? '' }}</div>
      </div>
      <button type="button" @click="open = false" aria-label="Tutup notifikasi perayaan"
              style="background:none;border:none;cursor:pointer;color:var(--muted);width:28px;height:28px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;">
        <i class="ph ph-x" aria-hidden="true"></i>
      </button>
    </div>
    <div class="toast-timer-bar" aria-hidden="true"></div>
  </div>
  @endif

  <!-- Main Content -->
  <main class="main-pad" style="flex:1;max-width:1520px;width:100%;margin:0 auto;padding:24px;" id="main-content">
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="no-print" style="border-top:1px solid var(--border);background:var(--card);padding:16px 24px;">
    <div style="max-width:1520px;margin:0 auto;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;">
      <span style="font-size:0.75rem;color:var(--muted);">
        PT Cahaya Binar Berlian (Orinamia Daily Wear) &bull; Jl. Tongkol Raya No. 20C Perum 1 Karawaci, Tangerang &bull; WA: 0857 1610 7394
      </span>
      <span style="font-size:0.75rem;color:var(--muted);">
        Bank BSI <span class="font-num" style="color:var(--text);font-weight:600;">7273909413</span> a/n PT Cahaya Binar Berlian
      </span>
    </div>
  </footer>

  <!-- ERP Motion Layer (ENERGY 1 / MOTION 1: Fast Composite-Only Entrances, Nav Glide & KPI Roll) -->
  <script>
    window.addEventListener('load', () => {
      const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const hasFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

      // 1. Sliding Hover Indicator on Desktop Top Navbar (GPU transform)
      const navBar = document.getElementById('erp-desktop-nav');
      const hoverPill = document.getElementById('nav-hover-pill');
      if (navBar && hoverPill && hasFinePointer && !reducedMotion) {
        const items = navBar.querySelectorAll(':scope > a.nav-pill, :scope > div > button.nav-pill');
        const moveTo = (el) => {
          const navRect = navBar.getBoundingClientRect();
          const r = el.getBoundingClientRect();
          hoverPill.style.width = `${r.width}px`;
          hoverPill.style.transform = `translateX(${r.left - navRect.left}px)`;
          hoverPill.style.opacity = '1';
        };
        items.forEach((item) => {
          item.addEventListener('pointerenter', () => moveTo(item));
          item.addEventListener('focus', () => moveTo(item));
        });
        navBar.addEventListener('pointerleave', () => {
          hoverPill.style.opacity = '0';
        });
      }

      if (reducedMotion) return;

      // 1b. Tactile Origin-Aware Click Ripple on Interactive Buttons
      document.addEventListener('pointerdown', (e) => {
        const target = e.target.closest('.btn-primary, .btn-outline, .btn-danger');
        if (!target || target.disabled) return;
        const rect = target.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height) * 2.1;
        const ripple = document.createElement('span');
        ripple.className = 'ink-ripple';
        ripple.style.width = `${size}px`;
        ripple.style.height = `${size}px`;
        ripple.style.left = `${e.clientX - rect.left}px`;
        ripple.style.top = `${e.clientY - rect.top}px`;
        target.appendChild(ripple);
        setTimeout(() => ripple.remove(), 560);
      }, { passive: true });

      // 1c. Global Form Submit Interactive Feedback (Top Progress Line + Submit Button Morph)
      const submitBar = document.getElementById('erp-submit-bar');
      document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        if (method === 'GET') return;

        if (submitBar && typeof gsap !== 'undefined') {
          gsap.killTweensOf(submitBar);
          gsap.fromTo(submitBar,
            { scaleX: 0, opacity: 1 },
            { scaleX: 0.86, duration: 1.4, ease: 'power2.out' }
          );
        }

        const btn = e.submitter || form.querySelector('button[type="submit"]');
        if (btn && !btn.dataset.submitting) {
          btn.dataset.submitting = '1';
          const icon = btn.querySelector('i.ph, i.ph-duotone');
          if (icon && !icon.classList.contains('ph-spinner-gap')) {
            icon.className = 'ph ph-spinner-gap spin';
          }
          if (typeof gsap !== 'undefined') {
            gsap.fromTo(btn, { scale: 0.96 }, { scale: 1, duration: 0.28, ease: 'power2.out', clearProps: 'transform' });
          }
        }
      });

      // 1d. Error Toast Validation Shake
      const errBanners = document.querySelectorAll('.erp-error-shake');
      if (errBanners.length > 0 && typeof gsap !== 'undefined') {
        gsap.fromTo(errBanners,
          { x: -6 },
          { x: 0, duration: 0.42, ease: 'elastic.out(1.2, 0.35)', clearProps: 'transform' }
        );
      }

      // 1e. Celebration Silk Ribbon Burst + Status Highlight when Order Paid / LUNAS / TERKIRIM
      const celToast = document.querySelector('#erp-celebration-toast');
      if (celToast) {
        const celType = celToast.getAttribute('data-celebration-type');

        if (typeof gsap !== 'undefined') {
          const statusBadge = document.querySelector('#order-status-badge');
          const paidCard = document.querySelector('#order-paid-card');
          if (statusBadge) {
            gsap.fromTo(statusBadge,
              { scale: 0.84, opacity: 0.6 },
              { scale: 1, opacity: 1, duration: 0.62, delay: 0.25, ease: 'back.out(2.2)', clearProps: 'transform' }
            );
          }
          if (paidCard) {
            gsap.fromTo(paidCard,
              { scale: 0.97 },
              { scale: 1, duration: 0.52, delay: 0.2, ease: 'power3.out', clearProps: 'transform' }
            );
          }
        }

        if (celType === 'lunas' || celType === 'terkirim') {
          const canvas = document.createElement('canvas');
          canvas.id = 'atelier-confetti-canvas';
          document.body.appendChild(canvas);
          const ctx = canvas.getContext('2d');
          const dpr = Math.min(window.devicePixelRatio || 1, 2);
          const w = window.innerWidth;
          const h = window.innerHeight;
          canvas.width = w * dpr;
          canvas.height = h * dpr;
          ctx.scale(dpr, dpr);

          const palette = celType === 'terkirim'
            ? ['#1D4ED8', '#60A5FA', '#6E387A', '#AD8EEB']
            : ['#047857', '#34D399', '#6E387A', '#CFA8F5', '#D97706'];

          const particles = Array.from({ length: 34 }, () => {
            const angle = -Math.PI / 2 + (Math.random() - 0.5) * 1.35;
            const speed = 5.5 + Math.random() * 7.5;
            return {
              x: w - 120 + (Math.random() - 0.5) * 120,
              y: h - 70,
              vx: Math.cos(angle) * speed - 2.2,
              vy: Math.sin(angle) * speed - 2.5,
              rot: Math.random() * Math.PI * 2,
              vr: (Math.random() - 0.5) * 0.22,
              rw: 5 + Math.random() * 5,
              rh: 3 + Math.random() * 3,
              color: palette[Math.floor(Math.random() * palette.length)],
              life: 1
            };
          });

          const startTs = performance.now();
          function drawBurst(ts) {
            const elapsed = ts - startTs;
            ctx.clearRect(0, 0, w, h);
            let alive = false;
            particles.forEach((p) => {
              p.x += p.vx;
              p.y += p.vy;
              p.vy += 0.22;
              p.vx *= 0.99;
              p.rot += p.vr;
              p.life = Math.max(0, 1 - elapsed / 1450);
              if (p.life > 0) {
                alive = true;
                ctx.save();
                ctx.globalAlpha = p.life;
                ctx.translate(p.x, p.y);
                ctx.rotate(p.rot);
                ctx.fillStyle = p.color;
                ctx.fillRect(-p.rw / 2, -p.rh / 2, p.rw, p.rh);
                ctx.restore();
              }
            });
            if (alive && elapsed < 1500) {
              requestAnimationFrame(drawBurst);
            } else {
              canvas.remove();
            }
          }
          requestAnimationFrame(drawBurst);
        }
      }

      // 2. GSAP Fast Composite-Only Workspace Choreography (< 300ms, never blocks clicks, clears props)
      if (typeof gsap !== 'undefined') {
        const main = document.getElementById('main-content');
        if (main) {
          const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

          const headerBlock = main.querySelector('h1')?.closest('div');
          if (headerBlock) {
            tl.from(headerBlock, {
              y: 14,
              opacity: 0,
              duration: 0.45,
              clearProps: 'transform,opacity'
            }, 0);
          }

          // Animate first 6 .panel surfaces smoothly without affecting sticky positioning after finish
          const panels = Array.from(main.querySelectorAll('.panel')).slice(0, 6);
          if (panels.length > 0) {
            tl.from(panels, {
              y: 16,
              opacity: 0,
              duration: 0.50,
              stagger: 0.075,
              clearProps: 'transform,opacity'
            }, 0.08);
          }

          // Animate only first 10 visible table rows gracefully
          const rows = Array.from(main.querySelectorAll('.tbl tbody tr')).slice(0, 10);
          if (rows.length > 0) {
            tl.from(rows, {
              y: 12,
              opacity: 0,
              duration: 0.40,
              stagger: 0.042,
              clearProps: 'transform,opacity'
            }, 0.16);
          }

          // Dashboard Cash Collection Ratio Bar GPU scaleX draw (optional, present on /dashboard)
          const progressFill = main.querySelector('#kpi-progress-fill');
          if (progressFill) {
            tl.from(progressFill, {
              scaleX: 0,
              duration: 0.85,
              ease: 'power3.out',
              clearProps: 'transform'
            }, 0.18);
          }
        }
      }

      // 3. Anime.js KPI Numeric Interpolation (starts at 82% so KPIs never flash Rp 0)
      if (typeof anime !== 'undefined') {
        document.querySelectorAll('.anim-kpi-counter').forEach((counter) => {
          const targetVal = parseInt(counter.getAttribute('data-val'), 10) || 0;
          if (targetVal <= 0) return;
          const startVal = Math.round(targetVal * 0.82);
          const state = { val: startVal };
          anime({
            targets: state,
            val: targetVal,
            duration: 760,
            easing: 'easeOutExpo',
            update: () => {
              const current = Math.round(state.val);
              counter.textContent = targetVal >= 1000 ? current.toLocaleString('id-ID') : String(current);
            }
          });
        });
      }
    });
  </script>

  @stack('scripts')
</body>
</html>
