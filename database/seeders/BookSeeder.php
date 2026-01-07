<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book; // Bookモデルをインポート

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => '羅生門',
            'price' => 500,
            'description' => '芥川龍之介の短編小説。',
        ]);

        Book::create([
            'title' => 'こころ',
            'price' => 600,
            'description' => '夏目漱石の代表作。',
        ]);
        
    }
}