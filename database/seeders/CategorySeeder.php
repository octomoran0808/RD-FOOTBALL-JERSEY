<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Club Jersey',
                'description' => 'Koleksi jersey resmi klub-klub top Eropa dan dunia.',
            ],
            [
                'name' => 'National Team Jersey',
                'description' => 'Jersey resmi tim nasional peserta Piala Dunia, Euro, Copa America, dan Asia.',
            ],
            [
                'name' => 'Home Jersey',
                'description' => 'Jersey kandang dengan warna kebesaran utama klub maupun tim nasional.',
            ],
            [
                'name' => 'Away Jersey',
                'description' => 'Jersey tandang dengan desain modern untuk laga away.',
            ],
            [
                'name' => 'Third Jersey',
                'description' => 'Jersey ketiga edisi khusus dengan warna alternatif eksklusif.',
            ],
            [
                'name' => 'Retro Jersey',
                'description' => 'Jersey klasik legendaris dari musim bersejarah.',
            ],
            [
                'name' => 'Custom Jersey',
                'description' => 'Jersey pilihan yang mendukung penambahan nama dan nomor punggung kustom.',
            ],
        ];

        foreach ($categories as $item) {
            Category::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
