<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use RoshanDhungana\BikramSambat\NepaliDate;

final class NepaliDateTest extends TestCase
{
    public function test_it_creates_a_bs_date(): void
    {
        $date = NepaliDate::fromBs(2083, 4, 26);

        $this->assertSame(2083, $date->year);
        $this->assertSame(4, $date->month);
        $this->assertSame(26, $date->day);
    }

    public function test_it_formats_a_bs_date(): void
    {
        $date = NepaliDate::fromBs(2083, 4, 26);

        $this->assertSame('2083-04-26', $date->toBs());
    }

    public function test_it_creates_a_bs_date_from_ad(): void
{
    $date = NepaliDate::fromAd('2026-04-14');

    $this->assertSame(2083, $date->year);
    $this->assertSame(1, $date->month);
    $this->assertSame(1, $date->day);
}

public function test_it_converts_bs_date_to_ad(): void
{
    $date = NepaliDate::fromBs(2083, 1, 1);

    $this->assertSame('2026-04-14', $date->toAd()->format('Y-m-d'));
}

public function test_it_rejects_invalid_bs_date(): void
{
    $this->expectException(
        \RoshanDhungana\BikramSambat\Exceptions\InvalidNepaliDateException::class
    );

    NepaliDate::fromBs(2083, 1, 32);
}

public function test_it_does_not_allow_direct_instantiation(): void
{
    $this->expectException(\Error::class);

    new NepaliDate(2083, 1, 1);
}
}