<?php

namespace Tests\Unit;

use App\Helpers\DateTimeHelper;
use Carbon\Carbon;
use DateTime;
use PHPUnit\Framework\TestCase;

class DateTimeHelperTest extends TestCase
{
    public function test_format_datetime_formats_valid_string(): void
    {
        $formatted = DateTimeHelper::formatDateTime('2026-10-25 14:30:00');
        $this->assertSame('25-10-2026 14:30', $formatted);
    }

    public function test_format_datetime_formats_carbon_instance(): void
    {
        $carbon = Carbon::parse('2026-05-15 09:00:00');
        $this->assertSame('15-05-2026 09:00', DateTimeHelper::formatDateTime($carbon));
    }

    public function test_format_datetime_formats_datetime_instance(): void
    {
        $dt = new DateTime('2026-12-31 23:59:00');
        $this->assertSame('31-12-2026 23:59', DateTimeHelper::formatDateTime($dt));
    }

    public function test_format_datetime_handles_null_and_empty(): void
    {
        $this->assertSame('-', DateTimeHelper::formatDateTime(null));
        $this->assertSame('-', DateTimeHelper::formatDateTime(''));
        $this->assertSame('N/A', DateTimeHelper::formatDateTime(null, 'N/A'));
    }

    public function test_format_datetime_handles_invalid_string_safely(): void
    {
        $this->assertSame('-', DateTimeHelper::formatDateTime('not-a-valid-datetime'));
    }

    public function test_format_date_formats_correctly(): void
    {
        $this->assertSame('25-10-2026', DateTimeHelper::formatDate('2026-10-25 14:30:00'));
    }

    public function test_format_time_formats_correctly(): void
    {
        $this->assertSame('14:30', DateTimeHelper::formatTime('2026-10-25 14:30:00'));
    }

    public function test_global_helper_functions(): void
    {
        $this->assertSame('25-10-2026 14:30', format_datetime('2026-10-25 14:30:00'));
        $this->assertSame('25-10-2026', format_date('2026-10-25 14:30:00'));
        $this->assertSame('14:30', format_time('2026-10-25 14:30:00'));
        $this->assertNotEmpty(current_datetime());
        $this->assertMatchesRegularExpression('/^\d{2}\-\d{2}\-\d{4}\s\d{2}:\d{2}$/', current_datetime());
    }
}
