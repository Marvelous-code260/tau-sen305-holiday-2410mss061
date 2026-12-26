<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_a_token(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in']);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/v1/auth/login', ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertStatus(401);
    }

    public function test_protected_route_needs_a_token(): void
    {
        $this->getJson('/api/v1/auth/me')->assertStatus(401);
    }

    public function test_user_can_create_a_post(): void
    {
        $user = User::factory()->create();
        $category = Post::factory()->create()->category;

        $this->withToken(JWTAuth::fromUser($user))
            ->postJson('/api/v1/posts', [
                'category_id' => $category->id,
                'title' => 'My test post',
                'body' => 'Hello',
                'status' => 'published',
            ])
            ->assertCreated()
            ->assertJsonPath('data.title', 'My test post');
    }

    public function test_user_cannot_update_another_users_post(): void
    {
        $post = Post::factory()->create();
        $other = User::factory()->create();

        $this->withToken(JWTAuth::fromUser($other))
            ->patchJson("/api/v1/posts/{$post->id}", ['title' => 'Changed'])
            ->assertForbidden();
    }

    public function test_user_cannot_delete_another_users_comment(): void
    {
        $comment = Comment::factory()->create();
        $other = User::factory()->create();

        $this->withToken(JWTAuth::fromUser($other))
            ->deleteJson("/api/v1/comments/{$comment->id}")
            ->assertForbidden();
    }
}
