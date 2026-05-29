<?php

function slug_from_title(string $title): string
{
    $slug = strtolower($title);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
    $slug = trim($slug, '-');

    if (strlen($slug) > 40) {
        $slug = rtrim(substr($slug, 0, 40), '-');
    }

    if ($slug === '') {
        $slug = 'doc-' . substr(bin2hex(random_bytes(2)), 0, 4);
    }

    return $slug;
}

function allocate_readable_id(string $title, PDO $pdo): string
{
    $base = slug_from_title($title);
    $candidate = $base;
    $n = 2;

    while (readable_id_taken($candidate, $pdo)) {
        $candidate = $base . '-' . $n;
        $n++;
    }

    return $candidate;
}

function readable_id_taken(string $readableId, PDO $pdo): bool
{
    $stmt = $pdo->prepare('SELECT 1 FROM documents WHERE readable_id = ? LIMIT 1');
    $stmt->execute([$readableId]);

    return $stmt->fetch() !== false;
}
