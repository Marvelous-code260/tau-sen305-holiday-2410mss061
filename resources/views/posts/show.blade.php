@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <span class="badge bg-secondary">{{ $post->category->name }}</span>
    <h1 class="mt-2">{{ $post->title }}</h1>
    <p class="text-muted">By {{ $post->user->name }} · {{ $post->published_at?->format('M j, Y') }}</p>
    <div class="mb-4">{!! nl2br(e($post->body)) !!}</div>

    <h4>Comments ({{ $post->comments->count() }})</h4>
    @forelse ($post->comments as $comment)
        <div class="card mb-2">
            <div class="card-body">
                <strong>{{ $comment->user->name }}</strong>
                <p class="mb-0">{{ $comment->body }}</p>
            </div>
        </div>
    @empty
        <p>No comments yet.</p>
    @endforelse
@endsection
