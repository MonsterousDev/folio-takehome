<?php

require __DIR__ . '/../lib/bootstrap.php';
require __DIR__ . '/../lib/readable_id.php';
require __DIR__ . '/../lib/document_search.php';
require __DIR__ . '/../lib/schedule.php';

system('php ' . escapeshellarg(__DIR__ . '/../seed.php') . ' > /dev/null', $rc);
if ($rc !== 0) {
    fwrite(STDERR, "seed failed\n");
    exit(1);
}

$pass = 0;
$fail = 0;

function test(string $name, callable $fn): void {
    global $pass, $fail;
    try {
        $fn();
        echo "  [ok] {$name}\n";
        $pass++;
    } catch (Throwable $e) {
        echo "  [FAIL] {$name}: " . $e->getMessage() . "\n";
        $fail++;
    }
}

function assert_true($cond, string $msg = ''): void {
    if (!$cond) {
        throw new RuntimeException($msg !== '' ? $msg : 'expected true');
    }
}

echo "\nRunning tests:\n";

test('seeded share link resolves to the seeded document', function () {
    $stmt = db()->prepare('
        SELECT d.title
        FROM shares s
        JOIN documents d ON d.id = s.document_id
        LIMIT 1
    ');
    $stmt->execute();
    $row = $stmt->fetch();
    assert_true($row !== false, 'expected the seeded share to resolve');
    assert_true($row['title'] === 'Welcome Packet', 'unexpected title: ' . var_export($row['title'], true));
});

test('allocate_readable_id assigns slug and suffixes on title collision', function () {
    $pdo = db();
    $title = 'Onboarding Guide';
    $body = 'Guide body';

    $readableId = allocate_readable_id($title, $pdo);
    assert_true($readableId === 'onboarding-guide', 'first doc: ' . var_export($readableId, true));

    $stmt = $pdo->prepare('
        INSERT INTO documents (title, body, created_by, readable_id)
        VALUES (?, ?, 1, ?)
    ');
    $stmt->execute([$title, $body, $readableId]);

    $readableId2 = allocate_readable_id($title, $pdo);
    assert_true($readableId2 === 'onboarding-guide-2', 'second doc: ' . var_export($readableId2, true));

    $stmt->execute([$title, $body, $readableId2]);
});

test('search_documents prefix matches title and readable_id not substring', function () {
    $pdo = db();

    $stmt = $pdo->prepare('
        INSERT INTO documents (title, body, created_by, readable_id)
        VALUES (?, ?, 1, ?)
    ');
    $stmt->execute(['Budget Q1', 'Budget body', 'budget-q1']);

    $titles = array_column(search_documents('wel', $pdo), 'title');
    assert_true(in_array('Welcome Packet', $titles, true), 'wel should match Welcome Packet');
    assert_true(!in_array('Budget Q1', $titles, true), 'wel should not match Budget Q1');

    $titles = array_column(search_documents('bud', $pdo), 'title');
    assert_true(in_array('Budget Q1', $titles, true), 'bud should match Budget Q1');
    assert_true(!in_array('Welcome Packet', $titles, true), 'bud should not match Welcome Packet');

    assert_true(count(search_documents('packet', $pdo)) === 0, 'packet is substring not prefix');

    $titles = array_column(search_documents('welcome', $pdo), 'title');
    assert_true(in_array('Welcome Packet', $titles, true), 'welcome should match via readable_id');
});

test('document_is_visible respects publish_at in America/Chicago', function () {
    assert_true(document_is_visible(['publish_at' => null]), 'null publish_at is visible');
    assert_true(document_is_visible(['publish_at' => '']), 'empty publish_at is visible');
    assert_true(
        document_is_visible(['publish_at' => '2000-01-01 00:00:00']),
        'past publish_at is visible'
    );
    assert_true(
        !document_is_visible(['publish_at' => '2099-06-01 12:00:00']),
        'future publish_at is not visible'
    );

    $parsed = parse_publish_at_input('2099-01-01T00:00');
    assert_true($parsed === '2099-01-01 00:00:00', 'parse_publish_at_input: ' . var_export($parsed, true));
});

test('001_document_features migration applied and seed readable_id is welcome-packet', function () {
    $stmt = db()->prepare('SELECT 1 FROM schema_migrations WHERE filename = ?');
    $stmt->execute(['001_document_features.sql']);
    assert_true($stmt->fetch() !== false, 'expected 001_document_features.sql in schema_migrations');

    $stmt = db()->prepare('SELECT readable_id FROM documents WHERE title = ?');
    $stmt->execute(['Welcome Packet']);
    $row = $stmt->fetch();
    assert_true($row !== false, 'expected seeded Welcome Packet document');
    assert_true(
        $row['readable_id'] === 'welcome-packet',
        'unexpected readable_id: ' . var_export($row['readable_id'], true)
    );
});

echo "\n{$pass} passed, {$fail} failed.\n";
exit($fail > 0 ? 1 : 0);
