{{-- バグ報告フォーム。全フォームに @csrf（CSRF対策。忘れると 419 Page Expired） --}}
@if ($errors->any())
    <ul class="error">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('reports.store') }}" method="POST">
    @csrf

    <label for="category_id">バグの種類</label>
    <select name="category_id" id="category_id" required>
        <option value="">選択してください</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <label for="player_name">プレイヤー名</label>
    <input type="text" name="player_name" id="player_name" value="{{ old('player_name') }}" required maxlength="50">

    <label for="title">タイトル</label>
    <input type="text" name="title" id="title" value="{{ old('title') }}" required maxlength="100">

    <label for="body">バグの内容・再現手順</label>
    <textarea name="body" id="body" rows="6" required maxlength="2000">{{ old('body') }}</textarea>

    <button type="submit">バグ報告を送信する</button>
</form>
