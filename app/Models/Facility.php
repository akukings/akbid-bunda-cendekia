<?php

namespace App\Models;

use App\Support\PublicStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    public const STATUS_READY = 'ready';

    public const STATUS_CALIBRATION = 'calibration';

    public const STATUS_MAINTENANCE = 'maintenance';

    protected $fillable = [
        'code',
        'name',
        'description',
        'status',
        'capacity',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            self::STATUS_READY => 'Siap Pakai',
            self::STATUS_CALIBRATION => 'Kalibrasi Alat',
            self::STATUS_MAINTENANCE => 'Dalam Perbaikan',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusOptions()[$this->status] ?? 'Siap Pakai';
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_READY => 'bg-success-container text-on-success-container',
            self::STATUS_CALIBRATION => 'bg-warning-container text-on-warning-container',
            default => 'bg-error-container text-on-error-container',
        };
    }

    public function getCodeLabelAttribute(): string
    {
        return filled($this->code)
            ? $this->code
            : 'FAS-'.str_pad((string) $this->id, 2, '0', STR_PAD_LEFT);
    }

    public function getImageUrlAttribute(): ?string
    {
        return PublicStorage::url($this->image);
    }

    public function hasUploadedImage(): bool
    {
        return PublicStorage::isStored($this->image);
    }
}
