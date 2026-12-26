@extends('layouts.app')

@section('content')
    <form method="GET" action="{{ route('home') }}" class="row g-2 mb-4">
        <div class="col-12 col-md-6">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search posts">
        </div>
        <div class="col-8 col-md-4">
            <select name="category" class="form-select">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-4 col-md-2">
            <button class="btn btn-primary w-100">Search</button>
        </div>
    </form>

    <div class="row g-3">
        @forelse ($posts as $post)
            <div class="col-12 col-md-6">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="badge bg-secondary">{{ $post->category->name }}</span>
                        <h5 class="card-title mt-2">
                            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                        </h5>
                        <p class="text-muted small">By {{ $post->user->name }} · {{ $post->published_at?->format('M j, Y') }}</p>
                        <p class="card-text">{{ Str::limit($post->body, 120) }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p>No posts found.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $posts->links('pagination::bootstrap-5') }}</div>
@endsection
