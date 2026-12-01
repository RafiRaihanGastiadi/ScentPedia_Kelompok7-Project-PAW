<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function wishlists()
{
    return $this->hasMany(Wishlist::class);
}

public function wishlistPerfumes()
{
    return $this->belongsToMany(Perfume::class, 'wishlists')->withTimestamps();
}

// Cache per request agar katalog tidak query berulang per kartu
protected ?array $wishlistIdsCache = null;

public function wishlistIds(): array
{
    return $this->wishlistIdsCache ??= $this->wishlists()->pluck('perfume_id')->all();
}

}
