新しい報告が届きました

開発者様

バグ報告ポータルに新しい報告が投稿されました。

■ バグの種類：{{ $report->category->name?? '未分類'}}
■ プレイヤー名：{{ $report->player_name}}
■ タイトル：{{ $report->title}}
■ 投稿日時：{{ $report->created_at}}

■ 内容・再現手順
{{ $report->body}}

管理画面からステータスの更新ができます。
