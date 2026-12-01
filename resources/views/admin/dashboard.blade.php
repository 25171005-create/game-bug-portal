@extends('layouts.portal')

@section('title', '管理画面 | バグ報告ポータル')

@section('content')
    <h1>管理画面（開発者専用）</h1>
    <p>ログイン中：{{ auth()->user()->name }}（{{ auth()->user()->email }}）</p>

    {{-- Collection の where()->count() による集計パネル --}}
    <div class="stats">
        <div>総報告件数<strong>{{ $totalCount }}</strong></div>
        <div>未対応<strong>{{ $pendingCount }}</strong></div>
        <div>対応済<strong>{{ $doneCount }}</strong></div>
    </div>

    @if ($reports->isEmpty())
        <p>まだ報告はありません。</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>カテゴリ</th>
                    <th>タイトル</th>
                    <th>プレイヤー名</th>
                    <th>内容</th>
                    <th>ステータス</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reports as $report)
                    <tr>
                        <td>{{ $report->id }}</td>
                        <td>{{ $report->category->name }}</td>
                        {{-- {{ }} は自動エスケープされるため <script> も文字として表示される（XSS対策） --}}
                        <td>{{ $report->title }}</td>
                        <td>{{ $report->player_name }}</td>
                        <td>{{ $report->body }}</td>
                        <td>{{ $report->isDone() ? '対応済' : '未対応' }}</td>
                        <td>
                            {{-- 全フォームに @csrf を入れる（CSRF対策） --}}
                            <form action="{{ route('admin.reports.update', $report) }}" method="POST" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $report->isDone() ? 0 : 1 }}">
                                <button type="submit">{{ $report->isDone() ? '未対応に戻す' : '対応済にする' }}</button>
                            </form>
                            <form action="{{ route('admin.reports.destroy', $report) }}" method="POST" style="display:inline" onsubmit="return confirm('削除しますか？')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">削除</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
