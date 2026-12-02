<?php

use Inertia\Testing\AssertableInertia as Assert;

it('shares the translated nested legacy navigation with admin pages', function () {
    $this->get(route('admin.auth.login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/auth/login')
            ->has('admin.navigation', 6)
            ->where('admin.navigation.0.label', 'Không gian làm việc')
            ->where('admin.navigation.0.items.0.href', route('admin.dashboard.index'))
            ->where('admin.navigation.1.items.0.label', 'Sự kiện và Lễ hội')
            ->where('admin.navigation.1.items.0.children.0.label', 'Danh sách sự kiện')
            ->where('admin.navigation.1.items.0.children.0.href', route('admin.temple-event.index'))
            ->where('admin.navigation.1.items.0.children.2.href', route('admin.temple-event-category.index'))
            ->where('admin.navigation.1.items.0.children.2.inertia', true)
            ->where('admin.navigation.2.items.0.children.1.href', route('admin.donation.create'))
            ->where('admin.navigation.3.items.1.children.1.href', route('admin.temple-gallery.index'))
            ->where('admin.navigation.5.items.2.children.3.href', route('admin.temple-menu.list')));
});
