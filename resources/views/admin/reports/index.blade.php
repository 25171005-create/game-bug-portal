@extends('layouts.portal')

@section('title', '管理画面 | バグ報告ポータル')

@section('content')
    <h1>管理画面（開発者専用）</h1>
    <p>この画面はログインした開発者だけが開けます（auth ミドルウェアで保護）。</p>

    {{-- Collection集計パネル：$reports->where('status', ...)->count() で集計 --}}
    <div class="stats">
        <div>総報告件数<strong>{{ $stats['total'] }}</strong></div>
        <div>未対応<strong>{{ $stats['pending'] }}</strong></div>
        <div>対応済<strong>{{ $stats['done'] }}</strong></div>
    </div>

    @if ($reports->isEmpty())
        <p>まだ報告はありません。</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>種類</th><th>タイトル・内容</th><th>投稿者</th><th>日時</th><th>状態</th><th>操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reports as $report)
                    <tr>
                        <td>{{ $report->id }}</td>
                        <td>{{ $report->category->name }}</td>
                        <td>
                            <strong>{{ $report->title }}</strong><br>
                            {{ $report->body }}
                        </td>
                        <td>{{ $report->player_name }}</td>
                        <td>{{ $report->created_at->format('Y/m/d H:i') }}</td>
                        <td>{{ $report->isDone() ? '対応済' : '未対応' }}</td>
                        <td>
                            <form class="inline" method="POST" action="{{ route('admin.reports.update', $report) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $report->isDone() ? 0 : 1 }}">
                                <button type="submit">{{ $report->isDone() ? '未対応に戻す' : '対応済にする' }}</button>
                            </form>
                            <form class="inline" method="POST" action="{{ route('admin.reports.destroy', $report) }}" onsubmit="return confirm('この報告を削除しますか？');">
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
