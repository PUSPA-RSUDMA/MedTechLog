<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasStatus = Schema::hasColumn('diklat_tasks', 'disposition_status');
        $hasSubStatus = Schema::hasColumn('diklat_tasks', 'disposition_sub_status');

        if (! $hasStatus || ! $hasSubStatus) {
            Schema::table('diklat_tasks', function (Blueprint $table) use ($hasStatus, $hasSubStatus): void {
                if (! $hasStatus) {
                    $table->string('disposition_status', 50)->nullable()->after('event_date')->index();
                }

                if (! $hasSubStatus) {
                    $table->string('disposition_sub_status', 50)->nullable()->after('disposition_status');
                }
            });
        }
    }

    public function down(): void
    {
        $dropCols = [];
        if (Schema::hasColumn('diklat_tasks', 'disposition_status')) {
            $dropCols[] = 'disposition_status';
        }
        if (Schema::hasColumn('diklat_tasks', 'disposition_sub_status')) {
            $dropCols[] = 'disposition_sub_status';
        }

        if ($dropCols !== []) {
            Schema::table('diklat_tasks', function (Blueprint $table) use ($dropCols): void {
                $table->dropColumn($dropCols);
            });
        }
    }
};
