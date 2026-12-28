<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Policies\PostPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AuthorizationPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_policy_allows_user_management(): void
    {
        $admin = User::factory()->admin()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', User::class));
        $this->assertTrue(Gate::forUser($admin)->allows('view', $admin));
        $this->assertTrue(Gate::forUser($admin)->allows('create', User::class));
        $this->assertTrue(Gate::forUser($admin)->allows('update', $admin));
        $this->assertTrue(Gate::forUser($admin)->allows('delete', $admin));
    }

    public function test_editor_policy_denies_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->assertInstanceOf(UserPolicy::class, Gate::getPolicyFor(User::class));
        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($editor)->allows('view', $editor));
        $this->assertFalse(Gate::forUser($editor)->allows('create', User::class));
        $this->assertFalse(Gate::forUser($editor)->allows('update', $editor));
        $this->assertFalse(Gate::forUser($editor)->allows('delete', $editor));
    }

    public function test_admin_and_editor_policies_allow_post_management(): void
    {
        $post = Post::factory()->create();

        $this->assertInstanceOf(PostPolicy::class, Gate::getPolicyFor(Post::class));

        foreach ([User::factory()->admin()->make(), User::factory()->editor()->make()] as $actor) {
            $this->assertTrue(Gate::forUser($actor)->allows('viewAny', Post::class));
            $this->assertTrue(Gate::forUser($actor)->allows('view', $post));
            $this->assertTrue(Gate::forUser($actor)->allows('create', Post::class));
            $this->assertTrue(Gate::forUser($actor)->allows('update', $post));
            $this->assertTrue(Gate::forUser($actor)->allows('delete', $post));
        }
    }
}
