<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Laravel 12 Lab')</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <style>
    .container{max-width:980px;margin:24px auto;padding:0 16px}
    .alert{padding:10px;border:1px solid #f59e0b;background:#fef3c7;margin-bottom:16px}
    .error{color:#b91c1c;margin-top:4px}
    nav{background:#0b1220;color:#fff;padding:10px}
    nav a{color:#fff;margin-right:12px;text-decoration:none}
    label{display:block;margin-top:10px}
    input[type=text],textarea{width:100%;padding:6px}
    button{margin-top:12px}
  </style>
</head>
<body>
  <nav>
    <a href="{{ url('/') }}">Trang chủ</a>
    <a href="{{ route('articles.index') }}">Articles</a>
    <a href="{{ route('articles.create') }}">Tạo bài viết</a>
  </nav>

  <div class="container">
    @if(session('success'))
      <div class="alert">{{ session('success') }}</div>
    @endif
    @yield('content')
  </div>

  <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
