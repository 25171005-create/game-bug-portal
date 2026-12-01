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

        $samples = [
            ['進行不能バグ', 'テストプレイヤーA', 'ドラゴン召喚中にラウンドが終わると操作できない', '必殺中にドラゴンを召喚した直後にラウンドが終了すると、次のラウンド開始後もキャラクターが操作できませんでした。', Report::STATUS_PENDING],
            ['UI表示崩れ', 'テストプレイヤーB', '必殺発動中にゲージ表示が重なる', '必殺を発動すると、必殺ゲージの上に残り秒数の表示が重なって数字が読めなくなります。', Report::STATUS_PENDING],
            ['ゲームバランス要望', 'テストプレイヤーC', 'リジェネの回復量が強すぎる', 'リジェネを重ねると回復が追いついて試合が長引きます。回復量を少し下げてもいいと感じました。', Report::STATUS_DONE],
        ];

        foreach ($samples as [$categoryName, $player, $title, $body, $status]) {
            $report = Report::create([
                'category_id' => $categories[$categoryName]->id,
                'player_name' => $player,
                'title' => $title,
                'body' => $body,
            ]);

            // status は $fillable 外のため、個別代入で設定する。
            $report->status = $status;
            $report->save();
        }
    }
}
