<?php

declare(strict_types=1);

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Disposition;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DispositionController extends Controller
{
    public function index(Request $request): View
    {
        $dispositions = Disposition::query()
            ->withCount('correspondences')
            ->when($request->filled('search'), fn ($q) => $q
                ->where('name', 'like', '%' . $request->string('search') . '%')
                ->orWhere('code', 'like', '%' . $request->string('search') . '%'))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('master.dispositions.index', compact('dispositions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:dispositions,code'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'code.required' => 'Kode disposisi wajib diisi.',
            'code.unique' => 'Kode disposisi sudah digunakan.',
            'name.required' => 'Nama disposisi wajib diisi.',
        ]);

        Disposition::create([
            'code' => strtoupper($data['code']),
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('master.dispositions.index')->with('success', 'Master Disposisi berhasil ditambahkan.');
    }

    public function update(Request $request, Disposition $disposition): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('dispositions', 'code')->ignore($disposition->id)],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'code.required' => 'Kode disposisi wajib diisi.',
            'code.unique' => 'Kode disposisi sudah digunakan.',
            'name.required' => 'Nama disposisi wajib diisi.',
        ]);

        $disposition->update([
            'code' => strtoupper($data['code']),
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('master.dispositions.index')->with('success', 'Master Disposisi berhasil diperbarui.');
    }

    public function destroy(Disposition $disposition): RedirectResponse
    {
        if ($disposition->correspondences()->exists()) {
            return back()->with('error', 'Disposisi tidak dapat dihapus karena masih digunakan pada data Surat Menyurat.');
        }

        $disposition->delete();

        return redirect()->route('master.dispositions.index')->with('success', 'Master Disposisi berhasil dihapus.');
    }
}
