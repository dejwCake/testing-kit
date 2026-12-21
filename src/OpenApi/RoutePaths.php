<?php

declare(strict_types=1);

namespace DejwCake\TestingKit\OpenApi;

use function count;

final readonly class RoutePaths
{
    /**
     * @return array<string>
     */
    public static function determinePossiblePaths(string $path): array
    {
        $segments = array_reverse(explode('/', $path));

        [$requiredPathPrefix, $remainingSegments] = self::extractRequiredPrefix($segments);
        [$optionalSegments, $invalidSegments] = self::splitOptionalAndInvalid($remainingSegments);
        $requiredPathPrefix = self::appendInvalidSegmentsToPrefix($requiredPathPrefix, $invalidSegments);

        return self::buildPossiblePaths($requiredPathPrefix, $optionalSegments);
    }

    /**
     * Pops required segments off the end of $segments, stops at the first optional ("?}") segment.
     *
     * @param array<int, string> $segments
     * @return array{0: string, 1: array<int, string>}
     */
    private static function extractRequiredPrefix(array $segments): array
    {
        $prefix = '';

        while (count($segments) > 0) {
            $segment = array_pop($segments);
            if (str_ends_with($segment, '?}')) {
                $segments[] = $segment;

                break;
            }
            $prefix = self::joinPath($prefix, $segment);
        }

        return [$prefix, $segments];
    }

    /**
     * @param array<int, string> $segments
     * @return array{0: array<int, string>, 1: array<int, string>}
     */
    private static function splitOptionalAndInvalid(array $segments): array
    {
        $optionalSegments = [];
        $invalidSegments = [];

        foreach ($segments as $segment) {
            if (str_ends_with($segment, '?}') && count($invalidSegments) === 0) {
                $optionalSegments[] = $segment;

                continue;
            }
            $invalidSegments[] = $segment;
        }

        return [$optionalSegments, $invalidSegments];
    }

    /**
     * @param array<int, string> $invalidSegments
     */
    private static function appendInvalidSegmentsToPrefix(string $prefix, array $invalidSegments): string
    {
        while (count($invalidSegments) > 0) {
            $segment = array_pop($invalidSegments);
            $prefix = self::joinPath(
                $prefix,
                str_ends_with($segment, '?}') ? sprintf('%s}', substr($segment, 0, -2)) : $segment,
            );
        }

        return $prefix;
    }

    /**
     * @param array<int, string> $optionalSegments
     * @return array<int, string>
     */
    private static function buildPossiblePaths(string $requiredPathPrefix, array $optionalSegments): array
    {
        $possiblePaths = [$requiredPathPrefix];
        $optionalPath = $requiredPathPrefix;

        while (count($optionalSegments) > 0) {
            $segment = array_pop($optionalSegments);
            $optionalPath = self::joinPath($optionalPath, sprintf('%s}', substr($segment, 0, -2)));
            $possiblePaths[] = $optionalPath;
        }

        return $possiblePaths;
    }

    private static function joinPath(string $prefix, string $segment): string
    {
        return $prefix === '' ? $segment : sprintf('%s/%s', $prefix, $segment);
    }
}
