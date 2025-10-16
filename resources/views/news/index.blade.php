@extends('layouts.myapp')

@section('title', 'Danh sách tin tức')

@section('content')
    <h1>Danh sách tin tức</h1>
    <a href="{{ route('news.create') }}">Thêm tin tức mới</a>

    <ul>
        @foreach($news as $item)
            <li>
                <a href="{{ route('news.show', $item->id) }}">{{ $item->title }}</a>
                <a href="{{ route('news.edit', $item->id) }}">Sửa</a>
                <form action="{{ route('news.destroy', $item->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Xóa</button>
                </form>
            </li>
        @endforeach
    </ul>

    {{-- Thanh phân trang --}}
    <div class="mt-4">
        {{ $news->links() }}
    </div>
@endsection
