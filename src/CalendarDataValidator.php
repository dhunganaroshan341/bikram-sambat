<?php

namespace RoshanDhungana\BikramSambat;

use DateTimeImmutable;
use InvalidArgumentException;

final class CalendarDataValidator
{
    private const WEEKDAYS = [
        'Monday', 'Tuesday', 'Wednesday', 'Thursday',
        'Friday', 'Saturday', 'Sunday',
    ];

    public static function validate(array $data): void
    {
        foreach (['year', 'start_ad', 'end_ad', 'months'] as $key) {
            if (! array_key_exists($key, $data)) {
                throw new InvalidArgumentException(
                    "Missing calendar field: {$key}."
                );
            }
        }

        if (! is_array($data['months']) || count($data['months']) !== 12) {
            throw new InvalidArgumentException(
                'Calendar must contain exactly 12 months.'
            );
        }

        $startDate = self::parseDate($data['start_ad']);
        $endDate = self::parseDate($data['end_ad']);
        $expectedDate = $startDate;
        $expectedMonth = 1;

        foreach ($data['months'] as $month) {
            if (($month['month'] ?? null) !== $expectedMonth) {
                throw new InvalidArgumentException(
                    "Invalid or missing month number: {$expectedMonth}."
                );
            }

            $totalDays = $month['total_days'] ?? null;
            $days = $month['days'] ?? null;

            if (! is_int($totalDays) || ! is_array($days)) {
                throw new InvalidArgumentException(
                    "Invalid structure for month {$expectedMonth}."
                );
            }

            if (count($days) !== $totalDays) {
                throw new InvalidArgumentException(
                    "Day count mismatch in month {$expectedMonth}."
                );
            }

            foreach ($days as $index => $day) {
                $expectedDay = $index + 1;

                if (($day['day'] ?? null) !== $expectedDay) {
                    throw new InvalidArgumentException(
                        "Invalid day {$expectedDay} in month {$expectedMonth}."
                    );
                }

                $date = self::parseDate($day['ad_date'] ?? null);

                if ($date->format('Y-m-d') !== $expectedDate->format('Y-m-d')) {
                    throw new InvalidArgumentException(
                        "AD date mismatch at BS {$data['year']}-{$expectedMonth}-{$expectedDay}."
                    );
                }

                if (($day['weekday'] ?? null) !== $date->format('l')) {
                    throw new InvalidArgumentException(
                        "Weekday mismatch at BS {$data['year']}-{$expectedMonth}-{$expectedDay}."
                    );
                }

                if (! is_array($day['events'] ?? null)) {
                    throw new InvalidArgumentException(
                        "Invalid events at BS {$data['year']}-{$expectedMonth}-{$expectedDay}."
                    );
                }

                $expectedDate = $expectedDate->modify('+1 day');
            }

            $expectedMonth++;
        }

        if ($expectedDate->modify('-1 day')->format('Y-m-d') !== $endDate->format('Y-m-d')) {
            throw new InvalidArgumentException(
                'Calendar end date does not match the final calendar day.'
            );
        }
    }

    private static function parseDate(mixed $value): DateTimeImmutable
    {
        if (! is_string($value)) {
            throw new InvalidArgumentException('Invalid AD date.');
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        if (! $date || $date->format('Y-m-d') !== $value) {
            throw new InvalidArgumentException(
                "Invalid AD date: {$value}."
            );
        }

        return $date;
    }
}
