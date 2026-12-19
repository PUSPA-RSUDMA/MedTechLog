{{-- SARTIKA Anti-419 Session Guard, In-Page Re-Login Modal & Smart Form Auto-Draft --}}
<style>
    #sartika-session-expired-bar {
        display: none;
        position: fixed;
        top: 14px;
        left: 50%;
        transform: translateX(-50%);
        width: calc(100% - 32px);
        max-width: 720px;
        z-index: 9990;
        background: #FFFBEB;
        border: 1px solid #FCD34D;
        border-radius: 14px;
        box-shadow: 0 14px 30px -8px rgba(51, 31, 36, 0.25);
        color: #78350F;
        padding: 10px 16px;
        font-size: 13px;
    }
    #sartika-draft-restored-bar {
        display: none;
        margin: 0 0 14px 0;
        padding: 10px 14px;
        border-radius: 12px;
        background: #FAF5F6;
        border: 1px solid #E5CDD3;
        color: #331F24;
        font-size: 13px;
    }
    #sartika-relogin-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(51, 31, 36, 0.62);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }
    #sartika-relogin-modal.is-open {
        display: flex;
    }
    .sartika-relogin-card {
        width: 100%;
        max-width: 420px;
        max-height: 92dvh;
        overflow-y: auto;
        background: #FFFFFF;
        border-radius: 22px;
        border: 1px solid #E5CDD3;
        box-shadow: 0 24px 50px -12px rgba(51, 31, 36, 0.35);
        padding: 20px;
        color: #331F24;
    }
    #sartika-session-toast {
        display: none;
        position: fixed;
        bottom: 16px;
        right: 16px;
        left: 16px;
        z-index: 10000;
        max-width: 380px;
        margin-left: auto;
        padding: 12px 16px;
        border-radius: 14px;
        background: #331F24;
        color: #FAF5F6;
        font-size: 13px;
        font-weight: 500;
        box-shadow: 0 14px 32px -8px rgba(51, 31, 36, 0.4);
    }
</style>

{{-- Non-intrusive Session Expired Top Bar --}}
<div id="sartika-session-expired-bar" role="alert">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;max-width:1280px;margin:0 auto;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:#FEF3C7;color:#B45309;flex-shrink:0;">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
            <span>
                <strong>Sesi login Anda telah berakhir.</strong> Tenang, data yang sedang Anda isi tetap aman di layar.
            </span>
        </div>
        <button type="button" id="sartika-open-relogin-btn"
                style="padding:7px 14px;border-radius:10px;background:#CB4D6D;color:#FFFFFF;font-weight:600;font-size:12px;border:none;cursor:pointer;">
            Masuk Kembali Sekarang
        </button>
    </div>
</div>

{{-- In-Page Re-Login Modal (Preserves All Form Inputs & Selected Files!) --}}
<div id="sartika-relogin-modal" role="dialog" aria-modal="true" aria-labelledby="sartika-relogin-title">
    <div class="sartika-relogin-card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:14px;">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:42px;height:42px;border-radius:14px;background:#F2E3E7;color:#CB4D6D;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg style="width:22px;height:22px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div>
                    <h2 id="sartika-relogin-title" style="font-size:16px;font-weight:700;margin:0;color:#331F24;">Sesi Berakhir — Masuk Kembali</h2>
                    <p style="font-size:12px;color:#75565E;margin:3px 0 0 0;line-height:1.45;">
                        Data yang sudah Anda ketik (termasuk file yang dipilih) <strong>tetap aman dan tidak hilang</strong>.
                    </p>
                </div>
            </div>
            <button type="button" id="sartika-relogin-close" aria-label="Tutup"
                    style="background:transparent;border:none;color:#75565E;font-size:20px;line-height:1;cursor:pointer;padding:2px 6px;">&times;</button>
        </div>

        <div id="sartika-relogin-error"
             style="display:none;margin-bottom:12px;padding:10px 12px;border-radius:10px;background:#FFF1F2;border:1px solid #FECDD3;color:#9F1239;font-size:12px;font-weight:500;"></div>

        <form id="sartika-relogin-form" data-sartika-guard-skip="1" data-no-draft="1" style="display:flex;flex-direction:column;gap:12px;">
            <div>
                <label for="sartika-relogin-email" style="display:block;font-size:12px;font-weight:600;color:#5A3E46;margin-bottom:4px;">Email</label>
                <input id="sartika-relogin-email" type="email" required autocomplete="username"
                       value="{{ $authUser->email ?? '' }}"
                       style="width:100%;padding:9px 12px;border-radius:10px;border:1px solid #D4B4BD;background:#FAF5F6;color:#331F24;font-size:13px;">
            </div>

            <div>
                <label for="sartika-relogin-password" style="display:block;font-size:12px;font-weight:600;color:#5A3E46;margin-bottom:4px;">Kata Sandi</label>
                <div style="position:relative;">
                    <input id="sartika-relogin-password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi Anda"
                           style="width:100%;padding:9px 40px 9px 12px;border-radius:10px;border:1px solid #D4B4BD;background:#FFFFFF;color:#331F24;font-size:13px;">
                    <button type="button" id="sartika-relogin-toggle-pwd"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:transparent;border:none;color:#75565E;font-size:11px;font-weight:600;cursor:pointer;">
                        Lihat
                    </button>
                </div>
            </div>

            <label style="display:inline-flex;align-items:center;gap:8px;font-size:12px;color:#5A3E46;cursor:pointer;">
                <input id="sartika-relogin-remember" type="checkbox" checked style="accent-color:#CB4D6D;">
                <span>Ingat saya agar sesi lebih tahan lama</span>
            </label>

            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:6px;">
                <button type="button" id="sartika-relogin-cancel"
                        style="padding:9px 14px;border-radius:10px;background:#F2E3E7;color:#331F24;font-size:13px;font-weight:600;border:none;cursor:pointer;">
                    Batal
                </button>
                <button type="submit" id="sartika-relogin-submit"
                        style="padding:9px 16px;border-radius:10px;background:#CB4D6D;color:#FFFFFF;font-size:13px;font-weight:600;border:none;cursor:pointer;">
                    Masuk &amp; Lanjutkan Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Toast Notification --}}
<div id="sartika-session-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    const KEEP_ALIVE_URL = "{{ route('session.keep-alive', [], false) }}";
    const RELOGIN_URL = "{{ route('session.relogin', [], false) }}";
    const LOGIN_URL = "{{ route('login', [], false) }}";
    const HAS_SUCCESS_FLASH = {{ session()->has('success') ? 'true' : 'false' }};
    const HAS_VALIDATION_ERRORS = {{ $errors->any() ? 'true' : 'false' }};
    const DRAFT_PREFIX = 'sartika_draft::';
    const LAST_SUBMITTED_KEY = 'sartika_last_submitted_draft';
    const DRAFT_MAX_AGE_MS = 24 * 60 * 60 * 1000;

    const expiredBar = document.getElementById('sartika-session-expired-bar');
    const openReloginBtn = document.getElementById('sartika-open-relogin-btn');
    const modal = document.getElementById('sartika-relogin-modal');
    const reloginForm = document.getElementById('sartika-relogin-form');
    const emailInput = document.getElementById('sartika-relogin-email');
    const pwdInput = document.getElementById('sartika-relogin-password');
    const togglePwdBtn = document.getElementById('sartika-relogin-toggle-pwd');
    const rememberInput = document.getElementById('sartika-relogin-remember');
    const errorBox = document.getElementById('sartika-relogin-error');
    const submitBtn = document.getElementById('sartika-relogin-submit');
    const cancelBtn = document.getElementById('sartika-relogin-cancel');
    const closeBtn = document.getElementById('sartika-relogin-close');
    const toastEl = document.getElementById('sartika-session-toast');

    let currentCsrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    let lastCheckedAt = Date.now();
    let pendingSubmission = null;
    let toastTimer = null;

    function showToast(message, durationMs) {
        if (!toastEl) return;
        toastEl.textContent = message;
        toastEl.style.display = 'block';
        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toastEl.style.display = 'none';
        }, durationMs || 4000);
    }

    function syncCsrfToken(token) {
        if (!token) return;
        currentCsrfToken = token;
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) meta.setAttribute('content', token);
        document.querySelectorAll('input[name="_token"]').forEach(function (el) {
            el.value = token;
        });
        if (window.axios && window.axios.defaults && window.axios.defaults.headers && window.axios.defaults.headers.common) {
            window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
        }
    }

    async function fetchSessionStatus() {
        const res = await fetch(KEEP_ALIVE_URL, {
            method: 'GET',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });
        if (!res.ok) {
            throw new Error('HTTP ' + res.status);
        }
        const data = await res.json();
        lastCheckedAt = Date.now();
        if (data && data.csrf_token) {
            syncCsrfToken(data.csrf_token);
        }
        return data;
    }

    function showExpiredBar(show) {
        if (!expiredBar) return;
        expiredBar.style.display = show ? 'block' : 'none';
    }

    function openReloginModal(forPendingSubmit) {
        if (!modal) return;
        errorBox.style.display = 'none';
        errorBox.textContent = '';
        pwdInput.value = '';
        pwdInput.type = 'password';
        if (togglePwdBtn) togglePwdBtn.textContent = 'Lihat';
        submitBtn.disabled = false;
        submitBtn.textContent = forPendingSubmit ? 'Masuk & Lanjutkan Simpan' : 'Masuk Kembali';
        modal.classList.add('is-open');
        setTimeout(function () {
            if (emailInput && !emailInput.value) {
                emailInput.focus();
            } else if (pwdInput) {
                pwdInput.focus();
            }
        }, 60);
    }

    function closeReloginModal(wasCancelled) {
        if (!modal) return;
        modal.classList.remove('is-open');
        if (wasCancelled && pendingSubmission && pendingSubmission.form) {
            pendingSubmission.form.dataset.sartikaChecking = '';
            pendingSubmission.form.dispatchEvent(new CustomEvent('sartika-reset-submit', { bubbles: true }));
            pendingSubmission = null;
        }
    }

    function submitNative(form, submitter) {
        const draftKey = getDraftKey(form);
        if (draftKey) {
            try { sessionStorage.setItem(LAST_SUBMITTED_KEY, draftKey); } catch (e) {}
        }
        if (submitter && submitter.name) {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = submitter.name;
            hidden.value = submitter.value || '';
            form.appendChild(hidden);
        }
        HTMLFormElement.prototype.submit.call(form);
    }

    // ===== Smart Auto-Draft (localStorage) for Create/Input Forms =====
    function isDraftEligible(form) {
        if (!form || form.dataset.noDraft === '1' || form.dataset.sartikaGuardSkip === '1') return false;
        if ((form.getAttribute('method') || 'GET').toUpperCase() === 'GET') return false;
        if (form.hasAttribute(':action') || form.hasAttribute('x-bind:action')) return false;
        const action = form.getAttribute('action') || '';
        if (/\/(logout|drive-test|run-reminders|retry|read|read-all)(\/|$)/i.test(action)) return false;
        const methodInput = form.querySelector('input[name="_method"]');
        if (methodInput && /^(DELETE)$/i.test(methodInput.value || '')) return false;
        const editable = form.querySelector('input:not([type="hidden"]):not([type="password"]):not([type="file"]):not([type="submit"]):not([type="button"]), textarea, select');
        return Boolean(editable);
    }

    function getDraftKey(form) {
        if (!isDraftEligible(form)) return null;
        let actionPath = window.location.pathname;
        try {
            const url = new URL(form.getAttribute('action') || window.location.href, window.location.origin);
            actionPath = url.pathname;
        } catch (e) {}
        return DRAFT_PREFIX + window.location.pathname + '::' + actionPath;
    }

    function serializeFormDraft(form) {
        const values = {};
        let hasNonEmpty = false;
        const elements = form.querySelectorAll('input[name], textarea[name], select[name]');
        elements.forEach(function (el) {
            const name = el.name;
            if (!name || name === '_token' || name === '_method') return;
            const type = (el.type || '').toLowerCase();
            if (type === 'password' || type === 'file' || type === 'submit' || type === 'button' || type === 'hidden') return;
            if (type === 'checkbox') {
                values[name] = el.checked;
                if (el.checked) hasNonEmpty = true;
            } else if (type === 'radio') {
                if (el.checked) {
                    values[name] = el.value;
                    hasNonEmpty = true;
                }
            } else {
                values[name] = el.value;
                if (String(el.value || '').trim() !== '') hasNonEmpty = true;
            }
        });
        return hasNonEmpty ? values : null;
    }

    function saveFormDraft(form) {
        const key = getDraftKey(form);
        if (!key) return;
        try {
            const data = serializeFormDraft(form);
            if (!data) {
                localStorage.removeItem(key);
                return;
            }
            localStorage.setItem(key, JSON.stringify({
                savedAt: Date.now(),
                values: data,
            }));
        } catch (e) {}
    }

    function clearDraftKeysForCurrentPage() {
        try {
            const lastKey = sessionStorage.getItem(LAST_SUBMITTED_KEY);
            if (lastKey) {
                localStorage.removeItem(lastKey);
                sessionStorage.removeItem(LAST_SUBMITTED_KEY);
            }
            const prefix = DRAFT_PREFIX + window.location.pathname + '::';
            const keysToDelete = [];
            for (let i = 0; i < localStorage.length; i++) {
                const k = localStorage.key(i);
                if (k && k.indexOf(prefix) === 0) keysToDelete.push(k);
            }
            keysToDelete.forEach(function (k) { localStorage.removeItem(k); });
        } catch (e) {}
    }

    function restoreSavedDrafts() {
        if (HAS_SUCCESS_FLASH) {
            clearDraftKeysForCurrentPage();
            return;
        }
        if (HAS_VALIDATION_ERRORS) {
            try { sessionStorage.removeItem(LAST_SUBMITTED_KEY); } catch (e) {}
            return;
        }

        const restoredForms = [];
        document.querySelectorAll('form').forEach(function (form) {
            const key = getDraftKey(form);
            if (!key) return;
            let raw = null;
            try { raw = localStorage.getItem(key); } catch (e) {}
            if (!raw) return;

            let parsed = null;
            try { parsed = JSON.parse(raw); } catch (e) { localStorage.removeItem(key); return; }
            if (!parsed || !parsed.values || (Date.now() - (parsed.savedAt || 0) > DRAFT_MAX_AGE_MS)) {
                localStorage.removeItem(key);
                return;
            }

            let changedCount = 0;
            const originals = [];
            const elements = form.querySelectorAll('input[name], textarea[name], select[name]');
            elements.forEach(function (el) {
                const name = el.name;
                if (!name || !(name in parsed.values)) return;
                const type = (el.type || '').toLowerCase();
                if (type === 'password' || type === 'file' || type === 'hidden') return;

                const savedVal = parsed.values[name];
                if (type === 'checkbox') {
                    if (el.checked !== Boolean(savedVal)) {
                        originals.push({ el: el, type: type, val: el.checked });
                        el.checked = Boolean(savedVal);
                        el.dispatchEvent(new Event('change', { bubbles: true }));
                        changedCount++;
                    }
                } else if (type === 'radio') {
                    if (el.value === String(savedVal) && !el.checked) {
                        originals.push({ el: el, type: type, val: el.checked });
                        el.checked = true;
                        el.dispatchEvent(new Event('change', { bubbles: true }));
                        changedCount++;
                    }
                } else {
                    const currentVal = String(el.value || '');
                    const targetVal = String(savedVal ?? '');
                    if (targetVal !== '' && currentVal !== targetVal) {
                        originals.push({ el: el, type: type, val: currentVal });
                        el.value = targetVal;
                        el.dispatchEvent(new Event('input', { bubbles: true }));
                        el.dispatchEvent(new Event('change', { bubbles: true }));
                        changedCount++;
                    }
                }
            });

            if (changedCount > 0) {
                restoredForms.push({ key: key, form: form, originals: originals });
            }
        });

        if (restoredForms.length > 0) {
            const mainEl = document.querySelector('main');
            if (mainEl) {
                const bar = document.createElement('div');
                bar.id = 'sartika-draft-restored-bar';
                bar.style.display = 'flex';
                bar.style.alignItems = 'center';
                bar.style.justifyContent = 'space-between';
                bar.style.gap = '12px';
                bar.style.flexWrap = 'wrap';
                bar.innerHTML =
                    '<div style="display:flex;align-items:center;gap:8px;">' +
                        '<span style="display:inline-flex;width:24px;height:24px;border-radius:8px;background:#F2E3E7;color:#CB4D6D;align-items:center;justify-content:center;font-weight:700;">i</span>' +
                        '<span><strong>Draft isian sebelumnya dipulihkan otomatis</strong> agar Anda tidak perlu mengetik ulang.</span>' +
                    '</div>' +
                    '<div style="display:flex;align-items:center;gap:8px;">' +
                        '<button type="button" id="sartika-clear-draft-btn" style="padding:5px 10px;border-radius:8px;background:#F2E3E7;color:#331F24;font-size:12px;font-weight:600;border:none;cursor:pointer;">Hapus Draft</button>' +
                        '<button type="button" id="sartika-dismiss-draft-btn" style="background:transparent;border:none;color:#75565E;font-size:18px;line-height:1;cursor:pointer;">&times;</button>' +
                    '</div>';
                mainEl.insertBefore(bar, mainEl.firstChild);

                const clearBtn = document.getElementById('sartika-clear-draft-btn');
                const dismissBtn = document.getElementById('sartika-dismiss-draft-btn');
                if (clearBtn) {
                    clearBtn.addEventListener('click', function () {
                        restoredForms.forEach(function (item) {
                            try { localStorage.removeItem(item.key); } catch (e) {}
                            item.originals.forEach(function (o) {
                                if (o.type === 'checkbox' || o.type === 'radio') {
                                    o.el.checked = o.val;
                                } else {
                                    o.el.value = o.val;
                                }
                                o.el.dispatchEvent(new Event('input', { bubbles: true }));
                                o.el.dispatchEvent(new Event('change', { bubbles: true }));
                            });
                        });
                        bar.remove();
                        showToast('Draft berhasil dibersihkan.');
                    });
                }
                if (dismissBtn) {
                    dismissBtn.addEventListener('click', function () { bar.remove(); });
                }
            }
        }
    }

    // Debounced auto-save while typing
    let saveTimers = new WeakMap();
    function scheduleDraftSave(target) {
        const form = target && target.closest ? target.closest('form') : null;
        if (!form || !isDraftEligible(form)) return;
        const prev = saveTimers.get(form);
        if (prev) clearTimeout(prev);
        saveTimers.set(form, setTimeout(function () {
            saveFormDraft(form);
        }, 250));
    }

    document.addEventListener('input', function (e) { scheduleDraftSave(e.target); }, true);
    document.addEventListener('change', function (e) { scheduleDraftSave(e.target); }, true);

    // ===== Global Pre-Submit Session & CSRF Guard =====
    document.addEventListener('submit', function (e) {
        if (e.defaultPrevented) return;
        const form = e.target;
        if (!form || form.tagName !== 'FORM') return;
        if (form.dataset.sartikaGuardSkip === '1') return;

        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        if (method === 'GET') return;

        if (form.dataset.sartikaChecking === '1') {
            e.preventDefault();
            return;
        }

        const action = form.getAttribute('action') || '';
        const isLogout = /\/logout(\?|$)/i.test(action);
        const submitter = e.submitter || null;

        e.preventDefault();
        form.dataset.sartikaChecking = '1';

        if (!isLogout) {
            saveFormDraft(form);
        }

        fetchSessionStatus()
            .then(function (data) {
                if (isLogout) {
                    if (data && data.authenticated) {
                        submitNative(form, submitter);
                    } else {
                        window.location.href = LOGIN_URL;
                    }
                    return;
                }

                if (data && data.authenticated) {
                    showExpiredBar(false);
                    form.dataset.sartikaChecking = '';
                    submitNative(form, submitter);
                } else {
                    showExpiredBar(true);
                    pendingSubmission = { form: form, submitter: submitter };
                    openReloginModal(true);
                }
            })
            .catch(function () {
                form.dataset.sartikaChecking = '';
                form.dispatchEvent(new CustomEvent('sartika-reset-submit', { bubbles: true }));
                showToast('Gagal menghubungi server. Data Anda tetap aman — periksa koneksi lalu klik Simpan kembali.', 5000);
            });
    }, false);

    // ===== Modal Controls & AJAX Re-Login =====
    if (openReloginBtn) {
        openReloginBtn.addEventListener('click', function () {
            openReloginModal(false);
        });
    }
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function () { closeReloginModal(true); });
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', function () { closeReloginModal(true); });
    }
    if (togglePwdBtn && pwdInput) {
        togglePwdBtn.addEventListener('click', function () {
            const isPwd = pwdInput.type === 'password';
            pwdInput.type = isPwd ? 'text' : 'password';
            togglePwdBtn.textContent = isPwd ? 'Sembunyi' : 'Lihat';
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) {
            closeReloginModal(true);
        }
    });

    if (reloginForm) {
        reloginForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            errorBox.style.display = 'none';
            errorBox.textContent = '';
            submitBtn.disabled = true;
            const prevLabel = submitBtn.textContent;
            submitBtn.textContent = 'Memverifikasi...';

            try {
                // Ensure CSRF token is fresh right before relogin POST
                await fetchSessionStatus();

                const res = await fetch(RELOGIN_URL, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': currentCsrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        email: emailInput.value.trim(),
                        password: pwdInput.value,
                        remember: Boolean(rememberInput && rememberInput.checked),
                    }),
                });

                const payload = await res.json().catch(function () { return {}; });

                if (!res.ok) {
                    let msg = payload.message || 'Email atau kata sandi tidak sesuai.';
                    if (payload.errors) {
                        const firstKey = Object.keys(payload.errors)[0];
                        if (firstKey && payload.errors[firstKey] && payload.errors[firstKey][0]) {
                            msg = payload.errors[firstKey][0];
                        }
                    }
                    errorBox.textContent = msg;
                    errorBox.style.display = 'block';
                    submitBtn.disabled = false;
                    submitBtn.textContent = prevLabel;
                    pwdInput.focus();
                    return;
                }

                if (payload.csrf_token) {
                    syncCsrfToken(payload.csrf_token);
                }

                showExpiredBar(false);
                const toResume = pendingSubmission;
                pendingSubmission = null;
                closeReloginModal(false);

                if (toResume && toResume.form) {
                    showToast('Berhasil masuk kembali! Melanjutkan penyimpanan data...');
                    toResume.form.dataset.sartikaChecking = '';
                    submitNative(toResume.form, toResume.submitter);
                } else {
                    showToast('Sesi berhasil diperbarui! Anda dapat melanjutkan pekerjaan.');
                }
            } catch (err) {
                errorBox.textContent = 'Koneksi ke server gagal. Periksa jaringan lalu coba lagi.';
                errorBox.style.display = 'block';
                submitBtn.disabled = false;
                submitBtn.textContent = prevLabel;
            }
        });
    }

    // ===== Periodic Keep-Alive (10 minutes) & Tab Focus Sync =====
    function backgroundPing() {
        fetchSessionStatus()
            .then(function (data) {
                if (data && data.authenticated) {
                    showExpiredBar(false);
                } else {
                    showExpiredBar(true);
                }
            })
            .catch(function () {});
    }

    window.setInterval(backgroundPing, 10 * 60 * 1000);

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible' && (Date.now() - lastCheckedAt > 60 * 1000)) {
            backgroundPing();
        }
    });

    // Restore unsaved drafts on load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', restoreSavedDrafts);
    } else {
        restoreSavedDrafts();
    }
})();
</script>
