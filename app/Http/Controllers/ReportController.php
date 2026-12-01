<?php

namespace App\Http\Controllers;

use App\Mail\ReportAdminMail;
use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ReportController extends Controller
{
    /** 公開トップ画面：ゲーム紹介＋バグ報告フォーム＋新着報告 */
    public function index(): View
    {
        return view('reports.index', [
            'categories' => Category::orderBy('id')->get(),
            'recentReports' => Report::with('category')->latest()->orderByDesc('id')->take(5)->get(),
        ]);
    }

    /** 公開：バグ報告投稿フォーム（単独ページ） */
    public function create(): View
    {
        return view('reports.create', [
            'categories' => Category::orderBy('id')->get(),
        ]);
    }

    /** 報告を受け付け、バリデーション後に管理者へ自動メール通知する。 */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'player_name' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        // status は画面から受け取らない（改ざん防止）。DBデフォルト 0（未対応）。
        // $fillable に載せたカラムだけが一括登録される（マスアサインメント対策）。
        $report = Report::create($validated);
        $report->load('category');

        // 管理者へテキストメール通知（Mailpit: http://localhost:8025 で受信確認）。
        // Mailpit 未起動でも投稿自体は成功させるため、失敗時はログに残す。
        try {
            Mail::to(env('ADMIN_EMAIL', 'admin@example.com'))
                ->send(new ReportAdminMail($report));
        } catch (\Throwable $e) {
            Log::warning('ReportAdminMail の送信に失敗しました: '.$e->getMessage());
        }

        return redirect()
            ->route('reports.index')
            ->with('success', 'バグ報告を受け付けました。ご協力ありがとうございます！');
    }
}
