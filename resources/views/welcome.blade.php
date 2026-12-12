<!DOCTYPE html>
<html lang="id" x-data="{
        dark: localStorage.getItem('orinamia-theme') === 'dark',
        mobileMenu: false,
        activeCat: 'medis',
        selectedColor: 'toska',
        calcQty: 50,
        calcType: 125000,
        calcFabric: 'toyobo',
        calcDp: 50,
        dispUnit: 125000,
        dispTotal: 6250000,
        dispDp: 3125000,
        dispLn: 3125000,
        calcFabrics: {
          toyobo: { label: 'Toyobo Fodu Grade A (Katun Medis 210 GSM)', delta: 0, note: 'Lolos autoklaf 121°C, standar OKA dan tenaga medis' },
          drill:  { label: 'American Drill 1919 Super (225 GSM)', delta: 10000, note: 'Serat rapat, tidak menerawang, standar PDH dan kantor' },
          ripstop:{ label: 'Ripstop Heavy Grid 240 GSM + Scotchlite', delta: 25000, note: 'Anyaman kotak tahan sobek mekanis, standar lapangan K3' }
        },
        get calcUnitPrice() {
          return this.calcType + (this.calcFabrics[this.calcFabric]?.delta || 0);
        },
        get calcTotal() {
          return this.calcQty * this.calcUnitPrice;
        },
        get calcDpAmount() {
          return Math.round(this.calcTotal * (this.calcDp / 100));
        },
        get calcLnAmount() {
          return Math.max(0, this.calcTotal - this.calcDpAmount);
        },
        syncCalcNumbers() {
          const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
          if (reduced || typeof anime === 'undefined') {
            this.dispUnit = this.calcUnitPrice;
            this.dispTotal = this.calcTotal;
            this.dispDp = this.calcDpAmount;
            this.dispLn = this.calcLnAmount;
            return;
          }
          anime.remove(this);
          anime({
            targets: this,
            dispUnit: this.calcUnitPrice,
            dispTotal: this.calcTotal,
            dispDp: this.calcDpAmount,
            dispLn: this.calcLnAmount,
            round: 1,
            duration: 260,
            easing: 'easeOutExpo'
          });
        }
      }"
      x-init="
        $watch('dark', v => { document.documentElement.classList.toggle('dark', v); localStorage.setItem('orinamia-theme', v ? 'dark' : 'light'); });
        $watch('calcQty', () => syncCalcNumbers());
        $watch('calcType', () => syncCalcNumbers());
        $watch('calcFabric', () => syncCalcNumbers());
        $watch('calcDp', () => syncCalcNumbers());
      "
      :class="{ 'dark': dark }">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PT Cahaya Binar Berlian | ORINAMIA Atelier Konveksi &amp; Busana Medis</title>
  <meta name="description" content="Rumah jahit dan konveksi seragam medis OKA, kemeja PDH/PDL, serta pakaian kerja institusi berbadan hukum resmi AHU & NIB oleh PT Cahaya Binar Berlian sejak 2015 di Karawaci, Tangerang.">
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
  <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
  <meta name="theme-color" content="#6E387A">

  <!-- Prevent theme flash & preloader reduced-motion check BEFORE first paint -->
  <script>
    if (localStorage.getItem('orinamia-theme') === 'dark') {
      document.documentElement.classList.add('dark');
    }
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      document.documentElement.classList.add('rm-skip-preloader');
    }
  </script>

  <!-- Typography: Newsreader (Editorial Display) + Plus Jakarta Sans (UI/Body) + JetBrains Mono (Specs/Tabular Data) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400;1,6..72,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Phosphor Icons (Unified Icon Set) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/duotone/style.css">

  <!-- Alpine.js & Collapse Plugin -->
  <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <!-- Motion Stack (GSAP 3 + ScrollTrigger + Anime.js, Native Scroll Velocity Engine) -->
  <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    /* =========================================================================
       DESIGN SYSTEM: MEJA POLA ATELIER (PT CAHAYA BINAR BERLIAN)
       6 strict semantic roles, single radius grammar, zero ambient glow slop
       ========================================================================= */
    :root {
      --ground:       #F9F8FA;
      --surface:      #FFFFFF;
      --surface-alt:  #F2EEF6;
      --ink:          #1D1A22;
      --muted:        #5B5468;
      --line:         #DFDAE7;
      --line-strong:  #C4BBD3;
      --accent:       #6E387A;
      --accent-h:     #54285E;
      --accent-fg:    #FFFFFF;
      --accent-soft:  rgba(110, 56, 122, 0.08);
      --ok:           #047857;
      --ok-soft:      #ECFDF5;
      --warn:         #B91C1C;
      --warn-soft:    #FEF2F2;
      --ease-fabric:  cubic-bezier(0.22, 1, 0.36, 1);
      --container:    1220px;
      --gutter:       clamp(20px, 3vw, 32px);
    }

    .dark {
      --ground:       #111015;
      --surface:      #191720;
      --surface-alt:  #221F2B;
      --ink:          #F3F1F6;
      --muted:        #ADA6BA;
      --line:         #2E2A3A;
      --line-strong:  #464057;
      --accent:       #D2AEF7;
      --accent-h:     #E3CBFA;
      --accent-fg:    #111015;
      --accent-soft:  rgba(210, 174, 247, 0.12);
      --ok:           #6EE7B7;
      --ok-soft:      rgba(16, 185, 129, 0.12);
      --warn:         #FCA5A5;
      --warn-soft:    rgba(239, 68, 68, 0.12);
    }

    html {
      scroll-behavior: smooth;
      scroll-padding-top: 88px;
    }
    [id] { scroll-margin-top: 88px; }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: var(--ground);
      color: var(--ink);
      line-height: 1.6;
      overflow-x: clip;
      -webkit-font-smoothing: antialiased;
      transition: background-color 220ms ease, color 220ms ease;
    }

    ::selection {
      background: var(--accent);
      color: var(--accent-fg);
    }

    .font-editorial { font-family: 'Newsreader', Georgia, serif; }
    .font-num {
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      font-variant-numeric: tabular-nums lining-nums;
      letter-spacing: -0.01em;
      white-space: nowrap;
    }

    [x-cloak] { display: none !important; }
    *:focus-visible { outline: 2px solid var(--accent) !important; outline-offset: 2px !important; }

    .skip-link {
      position: absolute;
      left: -9999px;
      top: 12px;
      z-index: 10000;
      padding: 10px 16px;
      background: var(--accent);
      color: var(--accent-fg);
      font-weight: 700;
      font-size: 0.85rem;
      border-radius: 6px;
      text-decoration: none;
    }
    .skip-link:focus { left: 16px; }

    .wrap {
      max-width: var(--container);
      margin: 0 auto;
      padding-inline: var(--gutter);
    }

    /* Architectural Surface & Tags (Flat, crisp 1px seam lines, zero pill bloat) */
    .draft-frame {
      background: var(--surface);
      border: 1px solid var(--line);
      border-radius: 8px;
      transition: border-color 180ms ease;
    }
    .spec-tag {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 3px 8px;
      border-radius: 4px;
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 0.03em;
      background: var(--surface-alt);
      color: var(--muted);
      border: 1px solid var(--line);
    }
    .spec-index {
      font-family: 'JetBrains Mono', monospace;
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--accent);
    }

    /* Buttons (Unified 6px radius, arrow travel on fine pointer, 0.97 press) */
    .btn-primary {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      min-height: 46px;
      padding: 10px 22px;
      background: var(--accent);
      color: var(--accent-fg);
      font-family: inherit;
      font-weight: 600;
      font-size: 0.875rem;
      border-radius: 6px;
      text-decoration: none;
      border: 1px solid var(--accent);
      cursor: pointer;
      transition: background-color 160ms ease, border-color 160ms ease, transform 160ms var(--ease-fabric);
    }
    @media (hover: hover) and (pointer: fine) {
      .btn-primary:hover {
        background: var(--accent-h);
        border-color: var(--accent-h);
      }
      .btn-primary:hover .btn-arrow { transform: translateX(4px); }
    }
    .btn-primary:active { transform: scale(0.97); }

    .btn-outline {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      min-height: 46px;
      padding: 10px 20px;
      background: transparent;
      color: var(--ink);
      font-family: inherit;
      font-weight: 600;
      font-size: 0.875rem;
      border-radius: 6px;
      text-decoration: none;
      border: 1px solid var(--line-strong);
      cursor: pointer;
      transition: background-color 160ms ease, border-color 160ms ease, color 160ms ease, transform 160ms var(--ease-fabric);
    }
    @media (hover: hover) and (pointer: fine) {
      .btn-outline:hover {
        background: var(--surface-alt);
        border-color: var(--accent);
      }
      .btn-outline:hover .btn-arrow { transform: translateX(4px); }
    }
    .btn-outline:active { transform: scale(0.97); }
    .btn-arrow { transition: transform 220ms var(--ease-fabric); }

    /* Clipped Inner Text Roll for Primary CTAs */
    .roll-text {
      display: inline-grid;
      overflow: clip;
      line-height: 1.2;
    }
    .roll-text > span {
      grid-area: 1 / 1;
      transition: transform 360ms var(--ease-fabric);
    }
    .roll-text > span + span {
      transform: translateY(115%);
    }
    @media (hover: hover) and (pointer: fine) {
      .btn-primary:hover .roll-text > span:first-child,
      .btn-primary:focus-visible .roll-text > span:first-child {
        transform: translateY(-115%);
      }
      .btn-primary:hover .roll-text > span + span,
      .btn-primary:focus-visible .roll-text > span + span {
        transform: translateY(0);
      }
    }

    /* Tailoring Section Seam Hairline Reveal */
    .slice-section {
      position: relative;
    }
    .slice-seam-line {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 1.5px;
      background: linear-gradient(90deg, var(--accent) 0%, var(--line-strong) 45%, transparent 100%);
      transform-origin: left center;
      pointer-events: none;
      z-index: 2;
    }

    /* Editorial Line Reveal Mask */
    .line-mask {
      display: block;
      overflow: hidden;
      padding-bottom: 0.08em;
      margin-bottom: -0.08em;
    }
    .line-inner {
      display: block;
      will-change: transform;
    }

    /* Sliding Tab Indicator */
    .seg-group {
      position: relative;
      display: inline-flex;
      flex-wrap: wrap;
      gap: 4px;
      padding: 4px;
      background: var(--surface-alt);
      border: 1px solid var(--line);
      border-radius: 6px;
    }
    .seg-indicator {
      position: absolute;
      top: 4px;
      left: 0;
      height: calc(100% - 8px);
      background: var(--surface);
      border: 1px solid var(--line-strong);
      border-radius: 4px;
      pointer-events: none;
      z-index: 0;
      transition: transform 240ms var(--ease-fabric), width 240ms var(--ease-fabric);
    }
    .seg-btn {
      position: relative;
      z-index: 1;
    }

    /* Garment Crossfade Fabric Settle (Emil Kowalski blur bridge) */
    .garment-stage-svg {
      transition: transform 220ms var(--ease-fabric), filter 180ms ease, opacity 180ms ease;
    }
    .garment-stage-svg.is-swapping {
      transform: scale(0.985);
      filter: blur(1.4px);
      opacity: 0.84;
    }

    /* Nav Underline Draw (Awwwards micro-interaction) */
    .nav-draw {
      text-decoration: none;
      color: var(--muted);
      font-size: 0.85rem;
      font-weight: 500;
      padding-block: 4px;
      background: linear-gradient(var(--accent) 0 0) left bottom / 0% 1.5px no-repeat;
      transition: color 180ms ease, background-size 320ms var(--ease-fabric);
    }
    @media (hover: hover) and (pointer: fine) {
      .nav-draw:hover {
        color: var(--ink);
        background-size: 100% 1.5px;
      }
    }
    .nav-draw:focus-visible {
      color: var(--ink);
      background-size: 100% 1.5px;
    }

    /* Header & Chainstitch Scroll Seam */
    .site-header {
      position: sticky;
      top: 0;
      z-index: 50;
      background: var(--ground);
      border-bottom: 1px solid var(--line);
    }
    .header-chainstitch-track {
      position: absolute;
      bottom: -1px;
      left: 0;
      right: 0;
      height: 2px;
      background: transparent;
      pointer-events: none;
    }
    .header-chainstitch-fill {
      height: 100%;
      background: var(--accent);
      transition: width 80ms linear;
    }

    @media (min-width: 960px) {
      .desktop-menu { display: flex !important; }
      .mobile-btn { display: none !important; }
    }
    @media (max-width: 959px) {
      .desktop-menu { display: none !important; }
      .mobile-btn { display: inline-flex !important; }
    }

    /* Quiet Atelier Datum Strip */
    .datum-strip {
      border-bottom: 1px solid var(--line);
      background: var(--surface);
      padding-block: 9px;
      font-size: 0.74rem;
      color: var(--muted);
    }

    /* Hero Split Frame (Asymmetric 12-col architectural composition, fits cleanly above fold) */
    .hero-grid {
      display: grid;
      grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
      gap: clamp(28px, 4.5vw, 56px);
      align-items: center;
    }
    @media (max-width: 960px) {
      .hero-grid { grid-template-columns: 1fr; align-items: start; }
    }
    .hero-display {
      font-family: 'Newsreader', Georgia, serif;
      font-size: clamp(2.2rem, 1.2rem + 3.2vw, 3.85rem);
      line-height: 1.04;
      font-weight: 500;
      letter-spacing: -0.03em;
      color: var(--ink);
      text-wrap: balance;
      margin-left: -0.03em;
    }
    .ledger-row {
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 12px;
      align-items: baseline;
      padding: 14px 0;
      border-top: 1px solid var(--line);
    }
    .ledger-row:last-child { border-bottom: 1px solid var(--line); }

    /* Quiet Typographic Marquee (GSAP Velocity Driven on Desktop, CSS Fallback) */
    .marquee-strip {
      overflow: hidden;
      white-space: nowrap;
      background: var(--surface-alt);
      border-top: 1px solid var(--line);
      border-bottom: 1px solid var(--line);
      padding: 13px 0;
    }
    .marquee-track {
      display: inline-flex;
      will-change: transform;
    }
    .marquee-content {
      display: inline-flex;
      align-items: center;
      gap: 28px;
      padding-right: 28px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 0.74rem;
      font-weight: 500;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--muted);
    }
    .marquee-sep { color: var(--line-strong); }

    /* Tab & Preset Buttons */
    .seg-btn {
      min-height: 38px;
      padding: 7px 14px;
      border-radius: 4px;
      font-family: inherit;
      font-size: 0.8rem;
      font-weight: 600;
      border: 1px solid transparent;
      background: transparent;
      color: var(--muted);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: color 150ms ease, transform 150ms var(--ease-fabric);
    }
    .seg-btn:active { transform: scale(0.97); }
    @media (hover: hover) and (pointer: fine) {
      .seg-btn:hover:not(.active) { color: var(--ink); }
    }
    .seg-btn.active {
      color: var(--accent);
    }

    .preset-btn {
      min-height: 36px;
      padding: 6px 12px;
      border-radius: 4px;
      font-family: inherit;
      font-size: 0.78rem;
      font-weight: 600;
      border: 1px solid var(--line);
      background: var(--surface);
      color: var(--muted);
      cursor: pointer;
      transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
    }
    @media (hover: hover) and (pointer: fine) {
      .preset-btn:hover { color: var(--ink); border-color: var(--line-strong); }
    }
    .preset-btn.active {
      background: var(--accent-soft);
      color: var(--accent);
      border-color: var(--accent);
    }

    /* Signature Interactive X-Ray Seam Slicer */
    .slicer-stage {
      position: relative;
      height: 610px;
      border-radius: 8px;
      overflow: hidden;
      border: 1px solid var(--line-strong);
      background: var(--surface);
      user-select: none;
      touch-action: pan-y;
    }
    @media (max-width: 820px) {
      .slicer-stage { height: 840px; }
    }
    .slicer-layer {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      padding: 32px 36px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      pointer-events: none;
    }
    @media (max-width: 640px) {
      .slicer-layer { padding: 20px 16px; }
    }
    .slicer-base { background: var(--surface-alt); color: var(--ink); }
    .slicer-overlay {
      background: var(--surface);
      color: var(--ink);
      z-index: 5;
      border-right: 1px solid var(--accent);
    }
    .slicer-handle {
      position: absolute;
      top: 0;
      bottom: 0;
      width: 2px;
      transform: translateX(-50%);
      background: var(--accent);
      z-index: 20;
      pointer-events: none;
    }
    .slicer-grip {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      padding: 8px 14px;
      border-radius: 6px;
      background: var(--ink);
      color: var(--ground);
      border: 1px solid var(--accent);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 0.72rem;
      font-weight: 700;
      cursor: ew-resize;
      white-space: nowrap;
      transition: transform 150ms var(--ease-fabric);
    }
    .slicer-range-input {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      cursor: ew-resize;
      z-index: 25;
      margin: 0;
    }

    /* Hotspot Ruled Strip (No boxy cards) */
    .hotspot-strip {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      border: 1px solid var(--line);
      border-radius: 8px;
      overflow: hidden;
      margin-top: 20px;
      background: var(--surface);
    }
    @media (max-width: 900px) {
      .hotspot-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 560px) {
      .hotspot-strip { grid-template-columns: 1fr; }
    }
    .hotspot-cell {
      padding: 20px;
      text-align: left;
      background: transparent;
      border: none;
      border-right: 1px solid var(--line);
      border-bottom: 1px solid var(--line);
      cursor: pointer;
      color: inherit;
      font-family: inherit;
      transition: background-color 160ms ease;
    }
    .hotspot-cell:last-child { border-right: none; }
    @media (hover: hover) and (pointer: fine) {
      .hotspot-cell:hover { background: var(--surface-alt); }
    }

    /* Archive Index Table */
    .archive-table {
      width: 100%;
      border-top: 1px solid var(--line-strong);
      border-bottom: 1px solid var(--line-strong);
      background: var(--surface);
    }
    .archive-header {
      display: grid;
      grid-template-columns: 54px 2.2fr 1.6fr 1.6fr 1.1fr 110px;
      padding: 13px 18px;
      border-bottom: 1px solid var(--line);
      font-family: 'JetBrains Mono', monospace;
      font-size: 0.68rem;
      font-weight: 600;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--muted);
    }
    .archive-row {
      display: grid;
      grid-template-columns: 54px 2.2fr 1.6fr 1.6fr 1.1fr 110px;
      align-items: center;
      padding: 18px 18px;
      border-bottom: 1px solid var(--line);
      color: var(--ink);
      cursor: pointer;
      transition: background-color 150ms ease;
    }
    .archive-row:last-child { border-bottom: none; }
    @media (hover: hover) and (pointer: fine) {
      .archive-row:hover { background: var(--surface-alt); }
      .archive-row:hover .archive-arrow { transform: translateX(4px); }
    }
    @media (max-width: 960px) {
      .archive-header, .archive-row { grid-template-columns: 44px 1.8fr 1.2fr 92px; }
      .archive-hide-tablet { display: none !important; }
    }
    @media (max-width: 640px) {
      .archive-header, .archive-row { grid-template-columns: 36px 1fr 82px; }
      .archive-hide-mobile { display: none !important; }
    }

    /* Flat Crisp Cursor Preview Card (GSAP quickTo lerped + velocity tilt) */
    .cursor-preview-card {
      position: fixed;
      top: 0;
      left: 0;
      pointer-events: none;
      z-index: 9000;
      width: 300px;
      padding: 16px 18px;
      border-radius: 8px;
      background: var(--surface);
      border: 1px solid var(--line-strong);
      box-shadow: 0 18px 36px -14px rgba(17, 16, 21, 0.24);
      opacity: 0;
      visibility: hidden;
      will-change: transform, opacity;
    }
    .dark .cursor-preview-card {
      box-shadow: 0 20px 44px -14px rgba(0, 0, 0, 0.72);
    }

    /* Slide-over Dossier Drawer */
    .dossier-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(17, 16, 21, 0.56);
      z-index: 10000;
      display: flex;
      justify-content: flex-end;
    }
    .dossier-panel {
      width: 100%;
      max-width: 600px;
      height: 100vh;
      background: var(--surface);
      border-left: 1px solid var(--line-strong);
      overflow-y: auto;
      padding: 32px;
      display: flex;
      flex-direction: column;
      gap: 22px;
    }
    @media (max-width: 640px) { .dossier-panel { padding: 22px 18px; } }

    /* Swatch Buttons (Fabric Dye Chips) */
    .swatch-btn {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 2px solid transparent;
      cursor: pointer;
      transition: transform 160ms var(--ease-fabric), border-color 160ms ease;
    }
    @media (hover: hover) and (pointer: fine) {
      .swatch-btn:hover { transform: scale(1.12); }
    }
    .swatch-btn.active {
      border-color: var(--ink);
      box-shadow: 0 0 0 2px var(--surface), 0 0 0 4px var(--accent);
    }

    /* Swiss Hairline Client Matrix (Zero identical SaaS cards) */
    .client-matrix {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      border-top: 1px solid var(--line);
      border-left: 1px solid var(--line);
      background: var(--surface);
    }
    @media (max-width: 900px) {
      .client-matrix { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 480px) {
      .client-matrix { grid-template-columns: 1fr; }
    }
    .client-cell {
      padding: 24px 20px;
      border-right: 1px solid var(--line);
      border-bottom: 1px solid var(--line);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 10px;
      transition: background-color 160ms ease;
    }
    @media (hover: hover) and (pointer: fine) {
      .client-cell:hover { background: var(--surface-alt); }
    }

    /* Horizontal Process Timeline Strip */
    .process-strip {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      border-top: 1px solid var(--line-strong);
      border-bottom: 1px solid var(--line-strong);
    }
    @media (max-width: 900px) {
      .process-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 560px) {
      .process-strip { grid-template-columns: 1fr; }
    }
    .process-step {
      padding: 28px 24px;
      border-right: 1px solid var(--line);
    }
    .process-step:last-child { border-right: none; }
    @media (max-width: 900px) {
      .process-step { border-bottom: 1px solid var(--line); }
    }

    /* Editorial Ruled Accordion (Fabric Specs & FAQ) */
    .faq-grid {
      display: grid;
      grid-template-columns: minmax(0, 4fr) minmax(0, 8fr);
      gap: clamp(28px, 5vw, 60px);
      align-items: start;
    }
    @media (max-width: 860px) {
      .faq-grid { grid-template-columns: 1fr; }
    }
    .ruled-list {
      border-top: 1px solid var(--line-strong);
    }
    .ruled-item {
      border-bottom: 1px solid var(--line);
    }
    .ruled-trigger {
      width: 100%;
      padding: 20px 0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      background: transparent;
      border: none;
      cursor: pointer;
      color: var(--ink);
      font-family: inherit;
      font-size: 1rem;
      font-weight: 600;
      text-align: left;
    }
    @media (hover: hover) and (pointer: fine) {
      .ruled-trigger:hover { color: var(--accent); }
    }

    /* =========================================================================
       SENI MENJAHIT PRELOADER (Immediate Paint at 0ms, Zero White Flash)
       ========================================================================= */
    .rm-skip-preloader #atelier-preloader { display: none !important; }
    #atelier-preloader {
      position: fixed;
      inset: 0;
      z-index: 99999;
      background: #111015;
      color: #F3F1F6;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: clamp(20px, 4vw, 40px);
      user-select: none;
      transform: translateY(0);
    }
    #atelier-preloader.preloader-exit {
      transform: translateY(-100%);
      transition: transform 680ms cubic-bezier(0.77, 0, 0.175, 1);
      pointer-events: none;
    }
    #atelier-preloader.preloader-done {
      display: none !important;
    }
    .preloader-grid {
      position: absolute;
      inset: 0;
      background-image:
        repeating-linear-gradient(0deg, rgba(255,255,255,0.03) 0, rgba(255,255,255,0.03) 1px, transparent 1px, transparent 48px),
        repeating-linear-gradient(90deg, rgba(255,255,255,0.03) 0, rgba(255,255,255,0.03) 1px, transparent 1px, transparent 48px);
      pointer-events: none;
    }
    .preloader-skip-btn {
      background: transparent;
      border: 1px solid rgba(243, 241, 246, 0.25);
      color: #F3F1F6;
      min-height: 40px;
      padding: 6px 14px;
      border-radius: 6px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 0.72rem;
      font-weight: 600;
      cursor: pointer;
      transition: border-color 160ms ease, background-color 160ms ease;
    }
    .preloader-skip-btn:hover {
      border-color: #D2AEF7;
      background: rgba(210, 174, 247, 0.1);
    }

    /* =========================================================================
       SENI MENJAHIT VERTICAL BASTING RAIL (Quiet Dressmaker Ruler)
       ========================================================================= */
    .atelier-seam-rail {
      position: fixed;
      right: 16px;
      top: 120px;
      bottom: 80px;
      width: 24px;
      z-index: 40;
      pointer-events: none;
      display: none;
    }
    @media (min-width: 1180px) {
      .atelier-seam-rail { display: block; }
    }
    .seam-thread-track {
      position: absolute;
      left: 12px;
      top: 0;
      bottom: 0;
      width: 1px;
      background: repeating-linear-gradient(to bottom, var(--line-strong) 0, var(--line-strong) 4px, transparent 4px, transparent 8px);
    }
    .seam-thread-stitched {
      position: absolute;
      left: 0;
      top: 0;
      width: 1.5px;
      background: var(--accent);
      transition: height 90ms linear;
    }
    .floating-seam-needle {
      position: absolute;
      left: 12px;
      pointer-events: auto;
      transition: top 100ms linear, transform 180ms var(--ease-fabric);
    }
    .needle-depth-readout {
      position: absolute;
      right: 26px;
      top: 50%;
      transform: translateY(-50%);
      background: var(--surface);
      border: 1px solid var(--line-strong);
      padding: 3px 7px;
      border-radius: 4px;
      font-size: 0.64rem;
      font-weight: 600;
      white-space: nowrap;
      color: var(--ink);
      opacity: 0;
      transition: opacity 150ms ease;
    }
    @media (hover: hover) and (pointer: fine) {
      .floating-seam-needle:hover .needle-depth-readout { opacity: 1; }
    }

    /* Reduced Motion Compliance */
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        transition-duration: 0.01ms !important;
        animation-duration: 0.01ms !important;
        scroll-behavior: auto !important;
      }
      .roll-text > span { transform: none !important; }
      .roll-text > span + span { visibility: hidden; }
      .marquee-track { transform: none !important; }
      .atelier-seam-rail { display: none !important; }
    }
  </style>
</head>
<body x-data="globalLandingTracker()" x-init="initTracker()">

  <a href="#konten-utama" class="skip-link">Lewati ke Konten Utama</a>

  <!-- SENI MENJAHIT CURTAIN PRELOADER (Paints Immediately at 0ms, Zero White Flash, Runs Every Reload) -->
  <div id="atelier-preloader"
       role="dialog"
       aria-modal="true"
       aria-label="Pembuka Atelier Orinamia">
    <div class="preloader-grid" aria-hidden="true"></div>

    <div style="display:flex;align-items:center;justify-content:space-between;position:relative;z-index:2;flex-wrap:wrap;gap:12px;">
      <span class="font-num" style="font-size:0.72rem;letter-spacing:0.14em;text-transform:uppercase;color:#ADA6BA;">
        PT CAHAYA BINAR BERLIAN / ATELIER ORINAMIA
      </span>
      <span class="font-num" id="preloader-clock" style="font-size:0.72rem;color:#ADA6BA;">
        ISO 4915 / 08:00:00 WIB
      </span>
    </div>

    <div style="position:relative;z-index:2;max-width:560px;margin:0 auto;width:100%;text-align:center;">
      <div style="max-width:400px;margin:0 auto 14px;">
        <svg viewBox="0 0 400 100" fill="none" style="width:100%;height:auto;overflow:visible;" role="img" aria-label="Animasi Jarum dan Benang Menjahit">
          <path d="M20 52 Q110 20, 200 52 T380 52" stroke="rgba(243,241,246,0.16)" stroke-width="1.5" stroke-dasharray="4 6"/>
          <path id="preloader-thread" d="M20 52 Q110 20, 200 52 T380 52" stroke="#D2AEF7" stroke-width="2.2" stroke-linecap="round" stroke-dasharray="400" stroke-dashoffset="400"/>
          <g id="preloader-needle" transform="translate(20, 52) rotate(-14)">
            <path d="M0 -20 L2.5 -7 L1 16 L0 22 L-1 16 L-2.5 -7 Z" fill="#F3F1F6"/>
            <ellipse cx="0" cy="-12" rx="0.7" ry="2.2" fill="#111015"/>
            <path d="M0 -12 Q5 -19, 10 -14" stroke="#D2AEF7" stroke-width="1.2" stroke-linecap="round"/>
          </g>
        </svg>
      </div>

      <div style="display:flex;align-items:baseline;justify-content:center;gap:4px;line-height:1;margin-bottom:10px;">
        <span class="font-num" id="preloader-pct" style="font-size:clamp(3rem, 7vw, 5.2rem);font-weight:600;letter-spacing:-0.04em;color:#F3F1F6;">00</span>
        <span class="font-editorial" style="font-style:italic;font-size:clamp(1.6rem, 3.5vw, 2.5rem);color:#D2AEF7;">%</span>
      </div>

      <div id="preloader-phase" style="font-size:0.85rem;color:#ADA6BA;min-height:24px;margin-bottom:20px;">
        Membentang pola ergonomis busana medis &amp; kerja...
      </div>

      <div style="width:100%;height:2px;background:rgba(243,241,246,0.14);overflow:hidden;margin-bottom:8px;">
        <div id="preloader-bar" style="height:100%;width:0%;background:#D2AEF7;"></div>
      </div>
      <div class="font-num" style="display:flex;justify-content:space-between;font-size:0.64rem;color:#867E96;letter-spacing:0.06em;">
        <span>00 CM</span>
        <span>25 CM</span>
        <span>50 CM</span>
        <span>75 CM</span>
        <span>100 CM</span>
      </div>
    </div>

    <div style="display:flex;align-items:center;justify-content:space-between;position:relative;z-index:2;flex-wrap:wrap;gap:12px;">
      <button type="button" id="preloader-skip" class="preloader-skip-btn">
        LEWATI INTRO &rarr;
      </button>
      <span class="font-num" style="font-size:0.7rem;color:#867E96;letter-spacing:0.08em;">
        KARAWACI, TANGERANG / EST. 2015
      </span>
    </div>
  </div>
  <script>
    (function () {
      const overlay = document.getElementById('atelier-preloader');
      if (!overlay) return;

      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        overlay.classList.add('preloader-done');
        window.__orinamiaCurtainLifted = true;
        return;
      }

      window.__orinamiaCurtainLifted = false;
      const thread = document.getElementById('preloader-thread');
      const needle = document.getElementById('preloader-needle');
      const pctEl = document.getElementById('preloader-pct');
      const phaseEl = document.getElementById('preloader-phase');
      const barEl = document.getElementById('preloader-bar');
      const clockEl = document.getElementById('preloader-clock');
      const skipBtn = document.getElementById('preloader-skip');

      const now = new Date();
      const wib = new Date(now.getTime() + (7 * 3600000) + (now.getTimezoneOffset() * 60000));
      if (clockEl) {
        clockEl.textContent = 'ISO 4915 / ' + [wib.getHours(), wib.getMinutes(), wib.getSeconds()]
          .map((n) => String(n).padStart(2, '0')).join(':') + ' WIB';
      }

      let done = false;
      let rafId = null;

      function liftCurtain(fast) {
        if (done) return;
        done = true;
        if (rafId) cancelAnimationFrame(rafId);
        if (thread) thread.setAttribute('stroke-dashoffset', '0');
        if (pctEl) pctEl.textContent = '100';
        if (barEl) barEl.style.width = '100%';
        overlay.classList.add('preloader-exit');
        window.__orinamiaCurtainLifted = true;
        window.dispatchEvent(new CustomEvent('orinamia:curtain-lift'));
        setTimeout(() => overlay.classList.add('preloader-done'), fast ? 320 : 700);
      }

      skipBtn?.addEventListener('click', () => liftCurtain(true));

      const startTime = performance.now();
      const duration = 1150;

      function tick(ts) {
        if (done) return;
        const p = Math.min(100, ((ts - startTime) / duration) * 100);
        if (thread) thread.setAttribute('stroke-dashoffset', String(400 - (p * 4)));
        if (needle) {
          const nx = 20 + (p * 3.6);
          const ny = 52 - Math.sin((p / 100) * Math.PI * 2) * 20;
          const nrot = -14 + Math.sin((p / 100) * Math.PI * 4) * 16;
          needle.setAttribute('transform', `translate(${nx.toFixed(1)}, ${ny.toFixed(1)}) rotate(${nrot.toFixed(1)})`);
        }
        if (pctEl) pctEl.textContent = String(Math.round(p)).padStart(2, '0');
        if (barEl) barEl.style.width = p.toFixed(1) + '%';
        if (phaseEl) {
          if (p < 36) phaseEl.textContent = 'Membentang pola ergonomis busana medis & kerja...';
          else if (p < 74) phaseEl.textContent = 'Mengkalibrasi kerapatan 12 sampai 14 SPI (ISO 4915)...';
          else phaseEl.textContent = 'Membuka lembar atelier PT Cahaya Binar Berlian.';
        }

        if (p < 100) {
          rafId = requestAnimationFrame(tick);
        } else {
          setTimeout(() => liftCurtain(false), 120);
        }
      }

      rafId = requestAnimationFrame(tick);
    })();
  </script>

  @auth
  <!-- Active Session Notice Bar (Zero glowing dots) -->
  <div style="background:var(--surface-alt);border-bottom:1px solid var(--line);padding:8px 0;font-size:0.8rem;">
    <div class="wrap" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
      <div style="display:flex;align-items:center;gap:8px;color:var(--muted);">
        <i class="ph ph-user-check" style="color:var(--accent);font-size:1rem;" aria-hidden="true"></i>
        <span>
          Sesi aktif: <strong style="color:var(--ink);">{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->role) }})
        </span>
      </div>
      <a href="{{ route('dashboard') }}" class="btn-primary" style="min-height:36px;padding:6px 14px;font-size:0.76rem;">
        Buka Dashboard SIMORIN
        <i class="ph ph-arrow-right btn-arrow" aria-hidden="true"></i>
      </a>
    </div>
  </div>
  @endauth

  <!-- SITE HEADER -->
  <header class="site-header">
    <div class="wrap" style="height:72px;display:flex;align-items:center;justify-content:space-between;gap:16px;">
      <!-- Brand Identity -->
      <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:12px;text-decoration:none;flex-shrink:0;">
        <div style="width:40px;height:40px;border-radius:50%;background:#FFFFFF;border:1px solid var(--line);display:flex;align-items:center;justify-content:center;padding:2px;">
          <svg width="32" height="32" viewBox="0 0 100 100" fill="none" role="img" aria-label="Logo Orinamia Daily Wear">
            <circle cx="50" cy="50" r="42" stroke="#454547" stroke-width="6.5"/>
            <path d="M50 7 L80 35 L70 50 L58 37 L50 27 L35 42 L41 52 L27 50 L20 35 Z" fill="#F391EC"/>
            <path d="M50 93 L20 65 L30 50 L42 63 L50 73 L65 58 L59 48 L73 50 L80 65 Z" fill="#AD8EEB"/>
            <polygon points="50,43 56,50 50,57 44,50" fill="#AD8EEB"/>
          </svg>
        </div>
        <div>
          <div style="font-size:1.08rem;font-weight:700;letter-spacing:0.14em;line-height:1.1;color:var(--ink);">
            ORINAMIA
          </div>
          <div style="font-size:0.62rem;letter-spacing:0.2em;color:var(--muted);font-weight:600;margin-top:2px;">
            PT CAHAYA BINAR BERLIAN
          </div>
        </div>
      </a>

      <!-- Desktop Navigation (Awwwards Underline Draw) -->
      <nav class="desktop-menu" style="display:none;align-items:center;gap:24px;" aria-label="Navigasi Utama">
        <a href="#slicing" class="nav-draw">Rekayasa Mutu</a>
        <a href="#tentang" class="nav-draw">Profil PT</a>
        <a href="#layanan" class="nav-draw">Arsip Karya</a>
        <a href="#medis" class="nav-draw">Seragam OKA</a>
        <a href="#klien" class="nav-draw">Klien</a>
        <a href="#kalkulator" class="nav-draw">Estimasi Biaya</a>
        <a href="#legalitas" class="nav-draw">Legalitas</a>
      </nav>

      <!-- Actions -->
      <div style="display:flex;align-items:center;gap:10px;">
        <button @click="dark = !dark" type="button" class="btn-outline" style="padding:0;min-height:44px;width:44px;" title="Ganti tema Terang atau Gelap" aria-label="Ganti tema">
          <i class="ph ph-moon" x-show="!dark" style="font-size:1.05rem;" aria-hidden="true"></i>
          <i class="ph ph-sun" x-show="dark" x-cloak style="font-size:1.05rem;" aria-hidden="true"></i>
        </button>

        @auth
          <a href="{{ route('dashboard') }}" class="btn-primary" style="min-height:44px;padding:8px 16px;">
            <i class="ph ph-squares-four" aria-hidden="true"></i>
            <span>Meja Kerja</span>
          </a>
        @else
          <a href="{{ route('login') }}" class="btn-primary" style="min-height:44px;padding:8px 16px;">
            <i class="ph ph-sign-in" aria-hidden="true"></i>
            <span>Portal SIMORIN</span>
          </a>
        @endauth

        <button @click="mobileMenu = !mobileMenu" type="button" class="btn-outline mobile-btn" style="padding:0;min-height:44px;width:44px;display:none;" :aria-expanded="mobileMenu ? 'true' : 'false'" aria-label="Buka menu navigasi">
          <i :class="mobileMenu ? 'ph ph-x' : 'ph ph-list'" style="font-size:1.2rem;" aria-hidden="true"></i>
        </button>
      </div>
    </div>

    <!-- Tailor's Chainstitch Scroll Progress -->
    <div class="header-chainstitch-track" aria-hidden="true">
      <div class="header-chainstitch-fill" :style="'width: ' + scrollPercent + '%'"></div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-show="mobileMenu" x-cloak x-collapse style="border-top:1px solid var(--line);padding:18px var(--gutter);background:var(--surface);">
      <div style="display:flex;flex-direction:column;gap:4px;">
        <a href="#slicing" @click="mobileMenu = false" style="padding:11px 0;border-bottom:1px solid var(--line);text-decoration:none;color:var(--ink);font-weight:600;">Rekayasa Mutu Jahitan</a>
        <a href="#tentang" @click="mobileMenu = false" style="padding:11px 0;border-bottom:1px solid var(--line);text-decoration:none;color:var(--ink);font-weight:600;">Profil PT Cahaya Binar Berlian</a>
        <a href="#layanan" @click="mobileMenu = false" style="padding:11px 0;border-bottom:1px solid var(--line);text-decoration:none;color:var(--ink);font-weight:600;">Arsip Karya &amp; Katalog</a>
        <a href="#medis" @click="mobileMenu = false" style="padding:11px 0;border-bottom:1px solid var(--line);text-decoration:none;color:var(--ink);font-weight:600;">Seragam Medis OKA (13 Warna)</a>
        <a href="#klien" @click="mobileMenu = false" style="padding:11px 0;border-bottom:1px solid var(--line);text-decoration:none;color:var(--ink);font-weight:600;">Daftar Klien &amp; Mitra</a>
        <a href="#kalkulator" @click="mobileMenu = false" style="padding:11px 0;border-bottom:1px solid var(--line);text-decoration:none;color:var(--ink);font-weight:600;">Simulasi Estimasi Biaya</a>
        <a href="#faq" @click="mobileMenu = false" style="padding:11px 0;border-bottom:1px solid var(--line);text-decoration:none;color:var(--ink);font-weight:600;">FAQ Pengadaan</a>
        <a href="#legalitas" @click="mobileMenu = false" style="padding:11px 0;text-decoration:none;color:var(--ink);font-weight:600;">Legalitas &amp; Rekening PT</a>
        <a href="https://wa.me/6285716107394" target="_blank" class="btn-primary" style="margin-top:12px;">
          <i class="ph ph-whatsapp-logo" aria-hidden="true"></i>
          Konsultasi WhatsApp (0857 1610 7394)
        </a>
      </div>
    </div>
  </header>

  <!-- ARCHITECTURAL ATELIER DATUM STRIP (Zero status dots) -->
  <div class="datum-strip">
    <div class="wrap" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
      <div class="font-num" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
        <span style="color:var(--ink);font-weight:600;">KARAWACI, TANGERANG</span>
        <span style="color:var(--line-strong);">/</span>
        <span style="color:var(--accent);font-weight:600;" x-text="liveTime || '08:00:00 WIB'">08:00:00 WIB</span>
        <span style="color:var(--line-strong);">/</span>
        <span>SENIN S.D. SABTU 08.00 - 17.00 WIB</span>
      </div>
      <div class="font-num archive-hide-mobile" style="display:flex;align-items:center;gap:12px;">
        <span>SK AHU-0202685.AH.01.30.2024</span>
        <span style="color:var(--line-strong);">/</span>
        <span>NIB 2104240036065</span>
        <span style="color:var(--line-strong);">/</span>
        <a href="#arsip" style="color:var(--accent);text-decoration:none;font-weight:700;">ARSIP JAHITAN &darr;</a>
      </div>
    </div>
  </div>

  <main id="konten-utama">

    <!-- =======================================================================
         SECTION 01: HERO (AWWWARDS ASYMMETRIC SPLIT-FRAME)
         Zero gradient blob, zero pill eyebrow, zero shimmer text, instant truth
         ======================================================================= -->
    <section style="padding:clamp(36px, 4.5vw, 64px) 0 clamp(44px, 5.5vw, 72px);border-bottom:1px solid var(--line);">
      <div class="wrap">
        <div class="hero-grid">

          <!-- Left Column: Editorial Display Statement -->
          <div>
            <p class="spec-index" style="margin-bottom:20px;">
              PT CAHAYA BINAR BERLIAN / EST. AGUSTUS 2015
            </p>

            <h1 class="hero-display" id="hero-headline" style="margin-bottom:26px;">
              <span class="line-mask"><span class="line-inner">Konveksi seragam medis,</span></span>
              <span class="line-mask"><span class="line-inner">rumah jahit atelier, dan</span></span>
              <span class="line-mask"><span class="line-inner">busana kerja institusi.</span></span>
            </h1>

            <p class="hero-support" style="font-size:clamp(1rem, 1.3vw, 1.125rem);color:var(--muted);max-width:58ch;line-height:1.68;margin-bottom:34px;">
              Produksi baju OKA kamar bedah, kemeja dinas PDH/PDL, hingga safety lapangan K3. Dikerjakan langsung di workshop Karawaci dengan legalitas badan hukum PT dan jadwal termin yang terukur.
            </p>

            <div class="hero-actions" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
              <a href="https://wa.me/6285716107394?text=Halo%20Orinamia,%20saya%20ingin%20konsultasi%20pembuatan%20seragam"
                 target="_blank" class="btn-primary">
                <i class="ph ph-whatsapp-logo" style="font-size:1.15rem;" aria-hidden="true"></i>
                <span class="roll-text">
                  <span>Ajukan Penawaran &amp; Sampel</span>
                  <span aria-hidden="true">Ajukan Penawaran &amp; Sampel</span>
                </span>
                <i class="ph ph-arrow-right btn-arrow" aria-hidden="true"></i>
              </a>
              <a href="#kalkulator" class="btn-outline">
                <span>Hitung Estimasi Biaya</span>
                <i class="ph ph-arrow-down btn-arrow" aria-hidden="true"></i>
              </a>
            </div>
          </div>

          <!-- Right Column: Architectural Atelier Specification Ledger -->
          <aside class="hero-ledger" aria-label="Ringkasan Kapasitas dan Legalitas Atelier" style="border:1px solid var(--line-strong);border-radius:8px;background:var(--surface);padding:24px 26px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
              <span class="font-num" style="font-size:0.72rem;font-weight:700;letter-spacing:0.1em;color:var(--muted);text-transform:uppercase;">
                LEMBAR SPESIFIKASI ATELIER
              </span>
              <span class="font-num" style="font-size:0.72rem;font-weight:700;color:var(--accent);">
                MTO / ISO 4915
              </span>
            </div>

            <div class="ledger-row">
              <div>
                <div style="font-size:0.78rem;color:var(--muted);">Pengalaman Rumah Jahit</div>
                <div style="font-size:0.74rem;color:var(--muted);">Berdiri sejak Agustus 2015</div>
              </div>
              <div class="font-num" style="font-size:1.35rem;font-weight:700;color:var(--ink);">10+ Tahun</div>
            </div>

            <div class="ledger-row">
              <div>
                <div style="font-size:0.78rem;color:var(--muted);">Kapasitas Produksi Bulanan</div>
                <div style="font-size:0.74rem;color:var(--muted);">Minimum order mulai 10 pcs</div>
              </div>
              <div class="font-num" style="font-size:1.35rem;font-weight:700;color:var(--ink);">10.000+ Pcs</div>
            </div>

            <div class="ledger-row">
              <div>
                <div style="font-size:0.78rem;color:var(--muted);">Palet Seragam Medis OKA</div>
                <div style="font-size:0.74rem;color:var(--muted);">Katun Toyobo Fodu 210 GSM</div>
              </div>
              <div class="font-num" style="font-size:1.35rem;font-weight:700;color:var(--accent);">13 Warna</div>
            </div>

            <div class="ledger-row">
              <div>
                <div style="font-size:0.78rem;color:var(--muted);">Status Badan Hukum</div>
                <div class="font-num" style="font-size:0.72rem;color:var(--muted);">NIB 2104240036065</div>
              </div>
              <div class="font-num" style="font-size:0.95rem;font-weight:700;color:var(--ok);">AHU RI 2024</div>
            </div>

            <div style="margin-top:16px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;font-size:0.76rem;color:var(--muted);">
              <span>Workshop: Perum 1 Karawaci, Tangerang</span>
              <a href="#slicing" style="color:var(--accent);font-weight:700;text-decoration:none;">Bedah Jahitan &rarr;</a>
            </div>
          </aside>

        </div>
      </div>
    </section>

    <!-- QUIET ARCHITECTURAL TICKER (GSAP Velocity Marquee) -->
    <div class="marquee-strip" id="atelier-marquee" aria-label="Standar Produksi PT Cahaya Binar Berlian">
      <div class="marquee-track" id="atelier-marquee-track">
        <div class="marquee-content">
          <span>12 SAMPAI 14 SPI ISO 4915</span>
          <span class="marquee-sep">/</span>
          <span>DOUBLE BAR-TACK 42 TUSUKAN</span>
          <span class="marquee-sep">/</span>
          <span>TOYOBO FODU GRADE A AUTOKLAF 121°C</span>
          <span class="marquee-sep">/</span>
          <span>13 PALET WARNA OKA MEDIS</span>
          <span class="marquee-sep">/</span>
          <span>PT CAHAYA BINAR BERLIAN AHU 2024</span>
          <span class="marquee-sep">/</span>
          <span>WORKSHOP KARAWACI KOTA TANGERANG</span>
          <span class="marquee-sep">/</span>
        </div>
        <div class="marquee-content" aria-hidden="true">
          <span>12 SAMPAI 14 SPI ISO 4915</span>
          <span class="marquee-sep">/</span>
          <span>DOUBLE BAR-TACK 42 TUSUKAN</span>
          <span class="marquee-sep">/</span>
          <span>TOYOBO FODU GRADE A AUTOKLAF 121°C</span>
          <span class="marquee-sep">/</span>
          <span>13 PALET WARNA OKA MEDIS</span>
          <span class="marquee-sep">/</span>
          <span>PT CAHAYA BINAR BERLIAN AHU 2024</span>
          <span class="marquee-sep">/</span>
          <span>WORKSHOP KARAWACI KOTA TANGERANG</span>
          <span class="marquee-sep">/</span>
        </div>
      </div>
    </div>

    <!-- =======================================================================
         SECTION 02: SIGNATURE INTERACTIVE DRAFTING STAGE (#slicing)
         ======================================================================= -->
    <section id="slicing" class="slice-section" style="padding:clamp(68px, 8vw, 108px) 0;border-bottom:1px solid var(--line);" x-data="interactiveSlicer()" x-init="initSlicer()">
      <div class="slice-seam-line" aria-hidden="true"></div>
      <div class="wrap">
        <div class="slice-header" style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:24px;margin-bottom:28px;">
          <div style="max-width:640px;">
            <p class="spec-index" style="margin-bottom:10px;">01 / BEDAH REKAYASA MUTU</p>
            <h2 class="font-editorial reveal-heading" style="font-size:clamp(1.9rem, 3.3vw, 2.85rem);font-weight:500;line-height:1.12;letter-spacing:-0.025em;color:var(--ink);margin-bottom:12px;">
              Komparasi Presisi Jahitan Atelier melawan Konveksi Pasaran
            </h2>
            <p style="color:var(--muted);font-size:0.95rem;max-width:58ch;">
              Geser pembatas inspeksi untuk membandingkan kerapatan benang, pengunci sudut saku, serta struktur serat kain berdasarkan standar jahitan ISO 4915.
            </p>
          </div>

          <div class="seg-group" role="tablist" aria-label="Mode Inspeksi Mutu"
               x-data="slidingTabs()" x-init="sync($refs.tabSlicer)">
            <div class="seg-indicator" :style="indicatorStyle" aria-hidden="true"></div>
            <button type="button" x-ref="tabSlicer" role="tab" :aria-selected="slicingSubTab === 'slicer'" class="seg-btn" :class="{ 'active': slicingSubTab === 'slicer' }" @click="slicingSubTab = 'slicer'; sync($el)">
              <i class="ph ph-sliders-horizontal" aria-hidden="true"></i>
              Komparasi Jahitan
            </button>
            <button type="button" x-ref="tabMacro" role="tab" :aria-selected="slicingSubTab === 'macro'" class="seg-btn" :class="{ 'active': slicingSubTab === 'macro' }" @click="slicingSubTab = 'macro'; sync($el)">
              <i class="ph ph-microscope" aria-hidden="true"></i>
              Serat 10x
            </button>
            <button type="button" x-ref="tabIso" role="tab" :aria-selected="slicingSubTab === 'iso'" class="seg-btn" :class="{ 'active': slicingSubTab === 'iso' }" @click="slicingSubTab = 'iso'; sync($el)">
              <i class="ph ph-ruler" aria-hidden="true"></i>
              ISO 4915
            </button>
          </div>
        </div>

        <!-- TAB 1: X-RAY COMPARISON SLIDER -->
        <div x-show="slicingSubTab === 'slicer'">
          <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;justify-content:flex-end;">
            <button type="button" class="preset-btn" :class="{ 'active': activePreset === '50' }" @click="setPreset(50, '50')">50 : 50</button>
            <button type="button" class="preset-btn" :class="{ 'active': activePreset === '100-atelier' }" @click="setPreset(100, '100-atelier')">100% Atelier Orinamia</button>
            <button type="button" class="preset-btn" :class="{ 'active': activePreset === '0-pasaran' }" @click="setPreset(0, '0-pasaran')">100% Pasaran</button>
            <button type="button" class="preset-btn" :class="{ 'active': activePreset === 'bartack' }" @click="setPreset(75, 'bartack')">Fokus Bar-Tack</button>
            <button type="button" class="preset-btn" :class="{ 'active': activePreset === 'seam' }" @click="setPreset(30, 'seam')">Fokus Jahitan Rantai</button>
          </div>

          <div class="slicer-stage"
               id="slicer-canvas"
               @mousemove="onMouseMove($event)"
               @touchmove="onTouchMove($event)"
               @mousedown="isDragging = true"
               @mouseup="isDragging = false"
               @mouseleave="isDragging = false">

            <!-- BASE LAYER: KONVEKSI PASARAN -->
            <div class="slicer-layer slicer-base">
              <div style="display:flex;justify-content:flex-end;">
                <div style="text-align:right;max-width:380px;">
                  <span class="spec-tag" style="color:var(--warn);background:var(--warn-soft);border-color:rgba(185,28,28,0.25);margin-bottom:8px;">
                    STANDAR PASARAN MASSAL
                  </span>
                  <div style="font-size:1.1rem;font-weight:700;color:var(--ink);margin-bottom:4px;">Pengerjaan Kuantitas Cepat</div>
                  <p style="font-size:0.82rem;color:var(--muted);">Kerapatan benang renggang tanpa pengunci beban di titik sudut saku.</p>
                </div>
              </div>

              <div style="width:100%;height:154px;position:relative;margin:12px 0;border-radius:6px;background:var(--surface);border:1px dashed rgba(185,28,28,0.35);overflow:hidden;display:flex;align-items:center;">
                <svg width="100%" height="100%" viewBox="0 0 900 150" fill="none" preserveAspectRatio="xMidYMid meet">
                  <path d="M 50 25 L 850 25 L 850 125 L 50 125 Z" fill="rgba(185,28,28,0.03)" stroke="rgba(185,28,28,0.18)" stroke-width="1"/>
                  <path d="M 450 35 L 750 35 L 750 115 L 450 115 Z" fill="rgba(185,28,28,0.04)" stroke="rgba(185,28,28,0.35)" stroke-width="1.5"/>
                  <path d="M 460 48 Q 535 50, 610 47 T 740 49" stroke="#DC2626" stroke-width="2.2" stroke-dasharray="14 10" stroke-linecap="round"/>
                  <path d="M 740 49 L 740 105" stroke="#DC2626" stroke-width="2.2" stroke-dasharray="14 10" stroke-linecap="round"/>
                  <path d="M 460 48 L 460 105" stroke="#DC2626" stroke-width="2.2" stroke-dasharray="14 10" stroke-linecap="round"/>
                  <path d="M 450 35 Q 435 45, 430 70 T 425 85" stroke="#DC2626" stroke-width="1.4" stroke-linecap="round" opacity="0.75"/>
                  <circle cx="450" cy="35" r="9" stroke="#DC2626" stroke-width="1.4" stroke-dasharray="3 3" fill="rgba(220,38,38,0.12)"/>
                  <text x="480" y="28" fill="#DC2626" font-size="11" font-family="'JetBrains Mono', monospace" font-weight="700">8 SPI / JAHITAN RENGGANG</text>
                  <text x="245" y="60" fill="#DC2626" font-size="10.5" font-family="'JetBrains Mono', monospace" font-weight="700">TITIK ROBEK (TANPA BAR-TACK)</text>
                  <text x="545" y="92" fill="var(--muted)" font-size="10" font-family="'JetBrains Mono', monospace">Toleransi Margin: +/- 3.5 mm</text>
                  <text x="545" y="106" fill="#DC2626" font-size="10" font-family="'JetBrains Mono', monospace" font-weight="600">Beban Tarik Saku: &lt; 800 gram</text>
                </svg>
              </div>

              <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(210px, 1fr));gap:10px;margin-top:auto;max-width:560px;margin-left:auto;">
                <div style="padding:12px 14px;background:var(--surface);border-radius:6px;border:1px solid var(--line);">
                  <div style="font-size:0.76rem;font-weight:700;color:var(--warn);">8 SPI (Stitch Per Inch)</div>
                  <div style="font-size:0.75rem;color:var(--muted);margin-top:2px;">Jahitan renggang, benang cepat terurai saat dicuci mesin.</div>
                </div>
                <div style="padding:12px 14px;background:var(--surface);border-radius:6px;border:1px solid var(--line);">
                  <div style="font-size:0.76rem;font-weight:700;color:var(--warn);">Tanpa Bar-Tack</div>
                  <div style="font-size:0.75rem;color:var(--muted);margin-top:2px;">Sudut saku robek saat menahan stetoskop atau gawai medis.</div>
                </div>
                <div style="padding:12px 14px;background:var(--surface);border-radius:6px;border:1px solid var(--line);">
                  <div style="font-size:0.76rem;font-weight:700;color:var(--warn);">Poliester Campuran</div>
                  <div style="font-size:0.75rem;color:var(--muted);margin-top:2px;">Panas dan menyusut saat melewati sterilisasi autoklaf.</div>
                </div>
                <div style="padding:12px 14px;background:var(--surface);border-radius:6px;border:1px solid var(--line);">
                  <div style="font-size:0.76rem;font-weight:700;color:var(--warn);">Kerah Tanpa Fusi</div>
                  <div style="font-size:0.75rem;color:var(--muted);margin-top:2px;">Mudah lemas dan bergelembung setelah disetrika panas.</div>
                </div>
              </div>
            </div>

            <!-- OVERLAY LAYER: STANDAR ATELIER ORINAMIA -->
            <div class="slicer-layer slicer-overlay" :style="'clip-path: polygon(0 0, ' + split + '% 0, ' + split + '% 100%, 0 100%)'">
              <div style="display:flex;justify-content:flex-start;">
                <div style="text-align:left;max-width:400px;">
                  <span class="spec-tag" style="color:var(--ok);background:var(--ok-soft);border-color:rgba(4,120,87,0.25);margin-bottom:8px;">
                    STANDAR ATELIER ORINAMIA
                  </span>
                  <div style="font-size:1.1rem;font-weight:700;color:var(--ink);margin-bottom:4px;">Presisi Rumah Jahit ISO 4915</div>
                  <p style="font-size:0.82rem;color:var(--muted);">Kerapatan benang tinggi dengan pengunci 42 tusukan di setiap sudut beban.</p>
                </div>
              </div>

              <div style="width:100%;height:154px;position:relative;margin:12px 0;border-radius:6px;background:var(--surface-alt);border:1px solid var(--line-strong);overflow:hidden;display:flex;align-items:center;">
                <svg width="100%" height="100%" viewBox="0 0 900 150" fill="none" preserveAspectRatio="xMidYMid meet">
                  <path d="M 50 25 L 850 25 L 850 125 L 50 125 Z" fill="rgba(110,56,122,0.04)" stroke="rgba(110,56,122,0.22)" stroke-width="1"/>
                  <path d="M 450 35 L 750 35 L 750 115 L 450 115 Z" fill="rgba(4,120,87,0.05)" stroke="rgba(4,120,87,0.4)" stroke-width="1.5"/>
                  <path id="slicer-atelier-stitch" d="M 458 46 L 742 46 L 742 108 M 458 46 L 458 108" stroke="#047857" stroke-width="2" stroke-dasharray="5 3" stroke-linecap="round"/>
                  <path d="M 462 50 L 738 50 L 738 104 M 462 50 L 462 104" stroke="#6E387A" stroke-width="1.6" stroke-dasharray="5 3" stroke-linecap="round"/>
                  <rect x="441" y="28" width="18" height="14" rx="2" fill="rgba(4,120,87,0.25)" stroke="#047857" stroke-width="2"/>
                  <rect x="741" y="28" width="18" height="14" rx="2" fill="rgba(4,120,87,0.25)" stroke="#047857" stroke-width="2"/>
                  <text x="480" y="28" fill="#047857" font-size="11" font-family="'JetBrains Mono', monospace" font-weight="700">14 SPI TRIPLE CHAINSTITCH (ISO 4915)</text>
                  <text x="190" y="56" fill="#047857" font-size="10.5" font-family="'JetBrains Mono', monospace" font-weight="700">DOUBLE BAR-TACK 42 TUSUKAN</text>
                  <text x="545" y="92" fill="var(--muted)" font-size="10" font-family="'JetBrains Mono', monospace">Toleransi Margin: +/- 0.5 mm</text>
                  <text x="545" y="106" fill="#047857" font-size="10" font-family="'JetBrains Mono', monospace" font-weight="700">Beban Tarik Saku: &gt; 2.5 kg</text>
                </svg>
              </div>

              <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(210px, 1fr));gap:10px;margin-top:auto;max-width:560px;">
                <div style="padding:12px 14px;background:var(--surface-alt);border-radius:6px;border:1px solid var(--line);">
                  <div style="font-size:0.76rem;font-weight:700;color:var(--ok);">12 sampai 14 SPI Presisi</div>
                  <div style="font-size:0.75rem;color:var(--muted);margin-top:2px;">Benang core-spun tahan tarikan dan cuci mesin rumah sakit.</div>
                </div>
                <div style="padding:12px 14px;background:var(--surface-alt);border-radius:6px;border:1px solid var(--line);">
                  <div style="font-size:0.76rem;font-weight:700;color:var(--ok);">Double Bar-Tack 42 Tusukan</div>
                  <div style="font-size:0.75rem;color:var(--muted);margin-top:2px;">Kunci sudut saku mesin komputer menahan beban &gt; 2.5 kg.</div>
                </div>
                <div style="padding:12px 14px;background:var(--surface-alt);border-radius:6px;border:1px solid var(--line);">
                  <div style="font-size:0.76rem;font-weight:700;color:var(--ok);">Katun Toyobo Fodu 210 GSM</div>
                  <div style="font-size:0.75rem;color:var(--muted);margin-top:2px;">Adem dipakai shift panjang dan lolos sterilisasi autoklaf 121°C.</div>
                </div>
                <div style="padding:12px 14px;background:var(--surface-alt);border-radius:6px;border:1px solid var(--line);">
                  <div style="font-size:0.76rem;font-weight:700;color:var(--ok);">Interlining Fusi Jerman</div>
                  <div style="font-size:0.75rem;color:var(--muted);margin-top:2px;">Kerah tegak simetris dan tidak melepuh terkena setrika panas.</div>
                </div>
              </div>
            </div>

            <!-- VERTICAL HANDLE -->
            <div class="slicer-handle" :style="'left: ' + split + '%'">
              <div class="slicer-grip">
                <i class="ph ph-caret-left" aria-hidden="true"></i>
                <span x-text="Math.round(split) + '%'">50%</span>
                <i class="ph ph-caret-right" aria-hidden="true"></i>
              </div>
            </div>

            <input type="range" min="0" max="100" step="1" x-model.number="split" @input="activePreset = 'custom'" class="slicer-range-input" aria-label="Slider Komparasi Mutu Jahitan">
          </div>

          <!-- Architectural Ruled Hotspot Strip -->
          <div class="hotspot-strip">
            <button type="button" class="hotspot-cell" @click="setPreset(60, 'kerah')">
              <div class="font-num" style="font-size:0.72rem;color:var(--accent);font-weight:700;margin-bottom:6px;">01 / KERAH</div>
              <div style="font-weight:700;font-size:0.9rem;color:var(--ink);margin-bottom:4px;">Interlining Fusi Jerman</div>
              <p style="font-size:0.78rem;color:var(--muted);line-height:1.55;">Pengeras fusible impor, tidak bergelembung pada suhu setrika tinggi.</p>
            </button>
            <button type="button" class="hotspot-cell" @click="setPreset(75, 'bartack')">
              <div class="font-num" style="font-size:0.72rem;color:var(--accent);font-weight:700;margin-bottom:6px;">02 / SAKU</div>
              <div style="font-weight:700;font-size:0.9rem;color:var(--ink);margin-bottom:4px;">Double Bar-Tack 42 Tusukan</div>
              <p style="font-size:0.78rem;color:var(--muted);line-height:1.55;">Pengunci sudut saku mesin digital anti sobek untuk beban alat medis.</p>
            </button>
            <button type="button" class="hotspot-cell" @click="setPreset(30, 'seam')">
              <div class="font-num" style="font-size:0.72rem;color:var(--accent);font-weight:700;margin-bottom:6px;">03 / KELIMAN</div>
              <div style="font-weight:700;font-size:0.9rem;color:var(--ink);margin-bottom:4px;">Triple Chainstitch 14 SPI</div>
              <p style="font-size:0.78rem;color:var(--muted);line-height:1.55;">Jahitan rantai lentur di keliman sisi agar bebas bergerak sepanjang shift.</p>
            </button>
            <button type="button" class="hotspot-cell" @click="setPreset(50, '50')">
              <div class="font-num" style="font-size:0.72rem;color:var(--accent);font-weight:700;margin-bottom:6px;">04 / MATERIAL</div>
              <div style="font-weight:700;font-size:0.9rem;color:var(--ink);margin-bottom:4px;">Toyobo Fodu Grade A</div>
              <p style="font-size:0.78rem;color:var(--muted);line-height:1.55;">Daya serap tinggi, serat combed halus, lulus uji autoklaf rumah sakit.</p>
            </button>
          </div>
        </div>

        <!-- TAB 2: 10X MACRO FIBER -->
        <div x-show="slicingSubTab === 'macro'" x-cloak>
          <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(310px, 1fr));gap:20px;">
            <div class="draft-frame" style="padding:26px;border-color:var(--accent);">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                <span class="spec-tag" style="color:var(--ok);background:var(--ok-soft);">10X MACRO / TOYOBO FODU</span>
                <span class="font-num" style="font-size:0.74rem;font-weight:700;color:var(--accent);">STANDAR ORINAMIA</span>
              </div>
              <div style="width:100%;height:170px;border-radius:6px;background:#16141C;border:1px solid var(--line);position:relative;overflow:hidden;margin-bottom:16px;">
                <svg width="100%" height="100%" viewBox="0 0 400 170" fill="none">
                  <defs>
                    <pattern id="fodu-grid" width="16" height="16" patternUnits="userSpaceOnUse">
                      <line x1="0" y1="8" x2="16" y2="8" stroke="#D2AEF7" stroke-width="2" opacity="0.72"/>
                      <line x1="8" y1="0" x2="8" y2="16" stroke="#F3F1F6" stroke-width="1.6" opacity="0.5"/>
                    </pattern>
                  </defs>
                  <rect width="100%" height="100%" fill="url(#fodu-grid)"/>
                  <circle cx="200" cy="85" r="64" stroke="#6EE7B7" stroke-width="1.5" stroke-dasharray="4 4"/>
                  <text x="200" y="89" text-anchor="middle" fill="#FFFFFF" font-size="11" font-family="'JetBrains Mono', monospace" font-weight="600">DENSITAS 133x72 COMBED</text>
                </svg>
              </div>
              <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Katun Murni Serat Panjang Sisir</h3>
              <p style="font-size:0.84rem;color:var(--muted);margin-bottom:14px;">Permukaan licin, adem dipakai dokter dan perawat, serta bebas serbuk kain (lint-free) untuk ruang operasi.</p>
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;font-size:0.76rem;">
                <div style="padding:10px;background:var(--surface-alt);border-radius:4px;"><span style="color:var(--muted);display:block;">Serap Air</span><strong style="color:var(--ok);">&lt; 2 Detik</strong></div>
                <div style="padding:10px;background:var(--surface-alt);border-radius:4px;"><span style="color:var(--muted);display:block;">Autoklaf 121°C</span><strong style="color:var(--ok);">Lolos (0% Susut)</strong></div>
              </div>
            </div>

            <div class="draft-frame" style="padding:26px;">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                <span class="spec-tag" style="color:var(--warn);background:var(--warn-soft);">10X MACRO / TC PASARAN</span>
                <span class="font-num" style="font-size:0.74rem;font-weight:700;color:var(--warn);">PASARAN MASSAL</span>
              </div>
              <div style="width:100%;height:170px;border-radius:6px;background:#1C1416;border:1px solid var(--line);position:relative;overflow:hidden;margin-bottom:16px;">
                <svg width="100%" height="100%" viewBox="0 0 400 170" fill="none">
                  <defs>
                    <pattern id="pasaran-grid" width="28" height="28" patternUnits="userSpaceOnUse">
                      <line x1="0" y1="14" x2="28" y2="14" stroke="#F87171" stroke-width="1.3" opacity="0.45"/>
                      <line x1="14" y1="0" x2="14" y2="28" stroke="#F87171" stroke-width="1.1" opacity="0.35"/>
                    </pattern>
                  </defs>
                  <rect width="100%" height="100%" fill="url(#pasaran-grid)"/>
                  <circle cx="200" cy="85" r="64" stroke="#F87171" stroke-width="1.5" stroke-dasharray="4 4"/>
                  <text x="200" y="89" text-anchor="middle" fill="#FCA5A5" font-size="11" font-family="'JetBrains Mono', monospace" font-weight="600">RENGGANG 80x56 / PILLING</text>
                </svg>
              </div>
              <h3 style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Campuran Poliester Carded Kasar</h3>
              <p style="font-size:0.84rem;color:var(--muted);margin-bottom:14px;">Serat pendek cepat berbulu, memerangkap panas tubuh, dan menyusut pada suhu sterilisasi rumah sakit.</p>
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;font-size:0.76rem;">
                <div style="padding:10px;background:var(--surface-alt);border-radius:4px;"><span style="color:var(--muted);display:block;">Serap Air</span><strong style="color:var(--warn);">&gt; 15 Detik</strong></div>
                <div style="padding:10px;background:var(--surface-alt);border-radius:4px;"><span style="color:var(--muted);display:block;">Autoklaf 121°C</span><strong style="color:var(--warn);">Menyusut</strong></div>
              </div>
            </div>
          </div>
        </div>

        <!-- TAB 3: ISO 4915 CLASSIFICATION -->
        <div x-show="slicingSubTab === 'iso'" x-cloak>
          <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:16px;">
            <div class="draft-frame" style="padding:22px;">
              <div class="font-num" style="font-size:0.72rem;font-weight:700;color:var(--accent);margin-bottom:8px;">ISO 4915 / CLASS 301</div>
              <h3 style="font-size:1.02rem;font-weight:700;margin-bottom:6px;">Lockstitch (12 sampai 14 SPI)</h3>
              <p style="font-size:0.82rem;color:var(--muted);line-height:1.6;">Kaitan benang atas dan sekoci tepat di poros kain untuk kerah snelli dokter, placket PDH, dan badan jas.</p>
            </div>
            <div class="draft-frame" style="padding:22px;">
              <div class="font-num" style="font-size:0.72rem;font-weight:700;color:var(--accent);margin-bottom:8px;">ISO 4915 / CLASS 401</div>
              <h3 style="font-size:1.02rem;font-weight:700;margin-bottom:6px;">Chainstitch Multi-Benang</h3>
              <p style="font-size:0.82rem;color:var(--muted);line-height:1.6;">Anyaman rantai lentur hingga 30% pada keliman samping baju OKA dan celana scrub tanpa benang putus.</p>
            </div>
            <div class="draft-frame" style="padding:22px;">
              <div class="font-num" style="font-size:0.72rem;font-weight:700;color:var(--accent);margin-bottom:8px;">ISO 4915 / CLASS 504</div>
              <h3 style="font-size:1.02rem;font-weight:700;margin-bottom:6px;">Obras 3 &amp; 4 Benang</h3>
              <p style="font-size:0.82rem;color:var(--muted);line-height:1.6;">Memotong dan merajut tepi kampuh dalam agar serat kain tidak bertiras setelah pencucian berulang.</p>
            </div>
            <div class="draft-frame" style="padding:22px;">
              <div class="font-num" style="font-size:0.72rem;font-weight:700;color:var(--ok);margin-bottom:8px;">MESIN DIGITAL / 42 TUSUKAN</div>
              <h3 style="font-size:1.02rem;font-weight:700;margin-bottom:6px;">Double Bar-Tack Pengunci</h3>
              <p style="font-size:0.82rem;color:var(--muted);line-height:1.6;">Jahitan kunci padat di keempat sudut saku baju OKA, pangkal tali serut, dan saku kargo proyek K3.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 03: PROFIL PT CAHAYA BINAR BERLIAN (#tentang)
         Editorial Statement + Asymmetric Legal Proof Ledger
         ======================================================================= -->
    <section id="tentang" class="slice-section" style="padding:clamp(68px, 8vw, 108px) 0;border-bottom:1px solid var(--line);background:var(--surface);">
      <div class="slice-seam-line" aria-hidden="true"></div>
      <div class="wrap" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(310px, 1fr));gap:clamp(32px, 5vw, 64px);align-items:start;">
        <div class="slice-header">
          <p class="spec-index" style="margin-bottom:12px;">02 / LATAR BELAKANG</p>
          <h2 class="font-editorial reveal-heading" style="font-size:clamp(1.9rem, 3.2vw, 2.75rem);font-weight:500;line-height:1.14;letter-spacing:-0.025em;margin-bottom:20px;">
            Berawal dari ketelitian seorang perawat pada Agustus 2015.
          </h2>
          <p style="color:var(--muted);margin-bottom:16px;font-size:0.95rem;max-width:56ch;line-height:1.72;">
            <strong style="color:var(--ink);">ORINAMIA Konveksi</strong> lahir dari kebutuhan nyata tenaga medis terhadap seragam OKA yang dingin di kulit, kuat menahan beban instrumen, dan rapi dipakai selama jadwal jaga panjang.
          </p>
          <p style="color:var(--muted);margin-bottom:28px;font-size:0.95rem;max-width:56ch;line-height:1.72;">
            Kini beroperasi secara resmi di bawah badan hukum <strong style="color:var(--ink);">PT Cahaya Binar Berlian</strong>, melayani pengadaan rumah sakit, BUMN, perhotelan, lembaga sosial, hingga korporasi nasional.
          </p>

          <div class="tentang-commitments" style="border-top:1px solid var(--line);">
            <div class="commitment-row" style="display:flex;align-items:baseline;gap:14px;padding:13px 0;border-bottom:1px solid var(--line);">
              <span class="font-num" style="font-size:0.74rem;color:var(--accent);font-weight:700;">01</span>
              <span style="font-size:0.88rem;color:var(--ink);"><strong>Standar Jahitan Halus:</strong> Benang core-spun dan mesin garmen komputer terkalibrasi.</span>
            </div>
            <div class="commitment-row" style="display:flex;align-items:baseline;gap:14px;padding:13px 0;border-bottom:1px solid var(--line);">
              <span class="font-num" style="font-size:0.74rem;color:var(--accent);font-weight:700;">02</span>
              <span style="font-size:0.88rem;color:var(--ink);"><strong>Kemitraan Multisektoral:</strong> Rumah sakit, perhotelan, manufaktur, serta lembaga filantropi.</span>
            </div>
            <div class="commitment-row" style="display:flex;align-items:baseline;gap:14px;padding:13px 0;border-bottom:1px solid var(--line);">
              <span class="font-num" style="font-size:0.74rem;color:var(--accent);font-weight:700;">03</span>
              <span style="font-size:0.88rem;color:var(--ink);"><strong>Ketepatan Jadwal:</strong> Produksi Make-to-Order dengan kontrak PO, MOU, dan garansi perbaikan 14 hari.</span>
            </div>
          </div>
        </div>

        <!-- Legal Entity Dossier (Zero green dots, zero pill badges) -->
        <div id="tentang-dossier" class="draft-frame" style="padding:clamp(22px, 3.5vw, 32px);background:var(--ground);" x-data="{ copied: false }">
          <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding-bottom:14px;border-bottom:1px solid var(--line-strong);margin-bottom:18px;flex-wrap:wrap;">
            <span class="font-num" style="font-size:0.72rem;font-weight:700;letter-spacing:0.1em;color:var(--accent);">DATA BADAN HUKUM</span>
            <span class="font-num" style="font-size:0.72rem;font-weight:700;color:var(--ok);">TERDAFTAR RESMI</span>
          </div>

          <div style="font-size:1.35rem;font-weight:700;color:var(--ink);margin-bottom:2px;">PT Cahaya Binar Berlian</div>
          <div style="font-size:0.84rem;color:var(--muted);margin-bottom:20px;">Unit Usaha: ORINAMIA Konveksi &amp; Daily Wear</div>

          <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(180px, 1fr));gap:12px;margin-bottom:18px;">
            <div style="padding:12px 14px;background:var(--surface);border:1px solid var(--line);border-radius:6px;">
              <div style="font-size:0.68rem;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">SK Kemenkumham RI</div>
              <div class="font-num" style="font-size:0.82rem;font-weight:700;color:var(--accent);margin-top:4px;white-space:normal;word-break:break-word;">
                AHU-0202685.AH.01.30. Tahun 2024
              </div>
            </div>
            <div style="padding:12px 14px;background:var(--surface);border:1px solid var(--line);border-radius:6px;">
              <div style="font-size:0.68rem;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Nomor Induk Berusaha</div>
              <div class="font-num" style="font-size:0.9rem;font-weight:700;color:var(--ink);margin-top:4px;">2104240036065</div>
            </div>
          </div>

          <div style="margin-bottom:18px;font-size:0.84rem;">
            <div style="font-size:0.72rem;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:3px;">Alamat Workshop</div>
            <div style="color:var(--ink);">Jl. Cibodas Raya No. 10 D Perum 1, Karawaci, Kota Tangerang, Banten</div>
          </div>

          <div style="padding:14px 16px;background:var(--surface);border:1px solid var(--line);border-radius:6px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;gap:8px;flex-wrap:wrap;">
              <span style="font-size:0.7rem;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:0.05em;">Rekening Resmi Perseroan</span>
              <span class="font-num" style="font-size:0.7rem;color:var(--accent);font-weight:700;">BSI GIRO PT</span>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
              <div>
                <div style="font-size:0.8rem;color:var(--muted);">Bank Syariah Indonesia</div>
                <div class="font-num" style="font-size:1.15rem;font-weight:700;color:var(--ink);letter-spacing:0.04em;">7273909413</div>
              </div>
              <button type="button"
                      @click="navigator.clipboard.writeText('7273909413'); copied = true; setTimeout(() => copied = false, 2000)"
                      class="btn-outline" style="min-height:40px;padding:6px 12px;font-size:0.76rem;">
                <span x-show="!copied" style="display:inline-flex;align-items:center;gap:5px;">
                  <i class="ph ph-copy" aria-hidden="true"></i> Salin
                </span>
                <span x-show="copied" x-cloak style="color:var(--ok);display:inline-flex;align-items:center;gap:5px;">
                  <i class="ph ph-check" aria-hidden="true"></i> Tersalin
                </span>
              </button>
            </div>
            <div style="font-size:0.74rem;color:var(--muted);margin-top:6px;">Atas nama: <strong style="color:var(--ink);">PT Cahaya Binar Berlian</strong></div>
          </div>
        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 04: ARSIP KARYA & KATALOG PRODUKSI (#layanan / #arsip)
         Awwwards / Obys Index Table + Slide-over Dossier
         ======================================================================= -->
    <section id="layanan" class="slice-section" style="padding:clamp(68px, 8vw, 108px) 0;border-bottom:1px solid var(--line);">
      <div class="slice-seam-line" aria-hidden="true"></div>
      <div id="arsip"></div>
      <div class="wrap">
        <div class="slice-header" style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:20px;margin-bottom:28px;">
          <div style="max-width:640px;">
            <p class="spec-index" style="margin-bottom:10px;">03 / ARSIP KARYA 2015 - 2026</p>
            <h2 class="font-editorial reveal-heading" style="font-size:clamp(1.9rem, 3.3vw, 2.85rem);font-weight:500;line-height:1.12;letter-spacing:-0.025em;margin-bottom:10px;">
              Dokumentasi Spesifikasi Busana Kerja &amp; Medis
            </h2>
            <p style="color:var(--muted);font-size:0.94rem;">
              Klik salah satu baris untuk membuka lembar spesifikasi pola, kerapatan jahitan ISO 4915, dan pengujian ketahanan material.
            </p>
          </div>

          <div class="seg-group" x-data="slidingTabs()" x-init="sync($refs.viewArchive)">
            <div class="seg-indicator" :style="indicatorStyle" aria-hidden="true"></div>
            <button type="button" x-ref="viewArchive" class="seg-btn" :class="{ 'active': catalogView === 'archive' }" @click="catalogView = 'archive'; sync($el)">
              <i class="ph ph-list-bullets" aria-hidden="true"></i>
              Indeks Arsip
            </button>
            <button type="button" x-ref="viewGrid" class="seg-btn" :class="{ 'active': catalogView === 'grid' }" @click="catalogView = 'grid'; sync($el)">
              <i class="ph ph-squares-four" aria-hidden="true"></i>
              Katalog Kategori
            </button>
          </div>
        </div>

        <!-- VIEW 1: INDEX ARCHIVE TABLE -->
        <div x-show="catalogView === 'archive'">
          <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <button type="button" class="preset-btn" :class="{ 'active': archiveVol === 'all' }" @click="archiveVol = 'all'">Semua (06)</button>
              <button type="button" class="preset-btn" :class="{ 'active': archiveVol === 'medis' }" @click="archiveVol = 'medis'">Vol. 01 Medis &amp; RS (03)</button>
              <button type="button" class="preset-btn" :class="{ 'active': archiveVol === 'korporat' }" @click="archiveVol = 'korporat'">Vol. 02 Korporat, K3 &amp; Jas (03)</button>
            </div>
            <span class="font-num" style="font-size:0.74rem;color:var(--muted);" x-text="filteredArchiveItems.length + ' MODEL TERDAFTAR'"></span>
          </div>

          <div class="archive-table">
            <div class="archive-header">
              <div>NO</div>
              <div>MODEL &amp; KATEGORI</div>
              <div class="archive-hide-mobile">TEKSTIL</div>
              <div class="archive-hide-tablet">JAHITAN ISO 4915</div>
              <div class="archive-hide-mobile">LEAD TIME</div>
              <div style="text-align:right;">DOSSIER</div>
            </div>

            <template x-for="item in filteredArchiveItems" :key="item.code">
              <div class="archive-row"
                   tabindex="0"
                   role="button"
                   @mouseenter="onArchiveHover(item, $event)"
                   @mousemove="onArchiveMouseMove($event)"
                   @mouseleave="onArchiveLeave()"
                   @click="openDossier(item)"
                   @keydown.enter.prevent="openDossier(item)">
                <div class="font-num" style="font-weight:700;color:var(--accent);font-size:0.84rem;" x-text="item.code"></div>
                <div style="padding-right:12px;">
                  <div style="font-weight:700;font-size:0.94rem;color:var(--ink);" x-text="item.title"></div>
                  <div style="display:flex;gap:8px;align-items:center;margin-top:4px;flex-wrap:wrap;">
                    <span class="spec-tag" style="font-size:0.66rem;" x-text="item.categoryBadge"></span>
                    <span class="font-num" style="font-size:0.7rem;color:var(--muted);" x-text="'MOQ ' + item.minOrder"></span>
                  </div>
                </div>
                <div class="archive-hide-mobile" style="font-size:0.8rem;">
                  <div style="font-weight:600;color:var(--ink);" x-text="item.material"></div>
                  <div style="font-size:0.72rem;color:var(--muted);" x-text="item.weave"></div>
                </div>
                <div class="archive-hide-tablet" style="font-size:0.8rem;">
                  <div class="font-num" style="font-weight:700;color:var(--accent);" x-text="item.isoStitch + ' (' + item.spi + ')'"></div>
                  <div style="font-size:0.72rem;color:var(--ok);font-weight:600;" x-text="item.reinforcement"></div>
                </div>
                <div class="archive-hide-mobile font-num" style="font-size:0.78rem;color:var(--muted);" x-text="item.leadTime"></div>
                <div style="text-align:right;">
                  <span class="archive-arrow" style="display:inline-flex;align-items:center;gap:4px;font-size:0.8rem;font-weight:700;color:var(--accent);transition:transform 180ms var(--ease-fabric);">
                    Bedah <i class="ph ph-arrow-right" aria-hidden="true"></i>
                  </span>
                </div>
              </div>
            </template>
          </div>
        </div>

        <!-- VIEW 2: CATEGORY GRID -->
        <div x-show="catalogView === 'grid'" x-cloak>
          <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:24px;">
            <button type="button" class="preset-btn" :class="{ 'active': activeCat === 'medis' }" @click="activeCat = 'medis'">Medis &amp; OKA</button>
            <button type="button" class="preset-btn" :class="{ 'active': activeCat === 'korporat' }" @click="activeCat = 'korporat'">PDH &amp; Kantor</button>
            <button type="button" class="preset-btn" :class="{ 'active': activeCat === 'industri' }" @click="activeCat = 'industri'">Safety K3 &amp; PDL</button>
            <button type="button" class="preset-btn" :class="{ 'active': activeCat === 'apparel' }" @click="activeCat = 'apparel'">Jas &amp; Komunitas</button>
          </div>

          <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:18px;">
            <template x-for="item in archiveItems.filter(i => i.category === activeCat)" :key="item.code">
              <div class="draft-frame" style="padding:24px;display:flex;flex-direction:column;justify-content:space-between;gap:16px;">
                <div>
                  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                    <span class="font-num" style="font-size:0.74rem;font-weight:700;color:var(--accent);" x-text="'ARSIP ' + item.code"></span>
                    <span class="spec-tag" x-text="item.categoryBadge"></span>
                  </div>
                  <h3 style="font-size:1.1rem;font-weight:700;color:var(--ink);margin-bottom:8px;" x-text="item.title"></h3>
                  <p style="font-size:0.84rem;color:var(--muted);line-height:1.6;margin-bottom:12px;" x-text="item.lead"></p>
                  <div style="font-size:0.78rem;color:var(--ink);padding-top:12px;border-top:1px dashed var(--line);">
                    <div><strong>Kain:</strong> <span x-text="item.material"></span></div>
                    <div style="margin-top:3px;"><strong>Standar:</strong> <span class="font-num" x-text="item.isoStitch + ' / ' + item.spi"></span></div>
                  </div>
                </div>
                <button type="button" class="btn-outline" style="width:100%;min-height:42px;" @click="openDossier(item)">
                  <span>Buka Lembar Spesifikasi</span>
                  <i class="ph ph-arrow-right btn-arrow" aria-hidden="true"></i>
                </button>
              </div>
            </template>
          </div>
        </div>

        <!-- Editorial Ruled Fabric Specs Accordion (Zero pill eyebrow, zero stacked cards) -->
        <div id="fabric-specs-block" x-data="{ openSpec: 1 }" style="margin-top:56px;max-width:860px;">
          <p class="spec-index" style="margin-bottom:8px;">STANDAR MATERIAL TEKSTIL</p>
          <h3 class="font-editorial" style="font-size:1.5rem;font-weight:500;margin-bottom:18px;">Karakteristik Kain Utama Pilihan Atelier</h3>

          <div class="ruled-list">
            <div class="ruled-item">
              <button type="button" class="ruled-trigger" @click="openSpec = (openSpec === 1 ? null : 1)" :aria-expanded="openSpec === 1 ? 'true' : 'false'">
                <span>01. Bahan Seragam Medis OKA &amp; Scrub Bedah (Toyobo Fodu 210 GSM)</span>
                <span class="font-num" style="color:var(--accent);font-size:1.25rem;transition:transform 180ms ease;" :style="openSpec === 1 ? 'transform:rotate(45deg)' : ''">+</span>
              </button>
              <div x-show="openSpec === 1" x-collapse style="padding-bottom:18px;font-size:0.9rem;color:var(--muted);max-width:64ch;line-height:1.7;">
                Katun Toyobo Fodu Grade A berkerapatan tinggi, breathable (adem), cepat menyerap keringat, dan warna stabil melewati proses pencucian disinfektan serta sterilisasi autoklaf 121°C rumah sakit.
              </div>
            </div>

            <div class="ruled-item">
              <button type="button" class="ruled-trigger" @click="openSpec = (openSpec === 2 ? null : 2)" :aria-expanded="openSpec === 2 ? 'true' : 'false'">
                <span>02. Bahan Kemeja PDH, Kantor &amp; Jas Almamater (American / Nagata Drill)</span>
                <span class="font-num" style="color:var(--accent);font-size:1.25rem;transition:transform 180ms ease;" :style="openSpec === 2 ? 'transform:rotate(45deg)' : ''">+</span>
              </button>
              <div x-show="openSpec === 2" x-cloak x-collapse style="padding-bottom:18px;font-size:0.9rem;color:var(--muted);max-width:64ch;line-height:1.7;">
                American Drill 1919 Super, Nagata Drill, atau Valextra High Twist. Dilengkapi puring dalam Asahi untuk blazer, interlining kerah fusi Jerman, kancing bertulang tebal, dan bordir komputer rapat.
              </div>
            </div>

            <div class="ruled-item">
              <button type="button" class="ruled-trigger" @click="openSpec = (openSpec === 3 ? null : 3)" :aria-expanded="openSpec === 3 ? 'true' : 'false'">
                <span>03. Bahan Safety PDL Tambang &amp; Proyek Lapangan (Ripstop K3)</span>
                <span class="font-num" style="color:var(--accent);font-size:1.25rem;transition:transform 180ms ease;" :style="openSpec === 3 ? 'transform:rotate(45deg)' : ''">+</span>
              </button>
              <div x-show="openSpec === 3" x-cloak x-collapse style="padding-bottom:18px;font-size:0.9rem;color:var(--muted);max-width:64ch;line-height:1.7;">
                Kain Ripstop kotak 240 GSM penahan rambatan sobek mekanis dengan pita reflektif Scotchlite 3M lebar 2 inci, jahitan rantai tiga baris (triple chainstitch), serta bar-tack komputer di setiap titik beban.
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 05: ATELIER PALET SERAGAM MEDIS OKA (#medis)
         Architectural drafting plate with 13 real Pantone medical swatches
         ======================================================================= -->
    <section id="medis" class="slice-section" style="padding:clamp(68px, 8vw, 108px) 0;border-bottom:1px solid var(--line);background:var(--surface);" x-data="garmentStudio()">
      <div class="slice-seam-line" aria-hidden="true"></div>
      <div class="wrap" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(310px, 1fr));gap:clamp(32px, 5vw, 60px);align-items:center;">

        <!-- Left: Pantone Swatch Board & Configuration -->
        <div class="slice-header">
          <p class="spec-index" style="margin-bottom:10px;">04 / PALET MEDIS TOYOBO FODU</p>
          <h2 class="font-editorial reveal-heading" style="font-size:clamp(1.9rem, 3.2vw, 2.75rem);font-weight:500;line-height:1.14;letter-spacing:-0.025em;margin-bottom:14px;">
            13 Warna Seragam OKA &amp; Kamar Bedah
          </h2>
          <p style="color:var(--muted);margin-bottom:22px;font-size:0.94rem;max-width:54ch;">
            Uji kombinasi warna sesuai standar unit rumah sakit, potongan lengan pendek atau lengan panjang hijab, serta posisi bordir nama dokter.
          </p>

          <!-- Configuration Controls -->
          <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:22px;">
            <button type="button" class="preset-btn" :class="{ 'active': sleeveType === 'pendek' }" @click="setSleeve('pendek')">
              Lengan Pendek
            </button>
            <button type="button" class="preset-btn" :class="{ 'active': sleeveType === 'panjang' }" @click="setSleeve('panjang')">
              Lengan Panjang (Hijab)
            </button>
            <button type="button" class="preset-btn" :class="{ 'active': showEmbroidery }" @click="showEmbroidery = !showEmbroidery" style="display:inline-flex;align-items:center;gap:6px;">
              <i :class="showEmbroidery ? 'ph ph-check' : 'ph ph-plus'" aria-hidden="true"></i>
              Bordir Nama &amp; RS
            </button>
          </div>

          <!-- 13 Pantone Dye Swatches -->
          <div id="medis-swatches" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:24px;" role="radiogroup" aria-label="Pilih warna seragam OKA">
            <template x-for="(data, key) in colors" :key="key">
              <button type="button" class="swatch-btn"
                      :class="{ 'active': selectedColor === key }"
                      @click="selectColor(key)"
                      :style="'background:' + data.hex + ';' + (key === 'putih' ? 'border:1px solid #C4BBD3;' : '')"
                      :aria-label="data.name"
                      :title="data.name">
              </button>
            </template>
          </div>

          <!-- Selected Swatch Spec Ledger -->
          <div class="draft-frame" style="padding:20px 22px;background:var(--ground);">
            <div style="display:flex;align-items:baseline;justify-content:space-between;gap:12px;margin-bottom:6px;flex-wrap:wrap;">
              <span class="font-editorial" style="font-size:1.3rem;font-weight:600;color:var(--ink);" x-text="getColorData().name"></span>
              <span class="font-num" style="font-size:0.74rem;font-weight:700;color:var(--accent);" x-text="'PANTONE ' + getColorData().pantone"></span>
            </div>
            <div style="font-size:0.82rem;color:var(--ink);font-weight:600;margin-bottom:6px;" x-text="'Unit Rekomendasi: ' + getColorData().unit"></div>
            <p style="font-size:0.82rem;color:var(--muted);line-height:1.6;margin-bottom:16px;" x-text="getColorData().desc"></p>

            <a :href="'https://wa.me/6285716107394?text=' + encodeURIComponent('Halo Orinamia, saya ingin konsultasi pemesanan Seragam Medis OKA warna ' + getColorData().name + ' (' + (sleeveType === 'panjang' ? 'Lengan Panjang' : 'Lengan Pendek') + ').')"
               target="_blank" class="btn-primary" style="width:100%;">
              <span>Konsultasi Warna Ini via WhatsApp</span>
              <i class="ph ph-arrow-right btn-arrow" aria-hidden="true"></i>
            </a>
          </div>
        </div>

        <!-- Right: Architectural Garment Drafting Plate (Clean, Zero Pulse Dot) -->
        <div id="medis-plate" class="draft-frame" style="padding:26px 28px;background:var(--ground);">
          <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:14px;border-bottom:1px solid var(--line);margin-bottom:20px;font-size:0.72rem;color:var(--muted);">
            <span class="font-num" style="font-weight:700;color:var(--ink);letter-spacing:0.08em;">POLA POTONG OKA / SKALA 1:10</span>
            <span class="font-num" style="font-weight:600;" x-text="sleeveType === 'panjang' ? 'POTONGAN LENGAN PANJANG' : 'POTONGAN LENGAN PENDEK'"></span>
          </div>

          <div class="garment-stage-svg" :class="{ 'is-swapping': swapping }" style="max-width:300px;margin:0 auto 20px;">
            <svg viewBox="0 0 300 415" width="100%" height="auto" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Pola Seragam Medis OKA Orinamia">
              <!-- Surgical Cap -->
              <g id="svg-scrub-cap">
                <path d="M105 32 C105 14, 195 14, 195 32 C195 44, 105 44, 105 32 Z" :fill="getColorHex()" stroke="rgba(0,0,0,0.16)" stroke-width="1.8"/>
                <path d="M105 32 Q150 42 195 32" stroke="rgba(255,255,255,0.4)" stroke-width="1.4" stroke-dasharray="2 2"/>
                <path d="M192 34 C205 36, 212 45, 208 52 C204 55, 198 48, 195 38 Z" :fill="getColorHex()" opacity="0.9"/>
              </g>
              <!-- Scrub Top -->
              <g id="svg-scrub-top" style="transition:transform 240ms cubic-bezier(0.22, 1, 0.36, 1);transform-origin:center top;">
                <path d="M85 70 L115 70 L150 115 L185 70 L215 70 L228 220 L72 220 Z" :fill="getColorHex()" stroke="rgba(0,0,0,0.15)" stroke-width="2"/>
                <path :d="sleeveType === 'panjang' ? 'M85 70 L35 110 L45 220 L70 215 L78 120 L72 220' : 'M85 70 L45 110 L60 148 L80 135 L75 110'" :fill="getColorHex()" stroke="rgba(0,0,0,0.15)" stroke-width="1.8"/>
                <path :d="sleeveType === 'panjang' ? 'M215 70 L265 110 L255 220 L230 215 L222 120 L228 220' : 'M215 70 L255 110 L240 148 L220 135 L225 110'" :fill="getColorHex()" stroke="rgba(0,0,0,0.15)" stroke-width="1.8"/>
                <path d="M115 70 L150 115 L185 70" stroke="rgba(255,255,255,0.55)" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M115 70 L150 115 L185 70" stroke="rgba(0,0,0,0.22)" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="92" y="118" width="34" height="38" rx="2" :fill="getColorHex()" stroke="rgba(0,0,0,0.2)" stroke-width="1.6"/>
                <line x1="102" y1="118" x2="102" y2="156" stroke="rgba(255,255,255,0.35)" stroke-width="1.2" stroke-dasharray="2 2"/>
                <line x1="90" y1="119" x2="95" y2="119" stroke="#D2AEF7" stroke-width="2.4"/>
                <line x1="123" y1="119" x2="128" y2="119" stroke="#D2AEF7" stroke-width="2.4"/>
                <g x-show="showEmbroidery">
                  <rect x="160" y="122" width="54" height="18" rx="2" fill="rgba(255,255,255,0.94)" stroke="#6E387A" stroke-width="1"/>
                  <text x="163" y="130" font-size="5" font-family="'Plus Jakarta Sans', sans-serif" font-weight="700" fill="#1D1A22">dr. Aulia Oktavia</text>
                  <text x="163" y="136" font-size="4" font-family="'Plus Jakarta Sans', sans-serif" font-weight="600" fill="#6E387A">RS CAHAYA MEDIKA</text>
                </g>
                <rect x="82" y="168" width="46" height="44" rx="2" :fill="getColorHex()" stroke="rgba(0,0,0,0.18)" stroke-width="1.6"/>
                <rect x="172" y="168" width="46" height="44" rx="2" :fill="getColorHex()" stroke="rgba(0,0,0,0.18)" stroke-width="1.6"/>
                <line x1="72" y1="216" x2="228" y2="216" stroke="rgba(255,255,255,0.35)" stroke-width="1.4" stroke-dasharray="3 2"/>
              </g>
              <!-- Scrub Pants -->
              <g id="svg-scrub-pants" style="transition:transform 240ms cubic-bezier(0.22, 1, 0.36, 1);">
                <rect x="80" y="222" width="140" height="14" rx="2" :fill="getColorHex()" stroke="rgba(0,0,0,0.16)" stroke-width="1.5"/>
                <path d="M145 228 Q150 236 155 228" stroke="#FFFFFF" stroke-width="1.8" fill="none"/>
                <path d="M80 236 L94 395 L142 395 L150 270 L158 395 L206 395 L220 236 Z" :fill="getColorHex()" stroke="rgba(0,0,0,0.16)" stroke-width="1.8"/>
              </g>
            </svg>
          </div>

          <div style="border-top:1px solid var(--line);padding-top:16px;display:grid;grid-template-columns:repeat(2, 1fr);gap:10px;font-size:0.76rem;">
            <div><span style="color:var(--muted);display:block;">Ukuran Tersedia</span><strong class="font-num">S s.d. 5XL + Custom</strong></div>
            <div><span style="color:var(--muted);display:block;">Kelengkapan Set</span><strong>Atasan, Celana, Topi OKA</strong></div>
            <div><span style="color:var(--muted);display:block;">Uji Sterilisasi</span><strong class="font-num">Autoklaf 121°C</strong></div>
            <div><span style="color:var(--muted);display:block;">Pengunci Saku</span><strong>Double Bar-Tack</strong></div>
          </div>
        </div>

      </div>
    </section>

    <!-- =======================================================================
         SECTION 06: KLIEN & MITRA INSTITUSI (#klien)
         Swiss Architectural Hairline Matrix (Zero repetitive floating cards)
         ======================================================================= -->
    <section id="klien" class="slice-section" style="padding:clamp(68px, 8vw, 108px) 0;border-bottom:1px solid var(--line);">
      <div class="slice-seam-line" aria-hidden="true"></div>
      <div class="wrap">
        <div class="slice-header" style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:32px;">
          <div style="max-width:640px;">
            <p class="spec-index" style="margin-bottom:10px;">05 / DAFTAR KLIEN &amp; MITRA</p>
            <h2 class="font-editorial reveal-heading" style="font-size:clamp(1.9rem, 3.2vw, 2.75rem);font-weight:500;line-height:1.14;letter-spacing:-0.025em;">
              Institusi Kesehatan, Perhotelan &amp; Korporasi yang Mempercayakan Pengadaan
            </h2>
          </div>
          <span class="font-num" style="font-size:0.74rem;color:var(--muted);">12 MITRA TERCATAT</span>
        </div>

        <div class="client-matrix">
          <div class="client-cell"><span class="font-num" style="font-size:0.68rem;color:var(--muted);">01</span><div><div style="font-weight:700;font-size:1.05rem;">Novotel Hotels</div><div style="font-size:0.76rem;color:var(--muted);margin-top:2px;">Hospitality &amp; Perhotelan</div></div></div>
          <div class="client-cell"><span class="font-num" style="font-size:0.68rem;color:var(--muted);">02</span><div><div style="font-weight:700;font-size:1.05rem;">RS Sari Asih</div><div style="font-size:0.76rem;color:var(--muted);margin-top:2px;">Jaringan Rumah Sakit</div></div></div>
          <div class="client-cell"><span class="font-num" style="font-size:0.68rem;color:var(--muted);">03</span><div><div style="font-weight:700;font-size:1.05rem;">RS An-Nisa Tangerang</div><div style="font-size:0.76rem;color:var(--muted);margin-top:2px;">Layanan Kesehatan</div></div></div>
          <div class="client-cell"><span class="font-num" style="font-size:0.68rem;color:var(--muted);">04</span><div><div style="font-weight:700;font-size:1.05rem;">RSIA Bunda Sejati</div><div style="font-size:0.76rem;color:var(--muted);margin-top:2px;">RS Ibu &amp; Anak</div></div></div>
          <div class="client-cell"><span class="font-num" style="font-size:0.68rem;color:var(--muted);">05</span><div><div style="font-weight:700;font-size:1.05rem;">PT DNP Indonesia</div><div style="font-size:0.76rem;color:var(--muted);margin-top:2px;">Manufaktur Industri</div></div></div>
          <div class="client-cell"><span class="font-num" style="font-size:0.68rem;color:var(--muted);">06</span><div><div style="font-weight:700;font-size:1.05rem;">BAZNAS</div><div style="font-size:0.76rem;color:var(--muted);margin-top:2px;">Badan Amil Zakat Nasional</div></div></div>
          <div class="client-cell"><span class="font-num" style="font-size:0.68rem;color:var(--muted);">07</span><div><div style="font-weight:700;font-size:1.05rem;">Dompet Dhuafa</div><div style="font-size:0.76rem;color:var(--muted);margin-top:2px;">Lembaga Kemanusiaan</div></div></div>
          <div class="client-cell"><span class="font-num" style="font-size:0.68rem;color:var(--muted);">08</span><div><div style="font-weight:700;font-size:1.05rem;">Rumah Zakat</div><div style="font-size:0.76rem;color:var(--muted);margin-top:2px;">Lembaga Filantropi</div></div></div>
          <div class="client-cell"><span class="font-num" style="font-size:0.68rem;color:var(--muted);">09</span><div><div style="font-weight:700;font-size:1.05rem;">HIPKABI Banten</div><div style="font-size:0.76rem;color:var(--muted);margin-top:2px;">Himpunan Perawat Bedah</div></div></div>
          <div class="client-cell"><span class="font-num" style="font-size:0.68rem;color:var(--muted);">10</span><div><div style="font-weight:700;font-size:1.05rem;">NAKES PRO Volunteer</div><div style="font-size:0.76rem;color:var(--muted);margin-top:2px;">Komunitas Medis</div></div></div>
          <div class="client-cell"><span class="font-num" style="font-size:0.68rem;color:var(--muted);">11</span><div><div style="font-weight:700;font-size:1.05rem;">Omar Hotel</div><div style="font-size:0.76rem;color:var(--muted);margin-top:2px;">Akomodasi &amp; Wisata</div></div></div>
          <div class="client-cell"><span class="font-num" style="font-size:0.68rem;color:var(--muted);">12</span><div><div style="font-weight:700;font-size:1.05rem;">Grand Mirah Hotel</div><div style="font-size:0.76rem;color:var(--muted);margin-top:2px;">Hospitality Suites</div></div></div>
        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 07: ALUR KERJASAMA & KALKULATOR ESTIMASI (#alur + #kalkulator)
         Preserves 100% of DEF-01: Toyobo / American Drill / Ripstop + 30/50/100% DP
         ======================================================================= -->
    <section id="alur" class="slice-section" style="padding:clamp(68px, 8vw, 108px) 0;border-bottom:1px solid var(--line);background:var(--surface);">
      <div class="slice-seam-line" aria-hidden="true"></div>
      <div class="wrap">
        <div class="slice-header" style="max-width:680px;margin-bottom:36px;">
          <p class="spec-index" style="margin-bottom:10px;">06 / PROSEDUR &amp; ESTIMASI</p>
          <h2 class="font-editorial reveal-heading" style="font-size:clamp(1.9rem, 3.2vw, 2.75rem);font-weight:500;line-height:1.14;letter-spacing:-0.025em;margin-bottom:10px;">
            Alur Pemesanan &amp; Struktur Pembayaran Dua Termin
          </h2>
          <p style="color:var(--muted);font-size:0.94rem;">
            Setiap kontrak kerja sama dilengkapi dokumen Purchase Order (PO), MOU resmi, dan dua termin penagihan melalui rekening perseroan.
          </p>
        </div>

        <!-- Horizontal Ruled Process Strip -->
        <div class="process-strip" style="margin-bottom:44px;">
          <div class="process-step">
            <div class="font-num" style="font-size:0.78rem;font-weight:700;color:var(--accent);margin-bottom:10px;">TAHAP 01</div>
            <h3 style="font-size:1.05rem;font-weight:700;margin-bottom:8px;">Konsultasi &amp; Sample</h3>
            <p style="font-size:0.84rem;color:var(--muted);line-height:1.6;">Penentuan kain, warna, ukuran (mulai 10 pcs hingga ribuan pcs), serta approval sampel pola.</p>
          </div>
          <div class="process-step">
            <div class="font-num" style="font-size:0.78rem;font-weight:700;color:var(--accent);margin-bottom:10px;">TAHAP 02</div>
            <h3 style="font-size:1.05rem;font-weight:700;margin-bottom:8px;">MOU &amp; Termin I (DP)</h3>
            <p style="font-size:0.84rem;color:var(--muted);line-height:1.6;">Penandatanganan PO dan penerbitan Invoice DP untuk pengadaan kain serta alokasi jadwal mesin.</p>
          </div>
          <div class="process-step">
            <div class="font-num" style="font-size:0.78rem;font-weight:700;color:var(--accent);margin-bottom:10px;">TAHAP 03</div>
            <h3 style="font-size:1.05rem;font-weight:700;margin-bottom:8px;">Potong, Jahit &amp; QC</h3>
            <p style="font-size:0.84rem;color:var(--muted);line-height:1.6;">Pemotongan pola, jahit ISO 4915, bordir komputer, pembersihan sisa benang, dan inspeksi mutu akhir.</p>
          </div>
          <div class="process-step">
            <div class="font-num" style="font-size:0.78rem;font-weight:700;color:var(--accent);margin-bottom:10px;">TAHAP 04</div>
            <h3 style="font-size:1.05rem;font-weight:700;margin-bottom:8px;">Pengiriman &amp; Pelunasan</h3>
            <p style="font-size:0.84rem;color:var(--muted);line-height:1.6;">Pengiriman barang ke alamat instansi setelah produksi dan QC selesai, diikuti penerbitan Invoice Pelunasan (maks 14 hari kerja, fleksibel per klien).</p>
          </div>
        </div>

        <!-- DEF-01: Interactive Cost & Two-Term Payment Estimator -->
        <div id="kalkulator" class="draft-frame" style="padding:clamp(24px, 4vw, 38px);background:var(--ground);">
          <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:14px;padding-bottom:20px;border-bottom:1px solid var(--line);margin-bottom:24px;">
            <div>
              <p class="spec-index" style="margin-bottom:6px;">SIMULASI ESTIMASI BIAYA</p>
              <h3 class="font-editorial" style="font-size:1.6rem;font-weight:500;color:var(--ink);">Kalkulator Pengadaan &amp; Skema Termin</h3>
            </div>
            <span class="font-num" style="font-size:0.74rem;color:var(--muted);">MENGIKUTI PO &amp; MOU PT CAHAYA BINAR BERLIAN</span>
          </div>

          <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(290px, 1fr));gap:28px;align-items:start;">
            <!-- Form Controls -->
            <div style="display:flex;flex-direction:column;gap:18px;">
              <div>
                <label for="calc-fabric" style="display:block;font-size:0.8125rem;font-weight:600;color:var(--ink);margin-bottom:8px;">
                  Jenis Kain Utama
                </label>
                <select id="calc-fabric" x-model="calcFabric" style="width:100%;min-height:44px;padding:10px 14px;border-radius:6px;border:1px solid var(--line-strong);background:var(--surface);color:var(--ink);font-family:inherit;font-size:0.875rem;">
                  <option value="toyobo">Toyobo Fodu Grade A (Katun Medis 210 GSM, Standar OKA)</option>
                  <option value="drill">American Drill 1919 Super (+Rp 10.000 / pcs, Standar PDH Kantor)</option>
                  <option value="ripstop">Ripstop Heavy Grid K3 (+Rp 25.000 / pcs, Standar Lapangan &amp; Safety)</option>
                </select>
                <p style="font-size:0.76rem;color:var(--muted);margin-top:6px;" x-text="calcFabrics[calcFabric]?.note"></p>
              </div>

              <div>
                <label for="calc-type" style="display:block;font-size:0.8125rem;font-weight:600;color:var(--ink);margin-bottom:8px;">
                  Jenis Seragam / Produk
                </label>
                <select id="calc-type" x-model.number="calcType" style="width:100%;min-height:44px;padding:10px 14px;border-radius:6px;border:1px solid var(--line-strong);background:var(--surface);color:var(--ink);font-family:inherit;font-size:0.875rem;">
                  <option :value="125000">Set Seragam Medis OKA &amp; Scrub Bedah (Estimasi Rp 125.000 / set)</option>
                  <option :value="115000">Kemeja Kerja Eksekutif / PDH Bordir (Estimasi Rp 115.000 / pcs)</option>
                  <option :value="145000">Kemeja Safety Proyek / PDL Scotlight 3M (Estimasi Rp 145.000 / pcs)</option>
                  <option :value="75000">Kaos Polo Lacoste Pique / T-Shirt Cotton 24s (Estimasi Rp 75.000 / pcs)</option>
                  <option :value="185000">Jas Almamater Kampus / Blazer Puring (Estimasi Rp 185.000 / pcs)</option>
                </select>
              </div>

              <div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                  <label for="calc-qty" style="font-size:0.8125rem;font-weight:600;color:var(--ink);">Kuantitas Pemesanan</label>
                  <span class="font-num" style="font-weight:700;color:var(--accent);font-size:0.95rem;" x-text="calcQty + ' Pcs'"></span>
                </div>
                <input id="calc-qty" type="range" min="10" max="1000" step="10" x-model.number="calcQty" style="width:100%;accent-color:var(--accent);cursor:pointer;height:28px;">
                <div class="font-num" style="display:flex;justify-content:space-between;font-size:0.7rem;color:var(--muted);margin-top:4px;">
                  <span>10 PCS</span>
                  <span>500 PCS</span>
                  <span>1.000+ PCS</span>
                </div>
              </div>

              <div>
                <span style="display:block;font-size:0.8125rem;font-weight:600;color:var(--ink);margin-bottom:8px;">
                  Skema Persentase Uang Muka (DP)
                </span>
                <div style="display:grid;grid-template-columns:repeat(3, 1fr);gap:8px;" role="group" aria-label="Pilih persentase DP">
                  <button type="button" id="preset-dp-30" @click="calcDp = 30"
                          :aria-pressed="calcDp === 30 ? 'true' : 'false'"
                          style="min-height:44px;padding:8px 10px;border-radius:6px;font-family:inherit;font-size:0.8rem;font-weight:700;cursor:pointer;transition:background-color 150ms ease, border-color 150ms ease, color 150ms ease;"
                          :style="calcDp === 30 ? 'background:var(--accent);color:var(--accent-fg);border:1px solid var(--accent);' : 'background:var(--surface);color:var(--ink);border:1px solid var(--line-strong);'">
                    30% DP
                  </button>
                  <button type="button" id="preset-dp-50" @click="calcDp = 50"
                          :aria-pressed="calcDp === 50 ? 'true' : 'false'"
                          style="min-height:44px;padding:8px 10px;border-radius:6px;font-family:inherit;font-size:0.8rem;font-weight:700;cursor:pointer;transition:background-color 150ms ease, border-color 150ms ease, color 150ms ease;"
                          :style="calcDp === 50 ? 'background:var(--accent);color:var(--accent-fg);border:1px solid var(--accent);' : 'background:var(--surface);color:var(--ink);border:1px solid var(--line-strong);'">
                    50% SOP MOU
                  </button>
                  <button type="button" id="preset-dp-100" @click="calcDp = 100"
                          :aria-pressed="calcDp === 100 ? 'true' : 'false'"
                          style="min-height:44px;padding:8px 10px;border-radius:6px;font-family:inherit;font-size:0.8rem;font-weight:700;cursor:pointer;transition:background-color 150ms ease, border-color 150ms ease, color 150ms ease;"
                          :style="calcDp === 100 ? 'background:var(--accent);color:var(--accent-fg);border:1px solid var(--accent);' : 'background:var(--surface);color:var(--ink);border:1px solid var(--line-strong);'">
                    100% Lunas
                  </button>
                </div>
              </div>
            </div>

            <!-- Live Calculation Ledger -->
            <div style="padding:24px;border-radius:6px;background:var(--surface);border:1px solid var(--line-strong);">
              <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:12px;border-bottom:1px solid var(--line);margin-bottom:14px;">
                <span class="font-num" style="font-size:0.72rem;font-weight:700;color:var(--muted);letter-spacing:0.08em;">RINCIAN KONTRAK</span>
                <span class="font-num" style="font-size:0.78rem;font-weight:700;color:var(--accent);" x-text="'Rp ' + Math.round(dispUnit).toLocaleString('id-ID') + ' / pcs'"></span>
              </div>

              <div style="font-size:0.82rem;color:var(--muted);margin-bottom:16px;">
                Material terpilih: <strong style="color:var(--ink);" x-text="calcFabrics[calcFabric]?.label"></strong>
              </div>

              <div style="display:flex;justify-content:space-between;align-items:baseline;margin-bottom:14px;">
                <span style="font-size:0.86rem;color:var(--muted);">Estimasi Total Kontrak</span>
                <strong id="calc-total-val" class="font-num" style="font-size:1.35rem;color:var(--ink);" x-text="'Rp ' + Math.round(dispTotal).toLocaleString('id-ID')"></strong>
              </div>

              <div style="border-top:1px dashed var(--line-strong);padding-top:14px;display:flex;flex-direction:column;gap:10px;margin-bottom:20px;font-size:0.85rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;">
                  <span style="color:var(--muted);">Termin I / DP <span class="font-num" x-text="calcDp + '%'"></span> (PO &amp; MOU)</span>
                  <strong id="calc-dp-val" class="font-num" style="color:var(--accent);font-size:1rem;" x-text="'Rp ' + Math.round(dispDp).toLocaleString('id-ID')"></strong>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;">
                  <span style="color:var(--muted);">Termin II / Pelunasan <span class="font-num" x-text="(100 - calcDp) + '%'"></span> (Maks 14 Hari Kerja)</span>
                  <strong id="calc-ln-val" class="font-num" style="color:var(--ink);font-size:1rem;" x-text="'Rp ' + Math.round(dispLn).toLocaleString('id-ID')"></strong>
                </div>
              </div>

              <a :href="'https://wa.me/6285716107394?text=' + encodeURIComponent('Halo PT Cahaya Binar Berlian, saya ingin mengajukan pemesanan ' + calcQty + ' pcs seragam dengan bahan ' + (calcFabrics[calcFabric]?.label || 'Toyobo Fodu') + ', skema DP ' + calcDp + '%, dan perkiraan estimasi nilai Rp ' + calcTotal.toLocaleString('id-ID') + '. Mohon informasi proposal dan PO resminya.')"
                 target="_blank" class="btn-primary" style="width:100%;">
                <i class="ph ph-whatsapp-logo" style="font-size:1.15rem;" aria-hidden="true"></i>
                <span class="roll-text">
                  <span>Kirim Rincian via WhatsApp Resmi</span>
                  <span aria-hidden="true">Kirim Rincian via WhatsApp Resmi</span>
                </span>
                <i class="ph ph-arrow-right btn-arrow" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 08: FAQ PENGADAAN (#faq)
         Pure Editorial Ruled Rows (Zero boxed cards)
         ======================================================================= -->
    <section id="faq" class="slice-section" style="padding:clamp(68px, 8vw, 108px) 0;border-bottom:1px solid var(--line);" x-data="{ activeFaq: 1 }">
      <div class="slice-seam-line" aria-hidden="true"></div>
      <div class="wrap faq-grid">
        <div class="slice-header">
          <p class="spec-index" style="margin-bottom:10px;">07 / TANYA JAWAB</p>
          <h2 class="font-editorial reveal-heading" style="font-size:clamp(1.85rem, 3vw, 2.5rem);font-weight:500;line-height:1.15;letter-spacing:-0.025em;margin-bottom:12px;">
            Ketentuan Pengadaan, Sampel &amp; Garansi
          </h2>
          <p style="font-size:0.9rem;color:var(--muted);line-height:1.65;">
            Ringkasan aturan operasional pengadaan institusi di PT Cahaya Binar Berlian.
          </p>
        </div>

        <div id="faq-list" class="ruled-list">
          <div class="ruled-item">
            <button type="button" class="ruled-trigger" @click="activeFaq = (activeFaq === 1 ? null : 1)" :aria-expanded="activeFaq === 1 ? 'true' : 'false'">
              <span>Berapa jumlah minimum pemesanan (MOQ) di Orinamia?</span>
              <span class="font-num" style="color:var(--accent);font-size:1.3rem;transition:transform 180ms ease;" :style="activeFaq === 1 ? 'transform:rotate(45deg)' : ''">+</span>
            </button>
            <div x-show="activeFaq === 1" x-collapse style="padding-bottom:20px;font-size:0.9rem;color:var(--muted);line-height:1.7;">
              Pesanan dimulai dari <strong>10 pcs</strong> untuk unit klinik, dokter spesialis, atau komunitas. Untuk rumah sakit dan korporasi besar, kapasitas produksi mencapai <strong>10.000+ pcs per bulan</strong> dengan jadwal pengiriman bertahap.
            </div>
          </div>

          <div class="ruled-item">
            <button type="button" class="ruled-trigger" @click="activeFaq = (activeFaq === 2 ? null : 2)" :aria-expanded="activeFaq === 2 ? 'true' : 'false'">
              <span>Apakah tersedia pembuatan sampel fitting sebelum produksi massal?</span>
              <span class="font-num" style="color:var(--accent);font-size:1.3rem;transition:transform 180ms ease;" :style="activeFaq === 2 ? 'transform:rotate(45deg)' : ''">+</span>
            </button>
            <div x-show="activeFaq === 2" x-cloak x-collapse style="padding-bottom:20px;font-size:0.9rem;color:var(--muted);line-height:1.7;">
              Tersedia. Pesanan institusi mendapatkan fasilitas 1 set sample fitting lengkap beserta swatch kain asli dan approval bordir komputer sebelum pemotongan rol kain dilakukan.
            </div>
          </div>

          <div class="ruled-item">
            <button type="button" class="ruled-trigger" @click="activeFaq = (activeFaq === 3 ? null : 3)" :aria-expanded="activeFaq === 3 ? 'true' : 'false'">
              <span>Bagaimana prosedur invoice, faktur, dan rekening pembayaran?</span>
              <span class="font-num" style="color:var(--accent);font-size:1.3rem;transition:transform 180ms ease;" :style="activeFaq === 3 ? 'transform:rotate(45deg)' : ''">+</span>
            </button>
            <div x-show="activeFaq === 3" x-cloak x-collapse style="padding-bottom:20px;font-size:0.9rem;color:var(--muted);line-height:1.7;">
              Seluruh dokumen penagihan diterbitkan atas nama badan hukum <strong>PT Cahaya Binar Berlian</strong> dengan kop resmi AHU &amp; NIB. Pembayaran ditransfer melalui rekening giro perusahaan <strong>BSI 7273909413</strong>.
            </div>
          </div>

          <div class="ruled-item">
            <button type="button" class="ruled-trigger" @click="activeFaq = (activeFaq === 4 ? null : 4)" :aria-expanded="activeFaq === 4 ? 'true' : 'false'">
              <span>Apakah ada garansi bila ditemukan cacat jahitan atau selisih ukuran?</span>
              <span class="font-num" style="color:var(--accent);font-size:1.3rem;transition:transform 180ms ease;" :style="activeFaq === 4 ? 'transform:rotate(45deg)' : ''">+</span>
            </button>
            <div x-show="activeFaq === 4" x-cloak x-collapse style="padding-bottom:20px;font-size:0.9rem;color:var(--muted);line-height:1.7;">
              Kami memberikan <strong>garansi perbaikan dan retur gratis 14 hari kerja</strong> pasca barang diterima jika terdapat cacat jahitan, kancing bermasalah, atau ukuran di luar toleransi tabel PO.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =======================================================================
         SECTION 09: LEGALITAS & KONTAK AKHIR (#legalitas)
         ======================================================================= -->
    <section id="legalitas" class="slice-section" style="padding:clamp(64px, 7vw, 96px) 0;background:var(--surface-alt);border-bottom:1px solid var(--line);">
      <div class="slice-seam-line" aria-hidden="true"></div>
      <div class="wrap">
        <div class="slice-header" style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:20px;margin-bottom:32px;">
          <div style="max-width:600px;">
            <p class="spec-index" style="margin-bottom:10px;">08 / AKUNTABILITAS HUKUM</p>
            <h2 class="font-editorial reveal-heading" style="font-size:clamp(1.9rem, 3.2vw, 2.75rem);font-weight:500;line-height:1.14;letter-spacing:-0.025em;">
              Siap Mendukung Pengadaan Resmi Instansi &amp; Perusahaan Anda
            </h2>
          </div>
          <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a href="https://wa.me/6285716107394?text=Halo%20PT%20Cahaya%20Binar%20Berlian,%20saya%20ingin%20mengajukan%20penawaran%20seragam" target="_blank" class="btn-primary">
              <i class="ph ph-whatsapp-logo" style="font-size:1.15rem;" aria-hidden="true"></i>
              <span class="roll-text">
                <span>Hubungi 0857 1610 7394</span>
                <span aria-hidden="true">Hubungi 0857 1610 7394</span>
              </span>
            </a>
            @auth
              <a href="{{ route('dashboard') }}" class="btn-outline">Buka SIMORIN &rarr;</a>
            @else
              <a href="{{ route('login') }}" class="btn-outline">Masuk SIMORIN &rarr;</a>
            @endauth
          </div>
        </div>

        <div id="legalitas-strip" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));border:1px solid var(--line-strong);border-radius:8px;overflow:hidden;background:var(--surface);">
          <div class="legal-cell" style="padding:20px;border-right:1px solid var(--line);border-bottom:1px solid var(--line);">
            <div style="font-size:0.72rem;color:var(--muted);font-weight:600;">Badan Hukum</div>
            <div style="font-weight:700;font-size:0.98rem;margin-top:4px;">PT Cahaya Binar Berlian</div>
          </div>
          <div class="legal-cell" style="padding:20px;border-right:1px solid var(--line);border-bottom:1px solid var(--line);">
            <div style="font-size:0.72rem;color:var(--muted);font-weight:600;">SK Kemenkumham RI</div>
            <div class="font-num" style="font-weight:700;font-size:0.84rem;color:var(--accent);margin-top:4px;white-space:normal;">AHU-0202685.AH.01.30. Tahun 2024</div>
          </div>
          <div class="legal-cell" style="padding:20px;border-right:1px solid var(--line);border-bottom:1px solid var(--line);">
            <div style="font-size:0.72rem;color:var(--muted);font-weight:600;">Nomor Induk Berusaha</div>
            <div class="font-num" style="font-weight:700;font-size:0.95rem;margin-top:4px;">2104240036065</div>
          </div>
          <div class="legal-cell" style="padding:20px;border-bottom:1px solid var(--line);">
            <div style="font-size:0.72rem;color:var(--muted);font-weight:600;">Rekening Perseroan</div>
            <div class="font-num" style="font-weight:700;font-size:0.95rem;margin-top:4px;">BSI 7273909413</div>
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- AWWWARDS FOOTER FINALE -->
  <footer style="padding:64px 0 32px;background:var(--surface);">
    <div class="wrap">
      <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(230px, 1fr));gap:32px;padding-bottom:44px;border-bottom:1px solid var(--line);">
        <div>
          <div class="font-editorial" style="font-size:2rem;font-weight:500;letter-spacing:-0.02em;line-height:1;margin-bottom:10px;">
            Orinamia.
          </div>
          <p style="font-size:0.84rem;color:var(--muted);line-height:1.68;max-width:34ch;">
            Rumah jahit dan konveksi seragam medis OKA, kemeja PDH/PDL, serta pakaian kerja institusi di bawah PT Cahaya Binar Berlian.
          </p>
        </div>

        <div>
          <h4 class="font-num" style="font-size:0.72rem;font-weight:700;letter-spacing:0.1em;color:var(--muted);text-transform:uppercase;margin-bottom:12px;">Workshop &amp; Administrasi</h4>
          <p style="font-size:0.84rem;color:var(--muted);line-height:1.7;">
            Workshop: Jl. Cibodas Raya No. 10 D Perum 1, Karawaci, Tangerang.<br>
            Administrasi: Jl. Tongkol Raya No. 20C Perum 1, Karawaci, Tangerang.
          </p>
        </div>

        <div>
          <h4 class="font-num" style="font-size:0.72rem;font-weight:700;letter-spacing:0.1em;color:var(--muted);text-transform:uppercase;margin-bottom:12px;">Kontak &amp; Sistem</h4>
          <p style="font-size:0.84rem;color:var(--muted);line-height:1.7;">
            WhatsApp Resmi: <strong class="font-num" style="color:var(--ink);">0857 1610 7394</strong><br>
            Jam Operasional: Senin s.d. Sabtu, 08.00 - 17.00 WIB<br>
            Portal Internal: <a href="{{ route('login') }}" style="color:var(--accent);font-weight:600;text-decoration:underline;text-underline-offset:3px;">Masuk SIMORIN</a>
          </p>
        </div>
      </div>

      <div style="padding-top:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;font-size:0.78rem;color:var(--muted);">
        <span>&copy; 2015 - {{ date('Y') }} PT Cahaya Binar Berlian (Orinamia Daily Wear). Seluruh hak cipta dilindungi.</span>
        <span class="font-num" style="font-size:0.72rem;">KARAWACI, TANGERANG / ID</span>
      </div>
    </div>
  </footer>

  <!-- FLAT CRISP CURSOR PREVIEW CARD (GSAP quickTo lerped + velocity tilt) -->
  <div class="cursor-preview-card"
       id="archive-cursor-card"
       aria-hidden="true">
    <template x-if="cursorPreview.item">
      <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
          <span class="font-num" style="font-size:0.7rem;font-weight:700;color:var(--accent);" x-text="'ARSIP #' + cursorPreview.item.code"></span>
          <span class="spec-tag" style="font-size:0.64rem;" x-text="cursorPreview.item.categoryBadge"></span>
        </div>
        <div style="font-size:0.95rem;font-weight:700;color:var(--ink);margin-bottom:4px;" x-text="cursorPreview.item.title"></div>
        <div style="font-size:0.75rem;color:var(--muted);margin-bottom:10px;" x-text="cursorPreview.item.material"></div>
        <div style="border-top:1px dashed var(--line);padding-top:8px;display:flex;flex-direction:column;gap:4px;font-size:0.72rem;">
          <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Jahitan</span><span class="font-num" style="font-weight:600;" x-text="cursorPreview.item.isoStitch"></span></div>
          <div style="display:flex;justify-content:space-between;"><span style="color:var(--muted);">Kekuatan</span><span style="font-weight:600;color:var(--ok);" x-text="cursorPreview.item.strength"></span></div>
        </div>
      </div>
    </template>
  </div>

  <!-- SLIDE-OVER CRAFTSMANSHIP DOSSIER DRAWER -->
  <div class="dossier-backdrop"
       x-show="activeDossier !== null"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="opacity-0"
       x-transition:enter-end="opacity-100"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="opacity-100"
       x-transition:leave-end="opacity-0"
       @click.self="closeDossier()"
       @keydown.escape.window="closeDossier()"
       x-cloak>
    <div class="dossier-panel" role="dialog" aria-modal="true" aria-label="Lembar Spesifikasi Teknis">
      <template x-if="activeDossier">
        <div style="display:flex;flex-direction:column;gap:20px;">
          <div style="display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--line);padding-bottom:14px;">
            <span class="font-num" style="font-size:0.76rem;font-weight:700;color:var(--accent);" x-text="'DOSSIER #' + activeDossier.code + ' / ' + activeDossier.categoryBadge"></span>
            <button type="button" @click="closeDossier()" class="btn-outline" style="min-height:38px;padding:6px 12px;font-size:0.78rem;">
              Tutup [Esc]
            </button>
          </div>

          <div>
            <h3 class="font-editorial" style="font-size:1.75rem;line-height:1.18;font-weight:500;margin-bottom:8px;" x-text="activeDossier.title"></h3>
            <p style="font-size:0.88rem;color:var(--muted);line-height:1.65;" x-text="activeDossier.lead"></p>
          </div>

          <div style="padding:16px;background:var(--surface-alt);border-radius:6px;border:1px solid var(--line);">
            <div class="font-num" style="font-size:0.72rem;font-weight:700;color:var(--accent);margin-bottom:8px;">POLA &amp; ERGONOMI</div>
            <p style="font-size:0.84rem;color:var(--ink);line-height:1.6;margin-bottom:12px;" x-text="activeDossier.patternNotes"></p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;font-size:0.78rem;">
              <div style="padding:8px 10px;background:var(--surface);border:1px solid var(--line);border-radius:4px;">
                <div style="color:var(--muted);">Kampuh</div>
                <strong x-text="activeDossier.seamAllowance"></strong>
              </div>
              <div style="padding:8px 10px;background:var(--surface);border:1px solid var(--line);border-radius:4px;">
                <div style="color:var(--muted);">Interlining</div>
                <strong x-text="activeDossier.interlining"></strong>
              </div>
            </div>
          </div>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:0.8rem;">
            <div class="draft-frame" style="padding:12px;"><div style="color:var(--muted);font-size:0.7rem;">Kelas ISO</div><strong class="font-num" style="color:var(--accent);" x-text="activeDossier.isoStitch"></strong></div>
            <div class="draft-frame" style="padding:12px;"><div style="color:var(--muted);font-size:0.7rem;">Kerapatan</div><strong class="font-num" x-text="activeDossier.spi"></strong></div>
            <div class="draft-frame" style="padding:12px;"><div style="color:var(--muted);font-size:0.7rem;">Benang</div><strong x-text="activeDossier.thread"></strong></div>
            <div class="draft-frame" style="padding:12px;"><div style="color:var(--muted);font-size:0.7rem;">Kunci Saku</div><strong style="color:var(--ok);" x-text="activeDossier.reinforcement"></strong></div>
          </div>

          <div style="font-size:0.82rem;border-top:1px solid var(--line);padding-top:14px;display:flex;flex-direction:column;gap:6px;">
            <div><strong>Autoklaf:</strong> <span style="color:var(--muted);" x-text="activeDossier.autoclave"></span></div>
            <div><strong>Beban Saku:</strong> <span style="color:var(--muted);" x-text="activeDossier.pocketLoad"></span></div>
            <div><strong>Ketahanan Warna:</strong> <span style="color:var(--muted);" x-text="activeDossier.colorfastness"></span></div>
          </div>

          <div style="margin-top:auto;padding-top:16px;border-top:1px solid var(--line);display:flex;flex-direction:column;gap:10px;">
            <div style="display:flex;justify-content:space-between;font-size:0.82rem;">
              <span style="color:var(--muted);">Lead Time / MOQ</span>
              <strong class="font-num" x-text="activeDossier.leadTime + ' / ' + activeDossier.minOrder"></strong>
            </div>
            <a :href="'https://wa.me/6285716107394?text=' + encodeURIComponent('Halo Tim Atelier PT Cahaya Binar Berlian, saya ingin meminta penawaran untuk: ' + activeDossier.title + ' (' + activeDossier.material + ', ' + activeDossier.isoStitch + ').')"
               target="_blank" class="btn-primary" style="width:100%;">
              <i class="ph ph-whatsapp-logo" style="font-size:1.15rem;" aria-hidden="true"></i>
              <span>Minta Surat Penawaran &amp; Sampel Bahan</span>
            </a>
          </div>
        </div>
      </template>
    </div>
  </div>

  <!-- QUIET TAILOR BASTING SEAM RAIL (Desktop >= 1360px, GSAP Velocity Tilt) -->
  <aside class="atelier-seam-rail" aria-hidden="true">
    <div class="seam-thread-track">
      <div class="seam-thread-stitched" :style="'height: ' + scrollPercent + '%'"></div>
    </div>
    <div class="floating-seam-needle"
         id="atelier-rail-needle"
         :style="'top: ' + Math.min(96, Math.max(2, scrollPercent)) + '%; transform: translate(-50%, -50%);'">
      <svg width="16" height="28" viewBox="0 0 24 38" fill="none" id="atelier-rail-needle-svg">
        <path d="M12 0 L14.5 12 L13.5 34 L12 38 L10.5 34 L9.5 12 Z" fill="var(--ink)"/>
        <ellipse cx="12" cy="7" rx="1.1" ry="3" fill="var(--ground)"/>
        <path d="M12 7 C15 5, 18 8, 21 4" stroke="var(--accent)" stroke-width="1.4" stroke-linecap="round"/>
      </svg>
      <div class="needle-depth-readout font-num" x-text="Math.round(scrollPercent) + '%'"></div>
    </div>
  </aside>

  <script>
    function slidingTabs() {
      return {
        x: 4,
        w: 0,
        get indicatorStyle() {
          return this.w > 0 ? `transform: translateX(${this.x}px); width: ${this.w}px;` : 'opacity:0;';
        },
        sync(el) {
          if (!el) return;
          this.$nextTick(() => {
            this.x = el.offsetLeft;
            this.w = el.offsetWidth;
          });
        }
      };
    }

    function globalLandingTracker() {
      return {
        scrollPercent: 0,
        lastScrollY: 0,
        isScrollingDown: true,
        liveTime: '',
        catalogView: 'archive',
        archiveVol: 'all',
        cursorPreview: { visible: false, x: 0, y: 0, item: null },
        activeDossier: null,
        archiveItems: [
          {
            code: '01',
            title: 'Baju OKA Kamar Bedah Mayor & ICU',
            category: 'medis',
            volume: '01',
            categoryBadge: 'Medis & OKA',
            material: 'Katun Toyobo Fodu Grade A (210 GSM)',
            weave: 'Plain high-density 133x72 combed cotton 40s/2',
            isoStitch: 'ISO 301 & ISO 401',
            spi: '12 - 14 SPI',
            thread: 'Core-Spun Poly 40/2 Panas Autoklaf',
            reinforcement: 'Double Bar-Tack 42 Tusukan',
            strength: 'Uji Tarik Saku > 2.5 kg',
            autoclave: 'Lolos sterilisasi 121°C tekanan 1.2 Bar',
            pocketLoad: '2.5 kg (stetoskop, tensimeter, tablet medis)',
            colorfastness: 'Skala 4.5/5 tahan pencucian klorin RS',
            seamAllowance: '1.5 cm kampuh balik tertutup',
            interlining: 'Fusible Interlining Kerah Jerman',
            lead: 'Dirancang khusus untuk dokter spesialis bedah dan tim perawat kamar operasi dengan katun Toyobo Fodu 210 GSM.',
            patternNotes: 'Pola ergonomis dengan kelonggaran gerak 6 cm pada lingkar dada dan kampuh balik tertutup agar lembut di kulit selama shift panjang.',
            leadTime: '7 - 10 Hari Kerja',
            minOrder: '10 Pcs'
          },
          {
            code: '02',
            title: 'Scrub Medis Ergonomis Nakes & Jaga Malam',
            category: 'medis',
            volume: '01',
            categoryBadge: 'Medis & OKA',
            material: 'Poly-Viscose Cotton Twill (195 GSM)',
            weave: 'Twill 3/1 elastisitas mekanis tanpa spandeks getas',
            isoStitch: 'ISO 514 Mock Safety',
            spi: '12 SPI',
            thread: 'Polyester Filament High-Tenacity',
            reinforcement: 'Bar-Tack Segitiga 28 Tusukan',
            strength: 'Elastisitas Gerak Aktif',
            autoclave: 'Tahan cuci suhu 75°C cairan antiseptik',
            pocketLoad: '2.0 kg (5 saku fungsional atas dan celana)',
            colorfastness: 'Skala 4.5/5 Standar ISO 105-C06',
            seamAllowance: '1.2 cm jahitan 4 benang terpadu',
            interlining: 'Lis leher V-Neck anti melar',
            lead: 'Seragam poliklinik dan jaga malam berpotongan ergonomis dengan penataan 5 saku instrumen fungsional.',
            patternNotes: 'Celana straight/jogger dengan pinggang serut elastis ganda, tali internal, dan belahan ventilasi samping.',
            leadTime: '7 - 10 Hari Kerja',
            minOrder: '10 Pcs'
          },
          {
            code: '03',
            title: 'Snelli Jas Dokter & Laboratorium Eksekutif',
            category: 'medis',
            volume: '01',
            categoryBadge: 'Jas Medis',
            material: 'American Drill 1919 Super + Puring Asahi',
            weave: 'Diagonal twill 2/1 rapat, tidak tembus pandang',
            isoStitch: 'ISO 301 & ISO 504',
            spi: '13 SPI',
            thread: 'Spun Polyester Glace Finish',
            reinforcement: 'Jahitan Silang Kancing 4 Lubang',
            strength: 'Kerah Kaku Seumur Pakai',
            autoclave: 'Tahan setrika panas & dry clean berulang',
            pocketLoad: '1.8 kg (saku dada & kantong dalam)',
            colorfastness: 'Putih medis tahan oksidasi kekuningan',
            seamAllowance: '1.5 cm kamso rapi bersih',
            interlining: 'Fusible Canvas Jerman Press 140°C',
            lead: 'Jas dokter untuk konsulen, spesialis, dan tenaga laboratorium dengan kerah notch lapel simetris.',
            patternNotes: 'Pola tailor pria dan wanita terpisah, kerah dipress mesin fusi pneumatik agar tidak bergelembung saat disetrika.',
            leadTime: '10 - 14 Hari Kerja',
            minOrder: '10 Pcs'
          },
          {
            code: '04',
            title: 'Kemeja PDH Eksekutif & Dinas Korporat',
            category: 'korporat',
            volume: '02',
            categoryBadge: 'Korporat & Dinas',
            material: 'Katun Nagata Drill / Tropical (225 GSM)',
            weave: 'Tenun padat anti kusut dengan sirkulasi mikro',
            isoStitch: 'Twin-Needle ISO 301',
            spi: '12 - 14 SPI',
            thread: 'Coats Poly 40/2 Tahan Gesekan',
            reinforcement: 'Bar-Tack Penutup Saku & Manset',
            strength: 'Kuat Tarik > 40 N/cm2',
            autoclave: 'Tahan cuci mesin industri 50+ siklus',
            pocketLoad: '1.5 kg (2 saku dada lipit berkancing)',
            colorfastness: 'Skala 4.0/5 standar pakaian dinas',
            seamAllowance: '1.5 cm kamso obras 5 benang',
            interlining: 'Interlining kerah kaku & manset',
            lead: 'Pakaian Dinas Harian untuk BUMN, instansi pemerintah, dan korporasi lengkap dengan bordir komputer rapat.',
            patternNotes: 'Tersedia regular fit dan slim fit dengan keliman bahu jarum ganda simetris dan pangkat pundak.',
            leadTime: '10 - 14 Hari Kerja',
            minOrder: '12 Pcs'
          },
          {
            code: '05',
            title: 'Kemeja Safety K3 Tambang, Migas & Lapangan',
            category: 'industri',
            volume: '02',
            categoryBadge: 'Safety K3 & PDL',
            material: 'Ripstop Heavy Grid 240 GSM + 3M Scotchlite',
            weave: 'Anyaman kotak ripstop 5x5 mm penahan sobek',
            isoStitch: 'Triple Chainstitch ISO 401',
            spi: '11 - 12 SPI',
            thread: 'Heavy Nylon Bonded No. 30',
            reinforcement: 'Double Bar-Tack 42 Tusukan',
            strength: 'Uji Tarik Sobek > 600 N',
            autoclave: 'Tahan pencucian lapangan industri berat',
            pocketLoad: '3.0 kg (saku kargo ganda + slot HT)',
            colorfastness: 'Hi-Vis stabil terpapar sinar UV',
            seamAllowance: '1.8 cm kampuh pipih jarum tiga',
            interlining: 'Reflektor 3M ANSI/ISEA 107 Level 2',
            lead: 'Kemeja lapangan K3 dengan pita reflektif Scotchlite 3M untuk area proyek, tambang, dan tanggap darurat.',
            patternNotes: 'Dilengkapi ventilasi jaring punggung (yoke venting) serta kancing penahan lipatan lengan.',
            leadTime: '12 - 16 Hari Kerja',
            minOrder: '20 Pcs'
          },
          {
            code: '06',
            title: 'Jas Almamater Kampus & Blazer Komunitas',
            category: 'apparel',
            volume: '02',
            categoryBadge: 'Almamater & Blazer',
            material: 'Valextra High Twist (280 GSM)',
            weave: 'High-twist woven jatuh rapi & anti kusut',
            isoStitch: 'ISO 301 & Blindstitch',
            spi: '12 SPI',
            thread: 'Silk-Poly Match Tone',
            reinforcement: 'Busa Bahu Felting Simetris',
            strength: 'Siluet Tegap Standar Tailor',
            autoclave: 'Dry clean & steam press',
            pocketLoad: '1.2 kg (saku tempel & paspol dalam)',
            colorfastness: 'Warna pekat tahan paparan keringat',
            seamAllowance: '1.5 cm full puring Asahi',
            interlining: 'Kain keras dada & pundak tailor',
            lead: 'Jas universitas dan blazer organisasi dengan full puring Asahi, busa bahu simetris, serta bordir emblem 3D.',
            patternNotes: 'Pola berfuring penuh dilengkapi saku paspol internal dan keliman sum rahasia tanpa benang luar.',
            leadTime: '14 - 21 Hari Kerja',
            minOrder: '20 Pcs'
          }
        ],
        get filteredArchiveItems() {
          if (this.archiveVol === 'all') return this.archiveItems;
          if (this.archiveVol === 'medis') return this.archiveItems.filter(i => i.volume === '01');
          if (this.archiveVol === 'korporat') return this.archiveItems.filter(i => i.volume === '02');
          return this.archiveItems;
        },
        onArchiveHover(item, e) {
          if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
          this.cursorPreview.item = item;
          this.cursorPreview.visible = true;
          if (window.__atelierPreview) {
            window.__atelierPreview.show(e.clientX, e.clientY);
          }
        },
        onArchiveMouseMove(e) {
          if (!this.cursorPreview.visible) return;
          if (window.__atelierPreview) {
            window.__atelierPreview.move(e.clientX, e.clientY);
          }
        },
        onArchiveLeave() {
          this.cursorPreview.visible = false;
          this.cursorPreview.item = null;
          if (window.__atelierPreview) {
            window.__atelierPreview.hide();
          }
        },
        openDossier(item) {
          this.onArchiveLeave();
          this.activeDossier = item;
        },
        closeDossier() {
          this.activeDossier = null;
        },
        updateClock() {
          const now = new Date();
          const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
          const wib = new Date(utc + (7 * 3600000));
          this.liveTime = [wib.getHours(), wib.getMinutes(), wib.getSeconds()]
            .map(n => String(n).padStart(2, '0')).join(':') + ' WIB';
        },
        initTracker() {
          this.updateClock();
          setInterval(() => this.updateClock(), 1000);

          const updateScroll = () => {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
            this.scrollPercent = scrollHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / scrollHeight) * 100)) : 0;
            this.isScrollingDown = scrollTop >= this.lastScrollY;
            this.lastScrollY = scrollTop;
          };
          window.addEventListener('scroll', updateScroll, { passive: true });
          updateScroll();
        }
      };
    }

    function interactiveSlicer() {
      return {
        slicingSubTab: 'slicer',
        split: 50,
        activePreset: '50',
        isDragging: false,
        userInteracted: false,
        initSlicer() {
          window.addEventListener('orinamia:slicer-demo', () => {
            if (this.userInteracted || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            if (typeof anime === 'undefined') return;
            anime.timeline({ targets: this, easing: 'easeInOutCubic' })
              .add({ split: 66, duration: 540 })
              .add({ split: 38, duration: 580 })
              .add({ split: 50, duration: 480 });
          }, { once: true });
        },
        setPreset(val, key) {
          this.userInteracted = true;
          this.activePreset = key;
          const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
          if (!reduced && typeof anime !== 'undefined') {
            anime.remove(this);
            anime({
              targets: this,
              split: val,
              duration: 420,
              easing: 'easeOutQuint'
            });
          } else {
            this.split = val;
          }
        },
        onMouseMove(e) {
          if (!this.isDragging) return;
          this.userInteracted = true;
          const rect = e.currentTarget.getBoundingClientRect();
          const x = Math.max(0, Math.min(e.clientX - rect.left, rect.width));
          this.split = Math.round((x / rect.width) * 100);
          this.activePreset = 'custom';
        },
        onTouchMove(e) {
          if (!e.touches || e.touches.length === 0) return;
          this.userInteracted = true;
          const rect = e.currentTarget.getBoundingClientRect();
          const x = Math.max(0, Math.min(e.touches[0].clientX - rect.left, rect.width));
          this.split = Math.round((x / rect.width) * 100);
          this.activePreset = 'custom';
        }
      };
    }

    function garmentStudio() {
      return {
        selectedColor: 'toska',
        sleeveType: 'pendek',
        showEmbroidery: true,
        swapping: false,
        colors: {
          toska: { name: 'Toska (Kamar Bedah)', hex: '#20B2AA', unit: 'Kamar Bedah Mayor & ICU', pantone: '16-5127 TCX', desc: 'Standar ruang operasi kamar bedah mayor, membantu meredam kelelahan mata di bawah lampu tindakan.' },
          navy: { name: 'Navy Blue (Eksekutif)', hex: '#1B2A4A', unit: 'Dokter Spesialis & Rawat Inap', pantone: '19-3832 TCX', desc: 'Nuansa formal dan tenang, sering dipilih untuk konsulen serta pimpinan unit medis.' },
          maroon: { name: 'Maroon (IGD / Emergency)', hex: '#800000', unit: 'Instalasi Gawat Darurat', pantone: '19-1528 TCX', desc: 'Kontras tinggi dan mudah dikenali pada situasi tindakan cepat di ruang resusitasi.' },
          hijau: { name: 'Hijau Kamar Operasi', hex: '#2E8B57', unit: 'Bedah Umum & Anestesi', pantone: '18-5620 TCX', desc: 'Warna klasik bedah dengan keseimbangan optik yang nyaman untuk pencahayaan ruang operasi.' },
          hijau_muda: { name: 'Hijau Sage Lembut', hex: '#86B595', unit: 'Poliklinik & Pediatri', pantone: '15-6315 TCX', desc: 'Atmosfer menenangkan untuk layanan pasien anak, poli rawat jalan, dan klinik pratama.' },
          soft_pink: { name: 'Soft Pink (Kebidanan)', hex: '#F4B0C7', unit: 'Ruang VK & Kebidanan', pantone: '13-2006 TCX', desc: 'Hangat dan ramah untuk tim kebidanan, ruang bersalin, serta perawat neonatus.' },
          pink_fanta: { name: 'Pink Fanta (Estetika)', hex: '#E63488', unit: 'Klinik Kecantikan & Dental', pantone: '18-2043 TCX', desc: 'Karakter segar dan rapi untuk klinik kulit, estetika, dan praktik dokter gigi.' },
          biru_muda: { name: 'Biru Muda (Hemodialisa)', hex: '#77B8DE', unit: 'Hemodialisa & Rehab Medik', pantone: '14-4115 TCX', desc: 'Sejuk di pandangan, sesuai untuk unit terapi berkala dan rehabilitasi medik.' },
          biru_benhur: { name: 'Biru Benhur (Laboratorium)', hex: '#0047AB', unit: 'Laboratorium & Farmasi RS', pantone: '18-3949 TCX', desc: 'Warna kuat dan tidak mudah kusam, cocok bagi tim analis patologi dan farmasi.' },
          ungu: { name: 'Ungu Royal (Radiologi)', hex: '#7A3B7E', unit: 'Radiologi & Diagnostik', pantone: '18-3224 TCX', desc: 'Identitas pembeda yang jelas untuk unit radiografer dan penunjang diagnostik.' },
          kuning: { name: 'Kuning Kunyit (CSSD)', hex: '#D89E13', unit: 'CSSD & Unit Sterilisasi', pantone: '14-0848 TCX', desc: 'Visibilitas tinggi guna mendukung protokol zona sterilisasi instrumen medis.' },
          orange: { name: 'Orange Bright (Paramedis)', hex: '#E06B20', unit: 'Tim Ambulans & Evakuasi', pantone: '16-1359 TCX', desc: 'Mudah terlihat dari jarak jauh untuk kru tanggap darurat dan evakuasi medis.' },
          putih: { name: 'Putih Medis Klasik', hex: '#FFFFFF', unit: 'Residen & Keperawatan Umum', pantone: '11-0601 TCX', desc: 'Representasi kebersihan dan kerapian standar layanan keperawatan rumah sakit.' }
        },
        getColorHex() {
          return this.colors[this.selectedColor]?.hex || '#20B2AA';
        },
        getColorData() {
          return this.colors[this.selectedColor] || this.colors.toska;
        },
        triggerSwap() {
          if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
          this.swapping = true;
          setTimeout(() => { this.swapping = false; }, 160);
        },
        selectColor(key) {
          if (this.selectedColor === key) return;
          this.triggerSwap();
          this.selectedColor = key;
        },
        setSleeve(type) {
          if (this.sleeveType === type) return;
          this.triggerSwap();
          this.sleeveType = type;
        }
      };
    }

    /* =========================================================================
       UNIFIED SINGLE-CLOCK MOTION ENGINE (GSAP 3 + ScrollTrigger + Lenis)
       Zero competing RAF loops, zero invisible fallback under reduced motion
       ========================================================================= */
    window.addEventListener('load', () => {
      const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const hasFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

      if (reducedMotion || typeof gsap === 'undefined') return;

      if (typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
      }

      // 1. Velocity-Reactive Typographic Marquee (Awwwards motion.md recipe)
      let marqueeLoop = null;
      const marqueeTrack = document.getElementById('atelier-marquee-track');
      if (marqueeTrack) {
        marqueeLoop = gsap.to(marqueeTrack, {
          xPercent: -50,
          ease: 'none',
          duration: 32,
          repeat: -1
        });
        marqueeTrack.addEventListener('pointerenter', () => gsap.to(marqueeLoop, { timeScale: 0.25, duration: 0.35, overwrite: true }));
        marqueeTrack.addEventListener('pointerleave', () => gsap.to(marqueeLoop, { timeScale: 1, duration: 0.45, overwrite: true }));
      }

      // 2. Tailor's Needle Velocity Tilt + Native Scroll Velocity Engine (100% Native Wheel/Trackpad, Zero Scroll-Hijack!)
      const railNeedleSvg = document.getElementById('atelier-rail-needle-svg');
      const setNeedleRot = railNeedleSvg ? gsap.quickTo(railNeedleSvg, 'rotation', { duration: 0.35, ease: 'power3.out' }) : null;
      let prevY = window.scrollY || 0;
      let velResetTimer = null;

      window.addEventListener('scroll', () => {
        const currY = window.scrollY || 0;
        const delta = currY - prevY;
        prevY = currY;

        if (setNeedleRot) {
          setNeedleRot(gsap.utils.clamp(-22, 22, -delta * 0.45));
        }

        if (marqueeLoop && Math.abs(delta) > 1) {
          const dir = delta < 0 ? -1 : 1;
          const boost = 1 + Math.min(Math.abs(delta) / 18, 3.0);
          gsap.to(marqueeLoop, { timeScale: dir * boost, duration: 0.28, overwrite: true });
          clearTimeout(velResetTimer);
          velResetTimer = setTimeout(() => {
            gsap.to(marqueeLoop, { timeScale: 1, duration: 0.65, overwrite: true });
            if (setNeedleRot) setNeedleRot(0);
          }, 140);
        }
      }, { passive: true });

      // 4. Archive Index Cursor Preview (quickTo inertia + subtle velocity tilt)
      const previewEl = document.getElementById('archive-cursor-card');
      if (previewEl && hasFinePointer) {
        const qx = gsap.quickTo(previewEl, 'x', { duration: 0.34, ease: 'power3.out' });
        const qy = gsap.quickTo(previewEl, 'y', { duration: 0.34, ease: 'power3.out' });
        const qr = gsap.quickTo(previewEl, 'rotation', { duration: 0.42, ease: 'power3.out' });
        let lastX = 0;

        window.__atelierPreview = {
          show(x, y) {
            lastX = x;
            const tx = Math.min(window.innerWidth - 324, x + 20);
            const ty = Math.min(window.innerHeight - 190, y + 18);
            gsap.set(previewEl, { x: tx, y: ty, rotation: 0 });
            gsap.to(previewEl, { autoAlpha: 1, scale: 1, duration: 0.24, ease: 'power3.out', overwrite: 'auto' });
          },
          move(x, y) {
            const tx = Math.min(window.innerWidth - 324, x + 20);
            const ty = Math.min(window.innerHeight - 190, y + 18);
            qx(tx);
            qy(ty);
            qr(gsap.utils.clamp(-4, 4, (x - lastX) * 0.16));
            lastX = x;
          },
          hide() {
            gsap.to(previewEl, { autoAlpha: 0, scale: 0.95, rotation: 0, duration: 0.18, ease: 'power2.out', overwrite: 'auto' });
          }
        };
      }

      // 5. Choreographed Hero Entrance (Continuous Handoff from Curtain Preloader)
      let heroPlayed = false;
      const playHeroEntrance = () => {
        if (heroPlayed) return;
        heroPlayed = true;
        const tl = gsap.timeline({ defaults: { ease: 'power4.out' } });
        tl.from('#hero-headline .line-inner', { yPercent: 108, duration: 0.72, stagger: 0.075 })
          .from('.hero-support', { y: 14, opacity: 0, duration: 0.54 }, '-=0.48')
          .from('.hero-actions', { y: 10, opacity: 0, duration: 0.46 }, '-=0.40')
          .from('.hero-ledger', { y: 16, opacity: 0, duration: 0.56 }, '-=0.44')
          .from('.hero-ledger .ledger-row', { x: -10, opacity: 0, duration: 0.42, stagger: 0.055, ease: 'power3.out' }, '-=0.42');
      };

      if (window.__orinamiaCurtainLifted) {
        playHeroEntrance();
      } else {
        window.addEventListener('orinamia:curtain-lift', playHeroEntrance, { once: true });
      }

      // 6. Mature Per-Slice Tailoring Choreography (Initialized AFTER Alpine x-for + Fonts settle!)
      const mountSliceAnimations = () => {
        if (typeof ScrollTrigger === 'undefined') return;

        // 6a. Hairline Tailor Seam Line draws left-to-right at the top of every slice
        document.querySelectorAll('.slice-seam-line').forEach((line) => {
          gsap.from(line, {
            scaleX: 0,
            duration: 0.9,
            ease: 'power3.out',
            scrollTrigger: {
              trigger: line.parentElement,
              start: 'top 86%',
              once: true
            }
          });
        });

        // 6b. Editorial Section Headers: index slide + clipped headline unveil + support wave
        document.querySelectorAll('.slice-header').forEach((header) => {
          const idx = header.querySelector('.spec-index');
          const h2 = header.querySelector('.reveal-heading');
          const p = header.querySelector('p:not(.spec-index)');
          const tl = gsap.timeline({
            scrollTrigger: {
              trigger: header,
              start: 'top 85%',
              once: true
            }
          });
          if (idx) {
            tl.from(idx, { x: -16, opacity: 0, duration: 0.45, ease: 'power3.out' }, 0);
          }
          if (h2) {
            tl.from(h2, {
              y: 30,
              opacity: 0,
              clipPath: 'inset(0 0 100% 0)',
              duration: 0.72,
              ease: 'power4.out',
              clearProps: 'clipPath'
            }, 0.06);
          }
          if (p) {
            tl.from(p, { y: 16, opacity: 0, duration: 0.52, ease: 'power3.out' }, 0.18);
          }
        });

        // 6c. Slice 01 (#slicing): Drafting Stage Unveil + 14 SPI Stitch Draw + Live Demo Sweep + Hotspots
        const slicerCanvas = document.getElementById('slicer-canvas');
        if (slicerCanvas) {
          gsap.from(slicerCanvas, {
            y: 32,
            opacity: 0,
            clipPath: 'inset(0 0 14% 0)',
            duration: 0.82,
            ease: 'power3.out',
            clearProps: 'clipPath',
            scrollTrigger: {
              trigger: slicerCanvas,
              start: 'top 84%',
              once: true,
              onEnter: () => window.dispatchEvent(new CustomEvent('orinamia:slicer-demo'))
            }
          });
        }

        const stitchPath = document.getElementById('slicer-atelier-stitch');
        if (stitchPath && typeof stitchPath.getTotalLength === 'function') {
          const len = stitchPath.getTotalLength();
          gsap.fromTo(stitchPath,
            { strokeDasharray: len, strokeDashoffset: len },
            {
              strokeDashoffset: 0,
              duration: 1.15,
              ease: 'power2.out',
              onComplete: () => { stitchPath.style.strokeDasharray = '5 3'; },
              scrollTrigger: {
                trigger: '#slicer-canvas',
                start: 'top 82%',
                once: true
              }
            }
          );
        }

        gsap.from('.hotspot-cell', {
          y: 22,
          opacity: 0,
          duration: 0.55,
          stagger: 0.08,
          ease: 'power3.out',
          scrollTrigger: {
            trigger: '.hotspot-strip',
            start: 'top 88%',
            once: true
          }
        });

        // 6d. Slice 02 (#tentang): Commitment Rows + Legal Entity Dossier Unveil
        gsap.from('.commitment-row', {
          x: -20,
          opacity: 0,
          duration: 0.52,
          stagger: 0.09,
          ease: 'power3.out',
          scrollTrigger: {
            trigger: '.tentang-commitments',
            start: 'top 86%',
            once: true
          }
        });

        const tentangDossier = document.getElementById('tentang-dossier');
        if (tentangDossier) {
          gsap.from(tentangDossier, {
            y: 32,
            opacity: 0,
            clipPath: 'inset(10% 0 0 0)',
            duration: 0.8,
            ease: 'power3.out',
            clearProps: 'clipPath',
            scrollTrigger: {
              trigger: tentangDossier,
              start: 'top 85%',
              once: true
            }
          });
        }

        // 6e. Slice 03 (#layanan / #arsip): Archive Index Rows + Fabric Specs Accordion
        const archiveRows = document.querySelectorAll('.archive-table .archive-row');
        if (archiveRows.length > 0) {
          gsap.from(archiveRows, {
            y: 22,
            opacity: 0,
            duration: 0.54,
            stagger: 0.065,
            ease: 'power3.out',
            scrollTrigger: {
              trigger: '.archive-table',
              start: 'top 85%',
              once: true
            }
          });
        }

        const fabricItems = document.querySelectorAll('#fabric-specs-block .ruled-item');
        if (fabricItems.length > 0) {
          gsap.from(fabricItems, {
            y: 18,
            opacity: 0,
            duration: 0.5,
            stagger: 0.08,
            ease: 'power3.out',
            scrollTrigger: {
              trigger: '#fabric-specs-block',
              start: 'top 86%',
              once: true
            }
          });
        }

        // 6f. Slice 04 (#medis): 13 Pantone Dye Swatches Cascade + OKA Drafting Plate Cloth Unveil
        const swatches = document.querySelectorAll('#medis-swatches .swatch-btn');
        if (swatches.length > 0) {
          gsap.from(swatches, {
            scale: 0.65,
            opacity: 0,
            duration: 0.44,
            stagger: 0.028,
            ease: 'power3.out',
            clearProps: 'transform',
            scrollTrigger: {
              trigger: '#medis-swatches',
              start: 'top 86%',
              once: true
            }
          });
        }

        const medisPlate = document.getElementById('medis-plate');
        if (medisPlate) {
          gsap.from(medisPlate, {
            y: 32,
            opacity: 0,
            clipPath: 'inset(10% 0 0 0)',
            duration: 0.82,
            ease: 'power3.out',
            clearProps: 'clipPath',
            scrollTrigger: {
              trigger: medisPlate,
              start: 'top 84%',
              once: true
            }
          });
        }

        // 6g. Slice 05 (#klien): Swiss Architectural Client Matrix Wave
        gsap.from('.client-cell', {
          y: 20,
          opacity: 0,
          duration: 0.5,
          stagger: 0.04,
          ease: 'power3.out',
          scrollTrigger: {
            trigger: '.client-matrix',
            start: 'top 85%',
            once: true
          }
        });

        // 6h. Slice 06 (#alur + #kalkulator): Process Steps + Estimator Frame
        gsap.from('.process-step', {
          y: 26,
          opacity: 0,
          duration: 0.58,
          stagger: 0.09,
          ease: 'power3.out',
          scrollTrigger: {
            trigger: '.process-strip',
            start: 'top 85%',
            once: true
          }
        });

        const kalkulatorEl = document.getElementById('kalkulator');
        if (kalkulatorEl) {
          gsap.from(kalkulatorEl, {
            y: 30,
            opacity: 0,
            scale: 0.985,
            duration: 0.72,
            ease: 'power3.out',
            clearProps: 'transform',
            scrollTrigger: {
              trigger: kalkulatorEl,
              start: 'top 85%',
              once: true
            }
          });
        }

        // 6i. Slice 07 (#faq) & Slice 08 (#legalitas): Ruled Items + Legal Datum Strip
        const faqItems = document.querySelectorAll('#faq-list .ruled-item');
        if (faqItems.length > 0) {
          gsap.from(faqItems, {
            y: 18,
            opacity: 0,
            duration: 0.5,
            stagger: 0.075,
            ease: 'power3.out',
            scrollTrigger: {
              trigger: '#faq-list',
              start: 'top 86%',
              once: true
            }
          });
        }

        const legalCells = document.querySelectorAll('#legalitas-strip .legal-cell');
        if (legalCells.length > 0) {
          gsap.from(legalCells, {
            y: 20,
            opacity: 0,
            duration: 0.52,
            stagger: 0.08,
            ease: 'power3.out',
            scrollTrigger: {
              trigger: '#legalitas-strip',
              start: 'top 88%',
              once: true
            }
          });
        }

        // Recalculate trigger positions once fonts finish loading & whenever layout height changes
        if (document.fonts && document.fonts.ready) {
          document.fonts.ready.then(() => ScrollTrigger.refresh());
        }
        let refreshTimer = null;
        if (typeof ResizeObserver !== 'undefined') {
          const ro = new ResizeObserver(() => {
            clearTimeout(refreshTimer);
            refreshTimer = setTimeout(() => ScrollTrigger.refresh(), 140);
          });
          ro.observe(document.body);
        }
        ScrollTrigger.refresh();
      };

      // Wait two animation frames after window load so Alpine x-for rows/swatches are in DOM
      requestAnimationFrame(() => requestAnimationFrame(mountSliceAnimations));
    });
  </script>
</body>
</html>
