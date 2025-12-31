<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artist;

class ArtistSeeder extends Seeder
{

    public function run(): void
    {
       Artist::create([
    'name' => "Thasorn Klinnium",
    'nickname' => "Emi",
    'image' => "public/images/emi.jpg",
    'biography' => "Film merupakan seorang aktris GMMTV yang dipilih lewat acara GO AND GURL & GUY:Star Search pada tahun 2019\n yang diadakan oleh GMMTV dan Clean&Clear. \n Film juga merupakan partner dari Namtan.   .",
    'filmography' => "2023:\n- Homeschool (Maki).\n- Wednesday Club (Tam).\n- Last Twilight (Gee).\n2024:\n- My Precious (Lin).\n- Ploy Yearbook (Ploy Pandara).\n- Pluto (May Metawee). \n2025:\n- Us the Series (Pam 'Pharamee Prichakosol'), Coming Soon.\n2026:\n- Moonshadow (Chan/Luna), Coming Soon. \n - Moonshadow as support role, Coming Soon.",
    'awards' => "Seoul International Drama Awards 2025 - Outstanding Asian Star(Thailand)\n ContentAsia Awards 2025 - Favorite Actress(Viewer's Choice).\n Howe Shining Female Award 2025.",
    'birth_date' => '2000-07-14',
    'education' => 'Bachelor of Technology Degree in Medical and Science Media from School of Architecture and Design King Mongkut\'s University of Technology Thonburi',
    'nationality' => 'Thai',
    'instagram_url' => 'https://www.instagram.com/fr.racha?igsh=MWF5N2w3ZnVqb25lNQ==',
    'tiktok_url' => 'https://www.tiktok.com/@fr.racha99?_r=1&_t=ZS-92JrnltHEKw',
    'x_url' => 'https://x.com/filmracha'
]);
Artist::create([
    'name' => "Tipnaree Weerawatnodom",
    'nickname' => "Namtan",
    'image' => "public/images/namtan.jpg",
    'biography' => "Tipnaree Weerawatnodom , nicknamed Namtan, is an actor managed by GMM TV. Raised in Ayutthaya province",
    'filmography' => "2024:\n - Ploy Yearbook (Ploy Ploypang).\n - Law-less (Phrao Phraochanok Chayanit).\n - Pluto (Ai-oon/Oa-boom Ingsamug).\n2025:\n - Enigma Black Stage (Anya Tiwa-asan). \n - That Summer (Anya). \n - Girl Rules (Prim), Coming Soon. \n2026:\n - Her (Arpo), Coming Soon. \n - The Invisible Dragon (Yok), Coming Soon.",
    'awards' => "Council of Creative Artist 2020 - Outstanding Female Artist\n Zoomdara Awards 2020 - Rising Star Actress (Who Are You?)\n Y Entertain Awards 2025 - Leading Girl's Love Star of The Year (Pluto) - Princess of Girl's Love (Pluto)\n HOWE Awards 2025 - Hottest Award (Pluto).",
    'birth_date' => '1996-07-01',
    'education' =>  "Bachelor's Acting and Directing from Faculty of Fine Arts, Srinakharinwirot University.\n Master Performing Arts from Faculty of Fine Arts, Srinakharinwirot University.",
    'nationality' => 'Thai',
    'instagram_url' => 'https://www.instagram.com/namtan.tipnaree',
    'tiktok_url' => 'https://www.tiktok.com/@namtantipnaree?_r=1&_t=ZS-92JToQMMSDC',
    'x_url' => 'https://x.com/NamtanTipnaree'
]);
    }
}
