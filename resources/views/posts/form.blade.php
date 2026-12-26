@extends('layouts.app')

@section('content')
    <h2>{{ $post->exists ? 'Edit post' : 'New post' }}</h2>
    <form method="POST" action="{{ $post->exists ? route('posts.update', $post) : route('posts.store') }}">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif
        <input type="text" name="title" value="{{ old('title', $post->title) }}" class="form-control mb-2" placeholder="Title" required>
        <select name="category_id" class="form-select mb-2" required>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <textarea name="body" rows="8" class="form-control mb-2" placeholder="Write your post" required>{{ old('body', $post->body) }}</textarea>
        <select name="status" class="form-select mb-3">
            <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
            <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
        </select>
        <button class="btn btn-primary">Save</button>
    </form>
@endsection
