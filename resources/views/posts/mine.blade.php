@extends('layouts.app')

@section('content')
    <h2>My posts</h2>
    @forelse ($posts as $post)
        <div class="card mb-2">
            <div class="card-body">
                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                <span class="badge bg-secondary">{{ $post->status }}</span>
            </div>
        </div>
    @empty
        <p>You have no posts yet.</p>
    @endforelse
    {{ $posts->links('pagination::bootstrap-5') }}
@endsection
