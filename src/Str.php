<?php

declare(strict_types=1);

namespace PhpUtility;

/**
 * Static helpers for common string operations.
 */
final class Str
{
    public static function length(string $str): int
    {
        return strlen($str);
    }

    public static function countWords(string $str): int
    {
        return str_word_count($str);
    }

    /**
     * Count how many times $needle occurs inside $haystack.
     */
    public static function countOccurrences(string $haystack, string $needle): int
    {
        return substr_count($haystack, $needle);
    }

    /**
     * Return the part of $haystack starting at the first occurrence of
     * $needle, or the part before it when $beforeNeedle is true.
     *
     * @return string|false false when $needle is not found
     */
    public static function findAfter(string $haystack, string $needle, bool $beforeNeedle = false)
    {
        return strstr($haystack, $needle, $beforeNeedle);
    }

    /**
     * Case-insensitive variant of findAfter().
     *
     * @return string|false false when $needle is not found
     */
    public static function findAfterIgnoreCase(string $haystack, string $needle, bool $beforeNeedle = false)
    {
        return stristr($haystack, $needle, $beforeNeedle);
    }

    /**
     * Position of the first occurrence of $needle, or false if absent.
     * Always compare the result with === false.
     *
     * @return int|false
     */
    public static function find(string $haystack, string $needle)
    {
        return strpos($haystack, $needle);
    }

    public static function wrap(string $str, int $width = 75, string $break = "\n", bool $cut = false): string
    {
        return wordwrap($str, $width, $break, $cut);
    }

    public static function substring(string $str, int $start, ?int $length = null): string
    {
        return $length === null ? substr($str, $start) : substr($str, $start, $length);
    }

    public static function trim(string $str, string $characters = " \t\n\r\0\x0B"): string
    {
        return trim($str, $characters);
    }

    public static function trimLeft(string $str, string $characters = " \t\n\r\0\x0B"): string
    {
        return ltrim($str, $characters);
    }

    public static function trimRight(string $str, string $characters = " \t\n\r\0\x0B"): string
    {
        return rtrim($str, $characters);
    }

    /**
     * Replace every occurrence of $search with $replacement.
     */
    public static function replace(string $str, string $search, string $replacement, ?int &$count = null): string
    {
        return str_replace($search, $replacement, $str, $count);
    }

    /**
     * Translate characters: each character in $from is replaced by the
     * character at the same position in $to.
     */
    public static function translate(string $str, string $from, string $to): string
    {
        return strtr($str, $from, $to);
    }

    public static function lower(string $str): string
    {
        return strtolower($str);
    }

    public static function upper(string $str): string
    {
        return strtoupper($str);
    }

    public static function firstLower(string $str): string
    {
        return lcfirst($str);
    }

    public static function firstUpper(string $str): string
    {
        return ucfirst($str);
    }

    public static function wordsUpper(string $str): string
    {
        return ucwords($str);
    }
}
