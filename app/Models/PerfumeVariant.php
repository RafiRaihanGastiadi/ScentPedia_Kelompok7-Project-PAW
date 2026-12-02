<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerfumeVariant extends Model
{
    protected $fillable = ['perfume_id', 'label', 'size_ml', 'is_decant', 'price_min', 'price_max', 'price_updated_at'];

    protected $casts = ['is_decant' => 'boolean', 'price_updated_at' => 'date'];

    public function perfume(): BelongsTo
    {
        return $this->belongsTo(Perfume::class);
    }

    public function getPriceAverageAttribute(): int
    {
        return (int) round(($this->price_min + $this->price_max) / 2);
    }

    /** Estimasi harga per ml (rata-rata), null jika ukuran tidak diketahui. */
    public function getPricePerMlAttribute(): ?int
    {
        return $this->size_ml ? (int) round($this->price_average / $this->size_ml) : null;
    }
}
