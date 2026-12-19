<x-app-layout>
    <x-slot name="title">Master Disposisi</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="text-base sm:text-lg font-bold text-slate-900">Master Data: Disposisi</h1>
            <p class="hidden sm:block text-xs text-slate-500">Daftar jenis disposisi untuk pilihan pada menu Surat Menyurat</p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6"
         @keydown.escape.window="editing = null"
         x-data="{
            editing: null,
            editForm: { code: '', name: '', description: '', is_active: true },
            openEdit(item) {
                this.editing = item;
                this.editForm = {
                    code: item.code || '',
                    name: item.name || '',
                    description: item.description || '',
                    is_active: Boolean(item.is_active)
                };
            }
         }">
        {{-- Create Form --}}
        <div class="bg-white rounded-xl border border-slate-200/80 p-4 sm:p-5 shadow-sm h-fit">
            <h2 class="text-sm font-bold text-slate-900 mb-4">Tambah Disposisi Baru</h2>
            <form method="POST" action="{{ route('master.dispositions.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Kode Disposisi <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code') }}" required placeholder="TL / KOORD / ARSIP" class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Disposisi <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Untuk Ditindaklanjuti" class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Keterangan (Opsional)</label>
                    <textarea name="description" rows="2" placeholder="Penjelasan singkat disposisi..." class="w-full rounded-lg border-slate-300 text-sm">{{ old('description') }}</textarea>
                </div>
                <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-teal-700">
                    <span>Aktif</span>
                </label>
                <button type="submit" class="w-full py-2.5 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold">Simpan Disposisi</button>
            </form>
        </div>

        {{-- List Section --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                        <tr>
                            <th class="px-4 py-3 text-left">Kode &amp; Nama Disposisi</th>
                            <th class="px-4 py-3 text-center">Dipakai di Surat</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($dispositions as $disp)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <span class="font-mono text-xs font-bold text-teal-700">{{ $disp->code }}</span>
                                    <p class="font-semibold text-slate-900">{{ $disp->name }}</p>
                                    @if($disp->description)
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $disp->description }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center text-xs font-semibold">{{ $disp->correspondences_count }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 text-xs rounded-full border {{ $disp->is_active ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                        {{ $disp->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                    <button type="button" @click="openEdit({{ $disp->toJson() }})" class="text-xs font-medium text-sky-700 hover:underline">Ubah</button>
                                    <form method="POST" action="{{ route('master.dispositions.destroy', $disp) }}" onsubmit="return confirm('Hapus Master Disposisi ini?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-rose-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada data Master Disposisi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="md:hidden divide-y divide-slate-100">
                @forelse($dispositions as $disp)
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <span class="font-mono text-[11px] font-bold text-teal-700">{{ $disp->code }}</span>
                                <p class="text-sm font-semibold text-slate-900">{{ $disp->name }}</p>
                                @if($disp->description)
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $disp->description }}</p>
                                @endif
                            </div>
                            <span class="shrink-0 px-2 py-0.5 text-[11px] rounded-full border {{ $disp->is_active ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                {{ $disp->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                            <span class="text-slate-500">Dipakai di Surat: <strong class="text-slate-800">{{ $disp->correspondences_count }}</strong></span>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="openEdit({{ $disp->toJson() }})" class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 font-semibold">Ubah</button>
                                <form method="POST" action="{{ route('master.dispositions.destroy', $disp) }}" onsubmit="return confirm('Hapus Master Disposisi ini?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 font-semibold">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-slate-400">Belum ada data Master Disposisi.</div>
                @endforelse
            </div>

            @if($dispositions->hasPages())
                <div class="px-4 py-3 border-t border-slate-100">{{ $dispositions->links() }}</div>
            @endif
        </div>

        {{-- Responsive Edit Modal --}}
        <div x-show="editing" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-slate-900/50 p-0 sm:p-4">
            <div class="bg-white rounded-t-2xl sm:rounded-2xl max-w-md w-full p-5 sm:p-6 shadow-xl max-h-[92dvh] overflow-y-auto" @click.outside="editing = null">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900">Ubah Master Disposisi</h3>
                    <button type="button" @click="editing = null" class="text-slate-400 hover:text-slate-700 text-xl font-bold leading-none">&times;</button>
                </div>
                <form :action="'{{ url('master/dispositions') }}/' + (editing ? editing.id : '')" method="POST" class="space-y-3.5">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Kode Disposisi *</label>
                        <input type="text" name="code" x-model="editForm.code" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Nama Disposisi *</label>
                        <input type="text" name="name" x-model="editForm.name" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Keterangan</label>
                        <textarea name="description" rows="2" x-model="editForm.description" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>
                    <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" x-model="editForm.is_active" class="rounded border-slate-300 text-teal-700">
                        <span>Aktif</span>
                    </label>
                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-3">
                        <button type="button" @click="editing = null" class="w-full sm:w-auto px-4 py-2 rounded-lg border border-slate-300 text-xs font-medium">Batal</button>
                        <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-lg bg-teal-700 text-white text-xs font-semibold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
