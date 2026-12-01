<?php

use App\Models\DonationFund;
use Database\Seeders\DonationFundSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('seeds the standard donation funds idempotently', function () {
    $this->seed(DonationFundSeeder::class);
    $this->seed(DonationFundSeeder::class);

    expect(DonationFund::query()->count())->toBe(5);
});
