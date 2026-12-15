<?php

use App\Models\TempleRule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user, 'admin');

    $this->validPayload = fn (array $overrides = []) => array_merge([
        'motto' => 'Thanh tịnh - Hòa hợp - Giác ngộ',
        'description' => '<p>Mô tả tổng quan nội quy tự viện.</p>',
        'preamble' => '<p>Lời mở đầu nội quy tự viện.</p>',
        'general_regulations' => '<p>Quy định chung dành cho đại chúng.</p>',
        'retreatant_rules' => '<p>Nội quy dành cho khóa sinh tham dự khóa tu.</p>',
        'schedule_content' => '<p>04:30 Thức chúng - 05:00 Tọa thiền.</p>',
        'prohibited_items' => '<p>Không mang chất kích thích.</p>',
        'note' => 'Áp dụng cho toàn thể Phật tử và khóa sinh.',
        'is_active' => true,
        'display_order' => 1,
    ], $overrides);
});

test('temple rule index renders Inertia form with item and action urls', function () {
    $this->get(route('admin.rules.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-rule/index')
            ->where('item', null)
            ->where('urls.index', route('admin.rules.index'))
            ->where('urls.store', route('admin.rules.store'))
            ->where('urls.update', null)
        );
});

test('store creates single temple rule, sanitizes html, and prevents duplicate creation', function () {
    $this->post(route('admin.rules.store'), ($this->validPayload)([
        'preamble' => '<p>Lời mở đầu</p><script>alert(1)</script>',
        'retreatant_rules' => null,
    ]))->assertRedirect(route('admin.rules.index'))
        ->assertSessionHas('type', 'success');

    $rule = TempleRule::query()->firstOrFail();

    expect($rule->motto)->toBe('Thanh tịnh - Hòa hợp - Giác ngộ')
        ->and($rule->preamble)->not->toContain('<script>')
        ->and($rule->retreatant_rules)->toBeNull()
        ->and($rule->version)->toBe(1)
        ->and($rule->created_by)->toBe($this->user->id);

    $this->get(route('admin.rules.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/temple-rule/index')
            ->where('item.id', $rule->id)
            ->where('urls.update', route('admin.rules.update', ['id' => $rule->id]))
        );

    $this->post(route('admin.rules.store'), ($this->validPayload)())
        ->assertRedirect()
        ->assertSessionHas('type', 'error');

    expect(TempleRule::query()->count())->toBe(1);
});

test('store validates required fields', function () {
    $this->post(route('admin.rules.store'), [
        'motto' => '',
        'preamble' => '',
        'general_regulations' => '',
        'schedule_content' => '',
    ])->assertSessionHasErrors([
        'motto',
        'preamble',
        'general_regulations',
        'schedule_content',
    ]);

    expect(TempleRule::query()->count())->toBe(0);
});

test('update handles unchanged payload, valid update with version increment, and optimistic locking', function () {
    $this->post(route('admin.rules.store'), ($this->validPayload)())
        ->assertRedirect(route('admin.rules.index'));

    $rule = TempleRule::query()->firstOrFail();

    // No changes -> info flash, version stays 1
    $this->put(route('admin.rules.update', ['id' => $rule->id]), ($this->validPayload)([
        'version' => 1,
    ]))->assertRedirect(route('admin.rules.index'))
        ->assertSessionHas('type', 'info');

    expect($rule->fresh()->version)->toBe(1);

    // Valid update -> success flash, version becomes 2
    $this->put(route('admin.rules.update', ['id' => $rule->id]), ($this->validPayload)([
        'version' => 1,
        'motto' => 'Giới luật là thọ mạng của Phật pháp',
        'is_active' => false,
        'display_order' => 5,
    ]))->assertRedirect(route('admin.rules.index'))
        ->assertSessionHas('type', 'success');

    $rule->refresh();

    expect($rule->version)->toBe(2)
        ->and($rule->motto)->toBe('Giới luật là thọ mạng của Phật pháp')
        ->and($rule->is_active)->toBeFalse()
        ->and($rule->display_order)->toBe(5)
        ->and($rule->updated_by)->toBe($this->user->id);

    // Stale version -> error flash
    $this->put(route('admin.rules.update', ['id' => $rule->id]), ($this->validPayload)([
        'version' => 1,
        'motto' => 'Stale Update',
    ]))->assertRedirect()
        ->assertSessionHas('type', 'error');

    expect($rule->fresh()->motto)->toBe('Giới luật là thọ mạng của Phật pháp');
});
