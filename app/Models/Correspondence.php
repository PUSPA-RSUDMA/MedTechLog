<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Correspondence extends Model
{
    use HasFactory;

    public const TYPE_INCOMING = 'surat_masuk';

    public const TYPE_OUTGOING = 'surat_keluar';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'letter_type',
        'letter_date',
        'disposition_id',
        'diklat_unit_id',
        'description',
        'file_path',
        'file_name',
        'drive_file_id',
        'drive_url',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'letter_date' => 'date',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function typeLabels(): array
    {
        return [
            self::TYPE_INCOMING => 'Surat Masuk',
            self::TYPE_OUTGOING => 'Surat Keluar',
        ];
    }

    public function disposition(): BelongsTo
    {
        return $this->belongsTo(Disposition::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(DiklatUnit::class, 'diklat_unit_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTypeLabelAttribute(): string
    {
        return self::typeLabels()[$this->letter_type] ?? ucfirst(str_replace('_', ' ', (string) $this->letter_type));
    }

    public function getTypeBadgeClassAttribute(): string
    {
        return $this->letter_type === self::TYPE_OUTGOING
            ? 'bg-sky-50 text-sky-800 border-sky-200'
            : 'bg-emerald-50 text-emerald-800 border-emerald-200';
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
}
