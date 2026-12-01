<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\DiklatTask;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DiklatReminderNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly DiklatTask $diklat,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $dateStr = $this->diklat->event_date?->format('d M Y') ?? '-';
        $unitName = $this->diklat->unit?->name ?? '-';

        return [
            'type' => 'diklat_h3',
            'title' => 'Pengingat Pelaksanaan Diklat (H-3)',
            'message' => "Diklat \"{$this->diklat->material}\" — {$this->diklat->participant_name} ({$unitName}) akan dilaksanakan 3 hari lagi ({$dateStr}).",
            'diklat_id' => $this->diklat->id,
            'url' => route('diklat.index', [], false),
        ];
    }
}
