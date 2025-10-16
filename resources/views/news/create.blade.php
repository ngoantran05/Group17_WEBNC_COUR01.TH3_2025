@extends('layouts.myapp')

@section('title', 'Thêm tin tức')

@section('content')
    <h1>Thêm tin tức mới</h1>

    <form action="{{ route('news.store') }}" method="POST">
        @csrf
        <label>Tiêu đề:</label><br>
        <input type="text" name="title" required>
        

        
        <label>Nội dung:</label><br>
        <textarea name="content" rows="5" cols="40" required></textarea>

        <button type="submit" style="margin-top: 10px;">Lưu</button>
    </form>
@endsection

