<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 子（多側）：バグ報告。category_id は外部キー制約付きで、
     * categories に存在しない ID の登録を DB 側で防ぐ。
     * status: 0 = 未対応（デフォルト）、1 = 対応済。
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained();
            $table->string('player_name');
            $table->string('title');
            $table->text('body');
            $table->unsignedTinyInteger('status')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
