<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('diklat_tasks', 'reminded_h3_at')) {
            Schema::table('diklat_tasks', function (Blueprint $table): void {
                $table->timestamp('reminded_h3_at')->nullable()->after('event_date');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('diklat_tasks', 'reminded_h3_at')) {
            Schema::table('diklat_tasks', function (Blueprint $table): void {
                $table->dropColumn('reminded_h3_at');
            });
        }
    }
};
