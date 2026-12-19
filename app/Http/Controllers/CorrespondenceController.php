<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Correspondence;
use App\Models\DiklatUnit;
use App\Models\Disposition;
use App\Models\GoogleDriveSetting;
use App\Services\GoogleDriveService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CorrespondenceController extends Controller
{
    private const DRIVE_ROOT_FOLDER = 'SURAT';

    public function __construct(
        private readonly GoogleDriveService $driveService,
    ) {}

    public function index(Request $request): View
    {
        $query = Correspondence::query()->with(['disposition', 'unit', 'creator']);

        if ($request->filled('letter_type') && in_array($request->string('letter_type')->toString(), [Correspondence::TYPE_INCOMING, Correspondence::TYPE_OUTGOING], true)) {
            $query->where('letter_type', $request->string('letter_type')->toString());
        }

        if ($request->filled('disposition_id')) {
            $query->where('disposition_id', $request->integer('disposition_id'));
        }

        if ($request->filled('diklat_unit_id')) {
            $query->where('diklat_unit_id', $request->integer('diklat_unit_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('letter_date', '>=', $request->string('date_from')->toString());
        }

        if ($request->filled('date_to')) {
            $query->whereDate('letter_date', '<=', $request->string('date_to')->toString());
        }

        if ($request->filled('search')) {
            $s = $request->string('search')->toString();
            $query->where(function ($q) use ($s): void {
                $q->where('description', 'like', "%{$s}%")
                    ->orWhere('file_name', 'like', "%{$s}%")
                    ->orWhereHas('disposition', fn ($dq) => $dq->where('name', 'like', "%{$s}%"))
                    ->orWhereHas('unit', fn ($uq) => $uq->where('name', 'like', "%{$s}%"));
            });
        }

        $correspondences = $query->orderByDesc('letter_date')->latest('id')->paginate(15)->withQueryString();

        $summary = [
            'total' => Correspondence::count(),
            'incoming' => Correspondence::where('letter_type', Correspondence::TYPE_INCOMING)->count(),
            'outgoing' => Correspondence::where('letter_type', Correspondence::TYPE_OUTGOING)->count(),
        ];

        return view('correspondences.index', [
            'correspondences' => $correspondences,
            'dispositions' => Disposition::active()->orderBy('name')->get(),
            'units' => DiklatUnit::active()->orderBy('name')->get(),
            'driveSetting' => GoogleDriveSetting::current(),
            'driveConfigured' => $this->driveService->isConfigured(),
            'summary' => $summary,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'letter_type' => ['required', 'in:surat_masuk,surat_keluar'],
            'letter_date' => ['required', 'date'],
            'disposition_id' => ['required', 'exists:dispositions,id'],
            'diklat_unit_id' => ['required', 'exists:diklat_units,id'],
            'description' => ['nullable', 'string', 'max:5000'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png', 'max:10240'],
        ], [
            'letter_type.required' => 'Jenis surat (Surat Masuk / Surat Keluar) wajib dipilih.',
            'letter_date.required' => 'Tanggal surat wajib diisi.',
            'disposition_id.required' => 'Disposisi wajib dipilih.',
            'diklat_unit_id.required' => 'Unit terkait wajib dipilih.',
            'file.max' => 'Ukuran file maksimal 10MB.',
        ]);

        $filePath = null;
        $fileName = null;
        $driveFileId = null;
        $driveUrl = null;
        $uploadedToDrive = false;

        $typeFolder = Correspondence::typeLabels()[$data['letter_type']] ?? 'Surat';

        if ($request->hasFile('file')) {
            $uploaded = $request->file('file');
            if ($this->driveService->isConfigured()) {
                try {
                    $result = $this->driveService->upload(
                        $uploaded,
                        [$typeFolder, $data['letter_date']],
                        self::DRIVE_ROOT_FOLDER
                    );
                    $driveFileId = $result['file_id'];
                    $driveUrl = $result['web_view_link'];
                    $fileName = $result['file_name'];
                    $uploadedToDrive = true;
                } catch (\Throwable $e) {
                    return back()->withInput()->with('error', 'Upload ke Google Drive gagal: ' . $e->getMessage());
                }
            } else {
                $filePath = $uploaded->store('correspondences', 'public');
                $fileName = $uploaded->getClientOriginalName();
            }
        }

        Correspondence::create([
            'letter_type' => $data['letter_type'],
            'letter_date' => $data['letter_date'],
            'disposition_id' => $data['disposition_id'],
            'diklat_unit_id' => $data['diklat_unit_id'],
            'description' => $data['description'] ?? null,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'drive_file_id' => $driveFileId,
            'drive_url' => $driveUrl,
            'created_by' => $request->user()->id,
        ]);

        $msg = $uploadedToDrive
            ? 'Data Surat Menyurat berhasil disimpan dan file diunggah langsung ke Google Drive (folder SURAT).'
            : 'Data Surat Menyurat berhasil ditambahkan.';

        return redirect()->route('correspondences.index')->with('success', $msg);
    }

    public function update(Request $request, Correspondence $correspondence): RedirectResponse
    {
        $data = $request->validate([
            'letter_type' => ['required', 'in:surat_masuk,surat_keluar'],
            'letter_date' => ['required', 'date'],
            'disposition_id' => ['required', 'exists:dispositions,id'],
            'diklat_unit_id' => ['required', 'exists:diklat_units,id'],
            'description' => ['nullable', 'string', 'max:5000'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png', 'max:10240'],
        ], [
            'letter_type.required' => 'Jenis surat wajib dipilih.',
            'letter_date.required' => 'Tanggal surat wajib diisi.',
            'disposition_id.required' => 'Disposisi wajib dipilih.',
            'diklat_unit_id.required' => 'Unit terkait wajib dipilih.',
            'file.max' => 'Ukuran file maksimal 10MB.',
        ]);

        $payload = [
            'letter_type' => $data['letter_type'],
            'letter_date' => $data['letter_date'],
            'disposition_id' => $data['disposition_id'],
            'diklat_unit_id' => $data['diklat_unit_id'],
            'description' => $data['description'] ?? null,
        ];

        $typeFolder = Correspondence::typeLabels()[$data['letter_type']] ?? 'Surat';

        if ($request->hasFile('file')) {
            $uploaded = $request->file('file');
            if ($this->driveService->isConfigured()) {
                try {
                    $result = $this->driveService->upload(
                        $uploaded,
                        [$typeFolder, $data['letter_date']],
                        self::DRIVE_ROOT_FOLDER
                    );

                    if ($correspondence->drive_file_id) {
                        $this->driveService->delete($correspondence->drive_file_id);
                    }
                    if ($correspondence->file_path) {
                        Storage::disk('public')->delete($correspondence->file_path);
                    }

                    $payload['drive_file_id'] = $result['file_id'];
                    $payload['drive_url'] = $result['web_view_link'];
                    $payload['file_name'] = $result['file_name'];
                    $payload['file_path'] = null;
                } catch (\Throwable $e) {
                    return back()->with('error', 'Upload file baru ke Google Drive gagal: ' . $e->getMessage());
                }
            } else {
                if ($correspondence->file_path) {
                    Storage::disk('public')->delete($correspondence->file_path);
                }
                $payload['file_path'] = $uploaded->store('correspondences', 'public');
                $payload['file_name'] = $uploaded->getClientOriginalName();
                $payload['drive_file_id'] = null;
                $payload['drive_url'] = null;
            }
        }

        $correspondence->update($payload);

        return redirect()->route('correspondences.index')->with('success', 'Data Surat Menyurat berhasil diperbarui.');
    }

    public function destroy(Correspondence $correspondence): RedirectResponse
    {
        if ($correspondence->drive_file_id) {
            $this->driveService->delete($correspondence->drive_file_id);
        }

        if ($correspondence->file_path) {
            Storage::disk('public')->delete($correspondence->file_path);
        }

        $correspondence->delete();

        return redirect()->route('correspondences.index')->with('success', 'Data Surat Menyurat berhasil dihapus.');
    }
}
