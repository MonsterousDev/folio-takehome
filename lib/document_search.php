<?php

function search_documents(string $query, PDO $pdo): array
{
    $sql = '
        SELECT d.*, s.name AS creator_name
        FROM documents d
        JOIN staff s ON s.id = d.created_by
    ';

    $query = trim($query);
    if ($query === '') {
        $sql .= ' ORDER BY d.created_at DESC';
        return $pdo->query($sql)->fetchAll();
    }

    $pattern = escape_like_prefix($query) . '%';
    $sql .= '
        WHERE LOWER(d.title) LIKE LOWER(?) ESCAPE \'\\\'
           OR LOWER(d.readable_id) LIKE LOWER(?) ESCAPE \'\\\'
        ORDER BY d.created_at DESC
    ';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$pattern, $pattern]);

    return $stmt->fetchAll();
}

function escape_like_prefix(string $value): string
{
    return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
}
