<?php

namespace Tests;

use App\Models\DonationFund;
use App\Models\TempleNotificationCategory;
use App\Models\TempleNotificationTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/**
 * Base Test Case for Application Tests.
 *
 * @property User|mixed $user
 * @property DonationFund|mixed $fund
 * @property TempleNotificationTemplate|mixed $template
 * @property TempleNotificationCategory|mixed $category
 */
#[\AllowDynamicProperties]
abstract class TestCase extends BaseTestCase
{
    /**
     * Authenticated user test fixture.
     *
     * @var User|mixed
     */
    public mixed $user = null;

    /**
     * Donation fund test fixture.
     *
     * @var DonationFund|mixed
     */
    public mixed $fund = null;

    /**
     * Notification template test fixture.
     *
     * @var TempleNotificationTemplate|mixed
     */
    public mixed $template = null;

    /**
     * Category test fixture.
     *
     * @var TempleNotificationCategory|mixed
     */
    public mixed $category = null;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }
}
