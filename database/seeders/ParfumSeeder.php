<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Perfume;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ParfumSeeder extends Seeder
{
    public function run(): void
    {
        Brand::where('name', 'Dior')->doesntHave('perfumes')->delete();

        $columnsInfo = DB::select('SHOW COLUMNS FROM perfumes');
        $perfumeCols = array_column($columnsInfo, 'Field');

        $perfumes = [
            // Yves Saint Laurent
            ['brand' => 'Yves Saint Laurent', 'name' => 'Yves Saint Laurent MYSLF Eau de Parfum', 'price_range' => 'Rp 1.800.000 - Rp 2.200.000', 'price' => 1800000, 'concentration' => 'Eau de Parfum', 'gender' => 'Pria', 'occasion' => 'Kantor / Sehari-hari', 'top_notes' => 'Calabrian Bergamot, Bergamot', 'middle_notes' => 'Tunisian Orange Blossom', 'base_notes' => 'Ambrofix, Patchouli'],
            ['brand' => 'Yves Saint Laurent', 'name' => 'YSL Y (EDP)', 'price_range' => 'Rp 2.100.000 - Rp 2.650.000 (100ml)', 'price' => 2100000, 'concentration' => 'Eau de Parfum', 'gender' => 'Pria', 'occasion' => 'Sehari-hari / Kasual', 'top_notes' => 'Apple, Ginger, Bergamot', 'middle_notes' => 'Sage, Juniper Berries, Geranium', 'base_notes' => 'Amberwood, Tonka Bean, Vanilla, Cedar'],
            ['brand' => 'Yves Saint Laurent', 'name' => 'YSL Libre EDP', 'price_range' => 'Rp 2.350.000 - Rp 2.900.000 (90ml)', 'price' => 2350000, 'concentration' => 'Eau de Parfum', 'gender' => 'Wanita', 'occasion' => 'Malam / Acara Formal', 'top_notes' => 'Lavender, Mandarin Orange, Black Currant', 'middle_notes' => 'Lavender, Orange Blossom, Jasmine', 'base_notes' => 'Madagascar Vanilla, Musk, Cedar, Ambergris'],

            // Christian Dior
            ['brand' => 'Christian Dior', 'name' => 'Dior Sauvage Elixir / Extrait', 'price_range' => 'Rp 3.100.000 - Rp 3.800.000 (60ml)', 'price' => 3100000, 'concentration' => 'Extrait de Parfum', 'gender' => 'Pria', 'occasion' => 'Malam / Acara Spesial', 'top_notes' => 'Nutmeg, Cinnamon, Cardamom, Grapefruit', 'middle_notes' => 'Lavender', 'base_notes' => 'Licorice, Sandalwood, Amber, Patchouli, Haitian Vetiver'],
            ['brand' => 'Christian Dior', 'name' => 'Dior Fahrenheit Eau de Toilette', 'price_range' => 'Rp 1.850.000 - Rp 2.400.000 (100ml)', 'price' => 1850000, 'concentration' => 'Eau de Toilette', 'gender' => 'Pria', 'occasion' => 'Malam / Formal', 'top_notes' => 'Nutmeg Flower, Lavender, Cedar, Mandarin Orange', 'middle_notes' => 'Violet Leaf, Nutmeg, Cedar, Sandalwood', 'base_notes' => 'Leather, Vetiver, Musk, Amber, Vanilla'],
            ['brand' => 'Christian Dior', 'name' => 'Dior Homme Parfum', 'price_range' => 'Rp 2.900.000 - Rp 3.600.000 (100ml)', 'price' => 2900000, 'concentration' => 'Parfum', 'gender' => 'Pria', 'occasion' => 'Acara Formal / Malam', 'top_notes' => 'Tuscan Iris, Italian Orange', 'middle_notes' => 'Leather, Rose', 'base_notes' => 'Sandalwood, Ambrette, Agarwood, Cedar'],

            // Byredo
            ['brand' => 'Byredo', 'name' => "Byredo Bal d'Afrique", 'price_range' => 'Rp 3.400.000 - Rp 4.200.000 (100ml)', 'price' => 3400000, 'concentration' => 'Eau de Parfum', 'gender' => 'Unisex', 'occasion' => 'Siang / Kantor', 'top_notes' => 'Amalfi Lemon, Tagetes, Black Currant, Bergamot', 'middle_notes' => 'Violet, Cyclamen, Jasmine', 'base_notes' => 'Vetiver, Musk, Amber, Virginia Cedar'],
            ['brand' => 'Byredo', 'name' => 'Byredo Blanche EDP', 'price_range' => 'Rp 3.300.000 - Rp 4.100.000 (100ml)', 'price' => 3300000, 'concentration' => 'Eau de Parfum', 'gender' => 'Unisex', 'occasion' => 'Kantor / Kasual', 'top_notes' => 'Aldehydes, Rose, Pink Pepper', 'middle_notes' => 'Peony, Violet, African Orange Flower', 'base_notes' => 'Musk, Woodsy Notes, Sandalwood'],
            ['brand' => 'Byredo', 'name' => 'Byredo Gypsy Water', 'price_range' => 'Rp 3.400.000 - Rp 4.200.000 (100ml)', 'price' => 3400000, 'concentration' => 'Eau de Parfum', 'gender' => 'Unisex', 'occasion' => 'Sehari-hari / Santai', 'top_notes' => 'Juniper, Lemon, Bergamot, Pepper', 'middle_notes' => 'Pine Needles, Incense, Orris Root', 'base_notes' => 'Vanilla, Sandalwood, Amber'],

            // Xerjoff
            ['brand' => 'Xerjoff', 'name' => 'Xerjoff Naxos', 'price_range' => 'Rp 3.800.000 - Rp 4.800.000 (100ml)', 'price' => 3800000, 'concentration' => 'Eau de Parfum', 'gender' => 'Unisex', 'occasion' => 'Malam / Acara Spesial', 'top_notes' => 'Lavender, Bergamot, Lemon', 'middle_notes' => 'Honey, Cinnamon, Cashmeran, Jasmine Sambac', 'base_notes' => 'Tobacco Leaf, Vanilla, Tonka Bean'],
            ['brand' => 'Xerjoff', 'name' => 'Xerjoff Erba Pura', 'price_range' => 'Rp 3.600.000 - Rp 4.600.000 (100ml)', 'price' => 3600000, 'concentration' => 'Eau de Parfum', 'gender' => 'Unisex', 'occasion' => 'Siang / Pesta', 'top_notes' => 'Sicilian Orange, Calabrian Bergamot, Sicilian Lemon', 'middle_notes' => 'Fruits', 'base_notes' => 'White Musk, Madagascar Vanilla, Amber'],
            ['brand' => 'Xerjoff', 'name' => 'Xerjoff Alexandria II', 'price_range' => 'Rp 5.200.000 - Rp 6.500.000 (100ml)', 'price' => 5200000, 'concentration' => 'Parfum', 'gender' => 'Unisex', 'occasion' => 'Acara Mewah / Malam', 'top_notes' => 'Palisander Rosewood, Lavender, Cinnamon, Apple', 'middle_notes' => 'Rose, Cedar, Lily-of-the-Valley', 'base_notes' => 'Agarwood (Oud), Sandalwood, Vanilla, Amber, Musk'],

            // Project 1945
            ['brand' => 'Project 1945', 'name' => 'Project 1945 The Great Batavia', 'price_range' => 'Rp 390.000 - Rp 450.000 (100ml)', 'price' => 390000, 'concentration' => 'Eau de Parfum', 'gender' => 'Unisex', 'occasion' => 'Kantor / Malam', 'top_notes' => 'Bergamot, Pink Pepper, Clove', 'middle_notes' => 'Rose, Incense, Nutmeg', 'base_notes' => 'Patchouli, Vanilla, Amber, Sandalwood'],
            ['brand' => 'Project 1945', 'name' => 'Project 1945 Princess of Java', 'price_range' => 'Rp 310.000 - Rp 360.000 (100ml)', 'price' => 310000, 'concentration' => 'Eau de Parfum', 'gender' => 'Wanita', 'occasion' => 'Acara Formal / Siang', 'top_notes' => 'Peach, Green Notes, Bitter Orange', 'middle_notes' => 'Tuberose, Jasmine, Neroli', 'base_notes' => 'Sandalwood, Musk, Vanilla'],
            ['brand' => 'Project 1945', 'name' => 'Project 1945 Sunset in Sumba', 'price_range' => 'Rp 320.000 - Rp 375.000 (100ml)', 'price' => 320000, 'concentration' => 'Eau de Parfum', 'gender' => 'Unisex', 'occasion' => 'Outdoor / Liburan', 'top_notes' => 'Sea Salt, Bergamot, Mandarin', 'middle_notes' => 'Driftwood, Lavender, Sage', 'base_notes' => 'Ambergris, Cedarwood, Musk'],

            // Mykonos
            ['brand' => 'Mykonos', 'name' => 'Mykonos Monaco Royale', 'price_range' => 'Rp 189.000 - Rp 249.000 (50ml - 100ml)', 'price' => 189000, 'concentration' => 'Extrait de Parfum', 'gender' => 'Unisex', 'occasion' => 'Malam / Kencan', 'top_notes' => 'Pear, Bergamot, Melon', 'middle_notes' => 'Cedarwood, Green Notes, Jasmine', 'base_notes' => 'Caramel, Vanilla, Musk, Moss'],
            ['brand' => 'Mykonos', 'name' => 'Mykonos California Signature', 'price_range' => 'Rp 195.000 - Rp 255.000 (50ml - 100ml)', 'price' => 195000, 'concentration' => 'Eau de Parfum', 'gender' => 'Unisex', 'occasion' => 'Sehari-hari / Siang', 'top_notes' => 'Mandarin Orange, Lemon, Green Tea', 'middle_notes' => 'Lavender, Jasmine, Aquatic Notes', 'base_notes' => 'White Musk, Cedarwood, Amber'],
            ['brand' => 'Mykonos', 'name' => 'Mykonos Satin Blanc', 'price_range' => 'Rp 199.000 - Rp 260.000 (50ml - 100ml)', 'price' => 199000, 'concentration' => 'Eau de Parfum', 'gender' => 'Wanita', 'occasion' => 'Kantor / Kencan', 'top_notes' => 'Bergamot, Black Pepper, Apple', 'middle_notes' => 'Jasmine, Cedarwood, Aquatic', 'base_notes' => 'Vanilla, White Musk, Tonka Bean'],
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
                'launch_year' => 2022,
                'perfumer' => $item['brand'] . ' Perfumer',
                'top_notes' => $item['top_notes'],
                'middle_notes' => $item['middle_notes'],
                'base_notes' => $item['base_notes'],
                'longevity' => '8-10 jam',
                'sillage' => 'Kuat',
                'description' => 'Wewangian ikonik dari ' . $item['brand'] . ' dengan karakter aroma yang khas dan tahan lama.',
                'short_description' => 'Wewangian ikonik dari ' . $item['brand'] . '.',
                'price' => $item['price'],
                'price_range' => $item['price_range'],
            ];

            foreach ($optionalFields as $column => $value) {
                if (in_array($column, $perfumeCols)) {
                    $payload[$column] = $value;
                }
            }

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