<?php

function run_migrations(PDO $pdo): void
{
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS schema_migrations (
            filename TEXT PRIMARY KEY,
            applied_at TEXT NOT NULL
        )
    ');

    $files = glob(__DIR__ . '/../migrations/*.sql');
    if ($files === false) {
        return;
    }
    sort($files);

    $check = $pdo->prepare('SELECT 1 FROM schema_migrations WHERE filename = ?');
    $insert = $pdo->prepare('
        INSERT INTO schema_migrations (filename, applied_at)
        VALUES (?, datetime(\'now\'))
    ');

    foreach ($files as $path) {
        $filename = basename($path);
        $check->execute([$filename]);
        if ($check->fetch()) {
            continue;
        }

        $pdo->exec(file_get_contents($path));
        $insert->execute([$filename]);
    }
}
