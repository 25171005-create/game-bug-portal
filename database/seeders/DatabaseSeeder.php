<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 管理者（開発者）アカウント
        // メール: admin@example.com / パスワード: password
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => '開発者（管理者）',
                'password' => Hash::make('password'),
            ]
        );

        $names = ['進行不能バグ', 'UI表示崩れ', 'ゲームバランス要望', 'クラッシュ・フリーズ', 'その他・感想'];
        $categories = collect($names)->map(
            fn (string $name) => Category::updateOrCreate(['name' => $name])
        );

        $samples = [
            ['進行不能バグ', 'テストプレイヤーA', 'ドラゴン召喚中にラウンドが終わると操作できない', '必殺中にドラゴンを召喚した直後にラウンドが終了すると、次のラウンド開始後もキャラクターが操作できませんでした。', 0],
            ['UI表示崩れ', 'テストプレイヤーB', '必殺発動中にゲージ表示が重なる', '必殺を発動すると、必殺ゲージの上に残り秒数の表示が重なって数字が読めなくなります。', 0],
            ['ゲームバランス要望', 'テストプレイヤーC', 'リジェネの回復量が強すぎる', 'リジェネを重ねると回復が追いついて試合が長引きます。回復量を少し下げてもいいと感じました。', 1],
        ];

        foreach ($samples as [$categoryName, $player, $title, $body, $status]) {
            $report = Report::updateOrCreate(
                ['title' => $title],
                [
                    'category_id' => $categories->firstWhere('name', $categoryName)->id,
                    'player_name' => $player,
                    'body' => $body,
                ]
            );

            // status は $fillable 外のため、個別代入で設定する。
            $report->status = $status;
            $report->save();
        }
    }
}
