<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /** 仕様書の例に沿った初期カテゴリ3件。 */
    public function run(): void
    {
        foreach (['進行不能バグ', 'UI表示崩れ', 'ゲームバランス要望'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
