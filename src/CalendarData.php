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

        return self::$cache[$year] = $data;
    }
}
