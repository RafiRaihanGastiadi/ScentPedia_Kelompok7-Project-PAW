<?php

namespace App\Models\Concerns;

use App\Models\PerfumeVariant;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasPerfumeDetail
{
    public function variants(): HasMany
    {
        return $this->hasMany(PerfumeVariant::class)->orderBy('is_decant')->orderBy('size_ml');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** Sesuaikan nama tabel/kolom dengan tabel wishlist milik tim jika berbeda. */
    public function wishlistedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists', 'perfume_id', 'user_id')->withTimestamps();
    }

    /** Piramida aroma dari kolom teks (dipisah koma, titik koma, atau baris baru). */
    public function getPyramidAttribute(): array
    {
        $split = fn (?string $text) => array_values(array_filter(
            array_map('trim', preg_split('/[,;\n|]+/', (string) $text))
        ));

        return [
            'top'    => $split($this->top_notes),
            'middle' => $split($this->middle_notes),
            'base'   => $split($this->base_notes),
        ];
    }

    public function getBrandNameAttribute(): ?string
    {
        return $this->brand?->name;
    }

    /**
     * Jika gambar disimpan di public/ (mis. "images/x.jpg"), ganti baris asset() menjadi asset($this->image).
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return str_starts_with($this->image, 'http') ? $this->image : asset('storage/' . $this->image);
    }
}
