<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tiap tabel hanya dibuat jika belum ada, jadi aman jika proyek
 * Anda sudah punya tabel reviews / wishlists sendiri.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('perfume_variants')) {
            Schema::create('perfume_variants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('perfume_id')->constrained()->cascadeOnDelete();
                $table->string('label');                              // "30 ml", "50 ml", "100 ml", "Decant 5 ml"
                $table->unsignedSmallInteger('size_ml')->nullable();
                $table->boolean('is_decant')->default(false);
                $table->unsignedInteger('price_min');                 // Rupiah
                $table->unsignedInteger('price_max');
                $table->date('price_updated_at')->nullable();
                $table->timestamps();

                $table->index('perfume_id');
            });
        }

        if (! Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('perfume_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedTinyInteger('rating');                // 1–5
                $table->text('comment')->nullable();
                $table->timestamps();

                $table->unique(['perfume_id', 'user_id']);            // satu ulasan per pengguna
            });
        }

        if (! Schema::hasTable('wishlists')) {
            Schema::create('wishlists', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('perfume_id')->constrained()->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['user_id', 'perfume_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('perfume_variants');
        // reviews & wishlists sengaja tidak di-drop: bisa jadi milik fitur lain.
    }
};
