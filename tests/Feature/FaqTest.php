<?php

declare(strict_types=1);

use App\Models\Faq;
use App\Models\Role;
use App\Models\User;
use App\Modules\Admin\Infrastructure\Mail\FaqAnsweredMail;
use App\Modules\User\Application\Services\Faq\FaqDisplayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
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

test('index page lists faqs with deferred stats', function () {
    Faq::query()->create([
        'slug' => 'lam-the-nao-de-quy-y',
        'category' => 'refuge',
        'question' => 'Làm thế nào để đăng ký Quy y Tam Bảo?',
        'answer' => 'Quý Phật tử có thể đăng ký trực tuyến hoặc tại văn phòng tự viện.',
        'show_on_website' => true,
        'is_active' => true,
        'display_order' => 1,
    ]);

    $this->get(route('admin.faqs.index'))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/faqs/index')
            ->has('items.data', 1)
            ->where('items.data.0.question', 'Làm thế nào để đăng ký Quy y Tam Bảo?')
            ->loadDeferredProps(fn (Assert $reload) => $reload
                ->where('stats.total', 1)
                ->where('stats.active', 1)
                ->where('stats.inactive', 0)
                ->where('stats.deleted', 0)
            )
        );
});

test('create page renders category options', function () {
    $this->get(route('admin.faqs.create'))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/faqs/create')
            ->has('categoryOptions', 9)
            ->has('urls.store')
        );
});

test('store creates faq with auto-generated slug, respects show_on_website, and updates public faq page', function () {
    $displayService = app(FaqDisplayService::class);
    expect($displayService->getActiveFaqs())->toBeEmpty();

    $response = $this->post(route('admin.faqs.store'), [
        'question' => 'Thời gian mở cửa lễ Phật hàng ngày là mấy giờ?',
        'slug' => '',
        'category' => 'general',
        'answer' => 'Tự viện mở cửa từ 05:00 đến 21:00 hàng ngày.',
        'asker_name' => 'Phật tử An Lạc',
        'asker_email' => 'anlac@example.com',
        'is_featured' => true,
        'show_on_website' => true,
        'send_email_on_answer' => false,
        'display_order' => 1,
        'is_active' => true,
    ]);

    $faq = Faq::query()->first();
    expect($faq)->not->toBeNull()
        ->and($faq->slug)->toBe('thoi-gian-mo-cua-le-phat-hang-ngay-la-may-gio')
        ->and($faq->show_on_website)->toBeTrue();

    $response->assertRedirect(route('admin.faqs.show', ['id' => $faq->id]));

    expect($displayService->getActiveFaqs())->toHaveCount(1);

    $this->get(route('faq.index'))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('user/faq/index')
            ->has('faqs', 1)
            ->where('faqs.0.question', 'Thời gian mở cửa lễ Phật hàng ngày là mấy giờ?')
        );
});

test('public submission creates hidden faq and admin answering queues email to asker', function () {
    Mail::fake();

    $this->post(route('faq.store'), [
        'asker_name' => 'Phật tử Minh Tâm',
        'asker_email' => 'minhtam@example.com',
        'category' => 'retreat',
        'question' => 'Con muốn hỏi lịch khóa tu một ngày an lạc tháng tới?',
    ])->assertRedirect();

    $faq = Faq::query()->where('asker_email', 'minhtam@example.com')->first();
    expect($faq)->not->toBeNull()
        ->and($faq->show_on_website)->toBeFalse()
        ->and($faq->answer)->toBeNull();

    expect(app(FaqDisplayService::class)->getActiveFaqs())->toBeEmpty();

    $this->put(route('admin.faqs.update', ['id' => $faq->id]), [
        'question' => $faq->question,
        'slug' => $faq->slug,
        'category' => 'retreat',
        'answer' => 'Khóa tu một ngày an lạc được tổ chức vào Chủ Nhật đầu tháng.',
        'asker_name' => 'Phật tử Minh Tâm',
        'asker_email' => 'minhtam@example.com',
        'is_featured' => false,
        'show_on_website' => true,
        'send_email_on_answer' => true,
        'display_order' => 1,
        'is_active' => true,
    ])->assertRedirect(route('admin.faqs.show', ['id' => $faq->id]));

    $faq->refresh();
    expect($faq->answered_at)->not->toBeNull()
        ->and($faq->email_sent_at)->not->toBeNull()
        ->and($faq->show_on_website)->toBeTrue();

    Mail::assertQueued(FaqAnsweredMail::class, function (FaqAnsweredMail $mail): bool {
        $rendered = $mail->render();

        return $mail->hasTo('minhtam@example.com')
            && str_contains($rendered, 'Khóa tu một ngày an lạc được tổ chức vào Chủ Nhật đầu tháng.');
    });
    expect(app(FaqDisplayService::class)->getActiveFaqs())->toHaveCount(1);
});

test('show, confirmDelete, and destroy work end-to-end', function () {
    $faq = Faq::query()->create([
        'slug' => 'faq-tam-thoi',
        'category' => 'general',
        'question' => 'Câu hỏi ban đầu về khóa tu?',
        'answer' => 'Nội dung giải đáp ban đầu.',
        'show_on_website' => true,
        'is_active' => true,
        'display_order' => 1,
    ]);

    $this->get(route('admin.faqs.show', ['id' => $faq->id]))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/faqs/show')
            ->where('item.id', $faq->id)
        );

    $this->get(route('admin.faqs.confirmDelete', ['id' => $faq->id]))
        ->assertStatus(200)
        ->assertInertia(fn (Assert $page) => $page->component('admin/faqs/delete'));

    $this->delete(route('admin.faqs.destroy', ['id' => $faq->id]))
        ->assertRedirect(route('admin.faqs.index'));

    expect(Faq::query()->whereKey($faq->id)->exists())->toBeFalse()
        ->and(Faq::withTrashed()->whereKey($faq->id)->exists())->toBeTrue();
});

test('unauthorized admin user receives 403 on faqs routes', function () {
    $guestAdmin = User::factory()->create();
    $this->actingAs($guestAdmin, 'admin');

    $this->get(route('admin.faqs.index'))
        ->assertStatus(403);
});

test('asker_name and asker_email are required on both admin and public faq submissions', function () {
    $this->post(route('admin.faqs.store'), [
        'question' => 'Câu hỏi kiểm tra thiếu người hỏi?',
        'category' => 'general',
        'answer' => 'Nội dung trả lời.',
        'is_featured' => false,
        'show_on_website' => true,
        'send_email_on_answer' => true,
        'display_order' => 1,
        'is_active' => true,
    ])->assertSessionHasErrors(['asker_name', 'asker_email']);

    $this->post(route('faq.store'), [
        'question' => 'Câu hỏi kiểm tra thiếu người hỏi từ client?',
    ])->assertSessionHasErrors(['asker_name', 'asker_email']);
});
