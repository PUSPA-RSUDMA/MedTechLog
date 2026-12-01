<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\UserRole;
use App\Models\DiklatTask;
use App\Models\User;
use App\Models\WaSetting;
use App\Notifications\DiklatReminderNotification;

class DiklatReminderService
{
    public function __construct(
        private readonly WaManagerService $waService,
    ) {}

    /**
     * Send H-3 reminders (in-app + WhatsApp) for Tugas Diklat scheduled 3 days from today.
     */
    public function sendDueReminders(): int
    {
        $h3Date = now()->addDays(3)->toDateString();

        $items = DiklatTask::query()
            ->with(['unit', 'profession'])
            ->whereDate('event_date', $h3Date)
            ->whereNull('reminded_h3_at')
            ->get();

        if ($items->isEmpty()) {
            return 0;
        }

        $admins = User::query()
            ->where('role', UserRole::Admin->value)
            ->where('is_active', true)
            ->get();

        $waSetting = WaSetting::current();
        $sent = 0;

        foreach ($items as $diklat) {
            foreach ($admins as $admin) {
                $admin->notify(new DiklatReminderNotification($diklat));
            }

            if ($waSetting->auto_remind_tasks && $waSetting->default_target_phone) {
                $dateStr = $diklat->event_date?->format('d M Y') ?? '-';
                $unitName = $diklat->unit?->name ?? '-';
                $profName = $diklat->profession?->name ?? '-';

                $msg = "*[SARTIKA — Pengingat Tugas Diklat H-3]*\n"
                    . "Materi: *{$diklat->material}*\n"
                    . "Nama: {$diklat->participant_name} ({$profName})\n"
                    . "Unit: {$unitName}\n"
                    . "Tanggal Pelaksanaan: *{$dateStr}* (3 hari lagi)";

                $this->waService->send($waSetting->default_target_phone, $msg, 'diklat_h3', $diklat->participant_name);
            }

            $diklat->update(['reminded_h3_at' => now()]);
            $sent++;
        }

        return $sent;
    }
}
