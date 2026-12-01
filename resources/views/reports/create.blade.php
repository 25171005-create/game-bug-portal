@extends('layouts.portal')

@section('title', 'バグ報告フォーム')

@section('content')
    <h1>バグ報告フォーム</h1>
    <p>見つけたバグの内容と、できれば再現手順（どんな操作で起きたか）を書いてください。</p>
    @include('reports._form')
@endsection
