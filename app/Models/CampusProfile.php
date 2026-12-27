<?php

namespace App\Models;

use App\Support\PublicStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CampusProfile extends Model
{
    use HasFactory;

    public const DEFAULT_DIRECTOR_PHOTO = 'images/direktur_potret.jpg';

    public const DEFAULT_HERO_IMAGE = 'images/hero_kampus_kebidanan.jpg';

    protected $fillable = [
        'hero_badge',
        'hero_title',
        'hero_description',
        'hero_primary_label',
        'hero_secondary_label',
        'hero_image',
        'greeting',
        'greeting_label',
        'greeting_title',
        'greeting_extra',
        'director_name',
        'director_role',
        'director_photo',
        'vision',
        'vision_summary',
        'mission',
        'mission_title',
        'address',
        'phone',
        'email',
        'office_hours',
    ];

    /**
     * @return array<int, string>
     */
    public function getMissionItemsAttribute(): array
    {
        $items = preg_split('/\R/', (string) $this->mission) ?: [];

        return array_values(array_filter(array_map(fn (string $item) => trim(ltrim($item, "-• \t")), $items)));
    }

    public function getDirectorInitialsAttribute(): string
    {
        return Str::upper(Str::substr($this->director_name, 0, 1));
    }

    public function getDirectorPhotoUrlAttribute(): string
    {
        return PublicStorage::url($this->director_photo) ?? asset(self::DEFAULT_DIRECTOR_PHOTO);
    }

    public function getHeroImageUrlAttribute(): string
    {
        return PublicStorage::url($this->hero_image) ?? asset(self::DEFAULT_HERO_IMAGE);
    }

    public function hasUploadedHeroImage(): bool
    {
        return PublicStorage::isStored($this->hero_image);
    }

    public function hasUploadedDirectorPhoto(): bool
    {
        return PublicStorage::isStored($this->director_photo);
    }
}
