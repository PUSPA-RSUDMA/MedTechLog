<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('dispositions')) {
            Schema::create('dispositions', function (Blueprint $table): void {
                $table->id();
                $table->string('code', 30)->unique();
                $table->string('name', 150);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('correspondences')) {
            Schema::create('correspondences', function (Blueprint $table): void {
                $table->id();
                $table->string('letter_type', 20)->index(); // surat_masuk | surat_keluar
                $table->date('letter_date')->index();
                $table->foreignId('disposition_id')->constrained('dispositions')->restrictOnDelete();
                $table->foreignId('diklat_unit_id')->constrained('diklat_units')->restrictOnDelete();
                $table->text('description')->nullable();
                $table->string('file_path', 500)->nullable();
                $table->string('file_name', 255)->nullable();
                $table->string('drive_file_id', 255)->nullable();
                $table->string('drive_url', 500)->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('correspondences');
        Schema::dropIfExists('dispositions');
    }
};
