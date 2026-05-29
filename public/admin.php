<?php

require __DIR__ . '/../lib/bootstrap.php';
require __DIR__ . '/../lib/layout.php';
require __DIR__ . '/../lib/readable_id.php';
require __DIR__ . '/../lib/document_search.php';
require __DIR__ . '/../lib/schedule.php';

$staff = current_staff();
$searchQuery = trim($_GET['q'] ?? '');
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');

    if ($title === '' || $body === '') {
        $error = 'Title and body are required.';
    } else {
        try {
            $publishAt = parse_publish_at_input($_POST['publish_at'] ?? '');
        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        }

        if ($error === null) {
            $readableId = allocate_readable_id($title, db());
            $stmt = db()->prepare('
                INSERT INTO documents (title, body, created_by, readable_id, publish_at)
                VALUES (?, ?, ?, ?, ?)
            ');
            $stmt->execute([$title, $body, $staff['id'], $readableId, $publishAt]);
            $docId = (int) db()->lastInsertId();

            $auditDetails = ['title' => $title, 'readable_id' => $readableId];
            if ($publishAt !== null) {
                $auditDetails['publish_at'] = $publishAt;
            }
            audit_log('create', 'document', $docId, $auditDetails);

            header('Location: /admin.php?created=' . $docId . '&readable_id=' . rawurlencode($readableId));
            exit;
        }
    }
}

$docs = search_documents($searchQuery, db());

render_header('Admin', $staff);
?>

<h1 class="page-title">Admin</h1>
<p class="page-subtitle">Create documents and generate share links for recipients.</p>

<?php if (!empty($_GET['created'])): ?>
    <div class="banner banner-success">
        Document <?= !empty($_GET['readable_id']) ? h($_GET['readable_id']) : '#' . (int) $_GET['created'] ?> created.
    </div>
<?php endif ?>

<?php if ($error): ?>
    <div class="banner banner-error"><?= h($error) ?></div>
<?php endif ?>

<section class="card">
    <h2 class="card-title">New document</h2>
    <form method="post">
        <div class="form-field">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div class="form-field">
            <label for="body">Body</label>
            <textarea id="body" name="body" required></textarea>
        </div>
        <div class="form-field">
            <label for="publish_at">Scheduled publish time (optional)</label>
            <input type="datetime-local" id="publish_at" name="publish_at">
        </div>
        <button type="submit" class="btn">Create document</button>
    </form>
</section>

<section class="card">
    <h2 class="card-title"><?= $searchQuery !== '' ? 'Search results' : 'Documents' ?></h2>
    <form method="get" class="search-form">
        <div class="form-field">
            <label for="q">Find document to share</label>
            <input
                type="search"
                id="q"
                name="q"
                value="<?= h($searchQuery) ?>"
                placeholder="Search by title or readable ID…"
            >
        </div>
        <button type="submit" class="btn">Search</button>
    </form>
    <?php if (empty($docs)): ?>
        <p class="empty"><?= $searchQuery !== '' ? 'No documents match your search.' : 'No documents yet.' ?></p>
    <?php else: ?>
        <table class="data">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Readable ID</th>
                    <th>Title</th>
                    <th>Schedule</th>
                    <th>Creator</th>
                    <th>Created</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($docs as $d): ?>
                    <tr>
                        <td class="id">#<?= (int) $d['id'] ?></td>
                        <td class="id"><?= h($d['readable_id']) ?></td>
                        <td><?= h($d['title']) ?></td>
                        <td><?= h(format_schedule_label($d['publish_at'] ?? null)) ?></td>
                        <td><?= h($d['creator_name']) ?></td>
                        <td><?= h($d['created_at']) ?></td>
                        <td><a href="/share.php?doc=<?= (int) $d['id'] ?>" class="btn-link">Create share →</a></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    <?php endif ?>
</section>

<?php render_footer(); ?>
