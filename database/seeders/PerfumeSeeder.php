<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use App\Models\Perfume;

class PerfumeSeeder extends Seeder
{
    public function run(): void
    {
        $brandNames = [
            'Yves Saint Laurent',
            'Christian Dior',
            'Byredo',
            'Xerjoff',
            'Project 1945',
            'Mykonos',
        ];

        $brands = [];
        foreach ($brandNames as $name) {
            $brands[$name] = Brand::firstOrCreate(['name' => $name]);
        }

        $perfumesData = [
            [
                'brand_id' => $brands['Yves Saint Laurent']->id,
                'name' => 'Yves Saint Laurent MYSLF Eau de Parfum',
                'description' => 'Wewangian woody floral bernuansa segar dan hangat.',
                'top_notes' => 'Calabrian Bergamot',
                'middle_notes' => 'Orange Blossom',
                'base_notes' => 'Ambrofix, Patchouli',
                'occasion' => 'Daily Wear, Date Night',
                'price_range' => 'Rp 1.800.000 - Rp 2.200.000',
                'image' => 'uploads/perfumes/1795322887.jpg',
            ],
            [
                'brand_id' => $brands['Yves Saint Laurent']->id,
                'name' => 'YSL Y (EDP)',
                'description' => 'Aroma fresh, aromatic, dan woody modern yang memadukan kesegaran citrus dengan sentuhan sage serta kayu manis maskulin. Cocok sebagai signature scent cowok yang percaya diri.',
                'top_notes' => 'Apple, Ginger, Bergamot',
                'middle_notes' => 'Sage, Juniper Berries, Geranium',
                'base_notes' => 'Amberwood, Tonka Bean, Cedar, Vetiver, Olibanum',
                'occasion' => 'Daily Wear, Work/Office, Semi-Formal, Casual Hangout',
                'price_range' => 'Rp 2.100.000 - Rp 2.650.000 (100ml)',
                'image' => 'uploads/perfumes/ysl-y.jpe',
            ],
            [
                'brand_id' => $brands['Yves Saint Laurent']->id,
                'name' => 'YSL Libre EDP',
                'description' => 'Parfum wanita floral-fougere ikonik yang menggabungkan keharuman Lavender dari Prancis dengan Orange Blossom khas Maroko. Memberikan kesan maskulin-feminin yang berani, elegan, dan mewah.',
                'top_notes' => 'Lavender, Mandarin Orange, Blackcurrant, Petitgrain',
                'middle_notes' => 'Lavender, Orange Blossom, Jasmine',
                'base_notes' => 'Madagascar Vanilla, Musk, Cedar, Ambergris',
                'occasion' => 'Formal Event, Evening Party, Date Night, Professional Office',
                'price_range' => 'Rp 2.350.000 - Rp 2.900.000 (90ml)',
                'image' => 'uploads/perfumes/ysl-libre.jpe',
            ],

            [
                'brand_id' => $brands['Christian Dior']->id,
                'name' => 'Dior Sauvage Elixir / Extrait',
                'description' => 'Versi paling pekat dan intens dari lini Sauvage. Mengombinasikan rempah hangat yang kaya dengan lavender khas dan kayu beraroma manis-liquor yang sangat pekat dan tahan lama.',
                'top_notes' => 'Cinnamon, Nutmeg, Cardamom, Grapefruit',
                'middle_notes' => 'Lavender',
                'base_notes' => 'Licorice, Sandalwood, Amber, Patchouli, Haitian Vetiver',
                'occasion' => 'Special Evening Events, Formal Night, Night Out, Winter/Cold Weather',
                'price_range' => 'Rp 3.100.000 - Rp 3.800.000 (60ml)',
                'image' => 'uploads/perfumes/dior-sauvage-elixir.jpe',
            ],
            [
                'brand_id' => $brands['Christian Dior']->id,
                'name' => 'Dior Fahrenheit Eau de Toilette',
                'description' => 'Parfum legendaris berkarakter woody-leather yang unik dengan sentuhan aroma violet leaf dan petrol-like opening yang sangat ikonis, maskulin, dan bertenaga.',
                'top_notes' => 'Nutmeg Flower, Lavender, Cedar, Chamomile, Mandarin Orange, Hawthorn, Bergamot, Lemon',
                'middle_notes' => 'Violet Leaf, Nutmeg, Cedar, Sandalwood, Honeysuckle, Carnation, Jasmine, Lily-of-the-Valley',
                'base_notes' => 'Leather, Vetiver, Musk, Amber, Patchouli, Tonka Bean',
                'occasion' => 'Night Out, Casual Cold Weather, Outdoor, Signature Classic Wear',
                'price_range' => 'Rp 1.850.000 - Rp 2.400.000 (100ml)',
                'image' => 'uploads/perfumes/dior-fahrenheit.jpe',
            ],
            [
                'brand_id' => $brands['Christian Dior']->id,
                'name' => 'Dior Homme Parfum',
                'description' => 'Salah satu parfum iris pria terbaik dunia. Berkarakter powdery, leathery, dan woody yang sangat kaya, dalam, serta berkesan ultra-mewah dan magis.',
                'top_notes' => 'Tuscan Iris, Italian Orange',
                'middle_notes' => 'Leather, Rose',
                'base_notes' => 'Sandalwood, Ambrette (Musk Mallow), Agarwood (Oud), Cedar',
                'occasion' => 'Black Tie Events, Formal Gala, Romantic Evening, Cold Weather',
                'price_range' => 'Rp 2.900.000 - Rp 3.600.000 (100ml)',
                'image' => 'uploads/perfumes/dior-homme-parfum.jpe',
            ],

            [
                'brand_id' => $brands['Byredo']->id,
                'name' => "Byredo Bal d'Afrique",
                'description' => 'Surat cinta Byredo untuk kebudayaan Afrika 1920-an di Paris. Aroma warm vetiver berpadu dengan marigold dan citrus yang lembut, cerah, manis, serta sangat romantis.',
                'top_notes' => 'African Marigold, Bergamot, Bucchu, Lemon, Neroli',
                'middle_notes' => 'Cyclamen, Jasmine, Violet',
                'base_notes' => 'Black Amber, Moroccan Cedarwood, Musk, Vetiver',
                'occasion' => 'Daily Casual, Spring/Summer Wear, Brunch, Office Clean Scent',
                'price_range' => 'Rp 3.400.000 - Rp 4.200.000 (100ml)',
                'image' => 'uploads/perfumes/byredo-bal-dafrique.jpe',
            ],
            [
                'brand_id' => $brands['Byredo']->id,
                'name' => 'Byredo Mojave Ghost',
                'description' => 'Terinspirasi dari bunga langka di gurun Mojave. Mengombinasikan kesegaran buah nesberry (sapodilla) dengan sentuhan floral violet dan kayu cendana yang ethereal dan subtle.',
                'top_notes' => 'Sapodilla (Nesberry), Ambrette (Musk Mallow)',
                'middle_notes' => 'Magnolia, Violet, Sandalwood',
                'base_notes' => 'Ambergris, Cedarwood',
                'occasion' => 'Daily Signature, Work/Office, Versatile Casual, Warm Weather',
                'price_range' => 'Rp 3.400.000 - Rp 4.200.000 (100ml)',
                'image' => 'uploads/perfumes/byredo-mojave-ghost.jpe',
            ],
            [
                'brand_id' => $brands['Byredo']->id,
                'name' => 'Byredo Blanche',
                'description' => 'Representasi aroma sprei putih bersih yang baru dicuci. Mengusung karakter aldehydic, soapy, floral, dan musky yang sangat bersih, murni, dan menenangkan.',
                'top_notes' => 'Aldehydes, Rose, Pink Pepper',
                'middle_notes' => 'Peony, Violet, African Orange Flower',
                'base_notes' => 'Musk, Woody Notes, Sandalwood',
                'occasion' => 'Daywear, Post-Shower Refresh, Relaxing/Lounging, Clean Minimalist Office',
                'price_range' => 'Rp 3.400.000 - Rp 4.200.000 (100ml)',
                'image' => 'uploads/perfumes/byredo-blanche.jpe',
            ],

            [
                'brand_id' => $brands['Xerjoff']->id,
                'name' => 'Xerjoff Torino 21',
                'description' => 'Dibuat untuk merayakan ATP Tennis Finals di Turin. Aroma citrus-aromatic yang sangat menyegarkan dengan dominasi mint, basil, dan lemon yang energetic dan uplifting.',
                'top_notes' => 'Mint, Lemon, Basil, Thyme',
                'middle_notes' => 'Blackcurrant, Rosemary, Lavender, Jasmine',
                'base_notes' => 'Verbena, Musk',
                'occasion' => 'Sports/Outdoor, Hot Summer Days, Casual Day Out, Active Wear',
                'price_range' => 'Rp 3.200.000 - Rp 4.100.000 (50ml)',
                'image' => 'uploads/perfumes/xerjoff-torino-21.jpe',
            ],
            [
                'brand_id' => $brands['Xerjoff']->id,
                'name' => 'Xerjoff Naxos',
                'description' => 'Mahakarya gourmand-oriental yang merayakan keindahan pulau Sicilia. Memadukan kehangatan tembakau, madu manisan, dan lavender yang manis, kaya, serta tahan lama.',
                'top_notes' => 'Lavender, Bergamot, Lemon',
                'middle_notes' => 'Honey, Cinnamon, Cashmeran, Jasmine Sambac',
                'base_notes' => 'Tobacco Leaf, Tonka Bean, Vanilla',
                'occasion' => 'Evening Wear, Special Celebrations, Cold Seasons, Formal Gathering',
                'price_range' => 'Rp 3.800.000 - Rp 4.800.000 (100ml)',
                'image' => 'uploads/perfumes/xerjoff-naxos.jpe',
            ],
            [
                'brand_id' => $brands['Xerjoff']->id,
                'name' => 'Xerjoff Erba Pura',
                'description' => 'Aroma fruity-amber yang sangat populer dengan projeksi dan longevitas luar biasa. Dipenuhi kombinasi citrus Mediterania dan buah-buahan manis di atas basis amber-musk.',
                'top_notes' => 'Sicilian Orange, Calabrian Bergamot, Sicilian Lemon',
                'middle_notes' => 'Fruity Notes',
                'base_notes' => 'White Musk, Madagascar Vanilla, Amber',
                'occasion' => 'Parties, Summer Night Out, Vacation, High-Impact Statement Wear',
                'price_range' => 'Rp 3.600.000 - Rp 4.600.000 (100ml)',
                'image' => 'uploads/perfumes/xerjoff-erba-pura.jpe',
            ],

            [
                'brand_id' => $brands['Project 1945']->id,
                'name' => 'Project 1945 Trails of Bromo',
                'description' => 'Terinspirasi dari kesejukan dan keagungan Gunung Bromo. Menghadirkan wewangian woody-spicy dengan nuansa dingin pegunungan, pine, tanah basah, dan rempah hangat khas Nusantara.',
                'top_notes' => 'Bergamot, Pine, Eucalyptus',
                'middle_notes' => 'Nutmeg, Lavender, Cinnamon',
                'base_notes' => 'Cedarwood, Patchouli, Vetiver, Amber',
                'occasion' => 'Outdoor Travel, Cool Weather, Casual Afternoon/Evening',
                'price_range' => 'Rp 390.000 - Rp 450.000 (100ml)',
                'image' => 'uploads/perfumes/project1945-trailsofbromo.jpe',
            ],
            [
                'brand_id' => $brands['Project 1945']->id,
                'name' => 'Project 1945 Waters of Maluku',
                'description' => 'Menangkap keindahan perairan dan kekayaan rempah Kepulauan Maluku. Menampilkan aroma aquatic segar yang dipadukan dengan cengkeh, pala, dan kayu berharga.',
                'top_notes' => 'Sea Salt, Marine Notes, Grapefruit',
                'middle_notes' => 'Clove (Cengkeh), Nutmeg (Pala), Water Lily',
                'base_notes' => 'Sandalwood, Musk, Ambergris',
                'occasion' => 'Daily Summer Wear, Daytime Office, Beach Vacation, Tropical Outdoor',
                'price_range' => 'Rp 420.000 - Rp 490.000 (100ml)',
                'image' => 'uploads/perfumes/project1945-watersofmaluku.jpe',
            ],
            [
                'brand_id' => $brands['Project 1945']->id,
                'name' => 'Project 1945 The Great Batavia',
                'description' => 'Menggambarkan kejayaan dan nostalgia kota Jakarta / Batavia tempo dulu. Aroma amber-gourmand dan leather yang hangat, manis, bertabur rempah elegan dan nuansa kayu berkelas.',
                'top_notes' => 'Mandarin Orange, Cardamom, Black Pepper',
                'middle_notes' => 'Coffee, Jasmine, Cinnamon',
                'base_notes' => 'Vanilla, Leather, Tobacco, Tonka Bean',
                'occasion' => 'Formal Evening, Dinner Date, Executive Meeting, Night Events',
                'price_range' => 'Rp 390.000 - Rp 450.000 (100ml)',
                'image' => 'uploads/perfumes/project1945-thegreatbatavia.jpe',
            ],

            [
                'brand_id' => $brands['Mykonos']->id,
                'name' => 'Mykonos Inception',
                'description' => 'Parfum lokal berkarakter aquatic-fresh & aromatic yang memberikan energi kesegaran instan bak hembusan angin laut dan citrus yang bersih menyejukkan.',
                'top_notes' => 'Bergamot, Grapefruit, Sea Salt',
                'middle_notes' => 'Sage, Rosemary, Geranium',
                'base_notes' => 'Amberwood, Cedar, White Musk',
                'occasion' => 'Daily Campus/Work, Gym/Sports, Casual Hangout, Hot Weather',
                'price_range' => 'Rp 179.000 - Rp 239.000 (50ml - 100ml)',
                'image' => 'uploads/perfumes/mykonos-inception.jpe',
            ],
            [
                'brand_id' => $brands['Mykonos']->id,
                'name' => 'Mykonos Monaco Royale',
                'description' => 'Aroma mewah berkelas yang menggabungkan kesegaran buah-buahan dengan kehangatan gourmand manis dan floral mewah khas tempat peristirahatan para bangsawan di Monaco.',
                'top_notes' => 'Red Berries, Bergamot, Peach',
                'middle_notes' => 'Rose, Jasmine, Caramel',
                'base_notes' => 'Vanilla, Amber, Musk, Sandalwood',
                'occasion' => 'Night Party, Formal Gathering, Special Dinner, Evening Out',
                'price_range' => 'Rp 189.000 - Rp 249.000 (50ml - 100ml)',
                'image' => 'uploads/perfumes/mykonos-monaco-royale.jpe',
            ],
            [
                'brand_id' => $brands['Mykonos']->id,
                'name' => 'Mykonos Slow Living',
                'description' => 'Aroma santai yang menenangkan dengan sentuhan green tea, floral lembut, dan powdery-musk. Dirancang untuk menghadirkan ketenangan jiwa dan ritme hidup yang rileks.',
                'top_notes' => 'Bergamot, Green Tea, Pear',
                'middle_notes' => 'Lily of the Valley, Freesia, Iris',
                'base_notes' => 'White Musk, Soft Cedar, Cashmere Wood',
                'occasion' => 'Relaxing Day at Home, Casual Coffee Date, Daily Work, Spring Wear',
                'price_range' => 'Rp 179.000 - Rp 229.000 (50ml - 100ml)',
                'image' => 'uploads/perfumes/mykonos-slow-living.jpe',
            ],
        ];

        foreach ($perfumesData as $p) {
            Perfume::updateOrCreate(['name' => $p['name']], $p);
        }
    }
}