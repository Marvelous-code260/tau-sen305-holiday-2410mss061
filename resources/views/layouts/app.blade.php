<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TAU Blog')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f4fb; color: #1f2340; }
        .navbar, .hero { background: linear-gradient(135deg, #4338ca, #7c3aed); }
        .hero { color: #fff; border-radius: 1rem; padding: 1.75rem 1.25rem; }
        .card { border: 0; border-radius: 1rem; box-shadow: 0 4px 14px rgba(49, 46, 129, .10); }
        .card-title a { color: #312e81; text-decoration: none; }
        .badge.bg-secondary { background: #ede9fe !important; color: #5b21b6; }
        .btn, .form-control, .form-select { border-radius: .7rem; }
        .btn-primary { background: #4f46e5; border-color: #4f46e5; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark mb-4">
        <div class="container gap-2">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">TAU Blog</a>
            <div class="d-flex flex-wrap gap-2">
                @auth
                    <a class="btn btn-light btn-sm" href="{{ route('posts.create') }}">New post</a>
                    <a class="btn btn-outline-light btn-sm" href="{{ route('posts.mine') }}">My posts</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @else
                    <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-light btn-sm" href="{{ route('register') }}">Register</a>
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
        @if (request()->routeIs('home'))
            <div class="hero mb-4">
                <h1 class="h3 fw-bold">Stories from campus</h1>
                <p class="mb-0">Read, search and join the conversation.</p>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
