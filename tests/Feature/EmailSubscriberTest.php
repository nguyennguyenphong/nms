<?php

use App\Models\Buddhist;
use App\Models\EmailSubscriber;
use App\Models\TempleNews;
use App\Models\TempleNewsCategory;
use App\Models\TempleNotificationLog;
use App\Models\TempleScripture;
use App\Models\TempleScriptureCategory;
use App\Models\User;
use App\Modules\Admin\Infrastructure\Mail\SubscriberDigestMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->validPayload = fn (array $overrides = []) => array_merge([
        'email' => 'phattu@example.test',
        'name' => 'Nguyễn Văn An',
        'phone' => '0901234567',
        'buddhist_id' => null,
        'user_id' => null,
        'subscription_type' => ['all'],
        'frequency' => 'weekly',
        'status' => 'active',
    ], $overrides);
});

test('email subscriber index, create, detail, and delete confirmation render Inertia pages', function () {
    $subscriber = EmailSubscriber::query()->create([
        'email' => 'subscriber@example.test',
        'name' => 'Trần Thị Bình',
        'phone' => '0912345678',
        'subscription_type' => 'all',
        'frequency' => 'weekly',
        'status' => 'active',
    ]);

    $this->get(route('admin.email-subscriber.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/email-subscriber/index')
            ->has('subscribers.data', 1)
            ->where('filters.sortBy', 'updatedAt')
            ->where('filters.sortDir', 'desc')
            ->where('totalRecords', 1)
            ->where('totalActive', 1)
        );

    $this->get(route('admin.email-subscriber.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/email-subscriber/create')
            ->has('subscriptionTypes', 7)
            ->has('subscriptionFrequencies', 3)
            ->has('statuses', 4)
            ->where('urls.searchUsers', route('admin.email-subscriber.users.search'))
            ->where('urls.searchBuddhists', route('admin.email-subscriber.buddhists.search'))
        );

    $this->get(route('admin.email-subscriber.detail', ['id' => $subscriber->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/email-subscriber/show')
            ->where('item.id', $subscriber->id)
            ->where('item.email', 'subscriber@example.test')
        );

    $this->get(route('admin.email-subscriber.confirmDelete', ['id' => $subscriber->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/email-subscriber/delete')
            ->where('item.id', $subscriber->id)
        );
});

test('store creates email subscriber, enforces unique email, and redirects to detail', function () {
    $linkedUser = User::factory()->create(['username' => 'sub_user']);
    $buddhist = Buddhist::factory()->create([
        'user_id' => $linkedUser->id,
        'full_name' => 'Lê Minh Tâm',
        'dharma_name' => 'Chơn Tâm',
    ]);

    $response = $this->post(route('admin.email-subscriber.store'), ($this->validPayload)([
        'email' => '  PhatTu@Example.Test ',
        'buddhist_id' => $buddhist->id,
        'user_id' => $linkedUser->id,
    ]));

    $subscriber = EmailSubscriber::query()->firstOrFail();

    $response->assertRedirect(route('admin.email-subscriber.detail', ['id' => $subscriber->id]))
        ->assertSessionHas('type', 'success');

    expect($subscriber->email)->toBe('phattu@example.test')
        ->and($subscriber->buddhist_id)->toBe($buddhist->id)
        ->and($subscriber->user_id)->toBe($linkedUser->id)
        ->and($subscriber->created_by)->toBe($this->user->id);

    // Duplicate email rejected
    $this->post(route('admin.email-subscriber.store'), ($this->validPayload)([
        'email' => 'phattu@example.test',
    ]))->assertSessionHasErrors(['email']);
});

test('search filters case-insensitively without matching record ID', function () {
    $target = EmailSubscriber::query()->create([
        'email' => 'quang.le@example.test',
        'name' => 'Lê Minh Quang',
        'subscription_type' => 'all',
        'frequency' => 'weekly',
        'status' => 'active',
    ]);

    $this->get(route('admin.email-subscriber.index', ['search' => (string) $target->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('subscribers.data', 0)
        );

    $this->get(route('admin.email-subscriber.index', ['search' => 'QUANG.LE']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('subscribers.data', 1)
            ->where('subscribers.data.0.id', $target->id)
        );
});

test('update handles unchanged payload, clearing links, status timestamps, async search endpoints, and delete', function () {
    $linkedUser = User::factory()->create(['username' => 'search_user_sub']);
    $buddhist = Buddhist::factory()->create([
        'user_id' => $linkedUser->id,
        'full_name' => 'Phạm Thu Hà',
        'dharma_name' => 'Diệu Hà',
    ]);

    $this->post(route('admin.email-subscriber.store'), ($this->validPayload)([
        'buddhist_id' => $buddhist->id,
        'user_id' => $linkedUser->id,
    ]))->assertRedirect();

    $subscriber = EmailSubscriber::query()->firstOrFail();

    // Unchanged payload -> info flash
    $this->put(route('admin.email-subscriber.update', ['id' => $subscriber->id]), ($this->validPayload)([
        'buddhist_id' => $buddhist->id,
        'user_id' => $linkedUser->id,
    ]))->assertRedirect(route('admin.email-subscriber.detail', ['id' => $subscriber->id]))
        ->assertSessionHas('type', 'info');

    // Clear links and change status to unsubscribed
    $this->put(route('admin.email-subscriber.update', ['id' => $subscriber->id]), ($this->validPayload)([
        'buddhist_id' => null,
        'user_id' => null,
        'status' => 'unsubscribed',
        'frequency' => 'monthly',
    ]))->assertRedirect(route('admin.email-subscriber.detail', ['id' => $subscriber->id]))
        ->assertSessionHas('type', 'success');

    $subscriber->refresh();
    expect($subscriber->buddhist_id)->toBeNull()
        ->and($subscriber->user_id)->toBeNull()
        ->and($subscriber->status)->toBe('unsubscribed')
        ->and($subscriber->frequency)->toBe('monthly')
        ->and($subscriber->unsubscribed_at)->not->toBeNull();

    // Async user and buddhist search endpoints
    $this->getJson(route('admin.email-subscriber.users.search', ['search' => 'search_user_sub']))
        ->assertOk()
        ->assertJsonFragment([
            'value' => (string) $linkedUser->id,
            'buddhist_id' => (string) $buddhist->id,
            'name' => 'Phạm Thu Hà',
            'email' => $linkedUser->email,
        ]);

    $userWithoutBuddhist = User::factory()->create(['username' => 'no_buddhist_user']);
    $this->getJson(route('admin.email-subscriber.users.search', ['search' => 'no_buddhist_user']))
        ->assertOk()
        ->assertJsonFragment([
            'value' => (string) $userWithoutBuddhist->id,
            'buddhist_id' => null,
            'email' => $userWithoutBuddhist->email,
            'name' => 'no_buddhist_user',
        ]);

    $this->getJson(route('admin.email-subscriber.buddhists.search', ['search' => 'diệu hà']))
        ->assertOk()
        ->assertJsonFragment(['value' => (string) $buddhist->id]);

    // Soft delete
    $this->delete(route('admin.email-subscriber.delete', ['id' => $subscriber->id]))
        ->assertRedirect(route('admin.email-subscriber.index'))
        ->assertSessionHas('type', 'success');

    $this->assertSoftDeleted('email_subscribers', ['id' => $subscriber->id]);
});

test('subscribed_types persistence, HTML digest sending, scheduled command, and one-click unsubscribe work', function () {
    Mail::fake();

    $this->post(route('admin.email-subscriber.store'), ($this->validPayload)([
        'email' => 'digest@example.test',
        'subscription_type' => ['news', 'events', 'dharma'],
        'frequency' => 'daily',
    ]))->assertRedirect();

    $subscriber = EmailSubscriber::query()->where('email', 'digest@example.test')->firstOrFail();

    expect($subscriber->subscription_type)->toBe('news,events,dharma')
        ->and($subscriber->unsubscribe_token)->not->toBeEmpty()
        ->and($subscriber->wantsContentType('news'))->toBeTrue()
        ->and($subscriber->wantsContentType('charity'))->toBeFalse();

    $category = TempleNewsCategory::query()->create([
        'news_category_name' => 'Tin tức chùa',
        'slug' => 'tin-tuc-chua',
        'is_active' => true,
    ]);

    TempleNews::query()->create([
        'category_id' => $category->id,
        'author_id' => $this->user->id,
        'title' => 'Thông báo Đại lễ Vu Lan',
        'slug' => 'thong-bao-dai-le-vu-lan',
        'summary' => 'Chương trình lễ hội mùa Vu Lan báo hiếu.',
        'content' => '<p>Nội dung chi tiết đại lễ.</p>',
        'status' => 'published',
        'published_at' => now(),
    ]);

    $scriptureCategory = TempleScriptureCategory::query()->create([
        'scripture_category_name' => 'Kinh điển',
        'slug' => 'kinh-dien',
        'is_active' => true,
    ]);

    TempleScripture::query()->create([
        'category_id' => $scriptureCategory->id,
        'title' => 'Kinh Báo Hiếu Phụ Mẫu',
        'slug' => 'kinh-bao-hieu-phu-mau',
        'author' => 'Hòa thượng Thích Trí Quang',
        'summary' => 'Bản dịch kinh Báo Hiếu.',
        'content' => '<p>Nội dung kinh.</p>',
        'is_public' => true,
    ]);

    // Preview digest modal payload
    $this->getJson(route('admin.email-subscriber.previewDigest', ['id' => $subscriber->id]))
        ->assertOk()
        ->assertJsonPath('data.recipient_email', $subscriber->email)
        ->assertJsonPath('data.total_items', 2)
        ->assertJsonFragment(['type' => 'news'])
        ->assertJsonFragment(['type' => 'dharma']);

    // Manual send digest from admin detail
    $this->post(route('admin.email-subscriber.sendDigest', ['id' => $subscriber->id]))
        ->assertRedirect(route('admin.email-subscriber.detail', ['id' => $subscriber->id]))
        ->assertSessionHas('type', 'success');

    Mail::assertSent(SubscriberDigestMail::class, function (SubscriberDigestMail $mail) use ($subscriber) {
        $types = array_column($mail->sections, 'type');

        return $mail->hasTo($subscriber->email)
            && $types === ['news', 'dharma'];
    });

    $subscriber->refresh();
    expect($subscriber->last_sent_at)->not->toBeNull();
    expect(TempleNotificationLog::query()->where('subscriber_id', $subscriber->id)->where('status', 'sent')->count())->toBe(1);

    // Command should skip subscriber already sent today unless --force
    $this->artisan('temple:send-subscriber-digests', ['--frequency' => 'daily'])
        ->assertSuccessful();
    Mail::assertSentCount(1);

    $this->artisan('temple:send-subscriber-digests', ['--frequency' => 'daily', '--force' => true])
        ->assertSuccessful();
    Mail::assertSentCount(2);

    // One-click unsubscribe
    $this->get(route('subscribe.unsubscribe', ['token' => $subscriber->unsubscribe_token]))
        ->assertOk()
        ->assertSee('Đã hủy đăng ký nhận email');

    $subscriber->refresh();
    expect($subscriber->status)->toBe('unsubscribed')
        ->and($subscriber->unsubscribed_at)->not->toBeNull();
});
