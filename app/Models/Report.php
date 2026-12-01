<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    public const STATUS_PENDING = 0; // 未対応
    public const STATUS_DONE = 1;    // 対応済

    /**
     * マスアサインメント対策：登録を許可するカラムだけを列挙する。
     * status はあえて含めない。投稿時に紛れ込ませても登録されず（デフォルト0）、
     * 管理画面での変更も $report->status = ... の個別代入でのみ行う。
     */
    protected $fillable = [
        'category_id',
        'player_name',
        'title',
        'body',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'integer',
        ];
    }

    /** 1件の報告は1つのカテゴリに属する（1対多の「多」側）。 */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function isDone(): bool
    {
        return $this->status === self::STATUS_DONE;
    }
}
