<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'バグ報告ポータル')</title>
    <style>
        body { font-family: sans-serif; max-width: 860px; margin: 2rem auto; padding: 0 1rem; line-height: 1.7; color: #1a202c; }
        label { display: block; margin-top: 1rem; font-weight: bold; }
        input, select, textarea { width: 100%; padding: .5rem; margin-top: .25rem; box-sizing: border-box; }
        button { margin-top: 1rem; padding: .6rem 1.2rem; cursor: pointer; }
        .flash { background: #e6ffed; border: 1px solid #9ae6b4; padding: .75rem; }
        .error { color: #c53030; }
        .stats { display: flex; gap: 1rem; margin: 1rem 0; }
        .stats div { border: 1px solid #ccc; padding: .75rem 1rem; flex: 1; text-align: center; }
        .stats strong { font-size: 1.5rem; display: block; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #ccc; padding: .5rem; text-align: left; vertical-align: top; }
        nav { margin-bottom: 1rem; display: flex; gap: 1rem; flex-wrap: wrap; align-items: center; }
        .hero { background: #171923; color: #fff; padding: 1.5rem; border-radius: .5rem; }
        .hero h1 { margin: 0 0 .5rem; font-size: 1.6rem; }
        .badge { display: inline-block; border: 1px solid #ccc; border-radius: 999px; padding: 0 .6rem; font-size: .85rem; }
        form.inline { display: inline; }
        form.inline button { margin-top: 0; padding: .3rem .7rem; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('reports.index') }}">トップ（報告フォーム）</a>
        <a href="{{ route('admin.dashboard') }}">管理画面</a>
        @auth
            <span>{{ Auth::user()->name }} さんでログイン中</span>
            <form class="inline" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">ログアウト</button>
            </form>
        @else
            <a href="{{ route('login') }}">開発者ログイン</a>
        @endauth
    </nav>

    @if (session('success'))
        <p class="flash">{{ session('success') }}</p>
    @endif

    @yield('content')
</body>
</html>
