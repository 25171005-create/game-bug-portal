<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminReportController extends Controller
{
    /** 管理画面：報告一覧＋Collection集計（ルートは auth で保護済み） */
    public function index(): View
    {
        $reports = Report::with('category')->latest()->orderByDesc('id')->get();

        // Collection の where() -> count() で集計する（必須要件⑤）
        $stats = [
            'total' => $reports->count(),
            'pending' => $reports->where('status', Report::STATUS_PENDING)->count(),
            'done' => $reports->where('status', Report::STATUS_DONE)->count(),
        ];

        $stats += [
            'totalCount' => $stats['total'],
            'pendingCount' => $stats['pending'],
            'doneCount' => $stats['done'],
        ];

        return view('admin.reports.index', compact('reports', 'stats') + $stats);
    }

    /** ステータス更新（未対応 0 ⇔ 対応済 1） */
    public function updateStatus(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'integer', 'in:0,1'],
        ]);

        $report->update(['status' => $validated['status']]);

        return back()->with('success', 'ステータスを更新しました。');
    }

    /** 報告の削除 */
    public function destroy(Report $report): RedirectResponse
    {
        $report->delete();

        return back()->with('success', '報告を削除しました。');
    }
}
