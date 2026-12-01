<?php

use Illuminate\Support\Facades\Storage;

test('public storage serve returns 404 for path traversal attempts', function () {
    $responseDotDot = $this->get('/storage/../../.env');
    $responseDotDot->assertStatus(404);

    $responseEncoded = $this->get('/storage/%2e%2e%2f%2e%2e%2f.env');
    $responseEncoded->assertStatus(404);
});

test('public storage serve serves valid file inside public disk', function () {
    Storage::disk('public')->put('test-security/hello.txt', 'Safe Content');

    $response = $this->get('/storage/test-security/hello.txt');
    $response->assertStatus(200);
    expect($response->streamedContent())->toBe('Safe Content');

    Storage::disk('public')->delete('test-security/hello.txt');
});

test('public storage serve returns 404 for missing file', function () {
    $response = $this->get('/storage/non-existent-file-xyz.jpg');
    $response->assertStatus(404);
});
