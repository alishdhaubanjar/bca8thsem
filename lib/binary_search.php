<?php
/**
 * Perform a binary search over an array of associative arrays.
 * Assumes the array is already sorted by `$key`.
 * @param array $arr
 * @param string $key
 * @param string $value
 * @return int Index of found element or -1
 */
function binary_search_books(array $arr, string $key, string $value): int {
    $low = 0;
    $high = count($arr) - 1;
    $value = strtolower($value);
    while ($low <= $high) {
        $mid = intdiv($low + $high, 2);
        $midv = strtolower((string)($arr[$mid][$key] ?? ''));
        if ($midv === $value) return $mid;
        if ($midv < $value) {
            $low = $mid + 1;
        } else {
            $high = $mid - 1;
        }
    }
    return -1;
}
