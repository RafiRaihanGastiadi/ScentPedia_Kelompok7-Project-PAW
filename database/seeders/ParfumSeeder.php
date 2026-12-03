<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Perfume;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ParfumSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus brand duplikat 'Dior' tanpa koleksi parfum jika ada
        Brand::where('name', 'Dior')->doesntHave('perfumes')->delete();

        $columnsInfo = DB::select('SHOW COLUMNS FROM perfumes');
        $perfumeCols = array_column($columnsInfo, 'Field');

        $perfumes = [
            [
                'brand' => 'Yves Saint Laurent',
                'name' => 'Libre Eau de Parfum Intense',
                'concentration' => 'Eau de Parfum',
                'gender' => 'Wanita',
                'occasion' => 'Malam / Acara Formal',
                'launch_year' => 2020,
                'perfumer' => 'Anne Flipo & Carlos Benaim',
                'top_notes' => 'Mandarin Orange, French Lavender, Bergamot',
                'middle_notes' => 'Lavender, Tunisian Orange Blossom, Jasmine Sambac, Orchid',
                'base_notes' => 'Madagascar Vanilla, Tonka Bean, Ambergris, Vetiver',
                'longevity' => '8-10 jam',
                'sillage' => 'Kuat',
                'description' => 'Wewangian floral amber yang berani dan elegan dengan perpaduan lavender Prancis, bunga jeruk, dan vanilla hangat.',
                'price' => 2350000,
            ],
            [
                'brand' => 'Yves Saint Laurent',
                'name' => 'Y Eau de Parfum',
                'concentration' => 'Eau de Parfum',
                'gender' => 'Pria',
                'occasion' => 'Kantor / Sehari-hari',
                'launch_year' => 2018,
                'perfumer' => 'Dominique Ropion',
                'top_notes' => 'Apple, Ginger, Bergamot',
                'middle_notes' => 'Sage, Juniper Berries, Geranium',
                'base_notes' => 'Amberwood, Tonka Bean, Cedar, Vetiver, Olibanum',
                'longevity' => '8-10 jam',
                'sillage' => 'Kuat',
                'description' => 'Aroma fougere modern yang segar di awal dengan apel dan jahe, lalu mengering menjadi kayu aromatik maskulin.',
                'price' => 2100000,
            ],
            [
                'brand' => 'Christian Dior',
                'name' => 'Sauvage Eau de Parfum',
                'concentration' => 'Eau de Parfum',
                'gender' => 'Pria',
                'occasion' => 'Versatile / Sehari-hari',
                'launch_year' => 2018,
                'perfumer' => 'Francois Demachy',
                'top_notes' => 'Calabrian Bergamot',
                'middle_notes' => 'Sichuan Pepper, Lavender, Star Anise, Nutmeg',
                'base_notes' => 'Ambroxan, Papua New Guinean Vanilla',
                'longevity' => '9-12 jam',
                'sillage' => 'Kuat',
                'description' => 'Parfum ikonik yang memadukan kesegaran bergamot tajam dengan kehangatan rempah dan vanilla.',
                'price' => 2250000,
            ],
            [
                'brand' => 'Christian Dior',
                'name' => 'Miss Dior Blooming Bouquet',
                'concentration' => 'Eau de Toilette',
                'gender' => 'Wanita',
                'occasion' => 'Siang / Kencan',
                'launch_year' => 2014,
                'perfumer' => 'Francois Demachy',
                'top_notes' => 'Sicilian Mandarin',
                'middle_notes' => 'Pink Peony, Damask Rose, Apricot, Peach',
                'base_notes' => 'White Musk',
                'longevity' => '5-7 jam',
                'sillage' => 'Sedang',
                'description' => 'Buket bunga peony dan mawar Damask yang lembut, segar, dan romantis dengan sentuhan white musk.',
                'price' => 1950000,
            ],
            [
                'brand' => 'Byredo',
                'name' => 'Blanche Eau de Parfum',
                'concentration' => 'Eau de Parfum',
                'gender' => 'Unisex',
                'occasion' => 'Kantor / Kasual',
                'launch_year' => 2009,
                'perfumer' => 'Ben Gorham',
                'top_notes' => 'Aldehydes, Rose, Pink Pepper',
                'middle_notes' => 'Peony, Violet, African Orange Flower',
                'base_notes' => 'Musk, Woodsy Notes, Sandalwood',
                'longevity' => '6-8 jam',
                'sillage' => 'Sedang',
                'description' => 'Aroma bersih minimalis menyerupai linen segar dengan sentuhan bunga putih dan kayu cendana lembut.',
                'price' => 3450000,
            ],
            [
                'brand' => 'Xerjoff',
                'name' => 'XJ 1861 Naxos',
                'concentration' => 'Eau de Parfum',
                'gender' => 'Unisex',
                'occasion' => 'Malam / Acara Spesial',
                'launch_year' => 2015,
                'perfumer' => 'Chris Maurice',
                'top_notes' => 'Lavender, Bergamot, Lemon',
                'middle_notes' => 'Honey, Cinnamon, Cashmeran, Jasmine Sambac',
                'base_notes' => 'Tobacco Leaf, Vanilla, Tonka Bean',
                'longevity' => '10-12 jam',
                'sillage' => 'Kuat',
                'description' => 'Komposisi ultra-niche mewah yang memadukan madu manis, kayu manis, dan daun tembakau yang hangat.',
                'price' => 4500000,
            ],
            [
                'brand' => 'Project 1945',
                'name' => 'Princess of Java',
                'concentration' => 'Eau de Parfum',
                'gender' => 'Wanita',
                'occasion' => 'Acara Formal / Siang',
                'launch_year' => 2022,
                'perfumer' => 'Project 1945 Perfumer',
                'top_notes' => 'Peach, Green Notes, Bitter Orange',
                'middle_notes' => 'Tuberose, Jasmine, Neroli, Orange Blossom',
                'base_notes' => 'Sandalwood, Musk, Vanilla',
                'longevity' => '7-9 jam',
                'sillage' => 'Sedang',
                'description' => 'Terinspirasi dari keanggunan putri keraton Jawa dengan dominasi bunga melati, sedap malam, dan kayu cendana.',
                'price' => 315000,
            ],
            [
                'brand' => 'Mykonos',
                'name' => 'California Signature',
                'concentration' => 'Eau de Parfum',
                'gender' => 'Unisex',
                'occasion' => 'Sehari-hari / Outdoor',
                'launch_year' => 2023,
                'perfumer' => 'Mykonos Team',
                'top_notes' => 'Mandarin Orange, Lemon, Green Tea',
                'middle_notes' => 'Lavender, Jasmine, Aquatic Notes',
                'base_notes' => 'White Musk, Cedarwood, Amber',
                'longevity' => '6-8 jam',
                'sillage' => 'Sedang',
                'description' => 'Aroma segar citrus dan teh hijau yang cerah dan modern untuk aktivitas sehari-hari.',
                'price' => 239000,
            ],
        ];

        foreach ($perfumes as $item) {
            $brand = Brand::where('name', $item['brand'])->first();
            if (!$brand) {
                continue;
            }

            $payload = [
                'brand_id' => $brand->id,
                'name' => $item['name'],
            ];

            $optionalFields = [
                'slug' => Str::slug($item['name']),
                'concentration' => $item['concentration'],
                'gender' => $item['gender'],
                'occasion' => $item['occasion'],
                'launch_year' => $item['launch_year'],
                'perfumer' => $item['perfumer'],
                'top_notes' => $item['top_notes'],
                'middle_notes' => $item['middle_notes'],
                'base_notes' => $item['base_notes'],
                'longevity' => $item['longevity'],
                'sillage' => $item['sillage'],
                'description' => $item['description'],
                'short_description' => $item['description'],
                'price' => $item['price'],
            ];

            foreach ($optionalFields as $column => $value) {
                if (in_array($column, $perfumeCols)) {
                    $payload[$column] = $value;
                }
            }

            // Pastikan tidak ada kolom NOT NULL tanpa default yang tertinggal kosong
            foreach ($columnsInfo as $col) {
                $field = $col->Field;
                if ($field === 'id' || in_array($field, ['created_at', 'updated_at'])) {
                    continue;
                }
                if ($col->Null === 'NO' && $col->Default === null && !array_key_exists($field, $payload)) {
                    $payload[$field] = preg_match('/int|decimal|float|double/i', $col->Type) ? 0 : '-';
                }
            }

            Perfume::updateOrCreate(
                ['brand_id' => $brand->id, 'name' => $item['name']],
                $payload
            );
        }
    }
}