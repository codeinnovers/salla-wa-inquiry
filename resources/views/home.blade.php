<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Limra Softwares — Software & web development company specializing in Salla development, Zid development, Bagisto development, ShipHero integration, custom web apps, and DineFlow.">

    <title>Limra Softwares — Software Engineering, E-Commerce &amp; Web Development</title>

    <!-- Fonts: IBM Plex Sans + IBM Plex Sans Arabic (Google Fonts) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Self-contained in Blade — no Vite/npm build required) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"IBM Plex Sans"', '"IBM Plex Sans Arabic"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        };
    </script>

    <style>
        /*html, body, body *:not(.font-mono):not(code):not(pre) {*/
        /*    font-family: 'IBM Plex Sans', 'IBM Plex Sans Arabic', ui-sans-serif, system-ui, -apple-system, sans-serif !important;*/
        /*}*/
        html, body {
            background-color: #ffffff;
            color: #0f172a;
            font-size: 16px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        [x-cloak] { display: none !important; }

        .bg-hero-grid {
            background-image: linear-gradient(to right, rgba(234, 88, 12, 0.045) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(234, 88, 12, 0.045) 1px, transparent 1px);
            background-size: 46px 46px;
        }

        /* Scroll Reveal */
        .reveal {
            opacity: 0;
            transform: translateY(26px) scale(0.985);
            transition: opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* Keyframes */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-9px); }
        }
        @keyframes floatReverse {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(9px); }
        }
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        @keyframes dashFlow {
            0% { stroke-dashoffset: 60; }
            100% { stroke-dashoffset: 0; }
        }
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes spinReverse {
            from { transform: rotate(360deg); }
            to { transform: rotate(0deg); }
        }
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        @keyframes blinkCursor {
            0%, 49% { opacity: 1; }
            50%, 100% { opacity: 0; }
        }

        .animate-float-slow { animation: floatSlow 5s ease-in-out infinite; }
        .animate-float-reverse { animation: floatReverse 6s ease-in-out infinite; }
        .animate-spin-slow { animation: spinSlow 24s linear infinite; }
        .animate-spin-reverse { animation: spinReverse 32s linear infinite; }
        .animate-dash { stroke-dasharray: 6 6; animation: dashFlow 1.8s linear infinite; }
        .animate-cursor { animation: blinkCursor 0.9s infinite; }
        .animate-gradient-text {
            background-size: 200% 200%;
            animation: gradientShift 6s ease infinite;
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 30s linear infinite;
        }
        .animate-marquee:hover { animation-play-state: paused; }

        /* Nav Underline */
        .nav-link { position: relative; }
        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #ea580c, #f59e0b);
            transition: width 0.25s ease;
            border-radius: 9999px;
        }
        .nav-link:hover::after { width: 100%; }

        /* Light Spotlight + 3D Tilt Cards */
        .tilt-card {
            position: relative;
            overflow: hidden;
            transform-style: preserve-3d;
            transition: transform 0.25s ease-out, border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .tilt-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(380px circle at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(234, 88, 12, 0.07), transparent 45%);
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }
        .tilt-card:hover::before { opacity: 1; }
    </style>
</head>
<body class="antialiased bg-white text-slate-900 selection:bg-orange-600 selection:text-white overflow-x-hidden">

    <!-- Top Scroll Progress Bar -->
    <div id="scroll-progress" class="fixed left-0 top-0 z-[60] h-[3px] w-0 bg-gradient-to-r from-orange-600 via-amber-500 to-amber-500"></div>

    <!-- CashBac-Style Clean Sticky Header -->
    <header id="site-header" class="fixed inset-x-0 top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur-md transition-shadow duration-200">
        <div class="mx-auto flex h-[4.5rem] max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 shrink-0">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-600 text-white shadow-sm">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                </div>
                <span class="text-[17px] font-bold tracking-tight text-slate-900">Limra Softwares</span>
            </a>

            <!-- Clean Single-Level Navigation -->
            <nav class="hidden items-center gap-8 md:flex">
                <a href="#solutions" class="text-sm font-medium text-slate-600 transition hover:text-orange-600">Solutions</a>
                <a href="#services" class="text-sm font-medium text-slate-600 transition hover:text-orange-600">Services</a>
                <a href="#dineflow" class="text-sm font-medium text-slate-600 transition hover:text-orange-600">DineFlow</a>
                <a href="#apps" class="text-sm font-medium text-slate-600 transition hover:text-orange-600">Apps</a>
                <a href="#faq" class="text-sm font-medium text-slate-600 transition hover:text-orange-600">FAQ</a>
            </nav>

            <!-- Right Pill Actions -->
            <div class="hidden items-center gap-4 md:flex shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-600">
                        Dashboard &rarr;
                    </a>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 transition hover:text-orange-600">
                            Client Login
                        </a>
                    @endif
                    <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-orange-600">
                        Start a Project
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <button id="mobile-menu-btn" type="button" class="inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-slate-700 md:hidden" aria-label="Toggle navigation">
                <svg id="mobile-icon-open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
                <svg id="mobile-icon-close" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-drawer" class="hidden border-t border-slate-200 bg-white px-4 py-4 md:hidden">
            <div class="flex flex-col space-y-1">
                <a href="#solutions" class="mobile-nav-link rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-stone-50">Solutions</a>
                <a href="#services" class="mobile-nav-link rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-stone-50">Services</a>
                <a href="#dineflow" class="mobile-nav-link rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-stone-50">DineFlow</a>
                <a href="#apps" class="mobile-nav-link rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-stone-50">Apps</a>
                <a href="#faq" class="mobile-nav-link rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-stone-50">FAQ</a>
                <div class="mt-3 flex flex-col gap-2 border-t border-slate-200 pt-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-full bg-slate-900 px-4 py-2.5 text-center text-sm font-semibold text-white">Dashboard</a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="rounded-full border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-700">Client Login</a>
                        @endif
                        <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="rounded-full bg-slate-900 px-4 py-2.5 text-center text-sm font-semibold text-white">Start a Project</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main>
        <!-- Animated Neural Hero Banner -->
        <section class="relative overflow-hidden bg-hero-grid pb-14 pt-24 sm:pb-20 sm:pt-28">
            <!-- Interactive Neural Network Canvas inside Hero -->
            <canvas id="neural-canvas" class="pointer-events-none absolute inset-0 h-full w-full opacity-75"></canvas>

            <!-- Soft Mesh Glows -->
            <div class="pointer-events-none absolute -top-36 right-0 h-[34rem] w-[34rem] rounded-full bg-orange-100/70 blur-[120px]"></div>
            <div class="pointer-events-none absolute -bottom-24 left-0 h-[28rem] w-[28rem] rounded-full bg-orange-100/60 blur-[120px]"></div>
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-transparent via-white/30 to-white"></div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-10">
                    <!-- Left Copy with Typewriter -->
                    <div class="lg:col-span-6 reveal is-visible">
                        <div class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50/80 px-3.5 py-1.5 text-xs font-semibold text-amber-700 shadow-sm backdrop-blur-sm">
                            <span class="relative flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-500 opacity-75"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-orange-600"></span>
                            </span>
                            Limra Softwares &bull; Engineering Next-Gen Systems
                        </div>

                        <h1 class="mt-6 text-4xl font-bold tracking-[-0.025em] text-slate-900 sm:text-5xl lg:text-[3.25rem] lg:leading-[1.12]">
                            We Engineer Scalable
                            <span class="block mt-1 animate-gradient-text bg-gradient-to-r from-orange-600 via-orange-600 to-amber-700 bg-clip-text text-transparent min-h-[1.2em]">
                                <span id="hero-typed">Salla &amp; Zid Apps</span><span class="animate-cursor text-orange-600">|</span>
                            </span>
                        </h1>

                        <p class="mt-6 text-base leading-[1.7] text-slate-600 sm:text-lg">
                            <strong class="font-semibold text-slate-900">Limra Softwares</strong> builds high-converting <strong class="text-slate-900">Salla</strong>, <strong class="text-slate-900">Zid</strong>, and <strong class="text-slate-900">Bagisto</strong> platforms, <strong class="text-slate-900">ShipHero</strong> fulfillment integrations, custom web apps, and flagship SaaS products like <strong class="text-amber-700">DineFlow</strong>.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="group inline-flex items-center gap-2 rounded-xl bg-slate-900 px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-slate-900/15 transition duration-200 hover:-translate-y-0.5 hover:bg-orange-600">
                                Start a Project
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                            </a>
                            <a href="#services" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white/90 px-7 py-3.5 text-sm font-semibold text-slate-700 shadow-sm backdrop-blur-sm transition hover:border-orange-300 hover:bg-white">
                                Explore Services
                            </a>
                        </div>

                        <!-- Animated Counters -->
                        <div class="mt-10 grid grid-cols-3 gap-6 border-t border-slate-200/80 pt-6">
                            <div>
                                <p class="text-2xl font-extrabold text-slate-900"><span class="counter" data-target="6">6</span>+</p>
                                <p class="mt-0.5 text-xs font-medium text-stone-500">Core Platforms</p>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-orange-600"><span class="counter" data-target="99">99</span>.9%</p>
                                <p class="mt-0.5 text-xs font-medium text-stone-500">API Uptime</p>
                            </div>
                            <div>
                                <p class="text-2xl font-extrabold text-slate-900"><span class="counter" data-target="24">24</span>/7</p>
                                <p class="mt-0.5 text-xs font-medium text-stone-500">Webhook Sync</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Animated Orbital Ecosystem Hub -->
                    <div class="lg:col-span-6 reveal is-visible" style="transition-delay: 120ms;">
                        <div class="relative mx-auto flex h-[390px] max-w-lg items-center justify-center sm:h-[430px]">
                            <!-- Rotating Outer Orbital Rings -->
                            <div class="animate-spin-slow pointer-events-none absolute h-[320px] w-[320px] rounded-full border border-dashed border-orange-200 sm:h-[370px] sm:w-[370px]"></div>
                            <div class="animate-spin-reverse pointer-events-none absolute h-[220px] w-[220px] rounded-full border border-orange-200/80 sm:h-[260px] sm:w-[260px]"></div>

                            <!-- Animated SVG Beams Connecting Nodes -->
                            <svg class="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 440 430" fill="none">
                                <line x1="220" y1="215" x2="85" y2="85" stroke="#ea580c" stroke-width="1.5" class="animate-dash" />
                                <line x1="220" y1="215" x2="355" y2="85" stroke="#ea580c" stroke-width="1.5" class="animate-dash" />
                                <line x1="220" y1="215" x2="80" y2="335" stroke="#ea580c" stroke-width="1.5" class="animate-dash" />
                                <line x1="220" y1="215" x2="355" y2="335" stroke="#ea580c" stroke-width="1.5" class="animate-dash" />
                            </svg>

                            <!-- Central Glowing Core Node -->
                            <div class="relative z-10 flex h-32 w-32 flex-col items-center justify-center rounded-3xl border border-orange-200 bg-white p-4 text-center shadow-[0_20px_50px_-10px_rgba(234,88,12,0.20)]">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-orange-600 to-orange-600 text-white shadow-md">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                </div>
                                <span class="mt-2 text-xs font-extrabold text-slate-900">Limra Core</span>
                                <span class="text-[10px] font-semibold text-orange-600">API &amp; AI Hub</span>
                            </div>

                            <!-- Top-Left Node: Salla & Zid -->
                            <div class="animate-float-slow absolute left-2 top-6 z-10 rounded-2xl border border-slate-200 bg-white/95 px-4 py-3 shadow-lg backdrop-blur-md sm:left-4 sm:top-8">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-50 text-xs font-extrabold text-orange-600">S+Z</span>
                                    <div>
                                        <p class="text-xs font-bold text-slate-900">Salla &amp; Zid</p>
                                        <p class="text-[10px] text-stone-500 font-semibold"><span class="text-emerald-500">●</span> OAuth &amp; Apps</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Top-Right Node: ShipHero -->
                            <div class="animate-float-reverse absolute right-2 top-6 z-10 rounded-2xl border border-slate-200 bg-white/95 px-4 py-3 shadow-lg backdrop-blur-md sm:right-4 sm:top-8">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-50 text-xs font-extrabold text-orange-600">SH</span>
                                    <div>
                                        <p class="text-xs font-bold text-slate-900">ShipHero</p>
                                        <p class="text-[10px] text-stone-500 font-semibold"><span class="text-emerald-500">●</span> 3PL GraphQL</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom-Left Node: Bagisto -->
                            <div class="animate-float-reverse absolute bottom-6 left-2 z-10 rounded-2xl border border-slate-200 bg-white/95 px-4 py-3 shadow-lg backdrop-blur-md sm:bottom-8 sm:left-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-50 text-xs font-extrabold text-orange-600">BG</span>
                                    <div>
                                        <p class="text-xs font-bold text-slate-900">Bagisto</p>
                                        <p class="text-[10px] text-stone-500 font-semibold"><span class="text-emerald-500">●</span> Laravel Store</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom-Right Node: DineFlow -->
                            <a href="https://limradineflow.com/" target="_blank" rel="noopener noreferrer" class="animate-float-slow absolute bottom-6 right-2 z-10 rounded-2xl border border-orange-200 bg-white/95 px-4 py-3 shadow-lg backdrop-blur-md transition hover:border-orange-400 sm:bottom-8 sm:right-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-900 text-xs font-extrabold text-white">DF</span>
                                    <div>
                                        <p class="text-xs font-bold text-slate-900">DineFlow &nearr;</p>
                                        <p class="text-[10px] text-orange-600 font-semibold"><span class="text-emerald-500">●</span> Live SaaS</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Enhanced Platform & Capability Slider -->
        <section aria-label="Supported Platforms" class="relative overflow-hidden border-y border-slate-200 bg-white py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mb-5 flex items-center justify-between">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">
                    Trusted Platforms &amp; Engineering Stack
                </p>
                <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-orange-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-orange-600 animate-pulse"></span>
                    Hover to pause
                </span>
            </div>

            <!-- Left & Right Edge Fade Overlays -->
            <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-16 sm:w-28 bg-gradient-to-r from-white to-transparent"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-16 sm:w-28 bg-gradient-to-l from-white to-transparent"></div>

            <div class="animate-marquee flex items-center gap-5 whitespace-nowrap">
                <!-- Track Copy 1 -->
                <div class="flex items-center gap-5">
                    <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-stone-50/70 px-5 py-3 shadow-sm transition hover:border-orange-300 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-orange-50 text-xs font-extrabold text-orange-600 ring-1 ring-orange-200/70">S</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Salla Development</p>
                            <p class="text-[11px] font-medium text-slate-500">App Store &amp; Webhooks</p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-stone-50/70 px-5 py-3 shadow-sm transition hover:border-orange-300 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-purple-50 text-xs font-extrabold text-purple-600 ring-1 ring-purple-200/70">Z</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Zid Development</p>
                            <p class="text-[11px] font-medium text-slate-500">OAuth &amp; Checkout Apps</p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-stone-50/70 px-5 py-3 shadow-sm transition hover:border-orange-300 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-50 text-xs font-extrabold text-blue-600 ring-1 ring-blue-200/70">BG</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Bagisto Commerce</p>
                            <p class="text-[11px] font-medium text-slate-500">Laravel Store &amp; Modules</p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-stone-50/70 px-5 py-3 shadow-sm transition hover:border-orange-300 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-rose-50 text-xs font-extrabold text-rose-600 ring-1 ring-rose-200/70">SH</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">ShipHero 3PL</p>
                            <p class="text-[11px] font-medium text-slate-500">GraphQL &amp; Fulfillment</p>
                        </div>
                    </div>

                    <a href="https://limradineflow.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-3 rounded-2xl border border-orange-200 bg-orange-50/60 px-5 py-3 shadow-sm transition hover:border-orange-400 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-slate-900 text-xs font-extrabold text-white">DF</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">DineFlow &nearr;</p>
                            <p class="text-[11px] font-semibold text-orange-600">Smart Dining SaaS</p>
                        </div>
                    </a>

                    <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-stone-50/70 px-5 py-3 shadow-sm transition hover:border-orange-300 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-xs font-extrabold text-emerald-700 ring-1 ring-emerald-200/70">AI</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Salla Voice AI</p>
                            <p class="text-[11px] font-medium text-slate-500">Arabic &amp; English Search</p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-stone-50/70 px-5 py-3 shadow-sm transition hover:border-orange-300 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-slate-100 text-xs font-extrabold text-slate-700 ring-1 ring-slate-200">&lt;/&gt;</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Custom Web &amp; SaaS</p>
                            <p class="text-[11px] font-medium text-slate-500">Laravel &bull; Livewire &bull; APIs</p>
                        </div>
                    </div>
                </div>

                <!-- Track Copy 2 (Seamless Loop) -->
                <div class="flex items-center gap-5" aria-hidden="true">
                    <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-stone-50/70 px-5 py-3 shadow-sm transition hover:border-orange-300 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-orange-50 text-xs font-extrabold text-orange-600 ring-1 ring-orange-200/70">S</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Salla Development</p>
                            <p class="text-[11px] font-medium text-slate-500">App Store &amp; Webhooks</p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-stone-50/70 px-5 py-3 shadow-sm transition hover:border-orange-300 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-purple-50 text-xs font-extrabold text-purple-600 ring-1 ring-purple-200/70">Z</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Zid Development</p>
                            <p class="text-[11px] font-medium text-slate-500">OAuth &amp; Checkout Apps</p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-stone-50/70 px-5 py-3 shadow-sm transition hover:border-orange-300 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-50 text-xs font-extrabold text-blue-600 ring-1 ring-blue-200/70">BG</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Bagisto Commerce</p>
                            <p class="text-[11px] font-medium text-slate-500">Laravel Store &amp; Modules</p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-stone-50/70 px-5 py-3 shadow-sm transition hover:border-orange-300 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-rose-50 text-xs font-extrabold text-rose-600 ring-1 ring-rose-200/70">SH</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">ShipHero 3PL</p>
                            <p class="text-[11px] font-medium text-slate-500">GraphQL &amp; Fulfillment</p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-3 rounded-2xl border border-orange-200 bg-orange-50/60 px-5 py-3 shadow-sm transition hover:border-orange-400 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-slate-900 text-xs font-extrabold text-white">DF</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">DineFlow &nearr;</p>
                            <p class="text-[11px] font-semibold text-orange-600">Smart Dining SaaS</p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-stone-50/70 px-5 py-3 shadow-sm transition hover:border-orange-300 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-xs font-extrabold text-emerald-700 ring-1 ring-emerald-200/70">AI</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Salla Voice AI</p>
                            <p class="text-[11px] font-medium text-slate-500">Arabic &amp; English Search</p>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-stone-50/70 px-5 py-3 shadow-sm transition hover:border-orange-300 hover:bg-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-slate-100 text-xs font-extrabold text-slate-700 ring-1 ring-slate-200">&lt;/&gt;</span>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Custom Web &amp; SaaS</p>
                            <p class="text-[11px] font-medium text-slate-500">Laravel &bull; Livewire &bull; APIs</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Improved Multi-Audience Solutions Section -->
        <section id="solutions" class="border-b border-slate-200 bg-stone-50/70 py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal mx-auto max-w-2xl text-center">
                    <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-orange-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-orange-600"></span>
                        Tailored Infrastructure
                    </span>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Built for Merchants, Operations &amp; SaaS Teams
                    </h2>
                    <p class="mt-3 text-base text-slate-600">
                        Select your business track to see how Limra Softwares engineers speed, automation, and scale.
                    </p>
                </div>

                <!-- Segmented Pill Switcher -->
                <div class="reveal mt-10 flex justify-center">
                    <div class="inline-flex flex-wrap justify-center gap-1.5 rounded-2xl border border-slate-200 bg-white p-1.5 shadow-sm">
                        <button type="button" data-sol-btn="merchants" class="sol-tab-btn inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition">
                            <svg class="h-4 w-4 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                            For E-Commerce Merchants
                        </button>
                        <button type="button" data-sol-btn="operations" class="sol-tab-btn inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-stone-50 hover:text-slate-900">
                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                            For Warehouse &amp; 3PL
                        </button>
                        <button type="button" data-sol-btn="startups" class="sol-tab-btn inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-stone-50 hover:text-slate-900">
                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            For Startups &amp; Hospitality
                        </button>
                    </div>
                </div>

                <!-- Audience Panels -->
                <div class="reveal mt-10 rounded-3xl border border-slate-200/90 bg-white p-6 shadow-[0_20px_50px_-15px_rgba(15,23,42,0.07)] sm:p-10 lg:p-12">
                    <!-- Panel 1: Merchants -->
                    <div data-sol-panel="merchants" class="sol-tab-panel grid items-center gap-10 lg:grid-cols-12">
                        <div class="lg:col-span-6">
                            <span class="inline-flex rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700 ring-1 ring-orange-200">Salla &bull; Zid &bull; Bagisto</span>
                            <h3 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Convert More Visitors Into Repeat Buyers</h3>
                            <p class="mt-3 text-base leading-relaxed text-slate-600">
                                We build high-converting storefront apps, Arabic &amp; English AI voice search, 1-click WhatsApp product inquiries, and verified review widgets that turn casual browsers into loyal customers.
                            </p>
                            <ul class="mt-6 space-y-3 text-sm font-medium text-slate-700">
                                <li class="flex items-center gap-3">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    </span>
                                    Zero-code Salla &amp; Zid App Store installs
                                </li>
                                <li class="flex items-center gap-3">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    </span>
                                    Custom Bagisto modules, themes &amp; checkouts
                                </li>
                                <li class="flex items-center gap-3">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    </span>
                                    Real-time catalog &amp; webhook synchronization
                                </li>
                            </ul>
                            <div class="mt-8">
                                <a href="#apps" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-6 py-3 text-sm font-bold text-white transition hover:bg-orange-600">
                                    Explore Hosted Apps &rarr;
                                </a>
                            </div>
                        </div>

                        <div class="lg:col-span-6">
                            <div class="rounded-2xl border border-slate-200 bg-stone-50/80 p-5 sm:p-6">
                                <div class="flex items-center justify-between border-b border-slate-200 pb-3.5">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Storefront Pipeline</span>
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-200">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Active
                                    </span>
                                </div>
                                <div class="mt-4 space-y-3">
                                    <div class="flex items-center justify-between rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 shadow-sm">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-50 text-xs font-extrabold text-orange-600">01</span>
                                            <span class="text-sm font-semibold text-slate-800">AI Voice Search</span>
                                        </div>
                                        <span class="rounded-lg bg-orange-50 px-2.5 py-1 text-xs font-bold text-orange-700">&lt; 1 sec</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 shadow-sm">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-xs font-extrabold text-slate-700">02</span>
                                            <span class="text-sm font-semibold text-slate-800">WhatsApp &amp; Social Inquiry</span>
                                        </div>
                                        <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-800">1-Click</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 shadow-sm">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-xs font-extrabold text-emerald-700">03</span>
                                            <span class="text-sm font-semibold text-slate-800">Catalog &amp; Webhook Sync</span>
                                        </div>
                                        <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">Real-Time</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Panel 2: Warehouse & 3PL -->
                    <div data-sol-panel="operations" class="sol-tab-panel hidden grid items-center gap-10 lg:grid-cols-12">
                        <div class="lg:col-span-6">
                            <span class="inline-flex rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700 ring-1 ring-orange-200">ShipHero &bull; ERP &bull; APIs</span>
                            <h3 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Automate Inventory, Orders &amp; 3PL Fulfillment</h3>
                            <p class="mt-3 text-base leading-relaxed text-slate-600">
                                Connect your storefronts and ERPs to ShipHero via resilient GraphQL pipelines and webhooks &mdash; eliminating manual stock updates and fulfillment delays.
                            </p>
                            <ul class="mt-6 space-y-3 text-sm font-medium text-slate-700">
                                <li class="flex items-center gap-3">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    </span>
                                    Multi-warehouse SKU &amp; stock level sync
                                </li>
                                <li class="flex items-center gap-3">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    </span>
                                    Automated order routing &amp; tracking webhooks
                                </li>
                            </ul>
                            <div class="mt-8">
                                <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-6 py-3 text-sm font-bold text-white transition hover:bg-orange-600">
                                    Discuss ShipHero Integration &nearr;
                                </a>
                            </div>
                        </div>

                        <div class="lg:col-span-6">
                            <div class="rounded-2xl border border-slate-200 bg-stone-50/80 p-5 sm:p-6">
                                <div class="flex items-center justify-between border-b border-slate-200 pb-3.5">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Fulfillment Flow</span>
                                    <span class="rounded-full bg-orange-50 px-2.5 py-0.5 text-[11px] font-semibold text-orange-700">GraphQL</span>
                                </div>
                                <div class="mt-4 space-y-3">
                                    <div class="flex items-center justify-between rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 shadow-sm">
                                        <span class="text-sm font-semibold text-slate-800">1. Store Order Created</span>
                                        <span class="text-xs font-bold text-orange-600">Webhook Fired</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 shadow-sm">
                                        <span class="text-sm font-semibold text-slate-800">2. ShipHero Warehouse</span>
                                        <span class="text-xs font-bold text-slate-900">Picked &amp; Packed</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 shadow-sm">
                                        <span class="text-sm font-semibold text-slate-800">3. Tracking Synced Back</span>
                                        <span class="text-xs font-bold text-emerald-600">Fulfilled</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Panel 3: Startups & Hospitality -->
                    <div data-sol-panel="startups" class="sol-tab-panel hidden grid items-center gap-10 lg:grid-cols-12">
                        <div class="lg:col-span-6">
                            <span class="inline-flex rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700 ring-1 ring-orange-200">Custom SaaS &bull; DineFlow</span>
                            <h3 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Launch Production SaaS &amp; Web Products Fast</h3>
                            <p class="mt-3 text-base leading-relaxed text-slate-600">
                                Whether launching a new SaaS venture or modernizing restaurant operations like <strong class="text-slate-900">DineFlow</strong>, we architect multi-tenant web platforms built to scale.
                            </p>
                            <ul class="mt-6 space-y-3 text-sm font-medium text-slate-700">
                                <li class="flex items-center gap-3">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    </span>
                                    Multi-tenant Laravel &amp; Livewire architecture
                                </li>
                                <li class="flex items-center gap-3">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    </span>
                                    Proven hospitality workflows like DineFlow
                                </li>
                            </ul>
                            <div class="mt-8">
                                <a href="https://limradineflow.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-6 py-3 text-sm font-bold text-white transition hover:bg-orange-600">
                                    See DineFlow Live &nearr;
                                </a>
                            </div>
                        </div>

                        <div class="lg:col-span-6">
                            <div class="rounded-2xl border border-slate-200 bg-stone-50/80 p-5 sm:p-6">
                                <div class="flex items-center justify-between border-b border-slate-200 pb-3.5">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Product Stack</span>
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">Production</span>
                                </div>
                                <div class="mt-4 space-y-3">
                                    <div class="flex items-center justify-between rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 shadow-sm">
                                        <span class="text-sm font-semibold text-slate-800">Multi-Tenant SaaS</span>
                                        <span class="text-xs font-bold text-orange-600">Laravel</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 shadow-sm">
                                        <span class="text-sm font-semibold text-slate-800">Hospitality Flagship</span>
                                        <span class="text-xs font-bold text-slate-900">DineFlow</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Improved 3D Tilt Software Services Grid -->
        <section id="services" class="bg-white py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal mx-auto max-w-2xl text-center">
                    <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-orange-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-orange-600"></span>
                        Our Services
                    </span>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        End-to-End <span class="text-orange-600">Software</span> &amp; <span class="text-orange-600">Commerce</span> Solutions
                    </h2>
                    <p class="mt-4 text-base text-slate-600">
                        From e-commerce app ecosystems to warehouse APIs and bespoke SaaS platforms, Limra Softwares builds reliable software tailored to your business.
                    </p>
                </div>

                <div class="mt-14 grid gap-7 md:grid-cols-2 lg:grid-cols-3">
                    <!-- 1: Salla Development -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-7 shadow-sm hover:border-orange-300 hover:shadow-xl">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition duration-300 group-hover:scale-105 group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                                </div>
                                <span class="rounded-full bg-stone-100 px-3 py-1 text-[11px] font-semibold text-slate-600">Commerce</span>
                            </div>
                            <h3 class="mt-5 text-xl font-bold text-slate-900">Salla Development</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                                Custom Salla App Store apps, OAuth &amp; webhook pipelines, storefront script injections, AI voice search, and merchant dashboards.
                            </p>
                            <div class="mt-5 flex flex-wrap gap-1.5 text-[11px] font-semibold text-slate-600">
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">App Store</span>
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Webhooks</span>
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Widgets</span>
                            </div>
                        </div>
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-orange-600 transition group-hover:gap-2.5 group-hover:text-orange-700">
                                Explore Salla Solutions <span>&rarr;</span>
                            </a>
                        </div>
                    </div>

                    <!-- 2: Zid Development -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-7 shadow-sm hover:border-orange-300 hover:shadow-xl" style="transition-delay: 60ms;">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition duration-300 group-hover:scale-105 group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                </div>
                                <span class="rounded-full bg-stone-100 px-3 py-1 text-[11px] font-semibold text-slate-600">Commerce</span>
                            </div>
                            <h3 class="mt-5 text-xl font-bold text-slate-900">Zid Development</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                                Full-cycle Zid app development, OAuth authorization flows, custom checkout extensions, and automated store synchronization.
                            </p>
                            <div class="mt-5 flex flex-wrap gap-1.5 text-[11px] font-semibold text-slate-600">
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Zid OAuth</span>
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Checkout</span>
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Store Sync</span>
                            </div>
                        </div>
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-orange-600 transition group-hover:gap-2.5 group-hover:text-orange-700">
                                Explore Zid Solutions <span>&rarr;</span>
                            </a>
                        </div>
                    </div>

                    <!-- 3: Bagisto Development -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-7 shadow-sm hover:border-orange-300 hover:shadow-xl" style="transition-delay: 120ms;">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition duration-300 group-hover:scale-105 group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                </div>
                                <span class="rounded-full bg-stone-100 px-3 py-1 text-[11px] font-semibold text-slate-600">Laravel</span>
                            </div>
                            <h3 class="mt-5 text-xl font-bold text-slate-900">Bagisto Development</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                                Laravel-powered Bagisto storefronts, custom module packages, payment gateway integrations, and multi-vendor marketplaces.
                            </p>
                            <div class="mt-5 flex flex-wrap gap-1.5 text-[11px] font-semibold text-slate-600">
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Packages</span>
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Themes</span>
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Multi-Vendor</span>
                            </div>
                        </div>
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-orange-600 transition group-hover:gap-2.5 group-hover:text-orange-700">
                                Explore Bagisto Solutions <span>&rarr;</span>
                            </a>
                        </div>
                    </div>

                    <!-- 4: ShipHero Integration -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-7 shadow-sm hover:border-orange-300 hover:shadow-xl">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition duration-300 group-hover:scale-105 group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                                </div>
                                <span class="rounded-full bg-stone-100 px-3 py-1 text-[11px] font-semibold text-slate-600">3PL &amp; API</span>
                            </div>
                            <h3 class="mt-5 text-xl font-bold text-slate-900">ShipHero Integration</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                                Seamless ShipHero GraphQL &amp; webhook bridges for real-time SKU inventory sync, automated order routing, and 3PL tracking.
                            </p>
                            <div class="mt-5 flex flex-wrap gap-1.5 text-[11px] font-semibold text-slate-600">
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">GraphQL</span>
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Inventory</span>
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Fulfillment</span>
                            </div>
                        </div>
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-orange-600 transition group-hover:gap-2.5 group-hover:text-orange-700">
                                Explore Integration <span>&rarr;</span>
                            </a>
                        </div>
                    </div>

                    <!-- 5: Custom Web Development -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-7 shadow-sm hover:border-orange-300 hover:shadow-xl" style="transition-delay: 60ms;">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition duration-300 group-hover:scale-105 group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                                </div>
                                <span class="rounded-full bg-stone-100 px-3 py-1 text-[11px] font-semibold text-slate-600">Full-Stack</span>
                            </div>
                            <h3 class="mt-5 text-xl font-bold text-slate-900">Custom Web Development</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                                High-performance SaaS platforms, admin dashboards, REST/GraphQL APIs, and responsive web applications built for scale.
                            </p>
                            <div class="mt-5 flex flex-wrap gap-1.5 text-[11px] font-semibold text-slate-600">
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Laravel</span>
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Livewire</span>
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">REST &amp; GraphQL</span>
                            </div>
                        </div>
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-orange-600 transition group-hover:gap-2.5 group-hover:text-orange-700">
                                Explore Web Development <span>&rarr;</span>
                            </a>
                        </div>
                    </div>

                    <!-- 6: SaaS Product Engineering -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-7 shadow-sm hover:border-orange-300 hover:shadow-xl" style="transition-delay: 120ms;">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-900 text-white transition duration-300 group-hover:scale-105 group-hover:bg-orange-600">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                </div>
                                <span class="rounded-full bg-orange-50 px-3 py-1 text-[11px] font-semibold text-orange-700">SaaS</span>
                            </div>
                            <h3 class="mt-5 text-xl font-bold text-slate-900">SaaS Product Building</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                                From MVP to multi-tenant SaaS products like <strong class="text-slate-900">DineFlow</strong>, we engineer subscription billing, analytics, and clean UX.
                            </p>
                            <div class="mt-5 flex flex-wrap gap-1.5 text-[11px] font-semibold text-slate-600">
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">DineFlow</span>
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Multi-Tenant</span>
                                <span class="rounded-lg bg-stone-50 px-2.5 py-1 ring-1 ring-slate-200/70">Analytics</span>
                            </div>
                        </div>
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            <a href="https://limradineflow.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-orange-600 transition group-hover:gap-2.5 group-hover:text-orange-700">
                                Explore DineFlow &amp; SaaS <span>&nearr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Improved Featured Product Spotlight: DineFlow -->
        <section id="dineflow" class="border-y border-slate-200 bg-stone-50 py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal relative overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-8 shadow-[0_20px_50px_-15px_rgba(15,23,42,0.07)] lg:p-14">
                    <div class="grid items-center gap-12 lg:grid-cols-12">
                        <!-- Left: Product Copy & 2x2 Feature Grid -->
                        <div class="lg:col-span-6">
                            <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-orange-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-orange-600"></span>
                                Featured Product &bull; Limra Softwares
                            </span>
                            <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                                DineFlow &mdash; Smart Dining &amp; <span class="text-orange-600">Restaurant Operations</span>
                            </h2>
                            <p class="mt-4 text-base leading-relaxed text-slate-600">
                                Built by Limra Softwares, <strong class="text-slate-900">DineFlow</strong> modernizes digital QR menus, table ordering, and real-time kitchen coordination so restaurants serve guests faster.
                            </p>

                            <ul class="mt-7 grid gap-3 sm:grid-cols-2 text-sm font-semibold text-slate-700">
                                <li class="flex items-center gap-2.5 rounded-xl bg-stone-50 px-3.5 py-3 ring-1 ring-slate-200/70">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    </span>
                                    Order &amp; Table Management
                                </li>
                                <li class="flex items-center gap-2.5 rounded-xl bg-stone-50 px-3.5 py-3 ring-1 ring-slate-200/70">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    </span>
                                    Menu &amp; Kitchen Sync
                                </li>
                                <li class="flex items-center gap-2.5 rounded-xl bg-stone-50 px-3.5 py-3 ring-1 ring-slate-200/70">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    </span>
                                    Real-Time Analytics
                                </li>
                                <li class="flex items-center gap-2.5 rounded-xl bg-stone-50 px-3.5 py-3 ring-1 ring-slate-200/70">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-orange-600">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    </span>
                                    Multi-Outlet Support
                                </li>
                            </ul>

                            <div class="mt-8 flex flex-wrap gap-4">
                                <a href="https://limradineflow.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-6 py-3.5 text-sm font-bold text-white shadow-md shadow-slate-900/15 transition hover:-translate-y-0.5 hover:bg-orange-600">
                                    Explore limradineflow.com &nearr;
                                </a>
                                <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-semibold text-slate-700 transition hover:border-orange-300 hover:bg-stone-50">
                                    Build Your SaaS
                                </a>
                            </div>
                        </div>

                        <!-- Right: Tablet POS + Floating Mobile QR Screen -->
                        <div class="lg:col-span-6">
                            <div class="relative mx-auto max-w-lg pb-6">
                                <!-- Soft Accent Backdrop -->
                                <div class="pointer-events-none absolute -inset-3 rounded-3xl bg-gradient-to-br from-orange-50 via-stone-100 to-amber-50/70"></div>

                                <!-- Tablet Frame -->
                                <div class="relative rounded-2xl border-[5px] border-slate-900 bg-white p-4 shadow-xl">
                                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                        <div class="flex items-center gap-2.5">
                                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-900 text-xs font-extrabold text-white">DF</span>
                                            <div>
                                                <span class="block text-xs font-bold text-slate-900">DineFlow POS &amp; Kitchen</span>
                                                <span class="block text-[10px] text-slate-400">limradineflow.com</span>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-200">
                                            <span class="h-1.5 w-1.5 animate-ping rounded-full bg-emerald-500"></span>
                                            Live
                                        </span>
                                    </div>

                                    <!-- Menu Grid inside Tablet -->
                                    <div class="mt-4 grid grid-cols-12 gap-3">
                                        <div class="col-span-4 space-y-1.5 text-[11px] text-slate-500">
                                            <div class="rounded-lg bg-orange-50 px-2.5 py-1.5 font-bold text-orange-700">Popular</div>
                                            <div class="px-2.5 py-1">Burgers</div>
                                            <div class="px-2.5 py-1">Bowls</div>
                                            <div class="px-2.5 py-1">Beverages</div>
                                        </div>
                                        <div class="col-span-8 grid grid-cols-2 gap-2.5">
                                            <div class="rounded-xl border border-slate-200/80 bg-stone-50/70 p-2.5">
                                                <div class="h-9 rounded-lg bg-orange-100/70 flex items-center justify-center text-[10px] font-bold text-orange-700">Burger</div>
                                                <p class="mt-1.5 text-[11px] font-bold text-slate-900">Signature Melt</p>
                                            </div>
                                            <div class="rounded-xl border border-slate-200/80 bg-stone-50/70 p-2.5">
                                                <div class="h-9 rounded-lg bg-emerald-50 flex items-center justify-center text-[10px] font-bold text-emerald-700">Bowl</div>
                                                <p class="mt-1.5 text-[11px] font-bold text-slate-900">Chef Special</p>
                                            </div>
                                            <div class="rounded-xl border border-slate-200/80 bg-stone-50/70 p-2.5">
                                                <div class="h-9 rounded-lg bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-700">Grill</div>
                                                <p class="mt-1.5 text-[11px] font-bold text-slate-900">Mixed Platter</p>
                                            </div>
                                            <div class="rounded-xl border border-slate-200/80 bg-stone-50/70 p-2.5">
                                                <div class="h-9 rounded-lg bg-amber-50 flex items-center justify-center text-[10px] font-bold text-amber-700">Drinks</div>
                                                <p class="mt-1.5 text-[11px] font-bold text-slate-900">Fresh Citrus</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Overlapping Floating Mobile Screen -->
                                <div class="animate-float-slow mt-4 sm:mt-0 sm:absolute sm:bottom-0 sm:-right-3 w-full sm:w-48 rounded-2xl border-4 border-slate-900 bg-white p-3.5 shadow-2xl">
                                    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                        <span class="text-xs font-extrabold text-slate-900">DineFlow QR</span>
                                        <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                    </div>
                                    <div class="mt-2.5 space-y-2 text-[11px]">
                                        <div class="rounded-lg bg-stone-50 px-2.5 py-2 font-semibold text-slate-800">Table #12 &bull; Order</div>
                                        <div class="rounded-lg bg-emerald-50 px-2.5 py-2 font-bold text-emerald-700">Sent to Kitchen &rarr;</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dedicated Salla & Zid Services Section -->
        <section id="apps" class="bg-white py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal mx-auto max-w-2xl text-center">
                    <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-orange-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-orange-600"></span>
                        Salla &amp; Zid Services
                    </span>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        We Provide <span class="text-orange-600">Salla &amp; Zid</span> Services
                    </h2>
                    <p class="mt-4 text-base text-slate-600">
                        Complete storefront setup, custom app engineering, catalog management, shipping integrations, and conversion optimization for Salla and Zid merchants.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <!-- 1: Custom Salla App Development -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-stone-50/50 p-7 shadow-sm hover:border-orange-300 hover:bg-white hover:shadow-xl">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" /></svg>
                                </div>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </span>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Custom Salla App Development</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Public App Store and private merchant apps engineered with Salla OAuth 2.0, webhooks, and custom admin dashboards.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-200/70 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Build a Salla App &nearr;
                            </a>
                        </div>
                    </div>

                    <!-- 2: Store Setup & Configuration -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-stone-50/50 p-7 shadow-sm hover:border-orange-300 hover:bg-white hover:shadow-xl" style="transition-delay: 50ms;">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                </div>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </span>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Store Setup &amp; Configuration</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Complete Salla and Zid store launch setup including domain mapping, payment gateways, tax rules, and checkout settings.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-200/70 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Launch Your Store &nearr;
                            </a>
                        </div>
                    </div>

                    <!-- 3: Product Import & Management -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-stone-50/50 p-7 shadow-sm hover:border-orange-300 hover:bg-white hover:shadow-xl" style="transition-delay: 100ms;">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                </div>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </span>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Product Import &amp; Management</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Bulk SKU migration, variant mapping, category structuring, and automated inventory &amp; pricing sync across channels.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-200/70 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Migrate Catalog &nearr;
                            </a>
                        </div>
                    </div>

                    <!-- 4: Shipping Method Integration -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-stone-50/50 p-7 shadow-sm hover:border-orange-300 hover:bg-white hover:shadow-xl" style="transition-delay: 150ms;">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                                </div>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </span>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Shipping Method Integration</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Automated carrier rates, AWB label generation, ShipHero 3PL routing, and live shipment tracking webhooks.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-200/70 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Connect Shipping &nearr;
                            </a>
                        </div>
                    </div>

                    <!-- 5: Theme Customization -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-stone-50/50 p-7 shadow-sm hover:border-orange-300 hover:bg-white hover:shadow-xl" style="transition-delay: 200ms;">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" /></svg>
                                </div>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </span>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Theme Customization</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Bespoke Twilight and Zid storefront themes with RTL Arabic/English layouts, custom sections, and mobile speed tuning.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-200/70 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Customize Theme &nearr;
                            </a>
                        </div>
                    </div>

                    <!-- 6: Marketing & SEO Optimization -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-stone-50/50 p-7 shadow-sm hover:border-orange-300 hover:bg-white hover:shadow-xl" style="transition-delay: 250ms;">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-900 text-white transition group-hover:bg-orange-600">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                                </div>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </span>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Marketing &amp; SEO Optimization</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Technical SEO, structured product schema, pixel &amp; conversion tracking, and retention widgets that grow repeat orders.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-200/70 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Boost Store Growth &nearr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dedicated Zid Development Section -->
        <section id="zid-development" class="border-t border-slate-200 bg-stone-50 py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal mx-auto max-w-2xl text-center">
                    <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-orange-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-orange-600"></span>
                        Zid Development
                    </span>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Scalable <span class="text-orange-600">Zid</span> App &amp; Store Solutions
                    </h2>
                    <p class="mt-4 text-base text-slate-600">
                        End-to-end Zid engineering — from OAuth 2.0 App Store integrations to custom checkout extensions and automated merchant workflows.
                    </p>
                </div>

                <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <!-- Zid 1: Zid App Store Apps -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-7 shadow-sm hover:border-orange-300 hover:shadow-xl">
                        <div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-600 group-hover:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Zid App Store Apps</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Public and private Zid applications engineered with clean merchant dashboards, billing, and fast onboarding.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Build a Zid App &nearr;
                            </a>
                        </div>
                    </div>

                    <!-- Zid 2: OAuth & Webhooks -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-7 shadow-sm hover:border-orange-300 hover:shadow-xl" style="transition-delay: 60ms;">
                        <div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-600 group-hover:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Zid OAuth &amp; Webhooks</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Secure Zid authorization flows, token lifecycle management, and real-time order, product, and customer webhooks.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Explore Zid APIs &nearr;
                            </a>
                        </div>
                    </div>

                    <!-- Zid 3: Custom Checkout & Extensions -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-7 shadow-sm hover:border-orange-300 hover:shadow-xl" style="transition-delay: 120ms;">
                        <div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-600 group-hover:text-white">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Checkout Extensions</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Custom checkout fields, payment &amp; shipping logic, and conversion-focused storefront enhancements tailored for Zid.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Customize Checkout &nearr;
                            </a>
                        </div>
                    </div>

                    <!-- Zid 4: Store & ERP Automation -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-7 shadow-sm hover:border-orange-300 hover:shadow-xl" style="transition-delay: 180ms;">
                        <div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-900 text-white transition group-hover:bg-orange-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Store &amp; ERP Sync</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Automated inventory, catalog, and 3PL fulfillment synchronization connecting Zid stores with ShipHero and ERPs.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Automate Your Store &nearr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dedicated Bagisto Services Section -->
        <section id="bagisto-services" class="border-t border-slate-200 bg-white py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal mx-auto max-w-2xl text-center">
                    <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-xs font-bold uppercase tracking-widest text-orange-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-orange-600"></span>
                        Bagisto Services
                    </span>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        We Provide <span class="text-orange-600">Bagisto</span> Services
                    </h2>
                    <p class="mt-4 text-base text-slate-600">
                        Flexible Laravel e-commerce engineering — full Bagisto builds, custom modules, bespoke themes, shipping integrations, and extensions.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <!-- Bagisto 1: Bagisto eCommerce Development -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-stone-50/50 p-7 shadow-sm hover:border-orange-300 hover:bg-white hover:shadow-xl">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                                </div>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </span>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Bagisto eCommerce Development</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                End-to-end Laravel Bagisto stores and multi-vendor marketplaces engineered for speed, security, and multi-currency scale.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-200/70 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Build Bagisto Store &nearr;
                            </a>
                        </div>
                    </div>

                    <!-- Bagisto 2: Customization of Bagisto Modules -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-stone-50/50 p-7 shadow-sm hover:border-orange-300 hover:bg-white hover:shadow-xl" style="transition-delay: 50ms;">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z" /></svg>
                                </div>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </span>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Customization of Bagisto Modules</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Tailored catalog, checkout, pricing, and B2B workflow customizations built cleanly without breaking core upgrades.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-200/70 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Customize Modules &nearr;
                            </a>
                        </div>
                    </div>

                    <!-- Bagisto 3: Bagisto Theme Development -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-stone-50/50 p-7 shadow-sm hover:border-orange-300 hover:bg-white hover:shadow-xl" style="transition-delay: 100ms;">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" /></svg>
                                </div>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </span>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Bagisto Theme Development</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Ground-up responsive Blade and Tailwind storefronts with RTL Arabic/English support and headless GraphQL options.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-200/70 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Develop a Theme &nearr;
                            </a>
                        </div>
                    </div>

                    <!-- Bagisto 4: Bagisto Shipping Method Integration -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-stone-50/50 p-7 shadow-sm hover:border-orange-300 hover:bg-white hover:shadow-xl" style="transition-delay: 150ms;">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                                </div>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </span>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Bagisto Shipping Method Integration</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Custom regional courier integrations, ShipHero WMS sync, dynamic rate rules, and automated tracking updates.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-200/70 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Integrate Shipping &nearr;
                            </a>
                        </div>
                    </div>

                    <!-- Bagisto 5: Bagisto Theme Customization -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-stone-50/50 p-7 shadow-sm hover:border-orange-300 hover:bg-white hover:shadow-xl" style="transition-delay: 200ms;">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-600 group-hover:text-white">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" /></svg>
                                </div>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </span>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Bagisto Theme Customization</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                UI/UX upgrades, custom product page layouts, mega menus, and checkout conversion improvements for existing themes.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-200/70 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Customize Theme &nearr;
                            </a>
                        </div>
                    </div>

                    <!-- Bagisto 6: Bagisto Extension Development -->
                    <div class="reveal tilt-card group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-stone-50/50 p-7 shadow-sm hover:border-orange-300 hover:bg-white hover:shadow-xl" style="transition-delay: 250ms;">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-900 text-white transition group-hover:bg-orange-600">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                </div>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </span>
                            </div>
                            <h3 class="mt-5 text-lg font-bold text-slate-900">Bagisto Extension Development</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Reusable Laravel packages for payment gateways, ERP connectors, loyalty programs, and custom admin reporting.
                            </p>
                        </div>
                        <div class="mt-5 border-t border-slate-200/70 pt-4">
                            <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-orange-600 hover:text-orange-700">
                                Build Extension &nearr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section id="faq" class="border-t border-slate-200 bg-stone-50 py-14 sm:py-16">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <div class="reveal mx-auto max-w-2xl text-center">
                    <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-orange-600">
                        FAQ
                    </span>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Frequently Asked Questions
                    </h2>
                    <p class="mt-3 text-base text-slate-600">
                        Answers to common questions about our Salla, Zid, Bagisto, ShipHero, and DineFlow engineering workflows.
                    </p>
                </div>

                <div class="reveal mt-10 space-y-3.5">
                    <div class="faq-item rounded-2xl border border-orange-300 bg-white shadow-md transition-all">
                        <button type="button" aria-expanded="true" class="faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left sm:px-6 sm:py-5">
                            <span class="flex items-center gap-3.5">
                                <span class="faq-num flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-orange-600 text-xs font-bold text-white transition-colors">01</span>
                                <span class="text-sm font-bold text-slate-900 sm:text-base">What services does Limra Softwares provide?</span>
                            </span>
                            <span class="faq-icon-wrap flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-orange-50 text-orange-600 transition-colors">
                                <svg class="faq-icon h-4 w-4 transition-transform duration-200 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                            </span>
                        </button>
                        <div class="faq-body border-t border-slate-100 px-5 pb-5 pt-3.5 text-sm leading-relaxed text-slate-600 sm:px-6 sm:pl-[4.25rem]">
                            We specialize in Salla development, Zid development, Bagisto e-commerce development, ShipHero fulfillment integrations, custom web/SaaS development, and building products like DineFlow.
                        </div>
                    </div>

                    <div class="faq-item rounded-2xl border border-slate-200 bg-white shadow-sm transition-all hover:border-slate-300">
                        <button type="button" aria-expanded="false" class="faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left sm:px-6 sm:py-5">
                            <span class="flex items-center gap-3.5">
                                <span class="faq-num flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-stone-100 text-xs font-bold text-slate-600 transition-colors">02</span>
                                <span class="text-sm font-bold text-slate-900 sm:text-base">Can you build custom apps for Salla, Zid, or Bagisto?</span>
                            </span>
                            <span class="faq-icon-wrap flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-stone-100 text-slate-500 transition-colors">
                                <svg class="faq-icon h-4 w-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                            </span>
                        </button>
                        <div class="faq-body hidden border-t border-slate-100 px-5 pb-5 pt-3.5 text-sm leading-relaxed text-slate-600 sm:px-6 sm:pl-[4.25rem]">
                            Yes. We build both public App Store applications and private custom merchant integrations complete with OAuth, webhooks, and admin dashboards.
                        </div>
                    </div>

                    <div class="faq-item rounded-2xl border border-slate-200 bg-white shadow-sm transition-all hover:border-slate-300">
                        <button type="button" aria-expanded="false" class="faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left sm:px-6 sm:py-5">
                            <span class="flex items-center gap-3.5">
                                <span class="faq-num flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-stone-100 text-xs font-bold text-slate-600 transition-colors">03</span>
                                <span class="text-sm font-bold text-slate-900 sm:text-base">How does ShipHero integration work with our store?</span>
                            </span>
                            <span class="faq-icon-wrap flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-stone-100 text-slate-500 transition-colors">
                                <svg class="faq-icon h-4 w-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                            </span>
                        </button>
                        <div class="faq-body hidden border-t border-slate-100 px-5 pb-5 pt-3.5 text-sm leading-relaxed text-slate-600 sm:px-6 sm:pl-[4.25rem]">
                            We connect your e-commerce store or ERP to ShipHero's APIs and webhooks to sync SKUs, stock levels, orders, and fulfillment tracking automatically.
                        </div>
                    </div>

                    <div class="faq-item rounded-2xl border border-slate-200 bg-white shadow-sm transition-all hover:border-slate-300">
                        <button type="button" aria-expanded="false" class="faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left sm:px-6 sm:py-5">
                            <span class="flex items-center gap-3.5">
                                <span class="faq-num flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-stone-100 text-xs font-bold text-slate-600 transition-colors">04</span>
                                <span class="text-sm font-bold text-slate-900 sm:text-base">Can DineFlow support multi-branch restaurants and QR ordering?</span>
                            </span>
                            <span class="faq-icon-wrap flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-stone-100 text-slate-500 transition-colors">
                                <svg class="faq-icon h-4 w-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                            </span>
                        </button>
                        <div class="faq-body hidden border-t border-slate-100 px-5 pb-5 pt-3.5 text-sm leading-relaxed text-slate-600 sm:px-6 sm:pl-[4.25rem]">
                            Yes. DineFlow is built for single and multi-outlet hospitality teams, combining digital QR table menus, kitchen display routing, and centralized branch reporting.
                        </div>
                    </div>

                    <div class="faq-item rounded-2xl border border-slate-200 bg-white shadow-sm transition-all hover:border-slate-300">
                        <button type="button" aria-expanded="false" class="faq-trigger flex w-full items-center justify-between gap-4 px-5 py-4 text-left sm:px-6 sm:py-5">
                            <span class="flex items-center gap-3.5">
                                <span class="faq-num flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-stone-100 text-xs font-bold text-slate-600 transition-colors">05</span>
                                <span class="text-sm font-bold text-slate-900 sm:text-base">Do you provide ongoing maintenance and post-launch support?</span>
                            </span>
                            <span class="faq-icon-wrap flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-stone-100 text-slate-500 transition-colors">
                                <svg class="faq-icon h-4 w-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                            </span>
                        </button>
                        <div class="faq-body hidden border-t border-slate-100 px-5 pb-5 pt-3.5 text-sm leading-relaxed text-slate-600 sm:px-6 sm:pl-[4.25rem]">
                            Yes. After deployment we support API updates, webhook monitoring, performance tuning, and feature iterations as your store or SaaS product scales.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Slider -->
        <section id="testimonials" class="border-t border-slate-200 bg-white py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="reveal flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-orange-600">
                            Client Reviews
                        </span>
                        <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                            What Our Clients Say
                        </h2>
                        <p class="mt-2.5 text-base text-slate-600">
                            Real feedback from store owners and teams we work with every day.
                        </p>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <button type="button" id="reviews-prev" aria-label="Previous reviews" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                        </button>
                        <button type="button" id="reviews-next" aria-label="Next reviews" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </button>
                    </div>
                </div>

                <div id="reviews-viewport" class="mt-10 overflow-hidden">
                    <div id="reviews-track" class="flex transition-transform duration-500 ease-out">
                        <!-- Review 1 -->
                        <div class="review-slide w-full shrink-0 px-2.5 md:w-1/2 lg:w-1/3">
                            <article class="flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-stone-50/70 p-6 shadow-sm transition hover:border-orange-200 hover:bg-white hover:shadow-md">
                                <div>
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-1 text-amber-500" aria-label="5 out of 5 stars">
                                            <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </div>
                                        <span class="rounded-full bg-orange-50 px-2.5 py-0.5 text-[11px] font-semibold text-orange-700">Salla Store</span>
                                    </div>
                                    <p class="mt-4 text-sm leading-relaxed text-slate-700">
                                        “They set up our Salla store from scratch and made our checkout much faster. Whenever we ask for a small change, they reply quickly and get it done.”
                                    </p>
                                </div>
                                <div class="mt-6 flex items-center gap-3 border-t border-slate-200/80 pt-4">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">AK</div>
                                    <div class="text-sm font-bold text-slate-900">Abdulaziz K.</div>
                                </div>
                            </article>
                        </div>

                        <!-- Review 2 -->
                        <div class="review-slide w-full shrink-0 px-2.5 md:w-1/2 lg:w-1/3">
                            <article class="flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-stone-50/70 p-6 shadow-sm transition hover:border-orange-200 hover:bg-white hover:shadow-md">
                                <div>
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-1 text-amber-500" aria-label="5 out of 5 stars">
                                            <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </div>
                                        <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">Bagisto</span>
                                    </div>
                                    <p class="mt-4 text-sm leading-relaxed text-slate-700">
                                        “We needed a custom Bagisto shipping module for different zones. They understood what we wanted on the first call and delivered it on time without any bugs.”
                                    </p>
                                </div>
                                <div class="mt-6 flex items-center gap-3 border-t border-slate-200/80 pt-4">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-orange-600 text-xs font-bold text-white">SM</div>
                                    <div class="text-sm font-bold text-slate-900">Sarah M.</div>
                                </div>
                            </article>
                        </div>

                        <!-- Review 3 -->
                        <div class="review-slide w-full shrink-0 px-2.5 md:w-1/2 lg:w-1/3">
                            <article class="flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-stone-50/70 p-6 shadow-sm transition hover:border-orange-200 hover:bg-white hover:shadow-md">
                                <div>
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-1 text-amber-500" aria-label="5 out of 5 stars">
                                            <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </div>
                                        <span class="rounded-full bg-slate-200/80 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">DineFlow</span>
                                    </div>
                                    <p class="mt-4 text-sm leading-relaxed text-slate-700">
                                        “We started using DineFlow in our restaurant two months ago. Guests scan the table QR and orders go straight to the kitchen screen. Saved our waiters so much time.”
                                    </p>
                                </div>
                                <div class="mt-6 flex items-center gap-3 border-t border-slate-200/80 pt-4">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-700 text-xs font-bold text-white">TH</div>
                                    <div class="text-sm font-bold text-slate-900">Tariq H.</div>
                                </div>
                            </article>
                        </div>

                        <!-- Review 4 -->
                        <div class="review-slide w-full shrink-0 px-2.5 md:w-1/2 lg:w-1/3">
                            <article class="flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-stone-50/70 p-6 shadow-sm transition hover:border-orange-200 hover:bg-white hover:shadow-md">
                                <div>
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-1 text-amber-500" aria-label="5 out of 5 stars">
                                            <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </div>
                                        <span class="rounded-full bg-orange-50 px-2.5 py-0.5 text-[11px] font-semibold text-orange-700">Zid Store</span>
                                    </div>
                                    <p class="mt-4 text-sm leading-relaxed text-slate-700">
                                        “Very easy team to work with. They moved all our products from our old site to Zid, fixed the mobile theme layout, and connected our delivery partner.”
                                    </p>
                                </div>
                                <div class="mt-6 flex items-center gap-3 border-t border-slate-200/80 pt-4">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">OA</div>
                                    <div class="text-sm font-bold text-slate-900">Omar A.</div>
                                </div>
                            </article>
                        </div>

                        <!-- Review 5 -->
                        <div class="review-slide w-full shrink-0 px-2.5 md:w-1/2 lg:w-1/3">
                            <article class="flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-stone-50/70 p-6 shadow-sm transition hover:border-orange-200 hover:bg-white hover:shadow-md">
                                <div>
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-1 text-amber-500" aria-label="5 out of 5 stars">
                                            <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </div>
                                        <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">ShipHero</span>
                                    </div>
                                    <p class="mt-4 text-sm leading-relaxed text-slate-700">
                                        “Before working with Limra Softwares, our stock count never matched ShipHero. Now orders go straight to the warehouse and tracking updates by itself.”
                                    </p>
                                </div>
                                <div class="mt-6 flex items-center gap-3 border-t border-slate-200/80 pt-4">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-orange-600 text-xs font-bold text-white">NR</div>
                                    <div class="text-sm font-bold text-slate-900">Nadia R.</div>
                                </div>
                            </article>
                        </div>

                        <!-- Review 6 -->
                        <div class="review-slide w-full shrink-0 px-2.5 md:w-1/2 lg:w-1/3">
                            <article class="flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-stone-50/70 p-6 shadow-sm transition hover:border-orange-200 hover:bg-white hover:shadow-md">
                                <div>
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-1 text-amber-500" aria-label="5 out of 5 stars">
                                            <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </div>
                                        <span class="rounded-full bg-orange-50 px-2.5 py-0.5 text-[11px] font-semibold text-orange-700">Salla App</span>
                                    </div>
                                    <p class="mt-4 text-sm leading-relaxed text-slate-700">
                                        “They built a private Salla app for our team to handle bulk orders. It is simple to use and worked without any problem during our busiest sale.”
                                    </p>
                                </div>
                                <div class="mt-6 flex items-center gap-3 border-t border-slate-200/80 pt-4">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-700 text-xs font-bold text-white">FS</div>
                                    <div class="text-sm font-bold text-slate-900">Faisal S.</div>
                                </div>
                            </article>
                        </div>

                        <!-- Review 7 -->
                        <div class="review-slide w-full shrink-0 px-2.5 md:w-1/2 lg:w-1/3">
                            <article class="flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-stone-50/70 p-6 shadow-sm transition hover:border-orange-200 hover:bg-white hover:shadow-md">
                                <div>
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-1 text-amber-500" aria-label="5 out of 5 stars">
                                            <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </div>
                                        <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">Bagisto Theme</span>
                                    </div>
                                    <p class="mt-4 text-sm leading-relaxed text-slate-700">
                                        “Our Bagisto site used to be slow on mobile. They customized the theme, cleaned up the product pages, and now customers browse and pay much faster.”
                                    </p>
                                </div>
                                <div class="mt-6 flex items-center gap-3 border-t border-slate-200/80 pt-4">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">HL</div>
                                    <div class="text-sm font-bold text-slate-900">Hana L.</div>
                                </div>
                            </article>
                        </div>

                        <!-- Review 8 -->
                        <div class="review-slide w-full shrink-0 px-2.5 md:w-1/2 lg:w-1/3">
                            <article class="flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-stone-50/70 p-6 shadow-sm transition hover:border-orange-200 hover:bg-white hover:shadow-md">
                                <div>
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-1 text-amber-500" aria-label="5 out of 5 stars">
                                            <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </div>
                                        <span class="rounded-full bg-slate-200/80 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">Custom Web</span>
                                    </div>
                                    <p class="mt-4 text-sm leading-relaxed text-slate-700">
                                        “Fair pricing and clear updates every week. They keep things simple, explain every step, and test everything properly before putting changes live.”
                                    </p>
                                </div>
                                <div class="mt-6 flex items-center gap-3 border-t border-slate-200/80 pt-4">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-orange-600 text-xs font-bold text-white">YM</div>
                                    <div class="text-sm font-bold text-slate-900">Yusuf M.</div>
                                </div>
                            </article>
                        </div>

                        <!-- Review 9 -->
                        <div class="review-slide w-full shrink-0 px-2.5 md:w-1/2 lg:w-1/3">
                            <article class="flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-stone-50/70 p-6 shadow-sm transition hover:border-orange-200 hover:bg-white hover:shadow-md">
                                <div>
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-1 text-amber-500" aria-label="5 out of 5 stars">
                                            <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg><svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        </div>
                                        <span class="rounded-full bg-orange-50 px-2.5 py-0.5 text-[11px] font-semibold text-orange-700">Salla &amp; SEO</span>
                                    </div>
                                    <p class="mt-4 text-sm leading-relaxed text-slate-700">
                                        “They helped us upload and organize over 800 products, improved our Google titles, and added WhatsApp ordering. We saw more daily orders within weeks.”
                                    </p>
                                </div>
                                <div class="mt-6 flex items-center gap-3 border-t border-slate-200/80 pt-4">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-700 text-xs font-bold text-white">RN</div>
                                    <div class="text-sm font-bold text-slate-900">Reem N.</div>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>

                <!-- Slider Dots -->
                <div id="reviews-dots" class="mt-6 flex items-center justify-center gap-2" aria-label="Review pages"></div>
            </div>
        </section>
    </main>

    <!-- Pixel-Perfect Software Company Footer -->
    <footer class="relative border-t border-slate-200 bg-stone-50/90 pt-16 pb-10 text-slate-600">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-orange-500/40 to-transparent"></div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 sm:grid-cols-2 lg:grid-cols-12">
                <!-- Brand Column (5 cols) -->
                <div class="lg:col-span-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-orange-600 via-orange-600 to-amber-500 text-white shadow-md shadow-orange-600/20 transition duration-300 group-hover:scale-105">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                            </svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block text-[15px] font-extrabold tracking-tight text-slate-900">Limra Softwares</span>
                            <span class="block text-[11px] font-semibold text-orange-600">Software &amp; AI Commerce</span>
                        </div>
                    </a>

                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-600">
                        Software &amp; web engineering company building Salla, Zid, Bagisto, ShipHero integrations, custom web platforms, and SaaS products like <strong class="font-semibold text-slate-900">DineFlow</strong>.
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span>
                            Available for new projects
                        </span>
                        <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-orange-300 hover:text-orange-600">
                            limra-softwares.com &nearr;
                        </a>
                    </div>
                </div>

                <!-- Services Column (2 cols) -->
                <div class="lg:col-span-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Services</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="#services" class="transition hover:text-orange-600">Salla Development</a></li>
                        <li><a href="#services" class="transition hover:text-orange-600">Zid Development</a></li>
                        <li><a href="#services" class="transition hover:text-orange-600">Bagisto Development</a></li>
                        <li><a href="#services" class="transition hover:text-orange-600">ShipHero Integration</a></li>
                        <li><a href="#services" class="transition hover:text-orange-600">Custom Web Apps</a></li>
                    </ul>
                </div>

                <!-- Products & Apps Column (3 cols) -->
                <div class="lg:col-span-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Products &amp; Apps</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li>
                            <a href="https://limradineflow.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 font-medium text-slate-800 transition hover:text-orange-600">
                                <span>DineFlow</span>
                                <span class="rounded bg-orange-50 px-1.5 py-0.5 text-[10px] font-bold text-amber-700 ring-1 ring-orange-200">SaaS</span>
                                <span class="text-xs">&nearr;</span>
                            </a>
                        </li>
                        <li><a href="#apps" class="transition hover:text-orange-600">Salla Voice AI</a></li>
                        <li><a href="#apps" class="transition hover:text-orange-600">Social &amp; WhatsApp Inquiry</a></li>
                        <li><a href="#apps" class="transition hover:text-orange-600">Store &amp; Product Reviews</a></li>
                    </ul>
                </div>

                <!-- Company & Portal Column (2 cols) -->
                <div class="lg:col-span-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Company</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="transition hover:text-orange-600">Agency Site &nearr;</a></li>
                        <li><a href="#zid-development" class="transition hover:text-orange-600">Zid Development</a></li>
                        <li><a href="#faq" class="transition hover:text-orange-600">FAQ</a></li>
                        @auth
                            <li><a href="{{ route('dashboard') }}" class="font-semibold text-orange-600 hover:text-orange-700">Dashboard &rarr;</a></li>
                        @else
                            @if (Route::has('login'))
                                <li><a href="{{ route('login') }}" class="transition hover:text-orange-600">Client Login</a></li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>

            <!-- Bottom Legal & Back-to-Top Bar -->
            <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-slate-200/90 pt-8 text-xs text-stone-500 sm:flex-row">
                <p>&copy; {{ date('Y') }} Limra Softwares. All rights reserved.</p>

                <div class="flex flex-wrap items-center gap-5">
                    <a href="https://limra-softwares.com/" target="_blank" rel="noopener noreferrer" class="font-medium transition hover:text-slate-900">limra-softwares.com</a>
                    <span class="text-slate-300">&bull;</span>
                    <a href="https://limradineflow.com/" target="_blank" rel="noopener noreferrer" class="font-medium transition hover:text-slate-900">limradineflow.com</a>
                    <span class="text-slate-300">&bull;</span>
                    <a href="#" id="footer-back-to-top" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600">
                        <span>Back to top</span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" /></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Chat Widget -->
    <div id="wa-widget" class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3" data-wa-number="{{ config('services.whatsapp.number', '966500000000') }}">
        <!-- Chat Popup Panel -->
        <div id="wa-widget-panel" class="pointer-events-none invisible w-[calc(100vw-2.25rem)] max-w-[360px] translate-y-3 scale-95 overflow-hidden rounded-3xl border border-slate-200/90 bg-white opacity-0 shadow-[0_24px_60px_-12px_rgba(15,23,42,0.25)] transition-all duration-200 ease-out" role="dialog" aria-label="WhatsApp Chat">
            <!-- Header -->
            <div class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 px-5 py-4 text-white">
                <div class="pointer-events-none absolute -right-8 -top-8 h-28 w-28 rounded-full bg-orange-500/20 blur-xl"></div>
                <div class="relative flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-orange-600 to-amber-500 text-sm font-extrabold text-white shadow-md ring-2 ring-white/15">
                            LS
                            <span class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full border-2 border-slate-900 bg-emerald-400"></span>
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5">
                                <p class="text-sm font-bold tracking-tight text-white">Limra Softwares</p>
                                <svg class="h-3.5 w-3.5 text-orange-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <p class="mt-0.5 flex items-center gap-1.5 text-[11px] font-medium text-slate-300">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                Online &bull; Replies in minutes
                            </p>
                        </div>
                    </div>
                    <button type="button" id="wa-widget-close" aria-label="Close WhatsApp chat" class="flex h-8 w-8 items-center justify-center rounded-xl bg-white/10 text-slate-200 transition hover:bg-white/20 hover:text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            </div>

            <!-- Chat Body -->
            <div class="relative bg-stone-50 px-4 py-4 space-y-3.5" style="background-image: radial-gradient(rgba(15,23,42,0.04) 1px, transparent 1px); background-size: 16px 16px;">
                <div class="text-center">
                    <span class="inline-block rounded-full border border-slate-200/80 bg-white px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-500 shadow-sm">
                        Today
                    </span>
                </div>

                <!-- Incoming Message Bubble -->
                <div class="flex items-end gap-2">
                    <div class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-slate-900 text-[9px] font-bold text-white">LS</div>
                    <div class="max-w-[85%] rounded-2xl rounded-bl-sm border border-slate-200 bg-white px-3.5 py-2.5 text-xs leading-relaxed text-slate-700 shadow-sm">
                        <p class="font-semibold text-slate-900">Welcome to Limra Softwares!</p>
                        <p class="mt-1">Need help with Salla, Zid, Bagisto, ShipHero, or DineFlow? Pick a topic or send us a message.</p>
                    </div>
                </div>

                <!-- Quick Topic Chips -->
                <div class="pl-8">
                    <p class="mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">Quick Topics</p>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" class="wa-quick-chip rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-semibold text-slate-700 shadow-sm transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-700" data-msg="Hi, I need help with Salla & Zid services.">Salla &amp; Zid</button>
                        <button type="button" class="wa-quick-chip rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-semibold text-slate-700 shadow-sm transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-700" data-msg="Hi, I am interested in Bagisto development.">Bagisto</button>
                        <button type="button" class="wa-quick-chip rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-semibold text-slate-700 shadow-sm transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-700" data-msg="Hi, I want to integrate ShipHero with our store.">ShipHero</button>
                        <button type="button" class="wa-quick-chip rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-semibold text-slate-700 shadow-sm transition hover:border-orange-300 hover:bg-orange-50 hover:text-orange-700" data-msg="Hi, I would like a demo of DineFlow.">DineFlow</button>
                    </div>
                </div>
            </div>

            <!-- Input Bar -->
            <form id="wa-widget-form" class="border-t border-slate-200/80 bg-white p-3">
                <div class="flex items-center gap-2 rounded-2xl border border-slate-200 bg-stone-50 p-1.5 focus-within:border-orange-500 focus-within:bg-white focus-within:ring-2 focus-within:ring-orange-500/15">
                    <input id="wa-widget-input" type="text" placeholder="Write your message..." class="w-full bg-transparent px-2.5 py-1.5 text-xs text-slate-800 placeholder-slate-400 focus:outline-none" />
                    <button type="submit" aria-label="Send message on WhatsApp" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-orange-600 to-amber-600 text-white shadow-sm transition hover:brightness-105">
                        <svg class="h-4 w-4 translate-x-px" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Floating Trigger Button -->
        <button type="button" id="wa-widget-toggle" aria-expanded="false" aria-controls="wa-widget-panel" class="group relative flex items-center gap-2.5 rounded-full border border-orange-400/40 bg-gradient-to-r from-orange-600 to-amber-600 p-3.5 sm:px-5 sm:py-3 text-sm font-bold text-white shadow-[0_14px_30px_-6px_rgba(234,88,12,0.5)] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_18px_36px_-6px_rgba(234,88,12,0.65)] focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
            <span class="relative flex h-6 w-6 items-center justify-center">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-white/40 opacity-75"></span>
                <svg class="relative h-5 w-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.59 5.96L0 24l6.33-1.66a11.87 11.87 0 005.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42zM12.07 21.79h-.01a9.86 9.86 0 01-5.03-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.87 9.87 0 01-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 012.9 7c0 5.45-4.44 9.88-9.88 9.88zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.05 1.03-1.05 2.5s1.08 2.9 1.23 3.1c.15.2 2.12 3.24 5.14 4.54.72.31 1.28.5 1.72.64.72.23 1.38.2 1.9.12.58-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
                </svg>
            </span>
            <span class="hidden sm:inline tracking-tight">Chat with Us</span>
        </button>
    </div>

    <!-- Floating Back to Top Button -->
    <button type="button" id="back-to-top" aria-label="Back to top" class="pointer-events-none fixed bottom-5 left-5 z-40 flex h-11 w-11 translate-y-3 items-center justify-center rounded-full border border-slate-700/70 bg-slate-900 text-white opacity-0 shadow-lg shadow-slate-900/20 transition-all duration-200 hover:-translate-y-0.5 hover:border-orange-500 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" /></svg>
    </button>

    <!-- Interactive Animations Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // 0. Clean Header Shadow, Progress Bar & Back-to-Top on Scroll
            const siteHeader = document.getElementById('site-header');
            const progressBar = document.getElementById('scroll-progress');
            const backToTopBtn = document.getElementById('back-to-top');
            const footerBackToTop = document.getElementById('footer-back-to-top');

            function updateHeaderOnScroll() {
                if (siteHeader) {
                    siteHeader.classList.toggle('shadow-sm', window.scrollY > 12);
                }
                if (progressBar) {
                    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                    const progress = docHeight > 0 ? (window.scrollY / docHeight) * 100 : 0;
                    progressBar.style.width = `${progress}%`;
                }
                if (backToTopBtn) {
                    const show = window.scrollY > 400;
                    backToTopBtn.classList.toggle('opacity-0', !show);
                    backToTopBtn.classList.toggle('translate-y-3', !show);
                    backToTopBtn.classList.toggle('pointer-events-none', !show);
                    backToTopBtn.classList.toggle('opacity-100', show);
                    backToTopBtn.classList.toggle('translate-y-0', show);
                }
            }
            window.addEventListener('scroll', updateHeaderOnScroll, { passive: true });
            updateHeaderOnScroll();

            function scrollToTopSmooth(e) {
                if (e) e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
            if (backToTopBtn) backToTopBtn.addEventListener('click', scrollToTopSmooth);
            if (footerBackToTop) footerBackToTop.addEventListener('click', scrollToTopSmooth);

            // Mobile Drawer
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const mobileDrawer = document.getElementById('mobile-drawer');
            const mobileIconOpen = document.getElementById('mobile-icon-open');
            const mobileIconClose = document.getElementById('mobile-icon-close');
            if (mobileBtn && mobileDrawer) {
                const toggleMobile = (forceClose = false) => {
                    const isHidden = forceClose ? false : mobileDrawer.classList.contains('hidden');
                    mobileDrawer.classList.toggle('hidden', !isHidden);
                    if (mobileIconOpen) mobileIconOpen.classList.toggle('hidden', isHidden);
                    if (mobileIconClose) mobileIconClose.classList.toggle('hidden', !isHidden);
                };
                mobileBtn.addEventListener('click', () => toggleMobile());
                mobileDrawer.querySelectorAll('a').forEach(link => link.addEventListener('click', () => toggleMobile(true)));
            }

            // CashBac-Inspired Solutions Tabs
            const solBtns = document.querySelectorAll('.sol-tab-btn');
            const solPanels = document.querySelectorAll('.sol-tab-panel');
            solBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const target = btn.getAttribute('data-sol-btn');
                    solBtns.forEach(b => {
                        const active = b.getAttribute('data-sol-btn') === target;
                        b.className = active
                            ? 'sol-tab-btn inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition'
                            : 'sol-tab-btn inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-stone-50 hover:text-slate-900';
                        const svg = b.querySelector('svg');
                        if (svg) {
                            svg.classList.toggle('text-orange-400', active);
                            svg.classList.toggle('text-slate-400', !active);
                        }
                    });
                    solPanels.forEach(p => {
                        p.classList.toggle('hidden', p.getAttribute('data-sol-panel') !== target);
                    });
                });
            });

            // App Showcase Tabs
            const tabBtns = document.querySelectorAll('.app-tab-btn');
            const tabPanels = document.querySelectorAll('.app-tab-panel');
            tabBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const target = btn.getAttribute('data-tab-btn');
                    tabBtns.forEach(b => {
                        const active = b.getAttribute('data-tab-btn') === target;
                        b.className = active
                            ? 'app-tab-btn rounded-xl bg-orange-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-orange-600/20 transition'
                            : 'app-tab-btn rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200';
                    });
                    tabPanels.forEach(p => {
                        p.classList.toggle('hidden', p.getAttribute('data-tab-panel') !== target);
                    });
                });
            });

            // FAQ Accordion
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                const trigger = item.querySelector('.faq-trigger');
                const body = item.querySelector('.faq-body');
                if (trigger && body) {
                    trigger.addEventListener('click', () => {
                        const willOpen = body.classList.contains('hidden');
                        faqItems.forEach(other => {
                            const oTrigger = other.querySelector('.faq-trigger');
                            const oBody = other.querySelector('.faq-body');
                            const oIcon = other.querySelector('.faq-icon');
                            const oWrap = other.querySelector('.faq-icon-wrap');
                            const oNum = other.querySelector('.faq-num');
                            if (oBody) oBody.classList.add('hidden');
                            if (oTrigger) oTrigger.setAttribute('aria-expanded', 'false');
                            if (oIcon) oIcon.classList.remove('rotate-180');
                            other.classList.remove('border-orange-300', 'shadow-md');
                            other.classList.add('border-slate-200', 'shadow-sm');
                            if (oWrap) {
                                oWrap.classList.remove('bg-orange-50', 'text-orange-600');
                                oWrap.classList.add('bg-stone-100', 'text-slate-500');
                            }
                            if (oNum) {
                                oNum.classList.remove('bg-orange-600', 'text-white');
                                oNum.classList.add('bg-stone-100', 'text-slate-600');
                            }
                        });
                        if (willOpen) {
                            const icon = item.querySelector('.faq-icon');
                            const wrap = item.querySelector('.faq-icon-wrap');
                            const num = item.querySelector('.faq-num');
                            body.classList.remove('hidden');
                            trigger.setAttribute('aria-expanded', 'true');
                            if (icon) icon.classList.add('rotate-180');
                            item.classList.remove('border-slate-200', 'shadow-sm');
                            item.classList.add('border-orange-300', 'shadow-md');
                            if (wrap) {
                                wrap.classList.remove('bg-stone-100', 'text-slate-500');
                                wrap.classList.add('bg-orange-50', 'text-orange-600');
                            }
                            if (num) {
                                num.classList.remove('bg-stone-100', 'text-slate-600');
                                num.classList.add('bg-orange-600', 'text-white');
                            }
                        }
                    });
                }
            });

            // Client Reviews Slider
            const reviewsTrack = document.getElementById('reviews-track');
            const reviewsViewport = document.getElementById('reviews-viewport');
            const reviewsPrev = document.getElementById('reviews-prev');
            const reviewsNext = document.getElementById('reviews-next');
            const reviewsDots = document.getElementById('reviews-dots');
            if (reviewsTrack && reviewsViewport) {
                const slides = Array.from(reviewsTrack.querySelectorAll('.review-slide'));
                let reviewIndex = 0;
                let autoTimer = null;

                function perView() {
                    if (window.innerWidth >= 1024) return 3;
                    if (window.innerWidth >= 768) return 2;
                    return 1;
                }

                function maxIndex() {
                    return Math.max(0, slides.length - perView());
                }

                function renderDots() {
                    if (!reviewsDots) return;
                    const count = maxIndex() + 1;
                    reviewsDots.innerHTML = '';
                    for (let i = 0; i < count; i++) {
                        const dot = document.createElement('button');
                        dot.type = 'button';
                        dot.setAttribute('aria-label', 'Go to review page ' + (i + 1));
                        dot.className = i === reviewIndex
                            ? 'h-2.5 w-6 rounded-full bg-orange-600 transition-all'
                            : 'h-2.5 w-2.5 rounded-full bg-slate-300 hover:bg-slate-400 transition-all';
                        dot.addEventListener('click', () => goTo(i));
                        reviewsDots.appendChild(dot);
                    }
                }

                function goTo(index) {
                    const max = maxIndex();
                    if (index > max) index = 0;
                    if (index < 0) index = max;
                    reviewIndex = index;
                    const pct = (100 / perView()) * reviewIndex;
                    reviewsTrack.style.transform = `translateX(-${pct}%)`;
                    renderDots();
                }

                function startAuto() {
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    stopAuto();
                    autoTimer = setInterval(() => goTo(reviewIndex + 1), 5000);
                }

                function stopAuto() {
                    if (autoTimer) {
                        clearInterval(autoTimer);
                        autoTimer = null;
                    }
                }

                if (reviewsPrev) reviewsPrev.addEventListener('click', () => { goTo(reviewIndex - 1); startAuto(); });
                if (reviewsNext) reviewsNext.addEventListener('click', () => { goTo(reviewIndex + 1); startAuto(); });
                reviewsViewport.addEventListener('mouseenter', stopAuto);
                reviewsViewport.addEventListener('mouseleave', startAuto);
                window.addEventListener('resize', () => goTo(Math.min(reviewIndex, maxIndex())));

                goTo(0);
                startAuto();
            }

            // 2. Hero Typewriter Word Rotator
            const typedEl = document.getElementById('hero-typed');
            if (typedEl) {
                const phrases = [
                    'Salla & Zid Apps',
                    'Bagisto Platforms',
                    'ShipHero Integrations',
                    'Custom Web & SaaS'
                ];
                let pIndex = 0;
                let charIndex = phrases[0].length;
                let deleting = true;

                function typeTick() {
                    const current = phrases[pIndex];
                    let delay = deleting ? 55 : 85;

                    if (deleting) {
                        charIndex--;
                        typedEl.textContent = current.slice(0, charIndex);
                        if (charIndex <= 0) {
                            deleting = false;
                            pIndex = (pIndex + 1) % phrases.length;
                            delay = 300;
                        }
                    } else {
                        charIndex++;
                        typedEl.textContent = phrases[pIndex].slice(0, charIndex);
                        if (charIndex >= phrases[pIndex].length) {
                            deleting = true;
                            delay = 1800;
                        }
                    }
                    setTimeout(typeTick, delay);
                }
                setTimeout(typeTick, 1600);
            }

            // 3. 3D Tilt + Spotlight on Cards
            document.querySelectorAll('.tilt-card').forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    card.style.setProperty('--mouse-x', `${x}px`);
                    card.style.setProperty('--mouse-y', `${y}px`);
                    const rotateY = ((x / rect.width) - 0.5) * 5;
                    const rotateX = ((y / rect.height) - 0.5) * -5;
                    card.style.transform = `perspective(900px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-5px)`;
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = '';
                });
            });

            // 4. Scroll Reveal
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

            // 5. Light Neural Particle Network Canvas in Hero
            const canvas = document.getElementById('neural-canvas');
            if (canvas && canvas.parentElement) {
                const ctx = canvas.getContext('2d');
                let width = canvas.width = canvas.parentElement.offsetWidth;
                let height = canvas.height = canvas.parentElement.offsetHeight;
                const mouse = { x: null, y: null };

                window.addEventListener('resize', () => {
                    if (!canvas.parentElement) return;
                    width = canvas.width = canvas.parentElement.offsetWidth;
                    height = canvas.height = canvas.parentElement.offsetHeight;
                });

                canvas.parentElement.addEventListener('mousemove', (e) => {
                    const rect = canvas.getBoundingClientRect();
                    mouse.x = e.clientX - rect.left;
                    mouse.y = e.clientY - rect.top;
                }, { passive: true });

                canvas.parentElement.addEventListener('mouseleave', () => {
                    mouse.x = null;
                    mouse.y = null;
                });

                const count = Math.min(42, Math.floor(width / 34));
                const nodes = Array.from({ length: count }, () => ({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    vx: (Math.random() - 0.5) * 0.45,
                    vy: (Math.random() - 0.5) * 0.45,
                    r: Math.random() * 1.8 + 1.2
                }));

                function draw() {
                    ctx.clearRect(0, 0, width, height);
                    for (let i = 0; i < nodes.length; i++) {
                        const n = nodes[i];
                        n.x += n.vx;
                        n.y += n.vy;
                        if (n.x < 0 || n.x > width) n.vx *= -1;
                        if (n.y < 0 || n.y > height) n.vy *= -1;

                        ctx.beginPath();
                        ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
                        ctx.fillStyle = 'rgba(234, 88, 12, 0.35)';
                        ctx.fill();

                        for (let j = i + 1; j < nodes.length; j++) {
                            const m = nodes[j];
                            const dx = n.x - m.x;
                            const dy = n.y - m.y;
                            const dist = Math.sqrt(dx * dx + dy * dy);
                            if (dist < 140) {
                                ctx.beginPath();
                                ctx.moveTo(n.x, n.y);
                                ctx.lineTo(m.x, m.y);
                                ctx.strokeStyle = `rgba(234, 88, 12, ${0.14 * (1 - dist / 140)})`;
                                ctx.lineWidth = 0.9;
                                ctx.stroke();
                            }
                        }

                        if (mouse.x !== null) {
                            const dx = n.x - mouse.x;
                            const dy = n.y - mouse.y;
                            const dist = Math.sqrt(dx * dx + dy * dy);
                            if (dist < 160) {
                                ctx.beginPath();
                                ctx.moveTo(n.x, n.y);
                                ctx.lineTo(mouse.x, mouse.y);
                                ctx.strokeStyle = `rgba(245, 158, 11, ${0.28 * (1 - dist / 160)})`;
                                ctx.lineWidth = 1;
                                ctx.stroke();
                            }
                        }
                    }
                    requestAnimationFrame(draw);
                }
                draw();
            }

            // WhatsApp Chat Widget
            const waWidget = document.getElementById('wa-widget');
            const waToggle = document.getElementById('wa-widget-toggle');
            const waPanel = document.getElementById('wa-widget-panel');
            const waClose = document.getElementById('wa-widget-close');
            const waForm = document.getElementById('wa-widget-form');
            const waInput = document.getElementById('wa-widget-input');
            if (waWidget && waToggle && waPanel) {
                const waNumber = (waWidget.dataset.waNumber || '966500000000').replace(/[^\d]/g, '');
                let waIsOpen = false;

                function setWaOpen(open) {
                    waIsOpen = open;
                    waPanel.classList.toggle('opacity-0', !open);
                    waPanel.classList.toggle('translate-y-3', !open);
                    waPanel.classList.toggle('scale-95', !open);
                    waPanel.classList.toggle('pointer-events-none', !open);
                    waPanel.classList.toggle('invisible', !open);
                    waPanel.classList.toggle('opacity-100', open);
                    waPanel.classList.toggle('translate-y-0', open);
                    waPanel.classList.toggle('scale-100', open);
                    waToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                    if (open && waInput) {
                        setTimeout(() => waInput.focus(), 80);
                    }
                }

                waToggle.addEventListener('click', () => setWaOpen(!waIsOpen));

                if (waClose) {
                    waClose.addEventListener('click', () => setWaOpen(false));
                }

                const quickChips = waWidget.querySelectorAll('.wa-quick-chip');
                quickChips.forEach(chip => {
                    chip.addEventListener('click', () => {
                        quickChips.forEach(c => c.classList.remove('border-orange-500', 'bg-orange-50', 'text-orange-700'));
                        chip.classList.add('border-orange-500', 'bg-orange-50', 'text-orange-700');
                        if (waInput) {
                            waInput.value = chip.dataset.msg || '';
                            waInput.focus();
                        }
                    });
                });

                if (waForm) {
                    waForm.addEventListener('submit', (e) => {
                        e.preventDefault();
                        const text = (waInput ? waInput.value.trim() : '') || 'Hi Limra Softwares, I would like to discuss a project.';
                        const url = `https://wa.me/${waNumber}?text=${encodeURIComponent(text)}`;
                        window.open(url, '_blank', 'noopener,noreferrer');
                    });
                }

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && waIsOpen) {
                        setWaOpen(false);
                    }
                });
            }
        });
    </script>
</body>
</html>
