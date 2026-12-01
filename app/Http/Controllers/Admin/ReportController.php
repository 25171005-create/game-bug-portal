<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * 管理画面トップ：集計パネル＋報告一覧。
     * Collection の where()->count() で件数を集計する
     *（count() は Collection ではなく数値 int を返す）。
     */
    public function index(): View
    {
        $reports = Report::with('category')->latest()->orderByDesc('id')->get();

        return view('admin.dashboard', [
            'reports' => $reports,
            'stats' => [
                'total' => $reports->count(),
                'pending' => $reports->where('status', Report::STATUS_PENDING)->count(),
                'done' => $reports->where('status', Report::STATUS_DONE)->count(),
            ],
            'totalCount' => $reports->count(),
            'pendingCount' => $reports->where('status', Report::STATUS_PENDING)->count(),
            'doneCount' => $reports->where('status', Report::STATUS_DONE)->count(),
        ]);
    }

    /** ステータスを未対応（0）⇄ 対応済（1）で更新する。 */
    public function update(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'integer', 'in:0,1'],
        ]);

        $report->update($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'ステータスを更新しました。');
    }

    /** 報告を削除する。 */
    public function destroy(Report $report): RedirectResponse
    {
        $report->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', '報告を削除しました。');
    }
}
