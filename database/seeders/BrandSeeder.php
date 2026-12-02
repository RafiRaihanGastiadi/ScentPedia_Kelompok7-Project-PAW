<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            [
                'name' => 'Yves Saint Laurent',
                'slug' => 'yves-saint-laurent',
                'country' => 'Prancis (Paris)',
                'established_year' => 1961,
                'brand_character' => 'Edgy, Bold, High-Fashion Elegance, Sensual',
                'short_description' => 'Rumah mode mewah Prancis yang menghadirkan wewangian berani, elegan, dan ikonis.',
                'uniqueness_description' => 'Yves Saint Laurent mendobrak tradisi wewangian dengan memadukan elemen maskulin dan feminin secara berani untuk menciptakan identitas yang sensual sekaligus modern. Keunikan brand ini terletak pada kemampuannya mengemas semangat pemberontakan haute couture ke dalam racikan aroma berkelas yang menjadi standar kemewahan global.',
                'logo_path' => 'brands/yves-saint-laurent.jpe',
            ],
            [
                'name' => 'Christian Dior',
                'slug' => 'christian-dior',
                'country' => 'Prancis (Paris)',
                'established_year' => 1946,
                'brand_character' => 'Sophisticated, Timeless Luxury, Masterpiece Olfactory, Premium',
                'short_description' => 'Pelopor parfum couture dunia dengan perpaduan keanggunan klasik dan keahlian olfaktori tinggi.',
                'uniqueness_description' => 'Christian Dior memadukan seni haute couture dan keahlian olfaktori tingkat tinggi untuk menghadirkan wewangian bernilai seni tinggi yang sangat ikonis. Keunikan Dior terletak pada dedikasinya dalam menggunakan bahan-bahan eksklusif berkualitas terbaik serta konsistensi melahirkan aroma legendaris yang memimpin tren industri parfum dunia.',
                'logo_path' => 'brands/christian-dior.jpe',
            ],
            [
                'name' => 'Byredo',
                'slug' => 'byredo',
                'country' => 'Swedia (Stockholm)',
                'established_year' => 2006,
                'brand_character' => 'Niche, Artistic Minimalist, Emotive, Contemporary',
                'short_description' => 'House of niche perfume Eropa berpaham minimalis yang menerjemahkan memori menjadi wewangian.',
                'uniqueness_description' => 'Byredo berdiri sebagai rumah parfum niche modern yang mengusung estetika minimalis khas Skandinavia dengan fokus penuh pada penceritaan emosional. Keunikan brand ini berada pada kemampuannya menerjemahkan kenangan pribadi, tempat bersejarah, dan konsep abstrak menjadi aroma puitis yang sangat unik.',
                'logo_path' => 'brands/byredo.jpe',
            ],
            [
                'name' => 'Xerjoff',
                'slug' => 'xerjoff',
                'country' => 'Italia (Turin)',
                'established_year' => 2007,
                'brand_character' => 'Ultra-Niche, Royal Luxury, Artisanal Craftsmanship, Opulent',
                'short_description' => 'Brand parfum ultra-niche Italia yang menggabungkan kemewahan bahan langka dan seni kerajinan botol.',
                'uniqueness_description' => 'Xerjoff memposisikan dirinya di puncak dunia wewangian ultra-niche dengan memadukan keahlian racikan bahan-bahan terlangka di dunia dan keindahan seni kerajinan khas Italia. Keunikan Xerjoff terpancar dari setiap kemasannya yang menggunakan botol kaca flacon buatan tangan yang megah serta performa ketahanan aroma yang sangat luar biasa.',
                'logo_path' => 'brands/xerjoff.jpe',
            ],
            [
                'name' => 'Project 1945',
                'slug' => 'project-1945',
                'country' => 'Indonesia',
                'established_year' => 2021,
                'brand_character' => 'Heritage, Cultural Storytelling, Artisanal Local Niche, Earthy-Aquatic',
                'short_description' => 'Brand parfum lokal independen yang mengabadikan kekayaan alam, budaya, dan sejarah Nusantara.',
                'uniqueness_description' => 'Project 1945 hadir sebagai pionir wewangian independen lokal yang mendedikasikan setiap kreasinya untuk merekam narasi sejarah, keindahan alam, dan identitas budaya Indonesia. Keunikan brand ini terletak pada kemampuannya meracik bahan-bahan rempah lokal dan elemen alam Nusantara menjadi komposisi parfum berkualitas tinggi berstandar internasional.',
                'logo_path' => 'brands/project-1945.jpe',
            ],
            [
                'name' => 'Mykonos',
                'slug' => 'mykonos',
                'country' => 'Indonesia',
                'established_year' => 2019,
                'brand_character' => 'Trendy, Youthful, Expressive, Affordable Luxury, Diverse',
                'short_description' => 'Brand parfum lokal populer yang menghadirkan wewangian tren global yang aksesibel dan ekspresif.',
                'uniqueness_description' => 'Mykonos berkembang pesat sebagai brand wewangian lokal yang sukses mendekatkan dunia parfum berkualitas tinggi kepada generasi muda melalui inovasi aroma yang beragam dan ekspresif. Keunikan Mykonos terpancar dari keberaniannya bereksperimen dengan berbagai karakter olfaktori modern dengan kemasan yang estetik namun tetap terjangkau.',
                'logo_path' => 'brands/mykonos.jpe',
            ],
        ];

        foreach ($brands as $data) {
            Brand::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}