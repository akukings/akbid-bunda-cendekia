<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\PublicStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CommunityService extends Model
{
    use HasFactory;
    use HasUniqueSlug;

    public const STATUS_UPCOMING = 'upcoming';

    public const STATUS_ONGOING = 'ongoing';

    public const STATUS_DONE = 'done';

    protected $fillable = [
        'code',
        'title',
        'slug',
        'activity_date',
        'location',
        'latitude',
        'longitude',
        'partner',
        'person_in_charge',
        'contact_phone',
        'status',
        'category',
        'description',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $service): void {
            if (blank($service->code)) {
                $year = $service->activity_date?->year ?? now()->year;
                $service->code = static::nextCode($year);
            }
        });
    }

    public static function nextCode(?int $year = null): string
    {
        $year ??= now()->year;
        $prefix = 'PKM-'.$year.'-';
        $lastCode = static::query()
            ->where('code', 'like', $prefix.'%')
            ->orderByDesc('code')
            ->value('code');

        $next = $lastCode ? ((int) Str::afterLast($lastCode, '-')) + 1 : 1;

        return $prefix.str_pad((string) $next, 2, '0', STR_PAD_LEFT);
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            self::STATUS_UPCOMING => 'Akan Datang',
            self::STATUS_ONGOING => 'Berlangsung',
            self::STATUS_DONE => 'Selesai',
        ];
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_UPCOMING);
    }

    public function scopeDone(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DONE);
    }

    public function scopeOngoing(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ONGOING);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusOptions()[$this->status] ?? 'Akan Datang';
    }

    public function getSummaryAttribute(): string
    {
        $plain = trim(preg_replace('/\s+/', ' ', strip_tags($this->description)) ?? '');

        return Str::limit($plain, 135);
    }

    public function getWhatsappNumberAttribute(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->contact_phone) ?? '';

        if ($digits === '') {
            return null;
        }

        if (Str::startsWith($digits, '0')) {
            $digits = '62'.Str::substr($digits, 1);
        } elseif (Str::startsWith($digits, '8')) {
            $digits = '62'.$digits;
        }

        return $digits;
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        $number = $this->whatsapp_number;

        if ($number === null) {
            return null;
        }

        $message = 'Halo, saya ingin bertanya tentang kegiatan pengabdian masyarakat "'.$this->title.'".';

        return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }

    public function getImageUrlAttribute(): ?string
    {
        return PublicStorage::url($this->image);
    }

    public function hasUploadedImage(): bool
    {
        return PublicStorage::isStored($this->image);
    }

    /**
     * @return array<int, string>
     */
    public function descriptionBlocks(): array
    {
        $blocks = preg_split('/\R{2,}/', trim($this->description)) ?: [];

        return array_values(array_filter(array_map('trim', $blocks)));
    }

    /**
     * @return array<int, string>
     */
    public function descriptionPoints(): array
    {
        $points = [];

        foreach (preg_split('/\R/', $this->description) ?: [] as $line) {
            $line = trim($line);

            if (Str::startsWith($line, ['- ', '• ', '* '])) {
                $points[] = ltrim(Str::substr($line, 2));
            }
        }

        return $points;
    }

    /**
     * @return array<int, string>
     */
    public function descriptionParagraphs(): array
    {
        $paragraphs = [];

        foreach ($this->descriptionBlocks() as $block) {
            $lines = [];

            foreach (preg_split('/\R/', $block) ?: [] as $line) {
                $line = trim($line);

                if (Str::startsWith($line, ['- ', '• ', '* '])) {
                    continue;
                }

                if ($line !== '') {
                    $lines[] = $line;
                }
            }

            if ($lines !== []) {
                $paragraphs[] = implode("\n", $lines);
            }
        }

        return $paragraphs;
    }
}
