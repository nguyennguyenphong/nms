<?php

declare(strict_types=1);

use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create(['is_active' => true]);
    $role = Role::query()->firstOrCreate(
        ['role_name' => 'superadmin'],
        ['is_system' => true, 'is_active' => true],
    );

    $this->user->roles()->attach($role->id, [
        'assigned_at' => now(),
        'is_active' => true,
    ]);
    $this->actingAs($this->user, 'admin');
});

test('index page lists comments with deferred stats and no create action', function () {
    Comment::query()->create([
        'slug' => 'comment-test-1',
        'commentable_type' => 'temple_news',
        'commentable_id' => 1,
        'user_id' => $this->user->id,
        'content' => 'Bài viết Phật pháp rất ý nghĩa, A Di Đà Phật.',
        'is_approved' => true,
        'is_pinned' => false,
        'is_spam' => false,
    ]);

    $this->get(route('admin.comments.index'))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/comments/index')
            ->has('items.data', 1)
            ->missing('urls.create')
            ->where('items.data.0.content', 'Bài viết Phật pháp rất ý nghĩa, A Di Đà Phật.')
            ->loadDeferredProps(fn (Assert $reload) => $reload
                ->where('stats.total', 1)
                ->where('stats.approved', 1)
                ->where('stats.pending', 0)
                ->where('stats.spam', 0)
                ->where('stats.deleted', 0)
            )
        );
});

test('admin can approve, reply, flag spam, and delete inappropriate comments', function () {
    $comment = Comment::query()->create([
        'slug' => 'comment-user-1',
        'commentable_type' => 'temple_event',
        'commentable_id' => 12,
        'user_id' => $this->user->id,
        'content' => 'Con xin hỏi thời gian bắt đầu khóa lễ cuối tuần.',
        'is_approved' => false,
        'is_pinned' => false,
        'is_spam' => false,
    ]);

    $this->get(route('admin.comments.show', ['id' => $comment->id]))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/comments/show')
            ->where('item.id', $comment->id)
            ->has('urls.reply')
        );

    // Approve comment before publishing on website
    $this->put(route('admin.comments.update', ['id' => $comment->id]), [
        'commentable_type' => 'temple_event',
        'commentable_id' => 12,
        'user_id' => $this->user->id,
        'content' => $comment->content,
        'is_approved' => true,
        'is_pinned' => true,
        'is_spam' => false,
    ])->assertRedirect(route('admin.comments.show', ['id' => $comment->id]));

    $comment->refresh();
    expect($comment->is_approved)->toBeTrue()
        ->and($comment->is_pinned)->toBeTrue()
        ->and($comment->approved_by)->toBe($this->user->id)
        ->and($comment->approved_at)->not->toBeNull();

    // Admin replies directly to the comment
    $this->post(route('admin.comments.reply', ['id' => $comment->id]), [
        'reply_content' => 'A Di Đà Phật, khóa lễ bắt đầu lúc 08:00 sáng Chủ Nhật.',
    ])->assertRedirect(route('admin.comments.show', ['id' => $comment->id]));

    $reply = Comment::query()->where('parent_id', $comment->id)->first();
    expect($reply)->not->toBeNull()
        ->and($reply->is_approved)->toBeTrue()
        ->and($reply->commentable_type)->toBe('temple_event')
        ->and($reply->commentable_id)->toBe(12);

    // Flag as spam revokes approval automatically
    $this->put(route('admin.comments.update', ['id' => $comment->id]), [
        'commentable_type' => 'temple_event',
        'commentable_id' => 12,
        'user_id' => $this->user->id,
        'content' => $comment->content,
        'is_approved' => true,
        'is_pinned' => false,
        'is_spam' => true,
        'spam_reason' => 'Nội dung không phù hợp',
    ])->assertRedirect(route('admin.comments.show', ['id' => $comment->id]));

    $comment->refresh();
    expect($comment->is_spam)->toBeTrue()
        ->and($comment->is_approved)->toBeFalse()
        ->and($comment->approved_at)->toBeNull();

    // Admin deletes inappropriate comment
    $this->get(route('admin.comments.confirmDelete', ['id' => $comment->id]))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page->component('admin/comments/delete'));

    $this->delete(route('admin.comments.destroy', ['id' => $comment->id]))
        ->assertRedirect(route('admin.comments.index'));

    expect(Comment::query()->whereKey($comment->id)->exists())->toBeFalse()
        ->and(Comment::withTrashed()->whereKey($comment->id)->exists())->toBeTrue();
});

test('unauthorized admin user receives 403 on comments routes', function () {
    $guestAdmin = User::factory()->create();
    $this->actingAs($guestAdmin, 'admin');

    $this->get(route('admin.comments.index'))
        ->assertStatus(403);
});
