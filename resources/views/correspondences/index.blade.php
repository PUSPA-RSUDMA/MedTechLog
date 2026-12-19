<x-app-layout>
    <x-slot name="title">Surat Menyurat</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="text-base sm:text-lg font-bold text-slate-900">Surat Menyurat</h1>
            <p class="hidden sm:block text-xs text-slate-500">Arsip Surat Masuk &amp; Surat Keluar, tanggal surat, disposisi, unit terkait, keterangan, dan dokumen digital</p>
        </div>
    </x-slot>

    <div @keydown.escape.window="editing = null; driveModal = false"
         x-data="{
            editing: null,
            driveModal: false,
            editForm: {
                letter_type: 'surat_masuk',
                letter_date: '',
                disposition_id: '',
                diklat_unit_id: '',
                description: ''
            },
            openEdit(item) {
                this.editing = item;
                this.editForm = {
                    letter_type: item.letter_type || 'surat_masuk',
                    letter_date: item.letter_date || '',
                    disposition_id: String(item.disposition_id || ''),
                    diklat_unit_id: String(item.diklat_unit_id || ''),
                    description: item.description || ''
                };
            }
         }">

        {{-- Google Drive Storage Status Banner (same as Tugas Diklat, folder SURAT) --}}
        <div class="mb-4 sm:mb-5 p-3.5 sm:p-4 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $driveConfigured ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-amber-50 border-amber-200 text-amber-900' }}">
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 text-xs">
                <span class="w-fit px-2.5 py-1 rounded-full font-bold shrink-0 {{ $driveConfigured ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white' }}">
                    {{ $driveConfigured ? 'Google Drive Aktif' : 'Penyimpanan Lokal' }}
                </span>
                <div>
                    @if($driveConfigured)
                        <p class="font-semibold">File surat langsung diunggah ke Google Drive di folder terpisah <strong>SURAT / Surat Masuk atau Keluar / Tanggal</strong>.</p>
                    @else
                        <p class="font-semibold">Google Drive belum diaktifkan — file surat sementara tersimpan di server lokal. Klik tombol Pengaturan untuk menghubungkan Google Drive.</p>
                    @endif
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if($driveConfigured)
                    <form method="POST" action="{{ route('diklat.drive-test') }}" class="flex-1 sm:flex-initial">
                        @csrf
                        <input type="hidden" name="redirect_to" value="correspondences">
                        <button type="submit" class="w-full sm:w-auto px-3 py-1.5 rounded-lg bg-white border border-emerald-300 text-emerald-800 hover:bg-emerald-100 text-xs font-semibold">
                            Uji Koneksi Drive
                        </button>
                    </form>
                @endif
                <button type="button" @click="driveModal = true" class="flex-1 sm:flex-initial px-3.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                    Pengaturan Google Drive
                </button>
            </div>
        </div>

        {{-- Summary Counters --}}
        <div class="grid grid-cols-3 gap-2.5 sm:gap-4 mb-5">
            <a href="{{ route('correspondences.index') }}"
               class="bg-white rounded-xl border p-3 sm:p-4 shadow-sm transition hover:border-teal-400 {{ !request('letter_type') ? 'border-teal-500 ring-1 ring-teal-500/20' : 'border-slate-200/80' }}">
                <p class="text-[10px] sm:text-xs font-semibold text-slate-500 uppercase">Total Surat</p>
                <p class="text-xl sm:text-2xl font-bold text-slate-900 mt-0.5">{{ $summary['total'] }}</p>
            </a>
            <a href="{{ route('correspondences.index', ['letter_type' => 'surat_masuk']) }}"
               class="bg-white rounded-xl border p-3 sm:p-4 shadow-sm transition hover:border-emerald-400 {{ request('letter_type') === 'surat_masuk' ? 'border-emerald-500 ring-1 ring-emerald-500/20' : 'border-slate-200/80' }}">
                <p class="text-[10px] sm:text-xs font-semibold text-emerald-700 uppercase">Surat Masuk</p>
                <p class="text-xl sm:text-2xl font-bold text-emerald-700 mt-0.5">{{ $summary['incoming'] }}</p>
            </a>
            <a href="{{ route('correspondences.index', ['letter_type' => 'surat_keluar']) }}"
               class="bg-white rounded-xl border p-3 sm:p-4 shadow-sm transition hover:border-sky-400 {{ request('letter_type') === 'surat_keluar' ? 'border-sky-500 ring-1 ring-sky-500/20' : 'border-slate-200/80' }}">
                <p class="text-[10px] sm:text-xs font-semibold text-sky-700 uppercase">Surat Keluar</p>
                <p class="text-xl sm:text-2xl font-bold text-sky-700 mt-0.5">{{ $summary['outgoing'] }}</p>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6">
            {{-- Create Form --}}
            <div class="bg-white rounded-xl border border-slate-200/80 p-4 sm:p-5 shadow-sm h-fit">
                <h2 class="text-sm font-bold text-slate-900 mb-4">Tambah Surat Menyurat</h2>
                <form method="POST" action="{{ route('correspondences.store') }}" enctype="multipart/form-data" class="space-y-3.5"
                      x-data="{ submitting: false, letterType: '{{ old('letter_type', 'surat_masuk') }}' }"
                      @submit="submitting = true" @sartika-reset-submit="submitting = false">
                    @csrf

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1.5">Jenis Surat <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="letter_type" value="surat_masuk" x-model="letterType" class="sr-only" required>
                                <span class="flex items-center justify-center py-2 px-3 rounded-lg border text-xs font-semibold transition"
                                      :class="letterType === 'surat_masuk' ? 'bg-emerald-600 border-emerald-600 text-white shadow-sm' : 'bg-white border-slate-300 text-slate-700 hover:bg-slate-50'">
                                    Surat Masuk
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="letter_type" value="surat_keluar" x-model="letterType" class="sr-only" required>
                                <span class="flex items-center justify-center py-2 px-3 rounded-lg border text-xs font-semibold transition"
                                      :class="letterType === 'surat_keluar' ? 'bg-sky-600 border-sky-600 text-white shadow-sm' : 'bg-white border-slate-300 text-slate-700 hover:bg-slate-50'">
                                    Surat Keluar
                                </span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Surat <span class="text-rose-500">*</span></label>
                        <input type="date" name="letter_date" value="{{ old('letter_date', now()->format('Y-m-d')) }}" required
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-medium text-slate-700">Disposisi <span class="text-rose-500">*</span></label>
                            <a href="{{ route('master.dispositions.index') }}" class="text-[11px] font-semibold text-teal-700 hover:underline">+ Master Disposisi</a>
                        </div>
                        <select name="disposition_id" required class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                            <option value="">-- Pilih Disposisi --</option>
                            @foreach($dispositions as $d)
                                <option value="{{ $d->id }}" @selected(old('disposition_id') == $d->id)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                        @if($dispositions->isEmpty())
                            <p class="text-[11px] text-amber-700 mt-1">Belum ada Master Disposisi. Tambahkan terlebih dahulu di menu Master Disposisi.</p>
                        @endif
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-medium text-slate-700">Unit Terkait <span class="text-rose-500">*</span></label>
                            <a href="{{ route('master.diklat-units.index') }}" class="text-[11px] font-semibold text-teal-700 hover:underline">+ Master Unit</a>
                        </div>
                        <select name="diklat_unit_id" required class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                            <option value="">-- Pilih Unit Terkait --</option>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}" @selected(old('diklat_unit_id') == $u->id)>{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Keterangan</label>
                        <textarea name="description" rows="3" placeholder="Nomor surat, perihal, pengirim/tujuan, atau catatan tindak lanjut..."
                                  class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Upload File (PDF/Office/Gambar, maks 10MB)</label>
                        <input type="file" name="file"
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                    </div>

                    <button type="submit" :disabled="submitting"
                            class="w-full py-2.5 rounded-lg bg-teal-700 hover:bg-teal-800 disabled:opacity-60 text-white text-sm font-semibold flex items-center justify-center gap-2">
                        <svg x-show="submitting" x-cloak class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span x-text="submitting ? '{{ $driveConfigured ? 'Mengunggah ke Google Drive...' : 'Menyimpan...' }}' : 'Simpan Surat'">Simpan Surat</span>
                    </button>
                </form>
            </div>

            {{-- Filter + List --}}
            <div class="lg:col-span-2 space-y-4">
                {{-- Filter Bar --}}
                <div class="bg-white rounded-xl border border-slate-200/80 p-3.5 sm:p-4 shadow-sm">
                    <form method="GET" action="{{ route('correspondences.index') }}" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-2.5 sm:gap-3">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari keterangan / file..."
                               class="rounded-lg border-slate-300 text-sm">
                        <select name="letter_type" class="rounded-lg border-slate-300 text-sm">
                            <option value="">Semua Jenis</option>
                            <option value="surat_masuk" @selected(request('letter_type') === 'surat_masuk')>Surat Masuk</option>
                            <option value="surat_keluar" @selected(request('letter_type') === 'surat_keluar')>Surat Keluar</option>
                        </select>
                        <select name="disposition_id" class="rounded-lg border-slate-300 text-sm">
                            <option value="">Semua Disposisi</option>
                            @foreach($dispositions as $d)
                                <option value="{{ $d->id }}" @selected(request('disposition_id') == $d->id)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                        <select name="diklat_unit_id" class="rounded-lg border-slate-300 text-sm">
                            <option value="">Semua Unit</option>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}" @selected(request('diklat_unit_id') == $u->id)>{{ $u->name }}</option>
                            @endforeach
                        </select>
                        <div class="flex gap-2 sm:col-span-2 xl:col-span-1">
                            <button type="submit" class="flex-1 px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold">Filter</button>
                            <a href="{{ route('correspondences.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-600 text-center">Reset</a>
                        </div>
                    </form>
                </div>

                {{-- Table (Desktop) + Cards (Mobile) --}}
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
                    {{-- Desktop Table --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 text-sm">
                            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                                <tr>
                                    <th class="px-4 py-3 text-left">Jenis &amp; Tgl Surat</th>
                                    <th class="px-4 py-3 text-left">Disposisi &amp; Unit</th>
                                    <th class="px-4 py-3 text-left">Keterangan</th>
                                    <th class="px-4 py-3 text-left">File</th>
                                    <th class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($correspondences as $item)
                                    <tr class="hover:bg-slate-50 align-top">
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-0.5 rounded-full border text-[11px] font-semibold {{ $item->type_badge_class }}">
                                                {{ $item->type_label }}
                                            </span>
                                            <p class="text-xs font-semibold text-slate-800 mt-1">{{ $item->letter_date?->format('d M Y') }}</p>
                                        </td>
                                        <td class="px-4 py-3 text-xs">
                                            <p class="font-semibold text-slate-900">{{ $item->disposition?->name ?? '-' }}</p>
                                            <p class="text-teal-700 mt-0.5">{{ $item->unit?->name ?? '-' }}</p>
                                        </td>
                                        <td class="px-4 py-3 text-xs text-slate-700 max-w-xs">
                                            <p class="whitespace-pre-line break-words">{{ $item->description ?: '-' }}</p>
                                        </td>
                                        <td class="px-4 py-3 text-xs whitespace-nowrap">
                                            @if($item->file_url)
                                                <a href="{{ $item->file_url }}" target="_blank"
                                                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg font-medium {{ $item->is_google_drive ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-sky-50 text-sky-700 hover:bg-sky-100' }}"
                                                   title="{{ $item->file_name }}">
                                                    {{ $item->is_google_drive ? 'Buka Google Drive' : 'Unduh' }}
                                                </a>
                                            @else
                                                <span class="text-slate-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                            <button type="button" @click="openEdit({{ json_encode([
                                                'id' => $item->id,
                                                'letter_type' => $item->letter_type,
                                                'letter_date' => $item->letter_date?->format('Y-m-d'),
                                                'disposition_id' => $item->disposition_id,
                                                'diklat_unit_id' => $item->diklat_unit_id,
                                                'description' => $item->description,
                                            ]) }})" class="text-xs font-medium text-sky-700 hover:underline">Ubah</button>
                                            <form method="POST" action="{{ route('correspondences.destroy', $item) }}" onsubmit="return confirm('Hapus data surat ini?')" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-xs font-medium text-rose-600 hover:underline">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">Belum ada data Surat Menyurat.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Mobile Card List --}}
                    <div class="md:hidden divide-y divide-slate-100">
                        @forelse($correspondences as $item)
                            <div class="p-4 space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $item->type_badge_class }}">
                                        {{ $item->type_label }}
                                    </span>
                                    <span class="text-xs font-semibold text-slate-600">{{ $item->letter_date?->format('d M Y') }}</span>
                                </div>

                                <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 rounded-lg p-2.5">
                                    <div>
                                        <span class="block text-[10px] uppercase text-slate-400 font-semibold">Disposisi</span>
                                        <span class="font-semibold text-slate-900">{{ $item->disposition?->name ?? '-' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] uppercase text-slate-400 font-semibold">Unit Terkait</span>
                                        <span class="font-semibold text-teal-700">{{ $item->unit?->name ?? '-' }}</span>
                                    </div>
                                </div>

                                @if($item->description)
                                    <p class="text-xs text-slate-700 whitespace-pre-line break-words leading-relaxed">{{ $item->description }}</p>
                                @endif

                                <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100">
                                    <div>
                                        @if($item->file_url)
                                            <a href="{{ $item->file_url }}" target="_blank"
                                               class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold {{ $item->is_google_drive ? 'bg-emerald-50 text-emerald-700' : 'bg-sky-50 text-sky-700' }}">
                                                {{ $item->is_google_drive ? 'Buka Google Drive' : 'Unduh File' }}
                                            </a>
                                        @else
                                            <span class="text-[11px] text-slate-400">Tanpa lampiran</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="openEdit({{ json_encode([
                                            'id' => $item->id,
                                            'letter_type' => $item->letter_type,
                                            'letter_date' => $item->letter_date?->format('Y-m-d'),
                                            'disposition_id' => $item->disposition_id,
                                            'diklat_unit_id' => $item->diklat_unit_id,
                                            'description' => $item->description,
                                        ]) }})" class="px-2.5 py-1.5 rounded-lg bg-sky-50 text-sky-700 text-xs font-semibold">Ubah</button>
                                        <form method="POST" action="{{ route('correspondences.destroy', $item) }}" onsubmit="return confirm('Hapus data surat ini?')" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-semibold">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-sm text-slate-400">Belum ada data Surat Menyurat.</div>
                        @endforelse
                    </div>

                    @if($correspondences->hasPages())
                        <div class="px-4 py-3 border-t border-slate-100">{{ $correspondences->links() }}</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Responsive Edit Modal --}}
        <div x-show="editing" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-slate-900/50 p-0 sm:p-4">
            <div class="bg-white rounded-t-2xl sm:rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-xl max-h-[92dvh] overflow-y-auto" @click.outside="editing = null">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900">Ubah Data Surat</h3>
                    <button type="button" @click="editing = null" class="text-slate-400 hover:text-slate-700 text-xl font-bold leading-none">&times;</button>
                </div>
                <form :action="'{{ url('correspondences') }}/' + (editing ? editing.id : '')" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Jenis Surat *</label>
                        <select name="letter_type" x-model="editForm.letter_type" required class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="surat_masuk">Surat Masuk</option>
                            <option value="surat_keluar">Surat Keluar</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Surat *</label>
                        <input type="date" name="letter_date" x-model="editForm.letter_date" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Disposisi *</label>
                        <select name="disposition_id" x-model="editForm.disposition_id" required class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach($dispositions as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Unit Terkait *</label>
                        <select name="diklat_unit_id" x-model="editForm.diklat_unit_id" required class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach($units as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Keterangan</label>
                        <textarea name="description" rows="3" x-model="editForm.description" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Ganti File (Opsional, maks 10MB)</label>
                        <input type="file" name="file" class="w-full text-xs">
                    </div>
                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-3">
                        <button type="button" @click="editing = null" class="w-full sm:w-auto px-4 py-2 rounded-lg border border-slate-300 text-xs font-medium">Batal</button>
                        <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-lg bg-teal-700 text-white text-xs font-semibold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Google Drive Settings Modal (Shared OAuth Credentials with Diklat) --}}
        <div x-show="driveModal" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-slate-900/50 p-0 sm:p-4">
            <div class="bg-white rounded-t-2xl sm:rounded-2xl max-w-lg w-full p-5 sm:p-6 shadow-xl max-h-[92dvh] overflow-y-auto" @click.outside="driveModal = false">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Pengaturan Upload Google Drive</h3>
                        <p class="text-xs text-slate-500">Kredensial OAuth2 ini dipakai bersama Tugas Diklat &amp; Surat Menyurat (folder <strong>SURAT</strong>)</p>
                    </div>
                    <button type="button" @click="driveModal = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
                </div>

                <form method="POST" action="{{ route('diklat.drive-settings') }}" class="space-y-3.5">
                    @csrf
                    <input type="hidden" name="redirect_to" value="correspondences">
                    <label class="flex items-center gap-2.5 p-3 rounded-xl bg-teal-50 border border-teal-200 text-xs font-semibold text-teal-900 cursor-pointer">
                        <input type="checkbox" name="is_enabled" value="1" @checked($driveSetting->is_enabled) class="rounded border-teal-400 text-teal-700 w-4 h-4">
                        <span>Aktifkan Upload Langsung ke Google Drive</span>
                    </label>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Google Client ID</label>
                        <input type="text" name="client_id" value="{{ old('client_id', $driveSetting->client_id) }}" placeholder="xxxx.apps.googleusercontent.com" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Google Client Secret</label>
                        <input type="text" name="client_secret" value="{{ old('client_secret', $driveSetting->client_secret) }}" placeholder="GOCSPX-xxxx" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Google Refresh Token</label>
                        <textarea name="refresh_token" rows="2" placeholder="1//04xxxx..." class="w-full rounded-lg border-slate-300 text-xs">{{ old('refresh_token', $driveSetting->refresh_token) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Folder Utama Diklat (Surat otomatis memakai folder SURAT)</label>
                        <input type="text" name="folder_id" value="{{ old('folder_id', $driveSetting->folder_id) }}" placeholder="DIKLAT" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2">
                        <button type="button" @click="driveModal = false" class="w-full sm:w-auto px-4 py-2 rounded-lg border border-slate-300 text-xs">Tutup</button>
                        <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold">Simpan Pengaturan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
