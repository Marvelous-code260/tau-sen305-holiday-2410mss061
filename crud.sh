set -e
mkdir -p app/Http/Requests app/Policies

cat > app/Http/Requests/PostRequest.php <<'EOF'
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:200',
            'body' => 'required|string|max:10000',
            'status' => 'required|in:draft,published',
        ];
    }
}
EOF

cat > app/Http/Requests/CommentRequest.php <<'EOF'
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['body' => 'required|string|max:1000'];
    }
}
EOF

cat > app/Policies/PostPolicy.php <<'EOF'
<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }
}
EOF

cat > app/Policies/CommentPolicy.php <<'EOF'
<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    public function delete(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id;
    }
}
EOF

cat > app/Models/Post.php <<'EOF'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'body', 'status', 'published_at',
    ];

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            if (! $post->slug) {
                $post->slug = Str::slug($post->title).'-'.Str::lower(Str::random(6));
            }

            if ($post->status === 'published') {
                $post->published_at ??= now();
            } else {
                $post->published_at = null;
            }
        });
    }

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
EOF

cat > app/Http/Controllers/PostController.php <<'EOF'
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
        $posts = $request->user()->posts()->with('category')->latest()->paginate(10);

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
EOF

cat > app/Http/Controllers/CommentController.php <<'EOF'
<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(CommentRequest $request, Post $post)
    {
        abort_unless($post->status === 'published', 404);

        $post->comments()->create($request->validated() + ['user_id' => $request->user()->id]);

        return back()->with('success', 'Comment added.');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete', $comment);
        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }
}
EOF

cat > routes/web.php <<'EOF'
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])->name('home');
Route::get('/posts/{post}', [PostController::class, 'show'])
    ->whereNumber('post')
    ->name('posts.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/my-posts', [PostController::class, 'mine'])->name('posts.mine');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});
EOF

cat > resources/views/posts/form.blade.php <<'EOF'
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
            <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
        </select>
        <button class="btn btn-primary">Save</button>
    </form>
@endsection
EOF

cat > resources/views/posts/mine.blade.php <<'EOF'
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
EOF

cat > resources/views/posts/show.blade.php <<'EOF'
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
EOF

sed -i 's|@auth$|@auth\n                    <a class="btn btn-light btn-sm" href="{{ route('"'"'posts.create'"'"') }}">New post</a>\n                    <a class="btn btn-outline-light btn-sm" href="{{ route('"'"'posts.mine'"'"') }}">My posts</a>|' resources/views/layouts/app.blade.php

rm crud.sh
git add .
git commit -m "Add post and comment management with policies"
git push