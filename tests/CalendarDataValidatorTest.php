<?php

namespace Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use RoshanDhungana\BikramSambat\CalendarData;
use RoshanDhungana\BikramSambat\CalendarDataValidator;

final class CalendarDataValidatorTest extends TestCase
{
    public function test_it_accepts_valid_calendar_data(): void
    {
        $data = CalendarData::forYear(2083);

        CalendarDataValidator::validate($data);

        $this->assertTrue(true);
    }

    public function test_it_rejects_incorrect_weekdays(): void
    {
        $data = CalendarData::forYear(2083);
        $data['months'][0]['days'][0]['weekday'] = 'Monday';

        $this->expectException(InvalidArgumentException::class);

        CalendarDataValidator::validate($data);
    }

    public function test_it_rejects_incorrect_month_day_counts(): void
    {
        $data = CalendarData::forYear(2083);
        $data['months'][0]['total_days'] = 30;

        $this->expectException(InvalidArgumentException::class);

        CalendarDataValidator::validate($data);
    }
}
