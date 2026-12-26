@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <span class="badge bg-secondary">{{ $post->category->name }}</span>
    <h1 class="mt-2">{{ $post->title }}</h1>
    <p class="text-muted">By {{ $post->user->name }} · {{ $post->published_at?->format('M j, Y') ?? 'Draft' }}</p>
    <div class="mb-3">{!! nl2br(e($post->body)) !!}</div>

    @can('update', $post)
        <div class="d-flex gap-2 mb-4">
            <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning btn-sm">Edit</a>
            <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </div>
    @endcan

    <h4>Comments ({{ $post->comments->count() }})</h4>
    @auth
        @if ($post->status === 'published')
            <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-3">
                @csrf
                <textarea name="body" class="form-control mb-2" placeholder="Write a comment" required></textarea>
                <button class="btn btn-primary btn-sm">Post comment</button>
            </form>
        @endif
    @endauth
    @forelse ($post->comments as $comment)
        <div class="card mb-2">
            <div class="card-body">
                <strong>{{ $comment->user->name }}</strong>
                <p class="mb-1">{{ $comment->body }}</p>
                @can('delete', $comment)
                    <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-link btn-sm text-danger p-0">Delete</button>
                    </form>
                @endcan
            </div>
        </div>
    @empty
        <p>No comments yet.</p>
    @endforelse
@endsection
