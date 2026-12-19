<x-app-layout>
    <x-slot name="title">Logbook Acara</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="text-base sm:text-lg font-bold text-slate-900">Logbook Acara Admin</h1>
            <p class="hidden sm:block text-xs text-slate-500">Klik tanggal pada kalender untuk menambah, mengubah, atau menghapus acara — pengingat H-1 otomatis masuk notifikasi</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 xl:grid-cols-4 gap-5 sm:gap-6"
         @keydown.escape.window="modalOpen = false"
         x-data="{
        eventsByDate: @js($eventsByDate),
        mobileView: 'calendar',
        modalOpen: false,
        selectedDate: '',
        editingId: null,
        draftKey: 'sartika_logbook_add_draft',
        justCreatedKey: 'sartika_logbook_just_created',
        hasSuccess: {{ session()->has('success') ? 'true' : 'false' }},
        addDraft: null,
        form: {
            event_date: '',
            title: '',
            location: '',
            description: '',
            color: '#0F766E'
        },
        init() {
            try {
                const justCreated = sessionStorage.getItem(this.justCreatedKey) === '1';
                sessionStorage.removeItem(this.justCreatedKey);
                if (this.hasSuccess && justCreated) {
                    localStorage.removeItem(this.draftKey);
                    this.addDraft = null;
                    return;
                }
                const saved = localStorage.getItem(this.draftKey);
                if (saved) {
                    const parsed = JSON.parse(saved);
                    if (parsed && this.isDraftMeaningful(parsed)) {
                        this.addDraft = parsed;
                    } else {
                        localStorage.removeItem(this.draftKey);
                    }
                }
            } catch (e) {}
        },
        isDraftMeaningful(data) {
            if (!data) return false;
            return Boolean(
                String(data.title || '').trim() ||
                String(data.location || '').trim() ||
                String(data.description || '').trim() ||
                (data.color && data.color !== '#0F766E')
            );
        },
        get hasAddDraft() {
            return this.isDraftMeaningful(this.addDraft);
        },
        persistDraft() {
            if (this.editingId) return;
            const snapshot = {
                event_date: this.form.event_date || this.selectedDate || '',
                title: this.form.title || '',
                location: this.form.location || '',
                description: this.form.description || '',
                color: this.form.color || '#0F766E'
            };
            if (this.isDraftMeaningful(snapshot)) {
                this.addDraft = snapshot;
                try { localStorage.setItem(this.draftKey, JSON.stringify(snapshot)); } catch (e) {}
            } else {
                this.addDraft = null;
                try { localStorage.removeItem(this.draftKey); } catch (e) {}
            }
        },
        clearDraft() {
            this.addDraft = null;
            try { localStorage.removeItem(this.draftKey); } catch (e) {}
            this.editingId = null;
            this.form = {
                event_date: this.selectedDate,
                title: '',
                location: '',
                description: '',
                color: '#0F766E'
            };
        },
        openDate(dateStr) {
            if (this.editingId && this.selectedDate === dateStr) {
                this.modalOpen = true;
                return;
            }
            this.selectedDate = dateStr;
            this.editingId = null;
            if (this.hasAddDraft) {
                this.form = {
                    event_date: dateStr,
                    title: this.addDraft.title || '',
                    location: this.addDraft.location || '',
                    description: this.addDraft.description || '',
                    color: this.addDraft.color || '#0F766E'
                };
                this.persistDraft();
            } else {
                this.form = {
                    event_date: dateStr,
                    title: '',
                    location: '',
                    description: '',
                    color: '#0F766E'
                };
            }
            this.modalOpen = true;
        },
        openAddOrResumeDraft(todayStr) {
            const targetDate = (this.hasAddDraft && this.addDraft.event_date) ? this.addDraft.event_date : todayStr;
            this.selectedDate = targetDate;
            this.editingId = null;
            if (this.hasAddDraft) {
                this.form = {
                    event_date: targetDate,
                    title: this.addDraft.title || '',
                    location: this.addDraft.location || '',
                    description: this.addDraft.description || '',
                    color: this.addDraft.color || '#0F766E'
                };
            } else {
                this.form = {
                    event_date: targetDate,
                    title: '',
                    location: '',
                    description: '',
                    color: '#0F766E'
                };
            }
            this.modalOpen = true;
        },
        resetForm(dateStr) {
            this.editingId = null;
            const targetDate = dateStr || this.selectedDate;
            if (this.hasAddDraft) {
                this.form = {
                    event_date: targetDate,
                    title: this.addDraft.title || '',
                    location: this.addDraft.location || '',
                    description: this.addDraft.description || '',
                    color: this.addDraft.color || '#0F766E'
                };
            } else {
                this.form = {
                    event_date: targetDate,
                    title: '',
                    location: '',
                    description: '',
                    color: '#0F766E'
                };
            }
        },
        startEdit(ev) {
            this.editingId = ev.id;
            this.form = {
                event_date: ev.event_date,
                title: ev.title,
                location: ev.location || '',
                description: ev.description || '',
                color: ev.color || '#0F766E'
            };
        },
        markSubmit() {
            if (!this.editingId) {
                try { sessionStorage.setItem(this.justCreatedKey, '1'); } catch (e) {}
            }
        },
        get selectedEvents() {
            return this.eventsByDate[this.selectedDate] || [];
        }
    }">
        {{-- Calendar Main Card --}}
        <div class="xl:col-span-3 bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            {{-- Responsive Calendar Header --}}
            <div class="px-3.5 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 sm:gap-3">
                    {{-- Month Navigation --}}
                    <div class="flex items-center justify-between sm:justify-start gap-1.5 sm:gap-2 order-2 sm:order-1">
                        <a href="{{ route('logbook.index', ['month' => $prevMonth]) }}"
                           class="flex-1 sm:flex-initial text-center px-2.5 sm:px-3 py-2 sm:py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700">
                            &larr; <span class="hidden sm:inline">Sebelumnya</span><span class="sm:hidden">Prev</span>
                        </a>
                        <a href="{{ route('logbook.index') }}"
                           class="flex-1 sm:flex-initial text-center px-2.5 sm:px-3 py-2 sm:py-1.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-xs font-semibold text-teal-700">
                            Hari Ini
                        </a>
                        <a href="{{ route('logbook.index', ['month' => $nextMonth]) }}"
                           class="flex-1 sm:flex-initial text-center px-2.5 sm:px-3 py-2 sm:py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700">
                            <span class="hidden sm:inline">Berikutnya</span><span class="sm:hidden">Next</span> &rarr;
                        </a>
                    </div>

                    {{-- Current Month Title --}}
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 capitalize text-center order-1 sm:order-2">
                        {{ $currentMonth->translatedFormat('F Y') }}
                    </h2>

                    {{-- Action Buttons --}}
                    <div class="flex items-center gap-2 order-3">
                        <button type="button" x-show="hasAddDraft" x-cloak @click="openAddOrResumeDraft('{{ now()->format('Y-m-d') }}')"
                                class="flex-1 sm:flex-initial px-3 py-2 sm:py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 text-xs font-semibold text-center">
                            Lanjutkan Draft
                        </button>
                        <button type="button" @click="openAddOrResumeDraft('{{ now()->format('Y-m-d') }}')"
                                class="flex-1 sm:flex-initial px-3.5 py-2 sm:py-1.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold text-center">
                            + Tambah Acara
                        </button>
                    </div>
                </div>

                {{-- Mobile View Toggle (Kalender vs Daftar Agenda Bulan Ini) --}}
                <div class="md:hidden grid grid-cols-2 gap-1.5 p-1 rounded-xl bg-slate-100 text-xs font-semibold">
                    <button type="button" @click="mobileView = 'calendar'"
                            class="py-1.5 rounded-lg transition"
                            :class="mobileView === 'calendar' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'">
                        Tampilan Kalender
                    </button>
                    <button type="button" @click="mobileView = 'list'"
                            class="py-1.5 rounded-lg transition"
                            :class="mobileView === 'list' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500'">
                        Agenda Bulan Ini ({{ $monthEvents->count() }})
                    </button>
                </div>
            </div>

            {{-- Calendar Grid (Always visible on md+; visible on mobile when mobileView === 'calendar') --}}
            <div :class="mobileView === 'calendar' ? 'block' : 'hidden md:block'">
                {{-- Day Names --}}
                <div class="grid grid-cols-7 border-b border-slate-100 bg-slate-50 text-center text-[11px] sm:text-xs font-semibold text-slate-500">
                    <div class="py-2 sm:py-2.5">Sen</div>
                    <div class="py-2 sm:py-2.5">Sel</div>
                    <div class="py-2 sm:py-2.5">Rab</div>
                    <div class="py-2 sm:py-2.5">Kam</div>
                    <div class="py-2 sm:py-2.5">Jum</div>
                    <div class="py-2 sm:py-2.5 text-rose-500">Sab</div>
                    <div class="py-2 sm:py-2.5 text-rose-500">Min</div>
                </div>

                {{-- Calendar Cells --}}
                <div class="grid grid-cols-7 divide-x divide-y divide-slate-100">
                    @foreach($days as $cell)
                        @php
                            $cellEvents = $eventsByDate[$cell['date']] ?? [];
                            $eventCount = count($cellEvents);
                        @endphp
                        <button type="button"
                                @click="openDate('{{ $cell['date'] }}')"
                                class="text-left min-h-[58px] sm:min-h-[72px] md:min-h-[100px] xl:min-h-[108px] p-1 sm:p-1.5 md:p-2 cursor-pointer transition hover:bg-teal-50/40 active:bg-teal-50 flex flex-col focus:outline-none focus:ring-2 focus:ring-inset focus:ring-teal-500 {{ $cell['isCurrentMonth'] ? 'bg-white' : 'bg-slate-50/60 text-slate-400' }}"
                                :class="selectedDate === '{{ $cell['date'] }}' ? 'ring-2 ring-inset ring-[#CB4D6D]/70 bg-[#FAF5F6]' : ''">

                            {{-- Day Number & Count --}}
                            <div class="w-full flex items-center justify-center md:justify-between mb-1 md:mb-1.5">
                                <span class="w-6 h-6 sm:w-7 sm:h-7 md:w-6 md:h-6 rounded-full flex items-center justify-center text-xs font-semibold {{ $cell['isToday'] ? 'bg-teal-700 text-white shadow-sm' : ($cell['isCurrentMonth'] ? 'text-slate-700' : 'text-slate-400') }}">
                                    {{ $cell['day'] }}
                                </span>
                                @if($eventCount > 0)
                                    <span class="hidden md:inline text-[10px] font-semibold text-slate-400">{{ $eventCount }}</span>
                                @endif
                            </div>

                            {{-- Mobile Dots Indicator (< md) --}}
                            @if($eventCount > 0)
                                <div class="md:hidden mt-auto w-full flex flex-wrap items-center justify-center gap-1 pb-0.5">
                                    @foreach(array_slice($cellEvents, 0, 3) as $ev)
                                        <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full shrink-0" style="background-color: {{ $ev['color'] }}"></span>
                                    @endforeach
                                    @if($eventCount > 3)
                                        <span class="text-[9px] font-bold text-slate-500 leading-none">+{{ $eventCount - 3 }}</span>
                                    @endif
                                </div>
                            @endif

                            {{-- Desktop & Tablet Event Title Pills (>= md) --}}
                            <div class="hidden md:block space-y-1 flex-1 w-full overflow-hidden">
                                @foreach(array_slice($cellEvents, 0, 3) as $ev)
                                    <div class="px-1.5 py-0.5 rounded text-[11px] font-medium text-white truncate"
                                         style="background-color: {{ $ev['color'] }}"
                                         title="{{ $ev['title'] }}">
                                        {{ $ev['title'] }}
                                    </div>
                                @endforeach
                                @if($eventCount > 3)
                                    <p class="text-[10px] text-teal-700 font-semibold">+{{ $eventCount - 3 }} lainnya</p>
                                @endif
                            </div>
                        </button>
                    @endforeach
                </div>

                <div class="md:hidden px-4 py-2.5 bg-slate-50/80 border-t border-slate-100 text-[11px] text-slate-500 text-center">
                    Ketuk tanggal pada kalender untuk melihat detail atau menambah acara.
                </div>
            </div>

            {{-- Mobile Month Agenda List View (< md when mobileView === 'list') --}}
            <div class="md:hidden divide-y divide-slate-100" x-show="mobileView === 'list'" x-cloak>
                @forelse($monthEvents as $ev)
                    <div @click="openDate('{{ $ev->event_date->format('Y-m-d') }}')"
                         class="p-4 hover:bg-slate-50 active:bg-slate-100 cursor-pointer flex items-start justify-between gap-3">
                        <div class="min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $ev->color }}"></span>
                                <span class="text-xs font-bold text-slate-700">{{ $ev->event_date->translatedFormat('D, d M Y') }}</span>
                                @if($ev->event_date->isTomorrow())
                                    <span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">Besok (H-1)</span>
                                @elseif($ev->event_date->isToday())
                                    <span class="px-1.5 py-0.5 rounded bg-teal-100 text-teal-800 text-[10px] font-bold">Hari Ini</span>
                                @endif
                            </div>
                            <p class="text-sm font-bold text-slate-900">{{ $ev->title }}</p>
                            @if($ev->location)
                                <p class="text-xs text-slate-500">Lokasi: {{ $ev->location }}</p>
                            @endif
                            @if($ev->description)
                                <p class="text-xs text-slate-600 line-clamp-2">{{ $ev->description }}</p>
                            @endif
                        </div>
                        <span class="shrink-0 px-2.5 py-1 rounded-lg bg-teal-50 text-teal-700 text-xs font-semibold">Kelola</span>
                    </div>
                @empty
                    <div class="p-8 text-center space-y-3">
                        <p class="text-sm text-slate-400">Belum ada acara pada bulan {{ $currentMonth->translatedFormat('F Y') }}.</p>
                        <button type="button" @click="openAddOrResumeDraft('{{ now()->format('Y-m-d') }}')"
                                class="px-4 py-2 rounded-lg bg-teal-700 text-white text-xs font-semibold">
                            + Tambah Acara Pertama
                        </button>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Right Sidebar: Upcoming Events --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm h-fit overflow-hidden">
            <div class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 bg-slate-50">
                <h3 class="text-sm font-bold text-slate-900">Acara Mendatang (14 Hari)</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Notifikasi otomatis dikirim H-1 sebelum acara</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($upcomingEvents as $ev)
                    <div @click="openDate('{{ $ev->event_date->format('Y-m-d') }}')"
                         class="px-4 sm:px-5 py-3.5 hover:bg-slate-50 active:bg-slate-100 cursor-pointer transition">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $ev->color }}"></span>
                            <span class="text-xs font-bold text-slate-700">{{ $ev->event_date->format('d M Y') }}</span>
                            @if($ev->event_date->isTomorrow())
                                <span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">Besok (H-1)</span>
                            @elseif($ev->event_date->isToday())
                                <span class="px-1.5 py-0.5 rounded bg-teal-100 text-teal-800 text-[10px] font-bold">Hari Ini</span>
                            @endif
                        </div>
                        <p class="text-sm font-semibold text-slate-900">{{ $ev->title }}</p>
                        @if($ev->location)
                            <p class="text-xs text-slate-500 mt-0.5">Lokasi: {{ $ev->location }}</p>
                        @endif
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-xs text-slate-400">Belum ada acara terjadwal dalam 14 hari ke depan.</div>
                @endforelse
            </div>
        </div>

        {{-- Responsive Modal / Mobile Bottom-Sheet: Detail & Form Tambah / Edit / Hapus Acara --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-slate-900/50 p-0 sm:p-4">
            <div class="bg-white rounded-t-2xl sm:rounded-2xl max-w-lg w-full shadow-xl overflow-hidden max-h-[92dvh] flex flex-col" @click.outside="modalOpen = false">
                <div class="px-4 sm:px-6 py-3.5 sm:py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50 shrink-0">
                    <div class="min-w-0 pr-2">
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 truncate">Acara Tanggal <span class="text-teal-700" x-text="selectedDate"></span></h3>
                        <p class="text-[11px] sm:text-xs text-slate-500">Kelola atau tambahkan acara logbook pada tanggal ini</p>
                    </div>
                    <button type="button" @click="modalOpen = false" class="p-1.5 -mr-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 text-xl font-bold leading-none">&times;</button>
                </div>

                <div class="p-4 sm:p-6 overflow-y-auto overscroll-contain space-y-5">
                    {{-- Existing Events on Selected Date --}}
                    <template x-if="selectedEvents.length > 0">
                        <div class="space-y-2.5">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Daftar Acara di Tanggal Ini</p>
                            <template x-for="ev in selectedEvents" :key="ev.id">
                                <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2.5 h-2.5 rounded-full shrink-0" :style="'background-color:' + ev.color"></span>
                                            <p class="text-sm font-bold text-slate-900 break-words" x-text="ev.title"></p>
                                        </div>
                                        <p x-show="ev.location" class="text-xs text-slate-500 mt-0.5 break-words" x-text="'Lokasi: ' + ev.location"></p>
                                        <p x-show="ev.description" class="text-xs text-slate-600 mt-1 whitespace-pre-line break-words" x-text="ev.description"></p>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0 pt-1 sm:pt-0">
                                        <button type="button" @click="startEdit(ev)" class="px-3 py-1.5 sm:px-2.5 sm:py-1 rounded-lg bg-sky-50 text-sky-700 hover:bg-sky-100 text-xs font-semibold">Edit</button>
                                        <form :action="'{{ url('/logbook') }}/' + ev.id" method="POST" onsubmit="return confirm('Hapus acara ini dari logbook?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 sm:px-2.5 sm:py-1 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>

                    {{-- Add / Edit Form --}}
                    <div class="pt-4 border-t border-slate-100">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2">
                                <p class="text-xs font-bold uppercase tracking-wider text-teal-800" x-text="editingId ? 'Edit Acara Terpilih' : 'Tambah Acara Baru'"></p>
                                <span x-show="!editingId && hasAddDraft" x-cloak class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-semibold">Draft tersimpan</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" x-show="!editingId && hasAddDraft" x-cloak @click="clearDraft()" class="text-xs text-rose-600 hover:underline font-medium">Bersihkan Isian</button>
                                <button type="button" x-show="editingId" @click="resetForm(selectedDate)" class="text-xs text-slate-500 hover:underline">Batal Edit</button>
                            </div>
                        </div>

                        <form :action="editingId ? ('{{ url('/logbook') }}/' + editingId) : '{{ route('logbook.store') }}'" method="POST"
                              data-no-draft="1"
                              @input="persistDraft()"
                              @change="persistDraft()"
                              @submit="markSubmit()"
                              class="space-y-3.5">
                            @csrf
                            <template x-if="editingId">
                                <input type="hidden" name="_method" value="PUT">
                            </template>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Acara *</label>
                                    <input type="date" name="event_date" x-model="form.event_date" required class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Warna Penanda</label>
                                    <select name="color" x-model="form.color" class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                                        <option value="#0F766E">Teal (Default)</option>
                                        <option value="#0284C7">Biru</option>
                                        <option value="#D97706">Kuning / Amber</option>
                                        <option value="#E11D48">Merah (Penting)</option>
                                        <option value="#7C3AED">Ungu</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Judul Acara *</label>
                                <input type="text" name="title" x-model="form.title" required placeholder="Contoh: Rapat Evaluasi SIMRS & Rekam Medis"
                                       class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Lokasi / Tempat (Opsional)</label>
                                <input type="text" name="location" x-model="form.location" placeholder="Contoh: Ruang Rapat Lantai 2 / Zoom"
                                       class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Catatan / Keterangan (Opsional)</label>
                                <textarea name="description" x-model="form.description" rows="2" placeholder="Agenda singkat atau peserta..."
                                          class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600"></textarea>
                            </div>

                            <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2">
                                <button type="button" @click="modalOpen = false" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-lg border border-slate-300 text-xs font-medium text-slate-600">Tutup</button>
                                <button type="submit" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold"
                                        x-text="editingId ? 'Simpan Perubahan' : 'Simpan Acara'"></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
