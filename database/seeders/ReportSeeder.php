<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Report;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    /** デモ発表用のテストデータ3件（カテゴリは CategorySeeder 依存）。 */
    public function run(): void
    {
        $categories = Category::all()->keyBy('name');

        Report::create([
            'category_id' => $categories['進行不能バグ']->id,
            'player_name' => 'テストプレイヤーA',
            'title' => 'ドラゴン召喚中にラウンドが終わると操作できない',
            'body' => '必殺中にドラゴンを召喚した直後にラウンドが終了すると、次のラウンド開始後もキャラクターが操作できませんでした。',
            'status' => Report::STATUS_PENDING,
        ]);

        Report::create([
            'category_id' => $categories['UI表示崩れ']->id,
            'player_name' => 'テストプレイヤーB',
            'title' => '必殺発動中にゲージ表示が重なる',
            'body' => '必殺を発動すると、必殺ゲージの上に残り秒数の表示が重なって数字が読めなくなります。',
            'status' => Report::STATUS_PENDING,
        ]);

        Report::create([
            'category_id' => $categories['ゲームバランス要望']->id,
            'player_name' => 'テストプレイヤーC',
            'title' => 'リジェネの回復量が強すぎる',
            'body' => 'リジェネを重ねると回復が追いついて試合が長引きます。回復量を少し下げてもいいと感じました。',
            'status' => Report::STATUS_DONE,
        ]);
    }
}
