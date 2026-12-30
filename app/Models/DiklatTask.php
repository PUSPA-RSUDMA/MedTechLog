<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class DiklatTask extends Model
{
    use HasFactory;

    public const DISPOSITION_INSTALASI_DIKLAT = 'instalasi_diklat';

    public const DISPOSITION_KORDIK = 'kordik';

    public const SUB_BENDAHARA_DIKLAT = 'bendahara_diklat';

    public const SUB_BENDAHARA_KEUANGAN = 'bendahara_keuangan';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'participant_name',
        'unit_id',
        'profession_id',
        'material',
        'event_date',
        'disposition_status',
        'disposition_sub_status',
        'reminded_h3_at',
        'file_path',
        'file_name',
        'drive_file_id',
        'drive_url',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    public static function dispositionOptions(): array
    {
        return [
            self::DISPOSITION_INSTALASI_DIKLAT => 'Instalasi Diklat',
            self::DISPOSITION_KORDIK => 'Kordik',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function subDispositionOptions(): array
    {
        return [
            self::SUB_BENDAHARA_DIKLAT => 'Bendahara Diklat',
            self::SUB_BENDAHARA_KEUANGAN => 'Bendahara Keuangan',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'reminded_h3_at' => 'datetime',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(DiklatUnit::class, 'unit_id');
    }

    public function profession(): BelongsTo
    {
        return $this->belongsTo(Profession::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getFileUrlAttribute(): ?string
    {
        if (! empty($this->drive_url)) {
            return $this->drive_url;
        }

        return $this->file_path ? Storage::url($this->file_path) : null;
    }

    public function getIsGoogleDriveAttribute(): bool
    {
        return ! empty($this->drive_file_id) || ! empty($this->drive_url);
    }

    public function getDispositionLabelAttribute(): ?string
    {
        if (empty($this->disposition_status)) {
            return null;
        }

        return self::dispositionOptions()[$this->disposition_status] ?? $this->disposition_status;
    }

    public function getSubDispositionLabelAttribute(): ?string
    {
        if ($this->disposition_status !== self::DISPOSITION_INSTALASI_DIKLAT || empty($this->disposition_sub_status)) {
            return null;
        }

        return self::subDispositionOptions()[$this->disposition_sub_status] ?? $this->disposition_sub_status;
    }
}
