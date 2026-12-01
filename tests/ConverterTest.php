<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use RoshanDhungana\BikramSambat\Exceptions\InvalidNepaliDateException;
use RoshanDhungana\BikramSambat\CalendarData;
use RoshanDhungana\BikramSambat\Converter;
final class ConverterTest extends TestCase
{
    public function test_it_converts_bs_to_ad(): void
    {
        $date = Converter::toAd(2083, 1, 1);

        $this->assertSame('2026-04-14', $date->format('Y-m-d'));
    }

    public function test_it_converts_last_day_of_month(): void
    {
        $date = Converter::toAd(2083, 1, 31);

        $this->assertSame('2026-05-14', $date->format('Y-m-d'));
    }

    public function test_it_rejects_invalid_bs_day(): void
    {
        $this->expectException(InvalidNepaliDateException::class);

        Converter::toAd(2083, 1, 32);
    }

    public function test_it_rejects_invalid_bs_month(): void
    {
        $this->expectException(InvalidNepaliDateException::class);

        Converter::toAd(2083, 13, 1);
    }


    public function test_it_converts_ad_to_bs(): void
{
    $date = Converter::toBs('2026-04-14');

    $this->assertSame([
        'year' => 2083,
        'month' => 1,
        'day' => 1,
    ], $date);
}

public function test_it_converts_last_day_of_first_month_from_ad_to_bs(): void
{
    $date = Converter::toBs('2026-05-14');

    $this->assertSame([
        'year' => 2083,
        'month' => 1,
        'day' => 31,
    ], $date);
}

public function test_it_converts_last_day_of_supported_year(): void
{
    $date = Converter::toBs('2027-04-13');

    $this->assertSame([
        'year' => 2083,
        'month' => 12,
        'day' => 30,
    ], $date);
}

public function test_it_rejects_invalid_ad_date(): void
{
    $this->expectException(\InvalidArgumentException::class);

    Converter::toBs('2026-02-30');
}

public function test_it_rejects_ad_date_outside_supported_range(): void
{
    $this->expectException(\InvalidArgumentException::class);

    Converter::toBs('2027-04-14');
}

public function test_bs_to_ad_to_bs_round_trip(): void
{
    foreach (CalendarData::forYear(2083)['months'] as $month) {
        foreach ($month['days'] as $day) {
            $ad = Converter::toAd(
                2083,
                $month['month'],
                $day['day']
            );

            $bs = Converter::toBs($ad->format('Y-m-d'));

            $this->assertSame(2083, $bs['year']);
            $this->assertSame($month['month'], $bs['month']);
            $this->assertSame($day['day'], $bs['day']);
        }
    }
}

public function test_ad_to_bs_to_ad_round_trip(): void
{
    foreach (CalendarData::forYear(2083)['months'] as $month) {
        foreach ($month['days'] as $day) {
            $bs = Converter::toBs($day['ad_date']);

            $ad = Converter::toAd(
                $bs['year'],
                $bs['month'],
                $bs['day']
            );

            $this->assertSame(
                $day['ad_date'],
                $ad->format('Y-m-d')
            );
        }
    }
}
}
