<?php

namespace RoshanDhungana\BikramSambat;

use DateTimeImmutable;
use RoshanDhungana\BikramSambat\Exceptions\InvalidNepaliDateException;
use InvalidArgumentException;
final class Converter
{
    
    public static function toAd(
        int $year,
        int $month,
        int $day
    ): DateTimeImmutable {
        $data = CalendarData::forYear($year);

        $monthData = $data['months'][$month - 1] ?? null;

        if (! $monthData || $day < 1 || $day > $monthData['total_days']) {
            throw new InvalidNepaliDateException(
                "Invalid Bikram Sambat date: {$year}-{$month}-{$day}."
            );
        }

        return new DateTimeImmutable(
            $monthData['days'][$day - 1]['ad_date']
        );
    }

    public static function toBs(string $adDate): array
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $adDate);
    $errors = DateTimeImmutable::getLastErrors();

    if (
        ! $date ||
        ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) ||
        $date->format('Y-m-d') !== $adDate
    ) {
        throw new InvalidArgumentException("Invalid AD date: {$adDate}.");
    }

    foreach (CalendarData::supportedYears() as $year) {
        $data = CalendarData::forYear($year);

        if ($adDate < $data['start_ad'] || $adDate > $data['end_ad']) {
            continue;
        }

        foreach ($data['months'] as $month) {
            foreach ($month['days'] as $day) {
                if ($day['ad_date'] === $adDate) {
                    return [
                        'year' => $year,
                        'month' => $month['month'],
                        'day' => $day['day'],
                    ];
                }
            }
        }
    }

    throw new InvalidArgumentException(
        "AD date {$adDate} is outside the supported calendar range."
    );
}
}
