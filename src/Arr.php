<?php

declare(strict_types=1);

namespace PhpUtility;

/**
 * Static helpers for common array operations.
 */
final class Arr
{
    /**
     * Remove the element at $index, reindexing the array.
     */
    public static function removeAt(array &$arr, int $index): void
    {
        array_splice($arr, $index, 1);
    }

    /**
     * Remove the element with the given key, preserving other keys.
     *
     * @param int|string $key
     */
    public static function removeKey(array &$arr, $key): void
    {
        unset($arr[$key]);
    }

    /**
     * Insert a value at $index, shifting later elements right.
     *
     * @param mixed $value
     */
    public static function insertAt(array &$arr, $value, int $index): void
    {
        array_splice($arr, $index, 0, [$value]);
    }

    /**
     * Extract a slice of $length elements starting at $offset,
     * preserving keys.
     */
    public static function slice(array $arr, int $offset, ?int $length = null): array
    {
        return array_slice($arr, $offset, $length, true);
    }

    public static function merge(array $first, array $second): array
    {
        return array_merge($first, $second);
    }

    /**
     * @param mixed $value
     */
    public static function push(array &$arr, $value): int
    {
        return array_push($arr, $value);
    }

    /**
     * @return mixed the removed value, or null when the array is empty
     */
    public static function pop(array &$arr)
    {
        return array_pop($arr);
    }

    public static function length(array $arr): int
    {
        return count($arr);
    }

    /**
     * First key whose value strictly equals $value, or false if absent.
     * Always compare the result with === false.
     *
     * @param mixed $value
     * @return int|string|false
     */
    public static function find(array $arr, $value)
    {
        return array_search($value, $arr, true);
    }

    public static function contains(array $arr, $value): bool
    {
        return in_array($value, $arr, true);
    }

    /**
     * @return mixed the first value, or null when the array is empty
     */
    public static function first(array $arr)
    {
        return empty($arr) ? null : reset($arr);
    }

    /**
     * @return mixed the last value, or null when the array is empty
     */
    public static function last(array $arr)
    {
        return empty($arr) ? null : end($arr);
    }

    public static function sort(array &$arr): void
    {
        sort($arr);
    }

    public static function reverseSort(array &$arr): void
    {
        rsort($arr);
    }

    public static function sortByKey(array &$arr): void
    {
        ksort($arr);
    }

    public static function reverseSortByKey(array &$arr): void
    {
        krsort($arr);
    }

    /**
     * Split a delimited string into an array.
     *
     * Arr::fromString('google.com+localhost+8080', '+')
     */
    public static function fromString(string $str, string $delimiter): array
    {
        return explode($delimiter, $str);
    }

    /**
     * Join array values into a delimited string.
     *
     * Arr::toString(['google.com', 'localhost', '8080'], '+')
     */
    public static function toString(array $arr, string $delimiter): string
    {
        return implode($delimiter, $arr);
    }
}
