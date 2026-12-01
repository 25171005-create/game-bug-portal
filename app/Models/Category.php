<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** マスアサインメント対策：登録を許可するカラムだけを列挙する。 */
    protected $fillable = ['name'];

    /** 1つのカテゴリは多数の報告を持つ（1対多の「1」側）。 */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
