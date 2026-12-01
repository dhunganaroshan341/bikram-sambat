<?php

namespace RoshanDhungana\BikramSambat;

use DateTimeImmutable;

final class NepaliDate
{
    private function __construct(
        public readonly int $year,
        public readonly int $month,
        public readonly int $day,
    ) {}

    public static function fromBs(
        int $year,
        int $month,
        int $day
    ): self {
        Converter::toAd($year, $month, $day);

        return new self($year, $month, $day);
    }

    public static function fromAd(string $adDate): self
    {
        $date = Converter::toBs($adDate);

        return new self(
            $date['year'],
            $date['month'],
            $date['day'],
        );
    }

    public function toBs(): string
    {
        return sprintf(
            '%04d-%02d-%02d',
            $this->year,
            $this->month,
            $this->day
        );
    }

    public function toAd(): DateTimeImmutable
    {
        return Converter::toAd(
            $this->year,
            $this->month,
            $this->day
        );
    }
}
