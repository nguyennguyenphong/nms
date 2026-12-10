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
        $this->assertSame('2026-10-25 14:30:00', $formatted);
    }

    public function test_format_datetime_formats_carbon_instance(): void
    {
        $carbon = Carbon::parse('2026-05-15 09:00:00');
        $this->assertSame('2026-05-15 09:00:00', DateTimeHelper::formatDateTime($carbon));
    }

    public function test_format_datetime_formats_datetime_instance(): void
    {
        $dt = new DateTime('2026-12-31 23:59:00');
        $this->assertSame('2026-12-31 23:59:00', DateTimeHelper::formatDateTime($dt));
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
        $this->assertSame('2026-10-25', DateTimeHelper::formatDate('2026-10-25 14:30:00'));
    }

    public function test_format_time_formats_correctly(): void
    {
        $this->assertSame('14:30:00', DateTimeHelper::formatTime('2026-10-25 14:30:00'));
    }

    public function test_global_helper_functions(): void
    {
        $this->assertSame('2026-10-25 14:30:00', formatDatetime('2026-10-25 14:30:00'));
        $this->assertSame('2026-10-25', formatDate('2026-10-25 14:30:00'));
        $this->assertSame('14:30:00', formatTime('2026-10-25 14:30:00'));
        $this->assertNotEmpty(currentDatetime());
        $this->assertMatchesRegularExpression('/^\d{4}\-\d{2}\-\d{2}\s\d{2}:\d{2}:\d{2}$/', currentDatetime());
    }
}
