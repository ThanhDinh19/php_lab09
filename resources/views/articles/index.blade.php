@extends('layouts.app')
@section('title','Danh sách bài viết')

@section('content')
  <h1>Danh sách bài viết</h1>
  <ul>
    @forelse($articles as $a)
      <li>
        <a href="{{ route('articles.show',$a) }}">{{ $a->title }}</a>
        <small> — {{ $a->created_at->format('d/m/Y H:i') }}</small>
      </li>
    @empty
      <li>Chưa có bài viết.</li>
    @endforelse
  </ul>
  {{ $articles->links() }}
@endsection
