<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Berita;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $berita = [
            [
                'title' => 'BTS Proof Album Release',
                'content' => 'BTS merilis album antologi bertajuk Proof yang merangkum perjalanan karir mereka selama 9 tahun terakhir dengan lagu utama Yet To Come.',
                'image' => 'BTS.jpg',
            ],
            [
                'title' => 'TXT World Tour 2026',
                'content' => 'Tomorrow X Together resmi mengumumkan jadwal tur dunia mereka yang akan dimulai dari Seoul dan mencakup beberapa kota besar di Asia.',
                'image' => 'TXT.jpg',
            ],
            [
                'title' => 'ENHYPEN Comeback Dark Blood',
                'content' => 'ENHYPEN kembali memukau penggemar dengan konsep vampir yang kuat dalam album terbaru mereka Dark Blood yang memuncaki tangga lagu.',
                'image' => 'enhypen.jpg',
            ],
            [
                'title' => 'NewJeans Global Ambassador',
                'content' => 'Grup pendatang baru NewJeans resmi ditunjuk sebagai duta global untuk brand mewah ternama berkat pengaruh mereka yang luar biasa.',
                'image' => 'newjeans.jpg',
            ],
            [
                'title' => 'LE SSERAFIM Unforgiven Success',
                'content' => 'LE SSERAFIM berhasil meraih kemenangan beruntun di acara musik mingguan dengan lagu hit terbaru mereka yang bertajuk Unforgiven.',
                'image' => 'lesserafim.jpg',
            ],
            [
                'title' => 'SEVENTEEN FML Record',
                'content' => 'SEVENTEEN mencetak sejarah dengan angka pre-order album FML yang mencapai jutaan keping, menjadikannya salah satu grup tersukses saat ini.',
                'image' => 'seventeen.jpg',
            ],
        ];

        foreach ($berita as $item) {
            Berita::create([
                'title' => $item['title'],
                'slug' => Str::slug($item['title']),
                'content' => $item['content'],
                'image' => $item['image'],
                'category_id' => 1,
                'user_id' => 1,
            ]);
        }
    }
}
