<?php

namespace RoshanDhungana\BikramSambat;

use InvalidArgumentException;
use JsonException;
use RuntimeException;

final class CalendarData
{
    private static array $cache = [];

    public static function forYear(int $year): array
    {
        if (isset(self::$cache[$year])) {
            return self::$cache[$year];
        }

        $path = dirname(__DIR__) . "/data/{$year}.json";

        if (! is_file($path)) {
            throw new InvalidArgumentException(
                "Bikram Sambat year {$year} is not supported."
            );
        }

        try {
            $data = json_decode(
                file_get_contents($path),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException $exception) {
            throw new RuntimeException(
                "Invalid calendar data for BS {$year}.",
                previous: $exception
            );
        }

        CalendarDataValidator::validate($data);

return self::$cache[$year] = $data;return self::$cache[$year] = $data;
    }

    public static function supportedYears(): array
{
    $files = glob(dirname(__DIR__) . '/data/*.json') ?: [];

    $years = [];

    foreach ($files as $file) {
        $year = pathinfo($file, PATHINFO_FILENAME);

        if (ctype_digit($year)) {
            $years[] = (int) $year;
        }
    }

    sort($years);

    return $years;
}
}
