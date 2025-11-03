@extends('layouts.app')

@section('title','Tạo bài viết')

@section('content')
  <h1>Tạo bài viết</h1>

  <div class="alert">Lưu ý: Dữ liệu hiện chỉ mô phỏng (chưa lưu DB).</div>

  <form action="{{ route('articles.store') }}" method="post" enctype="multipart/form-data">
    @csrf

    <label for="title">Tiêu đề</label>
    <input id="title" type="text" name="title" value="{{ old('title') }}">
    @error('title') <div class="error">{{ $message }}</div> @enderror

    <label for="body">Nội dung</label>
    <textarea id="body" name="body" rows="6">{{ old('body') }}</textarea>
    @error('body') <div class="error">{{ $message }}</div> @enderror

    {{-- Mở sau khi bật upload:
    <label for="image">Ảnh minh hoạ (tuỳ chọn)</label>
    <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png">
    @error('image') <div class="error">{{ $message }}</div> @enderror
    --}}

    <button type="submit">Lưu</button>
  </form>
@endsection
