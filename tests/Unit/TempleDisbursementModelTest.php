<?php

use App\Models\CharityActivity;
use App\Models\DonationFund;
use App\Models\TempleDisbursement;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

uses(TestCase::class);

test('TempleDisbursement model defines correct relationships', function () {
    $disbursement = new TempleDisbursement;

    expect($disbursement->fund())->toBeInstanceOf(BelongsTo::class)
        ->and($disbursement->charityActivity())->toBeInstanceOf(BelongsTo::class)
        ->and($disbursement->approvedBy())->toBeInstanceOf(BelongsTo::class)
        ->and($disbursement->creator())->toBeInstanceOf(BelongsTo::class)
        ->and($disbursement->updater())->toBeInstanceOf(BelongsTo::class);
});

test('CharityActivity disbursements relationship references TempleDisbursement', function () {
    $activity = new CharityActivity;

    expect($activity->disbursements())->toBeInstanceOf(HasMany::class)
        ->and($activity->disbursements()->getRelated())->toBeInstanceOf(TempleDisbursement::class);
});

test('DonationFund disbursements relationship references TempleDisbursement', function () {
    $fund = new DonationFund;

    expect($fund->disbursements())->toBeInstanceOf(HasMany::class)
        ->and($fund->disbursements()->getRelated())->toBeInstanceOf(TempleDisbursement::class);
});
