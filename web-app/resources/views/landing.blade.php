<!DOCTYPE html><html lang="es"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>x3D-Print — Impresión corporativa y cotización al instante</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/logo-icon.svg') }}">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'brand-orange': '#F26522',
        'obsidian': '#121212',
        'meta-blue': '#1877F2',
        'ig-rose': '#C13584',
        'success': '#15803D',
        'on-success': '#FFFFFF',
        'warning': '#B45309',
        'on-warning': '#FFFFFF',
        'light-primary': '#B93F00',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#F26522',
        'light-on-primary-container': '#141414',
        'light-secondary': '#52525B',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#F4F4F5',
        'light-on-secondary-container': '#18181B',
        'light-tertiary': '#006492',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#CAE6FF',
        'light-on-tertiary-container': '#001E2F',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#410002',
        'light-background': '#FFFFFF',
        'light-on-background': '#141414',
        'light-surface': '#FFFFFF',
        'light-surface-dim': '#E4E4E7',
        'light-surface-bright': '#FFFFFF',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F5F5F7',
        'light-surface-container': '#ECECEF',
        'light-surface-container-high': '#E4E4E7',
        'light-surface-container-highest': '#D4D4D8',
        'light-on-surface': '#141414',
        'light-surface-variant': '#F4F4F5',
        'light-on-surface-variant': '#52525B',
        'light-outline': '#71717A',
        'light-outline-variant': '#E4E4E7',
        'light-inverse-surface': '#121212',
        'light-inverse-on-surface': '#FAFAFA',
        'light-inverse-primary': '#FF8C5C',
        'light-shadow': '#000000',
        'light-scrim': '#000000',
        'dark-primary': '#FF8C5C',
        'dark-on-primary': '#370E00',
        'dark-primary-container': '#F26522',
        'dark-on-primary-container': '#141414',
        'dark-secondary': '#D4D4D8',
        'dark-on-secondary': '#18181B',
        'dark-secondary-container': '#27272A',
        'dark-on-secondary-container': '#FAFAFA',
        'dark-tertiary': '#8CCEFF',
        'dark-on-tertiary': '#00344E',
        'dark-tertiary-container': '#004B6F',
        'dark-on-tertiary-container': '#CAE6FF',
        'dark-error': '#FFB4AB',
        'dark-on-error': '#690005',
        'dark-error-container': '#93000A',
        'dark-on-error-container': '#FFDAD6',
        'dark-background': '#121212',
        'dark-on-background': '#FAFAFA',
        'dark-surface': '#121212',
        'dark-surface-dim': '#09090B',
        'dark-surface-bright': '#27272A',
        'dark-surface-container-lowest': '#09090B',
        'dark-surface-container-low': '#18181B',
        'dark-surface-container': '#1E1E22',
        'dark-surface-container-high': '#27272A',
        'dark-surface-container-highest': '#3F3F46',
        'dark-on-surface': '#FAFAFA',
        'dark-surface-variant': '#27272A',
        'dark-on-surface-variant': '#A1A1AA',
        'dark-outline': '#71717A',
        'dark-outline-variant': '#27272A',
        'dark-inverse-surface': '#FAFAFA',
        'dark-inverse-on-surface': '#141414',
        'dark-inverse-primary': '#B93F00',
        'dark-shadow': '#000000',
        'dark-scrim': '#000000',
      },
      borderRadius: {
        'sm': '6px',
        'DEFAULT': '10px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '64px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Red Hat Display"', 'sans-serif'],
        'headline': ['"Red Hat Display"', 'sans-serif'],
        'title': ['"Commissioner"', 'sans-serif'],
        'body': ['"Commissioner"', 'sans-serif'],
        'label': ['"Commissioner"', 'sans-serif'],
        'mono': ['"Spline Sans Mono"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['56px', { lineHeight: '62px', letterSpacing: '-1.2px', fontWeight: '400' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.6px', fontWeight: '500' }],
        'display-md': ['40px', { lineHeight: '46px', letterSpacing: '-0.8px', fontWeight: '500' }],
        'display-md-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.4px', fontWeight: '500' }],
        'headline-lg': ['32px', { lineHeight: '38px', letterSpacing: '-0.4px', fontWeight: '600' }],
        'headline-md': ['24px', { lineHeight: '30px', letterSpacing: '-0.2px', fontWeight: '600' }],
        'headline-sm': ['20px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
        'title-lg': ['18px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '14px', letterSpacing: '0.3px', fontWeight: '600' }],
        'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '220ms',
        'surface-exit': '150ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Spline+Sans+Mono:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    [hidden] { display: none !important; }
    /* Servicios: --i es la fila activa; la banda y la foto se desplazan hasta ella */
    .svc { --h: 11rem; position: relative; }
    .svc-row { position: relative; height: var(--h); }
    .svc-line { border-bottom: 1px solid #e2e2e5; transition: border-color .3s; }
    .svc-row.is-active .svc-line { border-color: transparent; }
    .svc-btn::after { content: ""; position: absolute; inset: 0; }
    .svc-btn:focus-visible { outline: 2px solid currentColor; outline-offset: 4px; }
    .svc-text { opacity: 0; visibility: hidden; transform: translateY(8px); transition: opacity .35s, transform .35s, visibility .35s; }
    .svc-row.is-active .svc-text { opacity: 1; visibility: visible; transform: none; }
    .svc-band { position: absolute; inset: 0 0 auto; height: var(--h); transform: translateY(calc(var(--i) * 100%)); transition: transform .45s ease; }
    .svc-img { position: relative; height: 14rem; margin: 0 24px 1rem; overflow: hidden; pointer-events: none; }
    .svc-img img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0; transition: opacity .45s; }
    .svc-img img.is-active { opacity: 1; }
    @media (min-width: 768px) {
      .svc { --h: 8rem; }
      .svc-img { position: absolute; z-index: 1; left: 50%; top: calc(var(--h) / 2 - 7.5rem); width: 13rem; height: 15rem; margin: 0 0 0 -6.5rem; transform: translateY(calc(var(--i) * var(--h))); transition: transform .45s ease; }
    }
    @media (prefers-reduced-motion: reduce) { .svc * { transition: none !important; } }
    /* Menú: la píldora blanca se desliza hasta el enlace activo */
    html { scroll-padding-top: 5rem; }
    .nav-pill { position: absolute; top: 4px; bottom: 4px; left: 0; width: 0; border-radius: 999px; background: #fff; box-shadow: 0 1px 3px rgb(0 0 0 / .12); transition: transform .35s ease, width .35s ease; }
    .nav-link { color: #71717a; transition: color .25s; }
    .nav-link:hover, .nav-link[aria-current] { color: #111; }
    dialog::backdrop { background: rgb(0 0 0 / .6); }
    @media (prefers-reduced-motion: no-preference) { html { scroll-behavior: smooth; } }
    @media (prefers-reduced-motion: reduce) { .nav-pill { transition: none; } }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased min-h-[1024px] flex flex-col pb-24" data-stitch-vh="min-h-[1024px]===min-h-screen">

  <!-- Top Navigation Header -->
  <header class="sticky top-0 z-40 bg-light-surface/95 border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-page-margin py-gutter-md flex items-center justify-between gap-gutter-md">
      <a href="#top" class="flex items-center gap-gutter-sm">
        <img src="{{ asset('assets/logo-icon.svg') }}" alt="" class="w-11 h-11 object-contain">
        <span class="font-headline text-headline-sm text-light-on-surface">x3D-Print</span>
      </a>

      <nav id="main-nav" aria-label="Navegación principal" class="relative hidden md:flex items-center gap-gutter-xs bg-light-surface-container-low p-1 rounded-full border border-light-outline-variant">
        <span class="nav-pill" aria-hidden="true"></span>
        <a href="#top" aria-current="true" class="nav-link relative px-gutter-md py-1.5 rounded-full font-label text-label-md">Inicio</a>
        <a href="#services" class="nav-link relative px-gutter-md py-1.5 rounded-full font-label text-label-md">Servicios</a>
        <a href="#logistics" class="nav-link relative px-gutter-md py-1.5 rounded-full font-label text-label-md">Logística</a>
        <a href="#quote" class="nav-link relative px-gutter-md py-1.5 rounded-full font-label text-label-md">Cotizador</a>
      </nav>

      <div class="flex items-center gap-gutter-sm">
        <a href="/portal-login" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-brand-orange hover:text-light-on-primary-container transition-colors duration-state-change ease-state-change">
          <span data-design-text-token="label-lg">Acceso al portal</span>
        </a>
      </div>
    </div>
  </header>

  <main id="top" class="flex-1">
    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-page-margin pt-gutter-xl pb-section">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-end mb-gutter-xl">
        <div class="lg:col-span-5 flex flex-col gap-gutter-md">
          <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance">
            SOLUCIONES DE
          </h1>
          <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
            Impresión B2B integral, empaques a medida y cotización automática en línea, con envíos a todas las provincias y seguimiento de conversiones de Meta Ads.
          </p>
          <div class="flex items-center gap-gutter-sm pt-gutter-sm">
            <a href="#quote" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-brand-orange hover:text-light-on-primary-container transition-colors duration-state-change ease-state-change">
              <span data-design-text-token="label-lg">Cotizar al instante</span>
            </a>
            <a href="#quote" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" aria-label="Ir al cotizador" class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-light-primary-container text-light-on-primary-container hover:bg-light-primary hover:text-light-on-primary transition-colors duration-state-change ease-state-change">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">north_east</span>
            </a>
          </div>
        </div>

        <div class="lg:col-span-7 flex flex-col items-start lg:items-end justify-end gap-gutter-xs">
          <div class="flex flex-wrap items-baseline gap-gutter-md">
            <span class="font-headline text-display-md-mobile md:text-display-lg text-brand-orange font-semibold">IMPRESIÓN</span>
            <span class="font-headline text-display-md-mobile md:text-display-lg text-light-outline font-light">OFFSET</span>
          </div>
          <div class="flex items-center gap-gutter-lg">
            <span class="font-headline text-display-md-mobile md:text-display-lg text-light-on-surface font-light">CORPORATIVA</span>
            <div class="hidden sm:flex items-center gap-1" aria-hidden="true">
              <span class="w-2.5 h-8 rounded-full bg-obsidian"></span>
              <span class="w-2 h-8 rounded-full bg-obsidian opacity-85"></span>
              <span class="w-1.5 h-8 rounded-full bg-obsidian opacity-65"></span>
              <span class="w-1 h-8 rounded-full bg-obsidian opacity-45"></span>
              <span class="w-1 h-8 rounded-full bg-obsidian opacity-25"></span>
            </div>
          </div>
        </div>
      </div>

      <!-- 3-Card Visual Showcase (matches reference grid) -->
      <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-stretch">
        <div class="md:col-span-4 relative rounded-lg overflow-hidden bg-light-surface-container-low min-h-72">
          <img src="{{ asset('assets/printer-workshop.jpg') }}" alt="Impresora 3D en un taller" class="w-full h-72 object-cover">
          <div class="absolute inset-x-0 bottom-0 p-gutter-md bg-obsidian/90 flex items-center justify-between">
            <span class="font-label text-label-md text-light-inverse-on-surface">Prototipado</span>
            <span class="font-mono text-mono-sm text-light-inverse-on-surface">ISO 9001</span>
          </div>
        </div>

        <div class="md:col-span-5 relative rounded-lg overflow-hidden bg-light-surface-container-low min-h-72">
          <img src="{{ asset('assets/printer-head.jpg') }}" alt="Cabezal de impresora 3D depositando filamento naranja" class="w-full h-72 object-cover">
          <div class="absolute inset-x-0 bottom-0 p-gutter-md bg-obsidian/90 flex items-center justify-between">
            <span class="font-label text-label-md text-light-inverse-on-surface">Producción en serie</span>
            <span class="font-mono text-mono-sm text-dark-primary">Entrega en 24 h</span>
          </div>
        </div>

        <div class="md:col-span-3 relative rounded-lg overflow-hidden bg-obsidian min-h-72">
          <img src="{{ asset('assets/printed-part.jpg') }}" alt="Pieza impresa en 3D sobre la placa" class="w-full h-72 object-cover opacity-80">
          <div class="absolute inset-0 p-gutter-lg bg-gradient-to-t from-obsidian/90 via-obsidian/40 to-transparent flex flex-col justify-end gap-1">
            <span class="font-headline text-display-md text-light-inverse-on-surface tabular-nums">200+</span>
            <span class="font-body text-body-md text-dark-on-surface-variant">Cuentas empresariales B2B</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Nuestros servicios -->
    <section id="services" class="py-section" aria-labelledby="services-title">
      <h2 id="services-title" class="max-w-7xl mx-auto px-page-margin mb-gutter-lg font-body text-body-lg text-light-on-surface-variant">Nuestros servicios</h2>
      <div class="svc" style="--i:1">
        <div class="svc-img" aria-hidden="true">
          <img src="{{ asset('assets/printer-head.jpg') }}" alt="">
          <img src="{{ asset('assets/vacuum-casting.jpg') }}" alt="" class="is-active">
          <img src="{{ asset('assets/finishes.jpg') }}" alt="">
          <img src="{{ asset('assets/filament.jpg') }}" alt="">
        </div>
        <div class="relative">
          <div class="svc-band bg-brand-orange" aria-hidden="true"></div>
          <div class="svc-row">
            <div class="max-w-7xl mx-auto px-page-margin h-full">
              <div class="svc-line h-full px-gutter-md flex flex-col justify-center gap-gutter-xs md:grid md:grid-cols-12 md:gap-gutter-md md:items-center">
                <h3 class="md:col-span-5 font-headline text-headline-md md:text-headline-lg"><button type="button" class="svc-btn text-left" aria-expanded="false" aria-controls="svc-0">IMPRESIÓN 3D</button></h3>
                <p id="svc-0" class="svc-text md:col-span-4 md:col-start-9 font-body text-body-md">Accede a instalaciones industriales de impresión 3D en plástico (SLA, SLS y MJF) y metal (SLM/DMLS), en formatos pequeños y grandes.</p>
              </div>
            </div>
          </div>
          <div class="svc-row is-active">
            <div class="max-w-7xl mx-auto px-page-margin h-full">
              <div class="svc-line h-full px-gutter-md flex flex-col justify-center gap-gutter-xs md:grid md:grid-cols-12 md:gap-gutter-md md:items-center">
                <h3 class="md:col-span-5 font-headline text-headline-md md:text-headline-lg"><button type="button" class="svc-btn text-left" aria-expanded="true" aria-controls="svc-1">COLADA AL VACÍO</button></h3>
                <p id="svc-1" class="svc-text md:col-span-4 md:col-start-9 font-body text-body-md">Una excelente alternativa entre la impresión 3D y la inyección de plástico tradicional: piezas de calidad a un costo unitario competitivo.</p>
              </div>
            </div>
          </div>
          <div class="svc-row">
            <div class="max-w-7xl mx-auto px-page-margin h-full">
              <div class="svc-line h-full px-gutter-md flex flex-col justify-center gap-gutter-xs md:grid md:grid-cols-12 md:gap-gutter-md md:items-center">
                <h3 class="md:col-span-5 font-headline text-headline-md md:text-headline-lg"><button type="button" class="svc-btn text-left" aria-expanded="false" aria-controls="svc-2">ACABADOS</button></h3>
                <p id="svc-2" class="svc-text md:col-span-4 md:col-start-9 font-body text-body-md">Para un mejor efecto visual, dispones de una amplia gama de acabados: desde arenado hasta pintura barnizada o metalizado.</p>
              </div>
            </div>
          </div>
          <div class="svc-row">
            <div class="max-w-7xl mx-auto px-page-margin h-full">
              <div class="svc-line h-full px-gutter-md flex flex-col justify-center gap-gutter-xs md:grid md:grid-cols-12 md:gap-gutter-md md:items-center">
                <h3 class="md:col-span-5 font-headline text-headline-md md:text-headline-lg"><button type="button" class="svc-btn text-left" aria-expanded="false" aria-controls="svc-3">MATERIALES</button></h3>
                <p id="svc-3" class="svc-text md:col-span-4 md:col-start-9 font-body text-body-md">Accede a una amplia gama de plásticos, metales y elastómeros, aptos tanto para prototipos como para producción en serie.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- National Logistics Coverage Band -->
    <section id="logistics" class="bg-obsidian text-light-inverse-on-surface py-section">
      <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
        <div class="lg:col-span-7 rounded-lg overflow-hidden border border-dark-outline-variant">
          <img src="{{ asset('assets/logistics-map.jpg') }}" alt="Mapa de distribución logística" class="w-full h-80 object-cover">
        </div>
        <div class="lg:col-span-5 flex flex-col gap-gutter-md">
          <h2 class="font-headline text-headline-lg text-light-inverse-on-surface">
            FABRICACIÓN DESCENTRALIZADA CON CERTIFICACIÓN ISO
          </h2>
          <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
            Accede a una cadena de suministro industrial probada a fondo. Junto con una solución logística líder, dispones de una capacidad de casi 300 máquinas y un riguroso control de calidad.
          </p>
          <div class="grid grid-cols-2 gap-gutter-sm pt-gutter-sm">
            <div class="bg-dark-surface-container rounded p-gutter-md">
              <span class="font-headline text-headline-md text-brand-orange tabular-nums">24</span>
              <p class="font-body text-body-sm text-dark-on-surface-variant">Provincias cubiertas</p>
            </div>
            <div class="bg-dark-surface-container rounded p-gutter-md">
              <span class="font-headline text-headline-md text-light-inverse-on-surface tabular-nums">99,4 %</span>
              <p class="font-body text-body-sm text-dark-on-surface-variant">Entregas a tiempo</p>
            </div>
          </div>
          <div><a href="#quote" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3 rounded-full font-label text-label-lg transition-colors duration-state-change bg-brand-orange text-light-on-primary-container hover:bg-light-surface">Ver todo <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span></a></div>
        </div>
      </div>
    </section>

    <!-- Industries -->
    <section id="industries" class="relative overflow-hidden py-section">
      <svg class="absolute right-0 top-0 h-full w-full md:w-1/2 text-light-outline-variant" viewBox="0 0 600 600" fill="none" stroke="currentColor" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <path d="M60 0V600M180 0V600M300 0V600M420 0V600M540 0V600M0 60H600M0 180H600M0 300H600M0 420H600M0 540H600" opacity=".5"/><circle cx="300" cy="300" r="290"/><circle cx="300" cy="300" r="190"/>
      </svg>
      <div class="relative max-w-7xl mx-auto px-page-margin grid md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col items-start gap-gutter-md">
          <p class="font-body text-body-lg text-light-on-surface">Industrias</p>
          <h2 class="font-headline text-headline-lg text-light-on-surface">x3D-PRINT TRABAJA CON GRANDES CUENTAS DE DIVERSAS INDUSTRIAS</h2>
          <a href="#quote" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3 rounded-full font-label text-label-lg transition-colors duration-state-change bg-brand-orange text-light-on-primary-container hover:bg-light-primary hover:text-light-on-primary">Ver todo <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span></a>
        </div>
        <div class="md:col-span-7 grid grid-cols-2 gap-gutter-lg">
          <img src="{{ asset('assets/high-speed-train.jpg') }}" alt="Tren blanco de alta velocidad" class="w-full h-56 md:h-72 object-cover object-right rounded-xl mt-24 md:mt-48">
          <img src="{{ asset('assets/jet-engine.jpg') }}" alt="Turbina de avión" class="w-full h-64 md:h-80 object-cover rounded-xl">
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="grid grid-cols-1 md:grid-cols-2">
      <div class="bg-brand-orange px-page-margin py-section md:p-section flex flex-col justify-center items-start gap-gutter-lg">
        <h2 class="font-headline text-display-md-mobile md:text-display-md text-white">¿LISTO PARA<br><span class="md:ml-24">INICIAR TU</span><br><span class="text-obsidian">FABRICACIÓN?</span></h2>
        <button type="button" onclick="document.getElementById('chatbot-panel').hidden &amp;&amp; document.getElementById('chatbot-toggle').click()" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3 rounded-full font-label text-label-lg transition-colors duration-state-change bg-light-surface text-light-on-surface hover:bg-light-surface-container-low">Contáctanos</button>
      </div>
      <img src="{{ asset('assets/technician.jpg') }}" alt="Técnico trabajando en una pieza junto a una impresora 3D" class="w-full h-80 md:h-[28rem] object-cover">
    </section>

    <!-- Cotización automática en línea Builder -->
    <section id="quote" class="bg-light-surface-container-low border-y border-light-outline-variant py-section">
      <div class="max-w-7xl mx-auto px-page-margin">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
          <div>
            <h2 class="font-headline text-display-md-mobile md:text-display-md text-light-on-surface mb-gutter-xs">
              Cotización automática en línea
            </h2>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">
              Configura materiales, cantidades, acabados especiales y provincia de entrega para obtener un estimado B2B al instante.
            </p>
          </div>
          <span class="inline-flex items-center gap-gutter-xs px-gutter-md py-1.5 rounded-full bg-light-surface border border-light-outline-variant font-mono text-mono-sm text-light-on-surface">
            <span class="w-2 h-2 rounded-full bg-success"></span>
            <span>Precios en vivo</span>
          </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
          <!-- Left: Configurator Controls -->
          <div class="lg:col-span-8 bg-light-surface border border-light-outline-variant rounded-lg p-gutter-lg grid grid-cols-1 sm:grid-cols-2 gap-gutter-lg">
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-on-surface">Producto</span>
              <select id="q-product" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <option value="0.48" data-key="catalog">Catálogos corporativos (32 págs.)</option>
                <option value="0.62" data-key="rigid-box">Cajas rígidas de empaque</option>
                <option value="0.22" data-key="trifold">Trípticos</option>
                <option value="0.38" data-key="folder">Carpetas de presentación</option>
              </select>
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-on-surface">Papel y material</span>
              <select id="q-material" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <option value="1.15" data-key="couche-300">Couché mate 300 g/m²</option>
                <option value="1.25" data-key="kraft-350">Kraft industrial 350 g/m²</option>
                <option value="1.35" data-key="bristol-280">Bristol marfil 280 g/m²</option>
                <option value="1.00" data-key="bond-120">Bond reciclado 120 g/m²</option>
              </select>
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-on-surface">Tamaño</span>
              <select id="q-size" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <option value="1.00" data-key="a4">A4 (210 × 297 mm)</option>
                <option value="0.80" data-key="a5">A5 (148 × 210 mm)</option>
                <option value="1.05" data-key="letter">Carta (216 × 279 mm)</option>
                <option value="1.30" data-key="die-cut">Troquelado a medida</option>
              </select>
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-on-surface">Acabado especial</span>
              <select id="q-finish" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <option value="1.12" data-key="matte-uv">Laminado mate + UV sectorizado</option>
                <option value="1.06" data-key="soft-touch">Laminado mate soft-touch</option>
                <option value="1.22" data-key="metallic">Estampado metálico naranja</option>
                <option value="1.00" data-key="aqueous">Barniz acuoso estándar</option>
              </select>
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-on-surface">Cantidad</span>
              <select id="q-qty" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <option value="500">500 unidades</option>
                <option value="1000">1.000 unidades</option>
                <option value="2500" selected>2.500 unidades</option>
                <option value="5000">5.000 unidades</option>
                <option value="10000">10.000 unidades</option>
              </select>
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-on-surface">Provincia de entrega</span>
              <select id="q-province" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <option value="45" data-key="capital" data-eta="24 h exprés">Capital y área metropolitana (24 h exprés)</option>
                <option value="85" data-key="cordoba" data-eta="24–48 h">Córdoba / Centro (24–48 h)</option>
                <option value="95" data-key="santa-fe" data-eta="48 h">Santa Fe / Litoral (48 h)</option>
                <option value="120" data-key="mendoza" data-eta="48–72 h">Mendoza / Cuyo (48–72 h)</option>
                <option value="145" data-key="patagonia" data-eta="72 h">Patagonia y provincias del sur (72 h)</option>
              </select>
            </label>

            <div class="sm:col-span-2 pt-gutter-sm border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
              <div class="flex items-center gap-gutter-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-title-md text-brand-orange" aria-hidden="true">upload_file</span>
                <span class="font-body text-body-sm">Los archivos PDF/AI se verifican automáticamente al confirmar.</span>
              </div>
              <span class="font-mono text-mono-sm text-light-on-surface">Plazo: <strong id="q-eta-text">24 h exprés</strong></span>
            </div>
          </div>

          <!-- Right: Instant Quote Summary Card -->
          <aside class="lg:col-span-4 bg-obsidian text-light-inverse-on-surface rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between border-b border-dark-outline-variant pb-gutter-md">
              <span class="font-headline text-title-lg">Estimado al instante</span>
              <span class="px-gutter-sm py-0.5 rounded-full bg-brand-orange text-light-on-primary-container font-label text-label-sm">Tarifa B2B</span>
            </div>

            <div class="flex flex-col gap-gutter-sm text-body-md">
              <div class="flex justify-between">
                <span class="text-dark-on-surface-variant">Precio unitario</span>
                <span id="q-unit" class="font-mono tabular-nums">$0,54</span>
              </div>
              <div class="flex justify-between">
                <span class="text-dark-on-surface-variant">Subtotal de impresión</span>
                <span id="q-subtotal" class="font-mono tabular-nums">$1.350,00</span>
              </div>
              <div class="flex justify-between">
                <span class="text-dark-on-surface-variant">Envío nacional</span>
                <span id="q-shipping" class="font-mono tabular-nums">$45,00</span>
              </div>
            </div>

            <div class="border-t border-dark-outline-variant pt-gutter-md flex items-baseline justify-between">
              <span class="font-label text-label-lg text-dark-on-surface-variant">Total (sin impuestos)</span>
              <span id="q-total" class="font-headline text-headline-lg text-brand-orange tabular-nums">$1.395,00</span>
            </div>

            <button id="q-submit-btn" type="button" class="w-full py-3.5 px-gutter-lg rounded-full bg-brand-orange text-light-on-primary-container font-label text-label-lg hover:bg-dark-primary transition-colors duration-state-change flex items-center justify-center gap-gutter-sm">
              <span>Confirmar y enviar cotización</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </button>

            <p id="q-feedback" hidden role="status" tabindex="-1" class="font-body text-body-sm text-light-inverse-on-surface bg-dark-surface-container rounded p-gutter-sm"></p>
          </aside>
        </div>
      </div>
    </section>

    <!-- Obsidian Capacity & Trusted Brands Band (mirrors reference image) -->
    <section class="bg-obsidian text-light-inverse-on-surface py-section">
      <div class="max-w-7xl mx-auto px-page-margin">
        <div class="text-center mb-gutter-xl">
          <p class="font-body text-body-lg text-dark-on-surface-variant mb-gutter-lg">
            Más de 200 empresas de todo el país confían en x3D-Print
          </p>
          <div class="flex flex-wrap items-center justify-center gap-gutter-xl opacity-90 mb-section">
            <span class="font-headline text-title-lg tracking-wide">ANDES LOGISTICS</span>
            <span class="font-headline text-title-lg tracking-wide">MERCOSUR RETAIL</span>
            <span class="font-headline text-title-lg tracking-wide">NOVA PHARMA</span>
            <span class="font-headline text-title-lg tracking-wide">VERDE AGRO</span>
            <span class="font-headline text-title-lg tracking-wide">APEX BANKING</span>
          </div>

          <h2 class="font-headline text-display-md-mobile md:text-display-md text-light-inverse-on-surface">
            CAPACIDAD DISPONIBLE EN<br>
            NÚMERO <span class="text-brand-orange">DE PRENSAS</span>
          </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
          <div class="bg-dark-surface-container-low border-r-4 border-brand-orange rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
            <h3 class="font-headline text-title-lg text-light-inverse-on-surface border-b border-dark-outline-variant pb-gutter-sm">Offset y pliegos</h3>
            <div class="flex justify-between font-body text-body-md text-dark-on-surface-variant">
              <span>Heidelberg 8 colores</span>
              <span class="font-mono text-light-inverse-on-surface tabular-nums">12</span>
            </div>
            <div class="flex justify-between font-body text-body-md text-dark-on-surface-variant">
              <span>Digital de alta velocidad</span>
              <span class="font-mono text-light-inverse-on-surface tabular-nums">28</span>
            </div>
            <div class="flex justify-between font-body text-body-md text-dark-on-surface-variant">
              <span>Rotativa offset</span>
              <span class="font-mono text-light-inverse-on-surface tabular-nums">06</span>
            </div>
          </div>

          <div class="bg-dark-surface-container-low border-r-4 border-brand-orange rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
            <h3 class="font-headline text-title-lg text-light-inverse-on-surface border-b border-dark-outline-variant pb-gutter-sm">Empaques y troquelado</h3>
            <div class="flex justify-between font-body text-body-md text-dark-on-surface-variant">
              <span>Troqueladoras automáticas</span>
              <span class="font-mono text-light-inverse-on-surface tabular-nums">14</span>
            </div>
            <div class="flex justify-between font-body text-body-md text-dark-on-surface-variant">
              <span>Líneas de plegado y pegado</span>
              <span class="font-mono text-light-inverse-on-surface tabular-nums">19</span>
            </div>
            <div class="flex justify-between font-body text-body-md text-dark-on-surface-variant">
              <span>Armadoras de cajas rígidas</span>
              <span class="font-mono text-light-inverse-on-surface tabular-nums">08</span>
            </div>
          </div>

          <div class="bg-dark-surface-container-low rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
            <h3 class="font-headline text-title-lg text-light-inverse-on-surface border-b border-dark-outline-variant pb-gutter-sm">Acabados especiales</h3>
            <div class="flex justify-between font-body text-body-md text-dark-on-surface-variant">
              <span>UV sectorizado y relieve</span>
              <span class="font-mono text-light-inverse-on-surface tabular-nums">16</span>
            </div>
            <div class="flex justify-between font-body text-body-md text-dark-on-surface-variant">
              <span>Laminado térmico</span>
              <span class="font-mono text-light-inverse-on-surface tabular-nums">22</span>
            </div>
            <div class="flex justify-between font-body text-body-md text-dark-on-surface-variant">
              <span>Encuadernación PUR</span>
              <span class="font-mono text-light-inverse-on-surface tabular-nums">11</span>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Datos de contacto para confirmar la cotización -->
  <dialog id="lead-dialog" aria-labelledby="lead-title" class="m-auto w-[calc(100%-2rem)] max-w-xl rounded-xl p-0 bg-light-surface text-light-on-surface shadow-xl">
    <form id="lead-form" action="{{ route('quotes.store', absolute: false) }}" method="post" class="p-gutter-lg flex flex-col gap-gutter-md">
      @csrf
      <div class="flex items-start justify-between gap-gutter-md">
        <div>
          <h2 id="lead-title" class="font-headline text-headline-md">Confirma tu cotización</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Déjanos tus datos y un asesor te contactará.</p>
        </div>
        <button type="button" id="lead-close" aria-label="Cerrar" class="material-symbols-outlined text-title-lg">close</button>
      </div>
      <div class="rounded bg-light-surface-container-low p-gutter-md flex items-center justify-between gap-gutter-md">
        <p id="lead-summary" class="font-body text-body-sm text-light-on-surface-variant"></p>
        <strong id="lead-total" class="font-headline text-headline-sm text-light-primary tabular-nums"></strong>
      </div>
      <div class="grid sm:grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-1 font-label text-label-md text-light-on-surface">Nombre y apellido
          <input name="name" required maxlength="120" autocomplete="name" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>
        <label class="flex flex-col gap-1 font-label text-label-md text-light-on-surface">Empresa
          <input name="company" required maxlength="120" autocomplete="organization" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>
        <label class="flex flex-col gap-1 font-label text-label-md text-light-on-surface">Correo electrónico
          <input name="email" required type="email" maxlength="190" autocomplete="email" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>
        <label class="flex flex-col gap-1 font-label text-label-md text-light-on-surface">Teléfono / WhatsApp
          <input name="phone" required type="tel" maxlength="30" pattern="[0-9+()\s\-]{6,30}" title="Solo números, espacios, +, - y paréntesis" autocomplete="tel" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>
      </div>
      <label class="flex flex-col gap-1 font-label text-label-md text-light-on-surface">Comentarios (opcional)
        <textarea name="message" rows="3" maxlength="1000" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary"></textarea>
      </label>
      <p id="lead-error" hidden role="alert" class="font-body text-body-sm text-light-error"></p>
      <button id="lead-submit" class="w-full py-3.5 px-gutter-lg rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-brand-orange hover:text-light-on-primary-container disabled:opacity-60 transition-colors duration-state-change">Enviar cotización</button>
    </form>
  </dialog>

  <!-- Intelligent Chatbot Widget -->
  <div class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-gutter-sm">
    <div id="chatbot-panel" hidden class="w-80 bg-light-surface border border-light-outline-variant rounded-xl shadow-xl overflow-hidden flex flex-col">
      <div class="bg-obsidian text-light-inverse-on-surface px-gutter-md py-3 flex items-center justify-between">
        <div class="flex items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-brand-orange" aria-hidden="true">smart_toy</span>
          <span class="font-label text-label-lg">Asistente IA de x3D-Print</span>
        </div>
        <button id="chatbot-close" type="button" aria-label="Cerrar asistente" class="text-dark-on-surface-variant hover:text-light-inverse-on-surface">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>
      <div id="chatbot-messages" class="p-gutter-md flex flex-col gap-gutter-sm bg-light-surface-container-low max-h-64 overflow-y-auto text-body-sm">
        <div class="bg-light-surface border border-light-outline-variant rounded-lg p-gutter-sm text-light-on-surface">
          ¡Hola! Puedo ayudarte a estimar tirajes, consultar tiempos de envío por provincia o registrar una cotización B2B formal.
        </div>
      </div>
      <div class="p-gutter-sm bg-light-surface border-t border-light-outline-variant flex gap-gutter-xs">
        <input id="chatbot-input" type="text" placeholder="Pregunta por materiales o envíos..." class="flex-1 rounded-full border border-light-outline-variant px-gutter-md py-1.5 text-body-sm focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        <button id="chatbot-send" type="button" aria-label="Enviar mensaje" class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
        </button>
      </div>
    </div>

    <button id="chatbot-toggle" type="button" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-obsidian text-light-inverse-on-surface shadow-lg hover:bg-brand-orange hover:text-light-on-primary-container transition-colors duration-state-change">
      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chat</span>
      <span class="font-label text-label-lg">Asistente de cotización</span>
    </button>
  </div>

  <script>
    (function () {
      const productEl = document.getElementById('q-product');
      const materialEl = document.getElementById('q-material');
      const sizeEl = document.getElementById('q-size');
      const finishEl = document.getElementById('q-finish');
      const qtyEl = document.getElementById('q-qty');
      const provinceEl = document.getElementById('q-province');

      const money = n => n.toLocaleString('es-AR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

      function updateQuote() {
        const base = parseFloat(productEl.value);
        const mat = parseFloat(materialEl.value);
        const size = parseFloat(sizeEl.value);
        const finish = parseFloat(finishEl.value);
        const qty = parseInt(qtyEl.value, 10);
        const ship = parseFloat(provinceEl.value);
        const eta = provinceEl.options[provinceEl.selectedIndex].dataset.eta;

        const volumeDiscount = qty >= 10000 ? 0.78 : qty >= 5000 ? 0.85 : qty >= 2500 ? 0.92 : qty >= 1000 ? 0.96 : 1.0;
        const unit = base * mat * size * finish * volumeDiscount;
        const subtotal = unit * qty;
        const total = subtotal + ship;

        document.getElementById('q-unit').textContent = '$' + money(unit);
        document.getElementById('q-subtotal').textContent = '$' + money(subtotal);
        document.getElementById('q-shipping').textContent = '$' + money(ship);
        document.getElementById('q-total').textContent = '$' + money(total);
        document.getElementById('q-eta-text').textContent = eta;
      }

      [productEl, materialEl, sizeEl, finishEl, qtyEl, provinceEl].forEach(el => el.addEventListener('change', updateQuote));
      updateQuote();

      const leadDialog = document.getElementById('lead-dialog');
      const leadForm = document.getElementById('lead-form');
      const leadError = document.getElementById('lead-error');
      const specs = { product: productEl, material: materialEl, size: sizeEl, finish: finishEl, qty: qtyEl, province: provinceEl };

      document.getElementById('q-submit-btn').addEventListener('click', () => {
        document.getElementById('lead-summary').textContent = Object.values(specs).map(el => el.selectedOptions[0].text).join(' · ');
        document.getElementById('lead-total').textContent = document.getElementById('q-total').textContent;
        leadError.hidden = true;
        leadDialog.showModal();
      });
      document.getElementById('lead-close').addEventListener('click', () => leadDialog.close());

      leadForm.addEventListener('submit', async e => {
        e.preventDefault();
        const btn = document.getElementById('lead-submit');
        const url = leadForm.getAttribute('action');
        const body = new FormData(leadForm);
        for (const [k, el] of Object.entries(specs)) body.set(k, el.selectedOptions[0].dataset.key || el.value);
        leadError.hidden = true;
        btn.disabled = true;
        try {
          let msg = 'Vista previa: el formulario es válido, pero esta versión HTML no envía datos.';
          if (url) {
            const res = await fetch(url, { method: 'POST', body, headers: { Accept: 'application/json' } });
            if (!res.ok) throw res.status;
            const q = await res.json();
            msg = `¡Gracias! Registramos tu cotización ${q.number} por $${money(q.total)}. Te contactaremos pronto.`;
          }
          leadForm.reset();
          leadDialog.close();
          const fb = document.getElementById('q-feedback');
          fb.textContent = msg;
          fb.hidden = false;
          fb.focus();
        } catch (err) {
          leadError.textContent = err === 422 ? 'Revisa los datos ingresados.'
            : err === 429 ? 'Demasiados intentos. Espera un minuto.'
            : err === 419 ? 'La sesión expiró. Recarga la página.'
            : 'No pudimos enviar la cotización. Inténtalo de nuevo.';
          leadError.hidden = false;
        } finally {
          btn.disabled = false;
        }
      });

      const nav = document.getElementById('main-nav');
      const pill = nav.querySelector('.nav-pill');
      const links = [...nav.querySelectorAll('.nav-link')];
      let current = links[0];
      const movePill = a => { pill.style.width = a.offsetWidth + 'px'; pill.style.transform = `translateX(${a.offsetLeft}px)`; };
      function spy() {
        current = links.filter(a => document.querySelector(a.hash).getBoundingClientRect().top <= innerHeight * 0.4).pop() || links[0];
        links.forEach(a => a === current ? a.setAttribute('aria-current', 'true') : a.removeAttribute('aria-current'));
        movePill(nav.querySelector('.nav-link:hover') || current);
      }
      links.forEach(a => a.addEventListener('mouseenter', () => movePill(a)));
      nav.addEventListener('mouseleave', () => movePill(current));
      addEventListener('scroll', spy, { passive: true });
      addEventListener('resize', spy);
      addEventListener('load', spy);
      document.fonts.ready.then(spy);

      const svc = document.querySelector('.svc');
      const svcRows = [...svc.querySelectorAll('.svc-row')];
      const svcImgs = svc.querySelectorAll('.svc-img img');
      function showService(i) {
        svc.style.setProperty('--i', i);
        svcRows.forEach((row, n) => {
          row.classList.toggle('is-active', n === i);
          row.querySelector('button').setAttribute('aria-expanded', n === i);
          svcImgs[n].classList.toggle('is-active', n === i);
        });
      }
      svcRows.forEach((row, i) => ['mouseenter', 'focusin', 'click'].forEach(e => row.addEventListener(e, () => showService(i))));

      const chatPanel = document.getElementById('chatbot-panel');
      document.getElementById('chatbot-toggle').addEventListener('click', () => {
        chatPanel.hidden = !chatPanel.hidden;
      });
      document.getElementById('chatbot-close').addEventListener('click', () => {
        chatPanel.hidden = true;
      });
      document.getElementById('chatbot-send').addEventListener('click', () => {
        const input = document.getElementById('chatbot-input');
        const val = input.value.trim();
        if (!val) return;
        const msgs = document.getElementById('chatbot-messages');
        const userBubble = document.createElement('div');
        userBubble.className = 'bg-light-primary text-light-on-primary rounded-lg p-gutter-sm self-end';
        userBubble.textContent = val;
        msgs.appendChild(userBubble);
        input.value = '';
        const botBubble = document.createElement('div');
        botBubble.className = 'bg-light-surface border border-light-outline-variant rounded-lg p-gutter-sm text-light-on-surface';
        botBubble.textContent = '¡Listo! Tu consulta quedó vinculada al Centro de cotizaciones. Elige las especificaciones en el cotizador para ver un estimado al instante.';
        msgs.appendChild(botBubble);
        msgs.scrollTop = msgs.scrollHeight;
      });
    })();
  </script>


</body></html>