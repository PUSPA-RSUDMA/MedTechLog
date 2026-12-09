<x-guest-layout>
    <div x-data="{
            showPassword: false,
            submitting: false,
            focusField: 'none',
            emailLen: {{ strlen(old('email', '')) }},
            pupilX: 0,
            pupilY: 0,
            headTilt: 0,
            trackMouse(e) {
                if (this.focusField === 'password' && !this.showPassword) return;
                if (this.focusField === 'email') return;
                const el = this.$refs.owlBox;
                if (!el) return;
                const rect = el.getBoundingClientRect();
                const cx = rect.left + rect.width / 2;
                const cy = rect.top + rect.height * 0.42;
                const dx = e.clientX - cx;
                const dy = e.clientY - cy;
                const angle = Math.atan2(dy, dx);
                const dist = Math.min(1, Math.hypot(dx, dy) / 260);
                this.pupilX = +(Math.cos(angle) * 6.5 * dist).toFixed(2);
                this.pupilY = +(Math.sin(angle) * 5.2 * dist).toFixed(2);
                this.headTilt = +(Math.max(-5, Math.min(5, dx / 70))).toFixed(2);
            },
            lookAtEmail() {
                const ratio = Math.min(1, this.emailLen / 28);
                this.pupilX = +(-5.5 + ratio * 11).toFixed(2);
                this.pupilY = 4.8;
                this.headTilt = +(-3.5 + ratio * 7).toFixed(2);
            },
            get coverEyes() {
                return this.focusField === 'password' && !this.showPassword;
            },
            get peekEye() {
                return this.focusField === 'password' && this.showPassword;
            }
         }"
         @mousemove.window="trackMouse($event)">

        {{-- Interactive Soft-3D Mascot (inspired by Video 1 & 3, themed in SARTIKA palette) --}}
        <div class="flex flex-col items-center text-center mb-4">
            <div x-ref="owlBox"
                 class="relative w-36 h-32 -mb-2 select-none sartika-stagger-item"
                 style="transition-delay: 260ms;">
                <svg viewBox="0 0 180 155" class="w-full h-full overflow-visible drop-shadow-[0_14px_18px_rgba(51,31,36,0.18)]"
                     :class="submitting ? 'owl-happy' : ''">
                    <defs>
                        {{-- Soft 3D Clay Gradients in SARTIKA Palette --}}
                        <radialGradient id="owlBodyGrad" cx="38%" cy="28%" r="72%">
                            <stop offset="0%" stop-color="#E57A96"/>
                            <stop offset="55%" stop-color="#CB4D6D"/>
                            <stop offset="100%" stop-color="#8F2D47"/>
                        </radialGradient>
                        <radialGradient id="owlBellyGrad" cx="45%" cy="35%" r="70%">
                            <stop offset="0%" stop-color="#FAF5F6"/>
                            <stop offset="70%" stop-color="#F2E3E7"/>
                            <stop offset="100%" stop-color="#DFC1CA"/>
                        </radialGradient>
                        <radialGradient id="owlWingGrad" cx="35%" cy="25%" r="75%">
                            <stop offset="0%" stop-color="#D96280"/>
                            <stop offset="65%" stop-color="#B03C5A"/>
                            <stop offset="100%" stop-color="#6F1F35"/>
                        </radialGradient>
                        <radialGradient id="owlEyeGrad" cx="35%" cy="30%" r="70%">
                            <stop offset="0%" stop-color="#FFFFFF"/>
                            <stop offset="85%" stop-color="#FAF5F6"/>
                            <stop offset="100%" stop-color="#E5CDD3"/>
                        </radialGradient>
                        <linearGradient id="owlBeakGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#FDE68A"/>
                            <stop offset="55%" stop-color="#F59E0B"/>
                            <stop offset="100%" stop-color="#B45309"/>
                        </linearGradient>
                    </defs>

                    {{-- Ground Shadow --}}
                    <ellipse cx="90" cy="146" rx="46" ry="7" fill="#331F24" opacity="0.14"/>

                    <g class="owl-body-anim">
                        {{-- Feet gripping card top --}}
                        <g>
                            <ellipse cx="68" cy="138" rx="9" ry="7" fill="url(#owlBeakGrad)" stroke="#331F24" stroke-width="2.2"/>
                            <ellipse cx="112" cy="138" rx="9" ry="7" fill="url(#owlBeakGrad)" stroke="#331F24" stroke-width="2.2"/>
                            <ellipse cx="77" cy="139" rx="7" ry="6" fill="url(#owlBeakGrad)" stroke="#331F24" stroke-width="2.2"/>
                            <ellipse cx="103" cy="139" rx="7" ry="6" fill="url(#owlBeakGrad)" stroke="#331F24" stroke-width="2.2"/>
                        </g>

                        {{-- 3D Rounded Body --}}
                        <ellipse cx="90" cy="96" rx="52" ry="48" fill="url(#owlBodyGrad)" stroke="#331F24" stroke-width="2.6"/>

                        {{-- Soft 3D Belly --}}
                        <ellipse cx="90" cy="108" rx="34" ry="31" fill="url(#owlBellyGrad)"/>
                        {{-- Cute Belly Feather Curves --}}
                        <path d="M77 104 Q82 108 87 104 M93 104 Q98 108 103 104 M84 115 Q90 120 96 115"
                              fill="none" stroke="#CB4D6D" stroke-width="2" stroke-linecap="round" opacity="0.45"/>

                        {{-- Head Group with Subtle Interactive Tilt --}}
                        <g class="owl-head-tilt" :style="`transform: rotate(${headTilt}deg);`">
                            {{-- 3D Ear Tufts --}}
                            <path d="M44 48 Q38 22 60 32 Q54 44 52 54 Z" fill="url(#owlWingGrad)" stroke="#331F24" stroke-width="2.5" stroke-linejoin="round"/>
                            <path d="M136 48 Q142 22 120 32 Q126 44 128 54 Z" fill="url(#owlWingGrad)" stroke="#331F24" stroke-width="2.5" stroke-linejoin="round"/>

                            {{-- 3D Head Sphere --}}
                            <ellipse cx="90" cy="60" rx="46" ry="37" fill="url(#owlBodyGrad)" stroke="#331F24" stroke-width="2.6"/>
                            {{-- Soft 3D Specular Gloss Highlight --}}
                            <ellipse cx="74" cy="36" rx="18" ry="6" fill="#FFFFFF" opacity="0.22" transform="rotate(-12 74 36)"/>

                            {{-- Blush Cheeks --}}
                            <ellipse cx="53" cy="75" rx="7" ry="4" fill="#F2E3E7" opacity="0.55"/>
                            <ellipse cx="127" cy="75" rx="7" ry="4" fill="#F2E3E7" opacity="0.55"/>

                            {{-- Left & Right Eyes --}}
                            <g class="owl-eyelid-blink">
                                <circle cx="71" cy="61" r="18" fill="url(#owlEyeGrad)" stroke="#331F24" stroke-width="2.6"/>
                                <circle cx="109" cy="61" r="18" fill="url(#owlEyeGrad)" stroke="#331F24" stroke-width="2.6"/>

                                {{-- Dynamic Pupils Tracking Mouse / Email --}}
                                <g class="owl-pupil" :style="`transform: translate(${pupilX}px, ${pupilY}px);`">
                                    <circle cx="71" cy="61" r="8.5" fill="#331F24"/>
                                    <circle cx="68" cy="57.5" r="3" fill="#FFFFFF"/>
                                    <circle cx="74" cy="64" r="1.3" fill="#FFFFFF" opacity="0.8"/>

                                    <circle cx="109" cy="61" r="8.5" fill="#331F24"/>
                                    <circle cx="106" cy="57.5" r="3" fill="#FFFFFF"/>
                                    <circle cx="112" cy="64" r="1.3" fill="#FFFFFF" opacity="0.8"/>
                                </g>
                            </g>

                            {{-- 3D Beak --}}
                            <path d="M84 71 Q90 67 96 71 L90 84 Z" fill="url(#owlBeakGrad)" stroke="#331F24" stroke-width="2.3" stroke-linejoin="round"/>
                        </g>

                        {{-- Left Wing (Covers Left Eye when typing password!) --}}
                        <g class="owl-wing-left"
                           :style="coverEyes
                                ? 'transform: translate(24px, -36px) rotate(-135deg);'
                                : (peekEye
                                    ? 'transform: translate(22px, -34px) rotate(-130deg);'
                                    : (submitting ? 'transform: translate(-6px, -10px) rotate(32deg);' : 'transform: translate(0px, 0px) rotate(0deg);'))">
                            <path d="M40 76 C22 86, 20 116, 38 126 C49 122, 53 102, 48 82 Z"
                                  fill="url(#owlWingGrad)" stroke="#331F24" stroke-width="2.5" stroke-linejoin="round"/>
                            <path d="M33 94 Q30 105 36 114" fill="none" stroke="#F2E3E7" stroke-width="1.8" stroke-linecap="round" opacity="0.45"/>
                        </g>

                        {{-- Right Wing (Covers Right Eye on password, drops slightly to PEEK on showPassword!) --}}
                        <g class="owl-wing-right"
                           :style="coverEyes
                                ? 'transform: translate(-24px, -36px) rotate(135deg);'
                                : (peekEye
                                    ? 'transform: translate(-12px, -16px) rotate(72deg);'
                                    : (submitting ? 'transform: translate(6px, -10px) rotate(-32deg);' : 'transform: translate(0px, 0px) rotate(0deg);'))">
                            <path d="M140 76 C158 86, 160 116, 142 126 C131 122, 127 102, 132 82 Z"
                                  fill="url(#owlWingGrad)" stroke="#331F24" stroke-width="2.5" stroke-linejoin="round"/>
                            <path d="M147 94 Q150 105 144 114" fill="none" stroke="#F2E3E7" stroke-width="1.8" stroke-linecap="round" opacity="0.45"/>
                        </g>
                    </g>
                </svg>
            </div>

            {{-- Brand Name & Title --}}
            <div class="sartika-stagger-item" style="transition-delay: 340ms;">
                <span class="text-2xl font-extrabold tracking-tight text-[#331F24]">SAR<span class="text-[#CB4D6D]">TIKA</span></span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-[#331F24] tracking-tight mt-1 sartika-stagger-item" style="transition-delay: 400ms;">
                Selamat Datang
            </h1>
            <p class="text-xs text-[#75565E] mt-1 max-w-xs leading-relaxed sartika-stagger-item" style="transition-delay: 460ms;">
                <strong>Sistem Arsip, Rencana, Tugas, dan Integrasi Kelompok Kerja</strong>
            </p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        @if(session('warning'))
            <div class="mb-4 px-3.5 py-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-medium leading-relaxed">
                {{ session('warning') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}"
              class="space-y-4 {{ $errors->any() ? 'animate-sartika-shake' : '' }}"
              @submit="submitting = true; focusField = 'none'"
              @sartika-reset-submit="submitting = false">
            @csrf

            {{-- Email Field --}}
            <div class="sartika-stagger-item" style="transition-delay: 520ms;">
                <div class="sartika-input-box rounded-xl bg-[#FAF5F6] border border-[#E5CDD3] px-4 py-2.5">
                    <label for="email" class="block text-[11px] font-medium text-[#75565E]">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                           placeholder="admin@medtechlog.local"
                           @focus="focusField = 'email'; lookAtEmail()"
                           @input="emailLen = $event.target.value.length; lookAtEmail()"
                           @blur="if (focusField === 'email') focusField = 'none'"
                           class="w-full bg-transparent border-0 p-0 mt-0.5 text-sm font-medium text-[#331F24] placeholder-[#9A7B83] focus:ring-0">
                </div>
                @error('email')
                    <p class="text-xs text-[#CB4D6D] mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password Field with Eye Toggle --}}
            <div class="sartika-stagger-item" style="transition-delay: 580ms;">
                <div class="sartika-input-box rounded-xl bg-[#FAF5F6] border border-[#E5CDD3] px-4 py-2.5">
                    <label for="password" class="block text-[11px] font-medium text-[#75565E]">Kata Sandi</label>
                    <div class="flex items-center gap-2 mt-0.5">
                        <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
                               placeholder="••••••••"
                               @focus="focusField = 'password'"
                               @blur="setTimeout(() => { if (document.activeElement !== $refs.togglePwdBtn) focusField = 'none'; }, 120)"
                               class="w-full bg-transparent border-0 p-0 text-sm font-medium text-[#331F24] placeholder-[#9A7B83] focus:ring-0">
                        <button type="button" x-ref="togglePwdBtn"
                                @click="showPassword = !showPassword; focusField = 'password'"
                                class="text-[#75565E] hover:text-[#CB4D6D] transition-colors shrink-0"
                                title="Tampilkan / Sembunyikan">
                            <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>
                @error('password')
                    <p class="text-xs text-[#CB4D6D] mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember & Forgot --}}
            <div class="flex items-center justify-between text-xs pt-1 sartika-stagger-item" style="transition-delay: 640ms;">
                <label for="remember_me" class="inline-flex items-center gap-2 text-[#5A3E46] cursor-pointer hover:text-[#331F24] transition-colors">
                    <input id="remember_me" type="checkbox" name="remember" class="rounded border-[#D4B4BD] text-[#CB4D6D] focus:ring-[#CB4D6D]">
                    <span>Ingat saya</span>
                </label>
                @if (Route::has('password.request'))
                    <a class="text-[#331F24] hover:text-[#CB4D6D] font-semibold underline underline-offset-2 transition-colors" href="{{ route('password.request') }}">Lupa Kata Sandi?</a>
                @endif
            </div>

            {{-- Primary Login Button with Shimmer + Loading Spinner --}}
            <div class="sartika-stagger-item pt-1" style="transition-delay: 700ms;">
                <button type="submit" :disabled="submitting"
                        class="sartika-btn-shimmer w-full py-3 px-4 rounded-xl bg-[#CB4D6D] hover:bg-[#B03C5A] disabled:opacity-75 text-white font-semibold text-sm shadow-lg shadow-[#CB4D6D]/25 flex items-center justify-center gap-2">
                    <svg x-show="submitting" x-cloak class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span x-text="submitting ? 'Memproses...' : 'Masuk'">Masuk</span>
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
