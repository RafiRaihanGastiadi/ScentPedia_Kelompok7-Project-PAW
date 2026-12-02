<?php

namespace App\Models;

use App\Models\Concerns\HasPerfumeDetail;
use Illuminate\Database\Eloquent\Model;

class Perfume extends Model
{
    use HasPerfumeDetail;

    // Cukup $guarded. Jangan tambahkan $fillable: jika $fillable terisi,
    // kolom lama (name, brand_id, dst.) tidak bisa lagi di-mass-assign.
    protected $guarded = [];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
