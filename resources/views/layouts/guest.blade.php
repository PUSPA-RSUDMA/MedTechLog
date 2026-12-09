<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — SARTIKA</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes sartika-blob {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(26px, -20px) scale(1.05); }
            66% { transform: translate(-18px, 16px) scale(0.96); }
        }
        @keyframes sartika-intro-in {
            0% { opacity: 0; transform: translateY(28px) scale(0.92); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes sartika-ken-burns {
            0% { transform: scale(1) translate3d(0, 0, 0); }
            50% { transform: scale(1.07) translate3d(-1.2%, -0.8%, 0); }
            100% { transform: scale(1) translate3d(0, 0, 0); }
        }
        @keyframes sartika-float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-7px); }
        }
        @keyframes sartika-float-alt {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-6px) rotate(1.5deg); }
        }
        @keyframes sartika-plane {
            0%, 100% { transform: translate(0px, 0px) rotate(-4deg); }
            50% { transform: translate(8px, -8px) rotate(3deg); }
        }
        @keyframes sartika-owl-breathe {
            0%, 100% { transform: translateY(0px) scaleY(1); }
            50% { transform: translateY(-2.5px) scaleY(1.015); }
        }
        @keyframes sartika-owl-blink {
            0%, 92%, 100% { transform: scaleY(1); }
            96% { transform: scaleY(0.08); }
        }
        @keyframes sartika-owl-happy {
            0%, 100% { transform: translateY(0px) scale(1); }
            40% { transform: translateY(-9px) scale(1.05); }
            70% { transform: translateY(-3px) scale(1.02); }
        }
        @keyframes sartika-shimmer {
            0% { transform: translateX(-120%) skewX(-18deg); }
            100% { transform: translateX(220%) skewX(-18deg); }
        }
        @keyframes sartika-shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-6px); }
            40%, 80% { transform: translateX(6px); }
        }
        @keyframes sartika-ping {
            75%, 100% { transform: scale(2); opacity: 0; }
        }

        .animate-sartika-blob { animation: sartika-blob 15s ease-in-out infinite; }
        .animate-sartika-blob-delay { animation: sartika-blob 19s ease-in-out infinite reverse; animation-delay: -4s; }
        .animate-sartika-intro { animation: sartika-intro-in 0.7s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .animate-sartika-ken-burns { animation: sartika-ken-burns 22s ease-in-out infinite; will-change: transform; }
        .animate-sartika-float { animation: sartika-float 4.6s ease-in-out infinite; }
        .animate-sartika-float-alt { animation: sartika-float-alt 5.4s ease-in-out infinite; animation-delay: -1.8s; }
        .animate-sartika-plane { animation: sartika-plane 3.8s ease-in-out infinite; }
        .animate-sartika-shake { animation: sartika-shake 0.42s ease-in-out both; }
        .sartika-ping { animation: sartika-ping 1.6s cubic-bezier(0, 0, 0.2, 1) infinite; }
        .sartika-orb { filter: blur(64px); }

        /* ===== Explicit Smooth Center-to-Split Opening Transition (Desktop >= 1024px) ===== */
        .sartika-shell {
            width: 100%;
            max-width: 480px;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow: hidden;
            transition: max-width 1.05s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 1.05s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .sartika-left-pane {
            display: none;
        }
        .sartika-right-pane {
            width: 100%;
            opacity: 1;
        }
        .sartika-right-inner {
            width: 100%;
        }

        @media (min-width: 900px) {
            .sartika-shell {
                flex-direction: row;
                max-width: 470px;
            }
            .sartika-opened .sartika-shell {
                max-width: 1024px;
            }
            .sartika-left-pane {
                display: block;
                flex: 0 0 100%;
                max-width: 100%;
                min-width: 0;
                transition: flex-basis 1.1s cubic-bezier(0.22, 1, 0.36, 1),
                            max-width 1.1s cubic-bezier(0.22, 1, 0.36, 1);
            }
            .sartika-opened .sartika-left-pane {
                flex: 0 0 48%;
                max-width: 48%;
            }
            .sartika-right-pane {
                flex: 0 0 0%;
                max-width: 0%;
                min-width: 0;
                padding-left: 0;
                padding-right: 0;
                opacity: 0;
                overflow: hidden;
                transform: translateX(42px);
                pointer-events: none;
                transition: flex-basis 1.1s cubic-bezier(0.22, 1, 0.36, 1),
                            max-width 1.1s cubic-bezier(0.22, 1, 0.36, 1),
                            padding 1.1s cubic-bezier(0.22, 1, 0.36, 1),
                            opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.25s,
                            transform 0.95s cubic-bezier(0.22, 1, 0.36, 1) 0.18s;
            }
            .sartika-opened .sartika-right-pane {
                flex: 0 0 52%;
                max-width: 52%;
                padding-left: 1.75rem;
                padding-right: 0.5rem;
                opacity: 1;
                transform: translateX(0);
                pointer-events: auto;
            }
            .sartika-right-inner {
                width: 360px;
                min-width: 360px;
                margin-left: auto;
                margin-right: auto;
            }
            .sartika-stagger-item {
                opacity: 0;
                transform: translateY(18px);
                transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                            transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            }
            .sartika-opened .sartika-stagger-item {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @media (min-width: 1024px) {
            .sartika-shell {
                max-width: 490px;
            }
            .sartika-opened .sartika-right-pane {
                padding-left: 2.25rem;
                padding-right: 0.75rem;
            }
            .sartika-right-inner {
                width: 400px;
                min-width: 400px;
            }
        }

        .sartika-chip-reveal {
            opacity: 0;
            transform: translateY(14px) scale(0.84);
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.7s cubic-bezier(0.34, 1.45, 0.64, 1);
        }
        .sartika-stage-chips .sartika-chip-reveal {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .owl-body-anim { transform-origin: 90px 115px; animation: sartika-owl-breathe 3.8s ease-in-out infinite; }
        .owl-happy { animation: sartika-owl-happy 0.6s cubic-bezier(0.22, 1, 0.36, 1) infinite; }
        .owl-eyelid-blink { transform-box: fill-box; transform-origin: center; animation: sartika-owl-blink 4.5s ease-in-out infinite; }
        .owl-wing-left, .owl-wing-right {
            transition: transform 0.42s cubic-bezier(0.34, 1.45, 0.64, 1);
            transform-box: fill-box;
        }
        .owl-wing-left { transform-origin: 22% 55%; }
        .owl-wing-right { transform-origin: 78% 55%; }
        .owl-pupil { transition: transform 0.12s ease-out; }
        .owl-head-tilt { transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1); transform-origin: 90px 75px; }

        .sartika-glass {
            background: rgba(51, 31, 36, 0.62);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.22);
        }
        .sartika-chip {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            box-shadow: 0 10px 24px -8px rgba(51, 31, 36, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(229, 205, 211, 0.9);
        }
        .sartika-input-box { transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background-color 0.2s ease; }
        .sartika-input-box:focus-within {
            background-color: #FFFFFF;
            border-color: #CB4D6D;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px -6px rgba(203, 77, 109, 0.22), 0 0 0 3px rgba(203, 77, 109, 0.16);
        }
        .sartika-btn-shimmer { position: relative; overflow: hidden; transition: transform 0.18s ease, box-shadow 0.2s ease, background-color 0.2s ease; }
        .sartika-btn-shimmer:hover { box-shadow: 0 12px 24px -6px rgba(203, 77, 109, 0.42); }
        .sartika-btn-shimmer:active { transform: scale(0.98); }
        .sartika-btn-shimmer::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.32), transparent);
            transform: translateX(-140%) skewX(-18deg);
        }
        .sartika-btn-shimmer:hover::after { animation: sartika-shimmer 0.85s ease; }
    </style>
</head>
<body class="font-sans antialiased bg-[#FAF5F6] text-[#331F24] overflow-x-hidden">
    <div id="sartika-login-stage"
         class="relative min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-10 bg-gradient-to-br from-[#FAF5F6] via-[#F2E3E7]/65 to-[#FAF5F6] overflow-hidden {{ ($errors->any() || session('warning') || session('status')) ? 'sartika-stage-chips sartika-opened' : '' }}">

        {{-- Ambient Floating Background Blobs --}}
        <div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-20 w-80 h-80 rounded-full bg-[#CB4D6D]/15 sartika-orb animate-sartika-blob"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 -right-16 w-96 h-96 rounded-full bg-[#CB4D6D]/12 sartika-orb animate-sartika-blob-delay"></div>
        <div aria-hidden="true" class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[540px] h-[540px] rounded-full bg-[#F2E3E7]/70 sartika-orb"></div>

        {{-- Main Shell: Starts Centered Narrow Card -> Smoothly Splits Open into 2 Columns --}}
        <div class="sartika-shell animate-sartika-intro relative z-10 bg-white/95 backdrop-blur-sm rounded-[32px] shadow-2xl shadow-[#331F24]/10 border border-[#E5CDD3]/90 p-4 sm:p-6 lg:p-7">

            {{-- Left Column: Interactive 3D Cityscape (Starts 100% centered -> slides smoothly to Left 48%) --}}
            <div class="sartika-left-pane relative"
                 x-data="{
                    rx: 0, ry: 0,
                    activeSlide: 0,
                    slides: [
                        { badge: 'Tugas IT & RM', text: 'Pantau progres 100% & history tanggal target secara akurat.' },
                        { badge: 'Tugas Diklat & Drive', text: 'Arsip materi diklat otomatis rapi ke Google Drive per tanggal & materi.' },
                        { badge: 'Logbook & WA Otomatis', text: 'Pengingat otomatis H-3, H-2, dan H-1 langsung ke WhatsApp.' }
                    ],
                    init() {
                        setInterval(() => { this.activeSlide = (this.activeSlide + 1) % this.slides.length; }, 4200);
                    },
                    onMove(e) {
                        const r = e.currentTarget.getBoundingClientRect();
                        const px = (e.clientX - r.left) / r.width - 0.5;
                        const py = (e.clientY - r.top) / r.height - 0.5;
                        this.rx = (-py * 5.5).toFixed(2);
                        this.ry = (px * 5.5).toFixed(2);
                    },
                    onLeave() { this.rx = 0; this.ry = 0; }
                 }"
                 @mousemove="onMove($event)"
                 @mouseleave="onLeave()"
                 style="perspective: 1100px;">

                <div class="relative h-[560px] w-full rounded-[28px] overflow-hidden bg-[#331F24] transition-transform duration-300 ease-out shadow-lg shadow-[#331F24]/20"
                     :style="`transform: rotateX(${rx}deg) rotateY(${ry}deg);`">
                    <img id="sartika-city-img"
                         src="{{ asset('images/sartika-login-city.jpg') }}"
                         alt="SARTIKA Cityscape"
                         class="w-full h-full object-cover animate-sartika-ken-burns">

                    {{-- Subtle Rose/Plum Gradient Overlay --}}
                    <div class="absolute inset-0 bg-gradient-to-b from-[#331F24]/65 via-[#331F24]/15 to-[#331F24]/85"></div>

                    {{-- Organic Corner Notch Decorations --}}
                    <div class="absolute top-0 left-0 w-16 h-16 bg-white rounded-br-[28px]"></div>
                    <div class="absolute bottom-0 right-0 w-16 h-16 bg-white rounded-tl-[28px]"></div>

                    {{-- Top Right Tagline --}}
                    <div class="absolute top-6 right-6 left-20 text-right">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#CB4D6D]/95 text-white text-[11px] font-semibold tracking-wide mb-2 shadow">
                            <span class="relative flex h-2 w-2">
                                <span class="sartika-ping absolute inline-flex h-full w-full rounded-full bg-[#F2E3E7] opacity-80"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                            </span>
                            SARTIKA
                        </span>
                        <p class="text-white text-sm font-semibold leading-relaxed drop-shadow">
                            Sistem Arsip, Rencana, Tugas, dan Integrasi Kelompok Kerja
                        </p>
                    </div>

                    {{-- Floating 3D Feature Chips popping in during intro --}}
                    <div class="sartika-chip-reveal absolute top-40 left-6" style="transition-delay: 80ms;">
                        <div class="sartika-chip rounded-2xl px-3.5 py-2 flex items-center gap-2.5 animate-sartika-float">
                            <span class="w-7 h-7 rounded-lg bg-[#CB4D6D] text-white flex items-center justify-center shadow-sm animate-sartika-plane">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-[11px] font-bold text-[#331F24] leading-tight">WA Auto Reminder</p>
                                <p class="text-[10px] text-[#75565E] leading-tight">H-3, H-2 &amp; H-1 WIB</p>
                            </div>
                        </div>
                    </div>

                    <div class="sartika-chip-reveal absolute top-64 right-6" style="transition-delay: 240ms;">
                        <div class="sartika-chip rounded-2xl px-3.5 py-2 flex items-center gap-2.5 animate-sartika-float-alt">
                            <span class="w-7 h-7 rounded-lg bg-[#331F24] text-[#F2E3E7] flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-[11px] font-bold text-[#331F24] leading-tight">Arsip Google Drive</p>
                                <p class="text-[10px] text-[#75565E] leading-tight">Otomatis per Materi</p>
                            </div>
                        </div>
                    </div>

                    {{-- Bottom Floating Glass Carousel --}}
                    <div class="absolute bottom-6 left-6 right-20">
                        <div class="rounded-2xl sartika-glass p-4 text-left shadow-lg">
                            <template x-for="(slide, idx) in slides" :key="idx">
                                <div x-show="activeSlide === idx"
                                     x-transition:enter="transition ease-out duration-500"
                                     x-transition:enter-start="opacity-0 translate-y-2"
                                     x-transition:enter-end="opacity-100 translate-y-0">
                                    <span class="inline-block px-2 py-0.5 rounded-md bg-[#CB4D6D]/90 text-white text-[10px] font-bold uppercase tracking-wider mb-1.5" x-text="slide.badge"></span>
                                    <p class="text-[#FAF5F6] text-xs font-medium leading-relaxed" x-text="slide.text"></p>
                                </div>
                            </template>
                            <div class="flex items-center gap-1.5 mt-3">
                                <template x-for="(slide, idx) in slides" :key="'dot-' + idx">
                                    <button type="button" @click="activeSlide = idx"
                                            class="h-1.5 rounded-full transition-all duration-300"
                                            :class="activeSlide === idx ? 'w-6 bg-[#CB4D6D]' : 'w-1.5 bg-white/40 hover:bg-white/70'"></button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Login Form + 3D Mascot (Starts 0px collapsed -> smoothly unfolds to Right 52%) --}}
            <div class="sartika-right-pane">
                <div class="sartika-right-inner py-2">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const stage = document.getElementById('sartika-login-stage');
            if (!stage) return;

            const focusEmailSafely = function () {
                const emailInput = document.getElementById('email');
                if (emailInput && document.activeElement === document.body) {
                    emailInput.focus({ preventScroll: true });
                }
            };

            if (stage.classList.contains('sartika-opened')) {
                focusEmailSafely();
                return;
            }

            if (window.innerWidth < 900) {
                stage.classList.add('sartika-stage-chips', 'sartika-opened');
                focusEmailSafely();
                return;
            }

            let started = false;
            const runIntroSequence = function () {
                if (started) return;
                started = true;

                // Guarantee closed centered card is painted first for 2 frames before starting timers
                window.requestAnimationFrame(function () {
                    window.requestAnimationFrame(function () {
                        // Stage 2 (+380ms): Floating 3D feature chips pop in on the centered card
                        window.setTimeout(function () {
                            stage.classList.add('sartika-stage-chips');
                        }, 380);

                        // Stage 3 (+1100ms): Smoothly split open from center into Left (City) + Right (Login Form)
                        window.setTimeout(function () {
                            stage.classList.add('sartika-opened');
                        }, 1100);

                        // Focus email softly right after the split finishes
                        window.setTimeout(focusEmailSafely, 2250);
                    });
                });
            };

            const cityImg = document.getElementById('sartika-city-img');
            if (cityImg && !cityImg.complete) {
                cityImg.addEventListener('load', runIntroSequence, { once: true });
                cityImg.addEventListener('error', runIntroSequence, { once: true });
                window.setTimeout(runIntroSequence, 450);
            } else {
                runIntroSequence();
            }
        })();

        // Anti-419 CSRF Auto-Refresh on Guest/Login Pages
        (function () {
            const KEEP_ALIVE_URL = "{{ route('session.keep-alive', [], false) }}";
            let lastSyncAt = Date.now();

            function syncGuestCsrf(token) {
                if (!token) return;
                const meta = document.querySelector('meta[name="csrf-token"]');
                if (meta) meta.setAttribute('content', token);
                document.querySelectorAll('input[name="_token"]').forEach(function (el) {
                    el.value = token;
                });
            }

            async function refreshGuestCsrf() {
                const controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
                const timer = controller ? setTimeout(function () { controller.abort(); }, 3000) : null;
                try {
                    const res = await fetch(KEEP_ALIVE_URL, {
                        method: 'GET',
                        credentials: 'same-origin',
                        cache: 'no-store',
                        signal: controller ? controller.signal : undefined,
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });
                    if (!res.ok) return null;
                    const data = await res.json();
                    lastSyncAt = Date.now();
                    if (data && data.csrf_token) {
                        syncGuestCsrf(data.csrf_token);
                    }
                    return data;
                } catch (e) {
                    return null;
                } finally {
                    if (timer) clearTimeout(timer);
                }
            }

            window.setInterval(refreshGuestCsrf, 15 * 60 * 1000);
            document.addEventListener('visibilitychange', function () {
                if (document.visibilityState === 'visible' && (Date.now() - lastSyncAt > 60 * 1000)) {
                    refreshGuestCsrf();
                }
            });

            document.addEventListener('submit', function (e) {
                if (e.defaultPrevented) return;
                const form = e.target;
                if (!form || form.tagName !== 'FORM') return;
                if ((form.getAttribute('method') || 'GET').toUpperCase() === 'GET') return;
                if (form.dataset.guestCsrfReady === '1') return;

                e.preventDefault();
                form.dataset.guestCsrfReady = '1';
                refreshGuestCsrf().finally(function () {
                    HTMLFormElement.prototype.submit.call(form);
                });
            }, false);
        })();
    </script>
</body>
</html>
