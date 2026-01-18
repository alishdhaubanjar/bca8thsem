<?php
/**
 * Merge sort implementation for arrays of associative arrays (books).
 * @param array $arr List of associative arrays representing books
 * @param string $key Key to sort by (default: 'title')
 * @return array Sorted array
 */
function merge_sort_books(array $arr, string $key = 'title'): array {
    $n = count($arr);
    if ($n <= 1) return $arr;
    $mid = (int)($n / 2);
    $left = merge_sort_books(array_slice($arr, 0, $mid), $key);
    $right = merge_sort_books(array_slice($arr, $mid), $key);
    return _merge_books($left, $right, $key);
}

/**
 * Internal merge helper used by merge_sort_books.
 */
function _merge_books(array $a, array $b, string $key): array {
    $res = [];
    $i = $j = 0;
    while ($i < count($a) && $j < count($b)) {
        $av = strtolower((string)($a[$i][$key] ?? ''));
        $bv = strtolower((string)($b[$j][$key] ?? ''));
        if ($av <= $bv) {
            $res[] = $a[$i++];
        } else {
            $res[] = $b[$j++];
        }
    }
    while ($i < count($a)) $res[] = $a[$i++];
    while ($j < count($b)) $res[] = $b[$j++];
    return $res;
}
