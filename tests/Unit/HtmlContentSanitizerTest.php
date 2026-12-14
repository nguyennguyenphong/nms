<?php

use App\Modules\Common\Infrastructure\Support\HtmlContentSanitizer;

test('full mode preserves supported formatting, images, and safe media embeds', function () {
    $html = app(HtmlContentSanitizer::class)->sanitize(
        '<p style="font-size: 18px; color: rgb(255, 0, 0); background-image: url(javascript:alert(1))">Campaign</p>'
        .'<figure class="image"><img src="https://example.test/image.jpg" onerror="alert(1)"></figure>'
        .'<figure class="media"><div data-oembed-url="https://www.youtube.com/watch?v=example">'
        .'<iframe src="https://www.youtube.com/embed/example" allowfullscreen></iframe></div></figure>'
        .'<script>alert(1)</script>',
        'full'
    );

    expect($html)->toContain('font-size: 18px')
        ->toContain('color: rgb(255, 0, 0)')
        ->toContain('<img')
        ->toContain('img-fluid')
        ->toContain('<iframe')
        ->not->toContain('onerror')
        ->not->toContain('background-image')
        ->not->toContain('<script');
});

test('basic mode preserves common formatting and tables but removes full-only media', function () {
    $html = app(HtmlContentSanitizer::class)->sanitize(
        '<p style="text-align: center">Basic content</p>'
        .'<table><tbody><tr><td>Cell</td></tr></tbody></table>'
        .'<ol type="I" start="3" reversed><li>Numbered</li></ol>'
        .'<ul class="todo-list"><li class="todo-list__item"><label><input type="checkbox" checked="checked"><span>Task</span></label></li></ul>'
        .'<figure class="image"><img src="https://example.test/image.jpg"></figure>'
        .'<figure class="media"><iframe src="https://www.youtube.com/embed/example"></iframe></figure>',
        'basic'
    );

    expect($html)->toContain('text-align: center')
        ->toContain('<table>')
        ->toContain('<td>Cell</td>')
        ->toContain('type="I"')
        ->toContain('reversed')
        ->toContain('type="checkbox"')
        ->toContain('disabled')
        ->not->toContain('<img')
        ->not->toContain('<iframe');
});
