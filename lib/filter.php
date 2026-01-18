<?php
/**
 * Filter books by a query string matching title, author or isbn (case-insensitive).
 * @param array $books
 * @param string $q
 * @return array
 */
function filter_books_by_query(array $books, string $q): array {
    $q = strtolower(trim($q));
    if ($q === '') return $books;
    return array_values(array_filter($books, function($b) use ($q) {
        $hay = strtolower((string)($b['title'] ?? '')) . ' ' . strtolower((string)($b['author'] ?? '')) . ' ' . strtolower((string)($b['isbn'] ?? ''));
        return strpos($hay, $q) !== false;
    }));
}
