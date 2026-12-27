<?php

namespace App\Models;

use App\Models\Concerns\HasBodyContent;
use App\Models\Concerns\HasUniqueSlug;
use App\Support\PublicStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Announcement extends Model
{
    use HasBodyContent;
    use HasFactory;
    use HasUniqueSlug;

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_DRAFT = 'draft';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'body',
        'image',
        'published_at',
        'status',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            self::STATUS_PUBLISHED => 'Terbit',
            self::STATUS_DRAFT => 'Draf',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function categoryOptions(): array
    {
        return ['Penting', 'Akademik', 'Kemahasiswaan'];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusOptions()[$this->status] ?? 'Draf';
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return $this->status === self::STATUS_PUBLISHED
            ? 'bg-success-container text-on-success-container'
            : 'bg-warning-container text-on-warning-container';
    }

    public function getSummaryAttribute(): string
    {
        $plain = trim(preg_replace('/\s+/', ' ', strip_tags($this->body)) ?? '');

        return Str::limit($plain, 150);
    }

    public function getBadgeClassAttribute(): string
    {
        return Str::lower($this->category) === 'penting'
            ? 'bg-secondary-container text-on-secondary-container'
            : 'bg-primary-container text-on-primary-container';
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
