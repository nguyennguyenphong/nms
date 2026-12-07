<?php

use Inertia\Testing\AssertableInertia as Assert;

it('persists supported locales and shares translated login text', function () {
    foreach ([
        'vi' => 'Tạo mới',
        'en' => 'Create',
        'zh' => '创建',
    ] as $locale => $createLabel) {
        $this->from(route('admin.auth.login'))
            ->post(route('lang.switch'), ['locale' => $locale])
            ->assertRedirect();

        $this->get(route('admin.auth.login'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/auth/login')
                ->where('locale', $locale)
                ->where('translations.admin.actions.create', $createLabel));
    }
});

it('rejects unsupported locales and ignores invalid locale session values', function () {
    $this->from(route('admin.auth.login'))
        ->post(route('lang.switch'), ['locale' => 'fr'])
        ->assertSessionHasErrors('locale');

    $this->withSession(['locale' => 'fr'])
        ->get(route('admin.auth.login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/auth/login')
            ->where('locale', 'vi')
            ->where('translations.admin.actions.create', 'Tạo mới'));
});
