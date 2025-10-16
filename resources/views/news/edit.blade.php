@extends('layouts.myapp')

@section('title', 'Chỉnh sửa tin tức')

@section('content')
    <h1>Chỉnh sửa tin tức</h1>

    <form action="{{ route('news.update', $news->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Tiêu đề</label><br>
        <input type="text" name="title" value="{{ $news->title }}"><br><br>

        <label>Nội dung</label><br>
        <textarea name="content" rows="5">{{ $news->content }}</textarea><br><br>

        <button type="submit">Cập nhật</button>
    </form>
@endsection
