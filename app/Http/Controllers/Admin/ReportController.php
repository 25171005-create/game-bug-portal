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

    /** 報告一覧ページ（集計はダッシュボードと同じ Collection 集計）。 */
    public function list(): View
    {
        $reports = Report::with('category')->latest()->orderByDesc('id')->get();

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

    /** ステータスを未対応（0）⇄ 対応済（1）で更新する。 */
    public function update(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'integer', 'in:0,1'],
        ]);

        // status は $fillable に含めていないため、一括代入ではなく個別に代入する。
        $report->status = $validated['status'];
        $report->save();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'ステータスを更新しました。');
    }

    /** ステータス更新（/status 専用ルート用。処理は update と同じ）。 */
    public function updateStatus(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'integer', 'in:0,1'],
        ]);

        $report->status = $validated['status'];
        $report->save();

        return back()->with('success', 'ステータスを更新しました。');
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
