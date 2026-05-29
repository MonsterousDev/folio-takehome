<?php

require __DIR__ . '/../lib/bootstrap.php';
require __DIR__ . '/../lib/layout.php';
require __DIR__ . '/../lib/schedule.php';

$staff = current_staff();
$docId = (int) ($_GET['doc'] ?? 0);
$stmt = db()->prepare('SELECT * FROM documents WHERE id = ?');
$stmt->execute([$docId]);
$doc = $stmt->fetch();

if (!$doc) {
    http_response_code(404);
    render_header('Not found', $staff);
    ?>
    <div class="banner banner-error">Document not found.</div>
    <p><a href="/admin.php" class="back-link">← back to admin</a></p>
    <?php
    render_footer();
    exit;
}

$error = null;
$scheduleMessage = null;
$created_token = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['clear_schedule'])) {
        $stmt = db()->prepare('UPDATE documents SET publish_at = NULL WHERE id = ?');
        $stmt->execute([$doc['id']]);
        audit_log('schedule', 'document', (int) $doc['id'], ['publish_at' => null]);
        $scheduleMessage = 'Schedule cleared. Document is visible to recipients immediately.';
        $stmt = db()->prepare('SELECT * FROM documents WHERE id = ?');
        $stmt->execute([$docId]);
        $doc = $stmt->fetch();
    } elseif (isset($_POST['save_schedule'])) {
        try {
            $publishAt = parse_publish_at_input($_POST['publish_at'] ?? '');
            $stmt = db()->prepare('UPDATE documents SET publish_at = ? WHERE id = ?');
            $stmt->execute([$publishAt, $doc['id']]);
            audit_log('schedule', 'document', (int) $doc['id'], ['publish_at' => $publishAt]);
            $scheduleMessage = $publishAt === null
                ? 'Schedule cleared. Document is visible to recipients immediately.'
                : 'Schedule updated.';
            $stmt = db()->prepare('SELECT * FROM documents WHERE id = ?');
            $stmt->execute([$docId]);
            $doc = $stmt->fetch();
        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        }
    } else {
        $email = trim($_POST['email'] ?? '');
        if ($email === '') {
            $error = 'Recipient email is required.';
        } else {
            $token = random_token();
            $stmt = db()->prepare('
                INSERT INTO shares (document_id, token, recipient_email)
                VALUES (?, ?, ?)
            ');
            $stmt->execute([$doc['id'], $token, $email]);
            $shareId = (int) db()->lastInsertId();
            audit_log('create', 'share', $shareId, [
                'document_id' => $doc['id'],
                'recipient_email' => $email,
            ]);
            $created_token = $token;
        }
    }
}

render_header('Share · ' . $doc['title'], $staff);
?>

<a href="/admin.php" class="back-link">← back to admin</a>

<h1 class="page-title">Share "<?= h($doc['title']) ?>"</h1>
<p class="page-subtitle">Generate a one-time link for a recipient.</p>

<?php if ($error): ?>
    <div class="banner banner-error"><?= h($error) ?></div>
<?php endif ?>

<?php if ($scheduleMessage): ?>
    <div class="banner banner-success"><?= h($scheduleMessage) ?></div>
<?php endif ?>

<?php if ($created_token): ?>
    <div class="banner banner-success">
        Share link ready:
        <code>http://<?= h($_SERVER['HTTP_HOST']) ?>/view.php?token=<?= h($created_token) ?></code>
    </div>
<?php endif ?>

<section class="card">
    <h2 class="card-title">Scheduled publish time</h2>
    <p class="meta">Current: <?= h(format_schedule_label($doc['publish_at'] ?? null)) ?></p>
    <form method="post">
        <div class="form-field">
            <label for="publish_at">Publish at</label>
            <input
                type="datetime-local"
                id="publish_at"
                name="publish_at"
                value="<?= h(publish_at_to_datetime_local($doc['publish_at'] ?? null)) ?>"
            >
        </div>
        <button type="submit" name="save_schedule" value="1" class="btn">Save schedule</button>
        <button type="submit" name="clear_schedule" value="1" class="btn">Clear schedule</button>
    </form>
</section>

<section class="card">
    <h2 class="card-title">Create share link</h2>
    <form method="post">
        <div class="form-field">
            <label for="email">Recipient email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <button type="submit" class="btn">Generate link</button>
    </form>
</section>

<?php render_footer(); ?>
