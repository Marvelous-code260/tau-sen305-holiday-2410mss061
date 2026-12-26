<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:100',
        ]);

        $posts = Post::published()
            ->with('user', 'category')
            ->when($filters['category'] ?? null, function ($query, $slug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
            })
            ->when($filters['search'] ?? null, function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $q->where('title', 'like', "%{$term}%")
                        ->orWhere('body', 'like', "%{$term}%");
                });
            })
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('posts.index', compact('posts', 'categories'));
    }

    public function show(Post $post)
    {
        abort_unless($post->status === 'published' || auth()->id() === $post->user_id, 404);

        $post->load('user', 'category', 'comments.user');

        return view('posts.show', compact('post'));
    }

    public function mine(Request $request)
    {
        $posts = $request->user()->posts()->latest()->paginate(10);

        return view('posts.mine', compact('posts'));
    }

    public function create()
    {
        $post = new Post;
        $categories = Category::orderBy('name')->get();

        return view('posts.form', compact('post', 'categories'));
    }

    public function store(PostRequest $request)
    {
        $post = $request->user()->posts()->create($request->validated());

        return redirect()->route('posts.show', $post)->with('success', 'Post created.');
    }

    public function edit(Post $post)
    {
        Gate::authorize('update', $post);
        $categories = Category::orderBy('name')->get();

        return view('posts.form', compact('post', 'categories'));
    }

    public function update(PostRequest $request, Post $post)
    {
        Gate::authorize('update', $post);
        $post->update($request->validated());

        return redirect()->route('posts.show', $post)->with('success', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return redirect()->route('posts.mine')->with('success', 'Post deleted.');
    }
}
