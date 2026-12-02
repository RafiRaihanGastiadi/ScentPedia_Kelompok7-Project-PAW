<?php

namespace Database\Seeders;

use App\Models\Perfume;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Data SEMENTARA untuk mencoba halaman detail parfum.
 *   Jalankan : php artisan db:seed --class=DetailParfumDemoSeeder
 *   Login    : demo1@demo.scentpedia.test  /  password
 *
 * Aman: tidak menimpa data yang sudah terisi (notes, profil, varian hanya diisi jika kosong).
 * Cara menghapusnya ada di komentar paling bawah file ini.
 */
class DetailParfumDemoSeeder extends Seeder
{
    public function run(): void
    {
        $perfumes = Perfume::orderBy('id')->take(3)->get();

        if ($perfumes->isEmpty()) {
            $this->command->warn('Tabel perfumes masih kosong. Tambahkan minimal 1 parfum dulu.');
            return;
        }

        // 1. Pengguna demo
        $names = ['Rina', 'Budi', 'Sari', 'Dimas', 'Nadia', 'Fajar', 'Putri'];
        $users = collect($names)->map(fn ($name, $i) => User::firstOrCreate(
            ['email' => 'demo' . ($i + 1) . '@demo.scentpedia.test'],
            ['name' => $name, 'password' => Hash::make('password')]
        ));

        // 2. Isi tiap parfum
        $profiles = [
            [
                'top_notes' => 'Bergamot, Jeruk Mandarin, Kapulaga',
                'middle_notes' => 'Melati, Pala, Mawar',
                'base_notes' => 'Cendana, Vanila, Amber, Kemenyan',
                'concentration' => 'Eau de Parfum', 'gender' => 'unisex', 'launch_year' => 2021,
                'perfumer' => 'A. Prameswari', 'longevity' => '8–10 jam', 'sillage' => 'Sedang–kuat',
            ],
            [
                'top_notes' => 'Daun Hijau, Lemon',
                'middle_notes' => 'Lily of the Valley, Teh Hijau',
                'base_notes' => 'Vetiver, Musk Putih',
                'concentration' => 'Eau de Toilette', 'gender' => 'wanita', 'launch_year' => 2023,
                'perfumer' => 'R. Wibisono', 'longevity' => '4–6 jam', 'sillage' => 'Ringan',
            ],
            [
                'top_notes' => 'Grapefruit, Lada Pink',
                'middle_notes' => 'Lavender, Geranium',
                'base_notes' => 'Oakmoss, Patchouli, Kayu Cedar',
                'concentration' => 'Eau de Parfum', 'gender' => 'pria', 'launch_year' => 2020,
                'perfumer' => 'D. Saputra', 'longevity' => '6–8 jam', 'sillage' => 'Sedang',
            ],
        ];

        $variantSets = [
            [['30 ml', 30, 600000, 750000], ['50 ml', 50, 900000, 1100000], ['100 ml', 100, 1250000, 1700000], ['Decant 5 ml', 5, 90000, 130000, true]],
            [['50 ml', 50, 550000, 700000], ['100 ml', 100, 850000, 1100000], ['Decant 5 ml', 5, 70000, 100000, true]],
            [['100 ml', 100, 950000, 1300000], ['Decant 10 ml', 10, 140000, 190000, true]],
        ];

        $ratingSets = [
            [5, 5, 4, 5, 4, 3, 5],
            [4, 5, 4],
            [],            // parfum ke-3 sengaja tanpa ulasan untuk menguji tampilan kosong
        ];
        $comments = [
            'Wanginya hangat dan elegan, tahan seharian di kantor ber-AC.',
            'Pembukaan segar, lalu perlahan jadi manis berkayu. Suka sekali.',
            'Projeksinya lumayan, tapi di cuaca panas agak cepat hilang.',
            'Worth it untuk harganya. Sering dapat pujian.',
            'Cocok dipakai malam hari. Decant-nya bagus untuk coba dulu.',
            'Agak terlalu manis untuk selera saya, tapi kualitasnya bagus.',
            'Repurchase! Sudah botol kedua.',
        ];

        foreach ($perfumes as $i => $perfume) {
            $p = $profiles[$i % count($profiles)];

            // Isi hanya kolom yang masih kosong
            $fill = [];
            foreach ($p as $col => $value) {
                if (empty($perfume->{$col})) {
                    $fill[$col] = $value;
                }
            }
            if ($fill) {
                $perfume->update($fill);
            }

            if ($perfume->variants()->doesntExist()) {
                foreach ($variantSets[$i % count($variantSets)] as $v) {
                    $perfume->variants()->create([
                        'label' => $v[0], 'size_ml' => $v[1],
                        'price_min' => $v[2], 'price_max' => $v[3],
                        'is_decant' => $v[4] ?? false,
                        'price_updated_at' => now()->toDateString(),
                    ]);
                }
            }

            foreach ($ratingSets[$i % count($ratingSets)] as $k => $rating) {
                Review::firstOrCreate(
                    ['perfume_id' => $perfume->id, 'user_id' => $users[$k]->id],
                    ['rating' => $rating, 'comment' => $comments[$k % count($comments)],
                     'created_at' => now()->subDays(($k + 1) * 3), 'updated_at' => now()->subDays(($k + 1) * 3)]
                );
            }
        }

        // 3. Wishlist: user demo1 menyimpan parfum pertama
        $perfumes->first()->wishlistedBy()->syncWithoutDetaching([$users[0]->id]);

        $this->command->info('Selesai. Login: demo1@demo.scentpedia.test / password');
        $this->command->info('Buka: /parfum/' . $perfumes->first()->id);
    }
}

/*
 * HAPUS DATA DEMO (jalankan di php artisan tinker):
 *
 *   \App\Models\User::where('email', 'like', '%@demo.scentpedia.test')->delete();
 *   // ulasan & wishlist milik user demo ikut terhapus (foreign key cascade)
 *
 *   \App\Models\PerfumeVariant::query()->delete();   // hanya jika semua varian memang data demo
 */