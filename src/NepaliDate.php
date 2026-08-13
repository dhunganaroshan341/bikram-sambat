<?php

namespace RoshanDhungana\BikramSambat;

final class NepaliDate
{
    public function __construct(
        public readonly int $year,
        public readonly int $month,
        public readonly int $day,
    ) {}

    public static function fromBs(
        int $year,
        int $month,
        int $day
    ): self {
        return new self($year, $month, $day);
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
}