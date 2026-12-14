<?php

use App\Modules\Common\Infrastructure\Support\MediaStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

beforeEach(function () {
    Storage::fake('public');
    $this->travelTo(Carbon::parse('2026-03-04 12:00:00'));
});

afterEach(function () {
    Str::createRandomStringsNormally();
    $this->travelBack();
});

test('uploaded images are stored under the date hierarchy with random filenames', function () {
    Str::createRandomStringsUsing(fn (): string => str_repeat('a', 40));

    $path = MediaStorage::store(UploadedFile::fake()->image('temple.jpg'), 'temple-info');

    Storage::disk('public')->assertExists($path);
    expect($path)->toMatch('/\Atemple-info\/2026\/03\/04\/[A-Za-z0-9]{40}\.jpg\z/');
});

test('generated image contents are stored under the date hierarchy', function () {
    Str::createRandomStringsUsing(fn (): string => str_repeat('b', 40));

    $path = MediaStorage::put('image-bytes', 'temple-scripture/images', 'jpg');

    Storage::disk('public')->assertExists($path);
    expect($path)
        ->toMatch('/\Atemple-scripture\/images\/2026\/03\/04\/[A-Za-z0-9]{40}\.jpg\z/')
        ->and(Storage::disk('public')->get($path))->toBe('image-bytes');
});
