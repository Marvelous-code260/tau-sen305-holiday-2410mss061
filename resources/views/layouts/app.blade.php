<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TAU Blog')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #0d1020; color: #e9ebf5; }
        h1, h2, .card-title { font-family: Georgia, serif; }
        .navbar { background: #12162a; border-bottom: 1px solid #262b47; }
        .brand-dot { color: #fbbf24; }
        .hero { background: radial-gradient(circle at top right, #3b2f0b, #161a31 65%); border: 1px solid #2c3254; border-radius: 1.5rem; padding: 2.25rem 1.5rem; }
        .hero h1 span { color: #fbbf24; }
        .stat { font-size: 1.8rem; font-family: Georgia, serif; color: #fbbf24; }
        .card { background: #161a31; border: 1px solid #2c3254; border-radius: 1.2rem; }
        .post-card:hover { border-color: #fbbf24; transform: translateY(-3px); transition: .2s; }
        a { color: #fcd34d; }
        .card-title a { color: #fff; text-decoration: none; }
        .badge.bg-secondary { background: #3b2f0b !important; color: #fcd34d; }
        .btn { border-radius: 2rem; }
        .btn-primary, .btn-warning { background: #fbbf24; border-color: #fbbf24; color: #1a1405; font-weight: 600; }
        .btn-primary:hover, .btn-warning:hover { background: #f59e0b; border-color: #f59e0b; color: #1a1405; }
        .form-control, .form-select { background-color: #12162a; border-color: #2c3254; border-radius: .9rem; }
    </style>
</head>
<body>
    <nav class="navbar mb-4">
        <div class="container gap-2">
            <a class="navbar-brand fw-bold text-white" href="{{ route('home') }}">TAU Blog<span class="brand-dot">.</span></a>
            <div class="d-flex flex-wrap gap-2">
                @auth
                    <a class="btn btn-primary btn-sm" href="{{ route('posts.create') }}">New post</a>
                    <a class="btn btn-outline-light btn-sm" href="{{ route('posts.mine') }}">My posts</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @else
                    <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </nav>
    <main class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
