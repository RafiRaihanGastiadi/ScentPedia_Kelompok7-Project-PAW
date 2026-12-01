<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $fillable = ['user_id', 'perfume_id'];

    public function perfume()
    {
        return $this->belongsTo(Perfume::class);
    }
}