<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('diklat_tasks', function (Blueprint $table): void {
            $table->string('disposition_status', 50)->nullable()->after('event_date')->index();
            $table->string('disposition_sub_status', 50)->nullable()->after('disposition_status');
        });
    }

    public function down(): void
    {
        Schema::table('diklat_tasks', function (Blueprint $table): void {
            $table->dropColumn(['disposition_status', 'disposition_sub_status']);
        });
    }
};
