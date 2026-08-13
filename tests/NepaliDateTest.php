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
}