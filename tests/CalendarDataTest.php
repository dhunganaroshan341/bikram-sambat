<?php

namespace Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use RoshanDhungana\BikramSambat\CalendarData;

final class CalendarDataTest extends TestCase
{
    public function test_it_loads_calendar_data_for_2083(): void
    {
        $data = CalendarData::forYear(2083);

        $this->assertSame(2083, $data['year']);
        $this->assertSame('2026-04-14', $data['start_ad']);
        $this->assertSame('2027-04-13', $data['end_ad']);
        $this->assertCount(12, $data['months']);
    }

    public function test_it_rejects_unsupported_years(): void
    {
        $this->expectException(InvalidArgumentException::class);

        CalendarData::forYear(2084);
    }
}
