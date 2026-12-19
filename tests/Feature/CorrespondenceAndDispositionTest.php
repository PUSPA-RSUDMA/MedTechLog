<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Correspondence;
use App\Models\DiklatUnit;
use App\Models\Disposition;
use App\Models\User;
use App\Services\GoogleDriveService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class CorrespondenceAndDispositionTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_disposition_crud_and_delete_protection(): void
    {
        $user = User::factory()->create();

        // Create
        $this->actingAs($user)
            ->post(route('master.dispositions.store'), [
                'code' => 'tl',
                'name' => 'Untuk Ditindaklanjuti',
                'description' => 'Segera tindak lanjut',
                'is_active' => 1,
            ])
            ->assertRedirect(route('master.dispositions.index'))
            ->assertSessionHas('success');

        $disposition = Disposition::where('code', 'TL')->firstOrFail();
        $this->assertSame('Untuk Ditindaklanjuti', $disposition->name);

        // Index renders cleanly
        $this->actingAs($user)
            ->get(route('master.dispositions.index'))
            ->assertOk()
            ->assertSee('Untuk Ditindaklanjuti');

        // Update
        $this->actingAs($user)
            ->put(route('master.dispositions.update', $disposition), [
                'code' => 'TL-1',
                'name' => 'Tindak Lanjut Segera',
                'description' => 'Prioritas',
                'is_active' => 1,
            ])
            ->assertRedirect(route('master.dispositions.index'))
            ->assertSessionHas('success');

        $disposition->refresh();
        $this->assertSame('TL-1', $disposition->code);
        $this->assertSame('Tindak Lanjut Segera', $disposition->name);

        // Attach to correspondence -> cannot delete
        $unit = DiklatUnit::create(['code' => 'IGD', 'name' => 'IGD', 'is_active' => true]);
        Correspondence::create([
            'letter_type' => Correspondence::TYPE_INCOMING,
            'letter_date' => '2026-12-19',
            'disposition_id' => $disposition->id,
            'diklat_unit_id' => $unit->id,
            'description' => 'Surat undangan rapat',
            'created_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->delete(route('master.dispositions.destroy', $disposition))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('dispositions', ['id' => $disposition->id]);

        // Also unit cannot be deleted while referenced by correspondence
        $this->actingAs($user)
            ->delete(route('master.diklat-units.destroy', $unit))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('diklat_units', ['id' => $unit->id]);

        // Once correspondence deleted, disposition can be deleted
        Correspondence::query()->delete();
        $this->actingAs($user)
            ->delete(route('master.dispositions.destroy', $disposition))
            ->assertRedirect(route('master.dispositions.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('dispositions', ['id' => $disposition->id]);
    }

    public function test_correspondence_crud_with_local_file_upload_and_filters(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $dispIn = Disposition::create(['code' => 'TL', 'name' => 'Tindak Lanjut', 'is_active' => true]);
        $dispOut = Disposition::create(['code' => 'ARSIP', 'name' => 'Arsipkan', 'is_active' => true]);
        $unitA = DiklatUnit::create(['code' => 'IGD', 'name' => 'Instalasi Gawat Darurat', 'is_active' => true]);
        $unitB = DiklatUnit::create(['code' => 'FRM', 'name' => 'Instalasi Farmasi', 'is_active' => true]);

        // Store Surat Masuk with file
        $file = UploadedFile::fake()->create('surat-undangan.pdf', 120, 'application/pdf');
        $this->actingAs($user)
            ->post(route('correspondences.store'), [
                'letter_type' => 'surat_masuk',
                'letter_date' => '2026-12-19',
                'disposition_id' => $dispIn->id,
                'diklat_unit_id' => $unitA->id,
                'description' => 'Surat permohonan koordinasi IGD',
                'file' => $file,
            ])
            ->assertRedirect(route('correspondences.index'))
            ->assertSessionHas('success');

        $letter = Correspondence::firstOrFail();
        $this->assertSame('surat_masuk', $letter->letter_type);
        $this->assertSame('surat-undangan.pdf', $letter->file_name);
        $this->assertNotNull($letter->file_path);
        Storage::disk('public')->assertExists($letter->file_path);

        // Store Surat Keluar
        $this->actingAs($user)
            ->post(route('correspondences.store'), [
                'letter_type' => 'surat_keluar',
                'letter_date' => '2026-12-20',
                'disposition_id' => $dispOut->id,
                'diklat_unit_id' => $unitB->id,
                'description' => 'Surat balasan pengadaan farmasi',
            ])
            ->assertRedirect(route('correspondences.index'));

        // Filter by letter_type
        $this->actingAs($user)
            ->get(route('correspondences.index', ['letter_type' => 'surat_keluar']))
            ->assertOk()
            ->assertSee('Surat balasan pengadaan farmasi')
            ->assertDontSee('Surat permohonan koordinasi IGD');

        // Update first letter with replacement file
        $oldPath = $letter->file_path;
        $newFile = UploadedFile::fake()->create('revisi-surat.pdf', 80, 'application/pdf');

        $this->actingAs($user)
            ->put(route('correspondences.update', $letter), [
                'letter_type' => 'surat_keluar',
                'letter_date' => '2026-12-21',
                'disposition_id' => $dispOut->id,
                'diklat_unit_id' => $unitB->id,
                'description' => 'Keterangan diperbarui',
                'file' => $newFile,
            ])
            ->assertRedirect(route('correspondences.index'))
            ->assertSessionHas('success');

        $letter->refresh();
        $this->assertSame('surat_keluar', $letter->letter_type);
        $this->assertSame('revisi-surat.pdf', $letter->file_name);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($letter->file_path);

        // Delete removes stored file
        $currentPath = $letter->file_path;
        $this->actingAs($user)
            ->delete(route('correspondences.destroy', $letter))
            ->assertRedirect(route('correspondences.index'))
            ->assertSessionHas('success');

        Storage::disk('public')->assertMissing($currentPath);
        $this->assertDatabaseMissing('correspondences', ['id' => $letter->id]);
    }

    public function test_correspondence_uploads_to_google_drive_surat_folder_when_configured(): void
    {
        $user = User::factory()->create();
        $disp = Disposition::create(['code' => 'TL', 'name' => 'Tindak Lanjut', 'is_active' => true]);
        $unit = DiklatUnit::create(['code' => 'LAB', 'name' => 'Laboratorium', 'is_active' => true]);

        $mockDrive = Mockery::mock(GoogleDriveService::class);
        $mockDrive->shouldReceive('isConfigured')->andReturn(true);
        $mockDrive->shouldReceive('upload')
            ->once()
            ->with(
                Mockery::type(UploadedFile::class),
                ['Surat Masuk', '2026-12-19'],
                'SURAT'
            )
            ->andReturn([
                'file_id' => 'drive_file_123',
                'web_view_link' => 'https://drive.google.com/file/d/drive_file_123/view',
                'file_name' => 'dokumen-lab.pdf',
            ]);
        $mockDrive->shouldReceive('delete')->once()->with('drive_file_123');

        $this->app->instance(GoogleDriveService::class, $mockDrive);

        $file = UploadedFile::fake()->create('dokumen-lab.pdf', 64, 'application/pdf');
        $this->actingAs($user)
            ->post(route('correspondences.store'), [
                'letter_type' => 'surat_masuk',
                'letter_date' => '2026-12-19',
                'disposition_id' => $disp->id,
                'diklat_unit_id' => $unit->id,
                'description' => 'Laporan lab bulanan',
                'file' => $file,
            ])
            ->assertRedirect(route('correspondences.index'))
            ->assertSessionHas('success');

        $letter = Correspondence::firstOrFail();
        $this->assertSame('drive_file_123', $letter->drive_file_id);
        $this->assertSame('https://drive.google.com/file/d/drive_file_123/view', $letter->drive_url);
        $this->assertNull($letter->file_path);
        $this->assertTrue($letter->is_google_drive);

        $this->actingAs($user)
            ->delete(route('correspondences.destroy', $letter))
            ->assertRedirect(route('correspondences.index'));
    }

    public function test_responsive_logbook_and_sidebar_navigation_render_properly(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('logbook.index'))
            ->assertOk()
            ->assertSee('Surat Menyurat')
            ->assertSee('Master Disposisi')
            ->assertSee('Tampilan Kalender')
            ->assertSee('Agenda Bulan Ini')
            ->assertSee('sartika_logbook_add_draft', false);
    }
}
