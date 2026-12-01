<?php

use App\Models\TempleNotificationTemplate;

test('template renders supported placeholders and validates required payload values', function () {
    $template = new TempleNotificationTemplate([
        'email_content' => 'Hello {{ member_name }}, event: {{event_title}}.',
        'variables' => ['member_name', 'event_title'],
    ]);

    expect($template->renderField('email_content', [
        'member_name' => 'An',
        'event_title' => 'Vu Lan',
    ]))->toBe('Hello An, event: Vu Lan.')
        ->and($template->validatePayload(['member_name' => 'An', 'event_title' => 'Vu Lan']))->toBeTrue()
        ->and($template->validatePayload(['member_name' => 'An']))->toBeFalse()
        ->and($template->validatePayload(['member_name' => [], 'event_title' => 'Vu Lan']))->toBeFalse();

    expect(fn () => $template->renderField('unknown_field', []))
        ->toThrow(InvalidArgumentException::class, 'Unsupported notification template content field');
});
