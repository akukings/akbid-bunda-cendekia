<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function (self $model): void {
            $source = $model->slugSource();

            if (blank($model->slug) || $model->isDirty($source)) {
                $model->slug = $model->generateUniqueSlug((string) $model->{$source});
            }
        });
    }

    protected function slugSource(): string
    {
        return 'title';
    }

    protected function generateUniqueSlug(string $value): string
    {
        $base = Str::slug($value) ?: Str::lower(Str::random(8));
        $slug = $base;
        $suffix = 2;

        while ($this->slugExists($slug)) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    protected function slugExists(string $slug): bool
    {
        return static::query()
            ->where('slug', $slug)
            ->when($this->exists, fn ($query) => $query->where('id', '!=', $this->getKey()))
            ->exists();
    }
}
