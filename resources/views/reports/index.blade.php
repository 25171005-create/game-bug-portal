@extends('layouts.portal')

@section('title', '自作ゲーム バグ報告＆テスター募集ポータル')

@section('content')
    <div class="hero">
        <h1>自作ゲーム「SkillSmash」<br>バグ報告＆テスター募集ポータル</h1>
        <p>テストプレイで見つけたバグや感想を教えてください。送信すると開発者へ自動でメール通知が届きます。テスター募集中です！</p>
    </div>

    <h2>バグ報告フォーム</h2>
    @include('reports._form')

    <p><small>※ 入力内容は Blade の &#123;&#123; &#125;&#125; で表示するため、&lt;script&gt; のような文字もそのまま文字として表示され、実行されません（XSS対策）。</small></p>

    @if (($recentReports ?? collect())->isNotEmpty())
        <h2>最近の報告（新着5件）</h2>
        <ul>
            @foreach (($recentReports ?? collect()) as $report)
                <li>
                    <span class="badge">{{ $report->category->name }}</span>
                    {{ $report->title }}
                    <small>（{{ $report->player_name }} さん / {{ $report->created_at->format('Y/m/d') }}）</small>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
