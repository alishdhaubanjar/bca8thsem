<?php
/**
 * Recommend books using a small heuristic.
 * Matches category, author, and title-word overlap, and prefers available items.
 * @param array $books
 * @param array|null $target Optional target book info (category/author/title/id)
 * @param int $limit Max results
 * @return array
 */
function recommend_books(array $books, ?array $target = null, int $limit = 5): array {
    if (empty($books)) return [];
    if ($target === null) {
        $catScores = [];
        foreach ($books as $b) {
            $cat = strtolower((string)($b['category'] ?? ''));
            $catScores[$cat] = ($catScores[$cat] ?? 0) + intval($b['available_count'] ?? 0);
        }
        arsort($catScores);
        $topCat = key($catScores) ?: null;
        $target = ['category' => $topCat];
    }

    $scores = [];
    $tCat = strtolower((string)($target['category'] ?? ''));
    $tAuthor = strtolower((string)($target['author'] ?? ''));
    $tTitleWords = array_filter(array_map('trim', preg_split('/\s+/', strtolower((string)($target['title'] ?? '')))));

    foreach ($books as $b) {
        $score = 0;
        if (strtolower((string)($b['category'] ?? '')) === $tCat && $tCat !== '') {
            $score += 40;
        }
        if ($tAuthor !== '' && strtolower((string)($b['author'] ?? '')) === $tAuthor) {
            $score += 30;
        }
        $bw = strtolower((string)($b['title'] ?? ''));
        foreach ($tTitleWords as $w) {
            if ($w !== '' && strpos($bw, $w) !== false) $score += 5;
        }
        $score += min(10, intval($b['available_count'] ?? 0));
        if (!empty($target['id']) && isset($b['id']) && $b['id'] === $target['id']) {
            $score -= 1000;
        }
        $scores[] = ['score' => $score, 'book' => $b];
    }

    usort($scores, function($a, $b){
        return $b['score'] <=> $a['score'];
    });
    $out = [];
    foreach ($scores as $s) {
        if (count($out) >= $limit) break;
        $out[] = $s['book'];
    }
    return $out;
}
