<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/seo.php';
require_once __DIR__ . '/includes/middleware.php';

$pageTitle = 'Page SEO';
$activePage = 'seo';
$pages = seo_pages();
$message = '';
$error = '';
$settings = [];

try {
    seo_ensure_table($pdo);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!csrf_verify((string) ($_POST['csrf_token'] ?? ''))) {
            throw new RuntimeException('Invalid request. Please refresh and try again.');
        }
        $key = (string) ($_POST['page_key'] ?? '');
        $title = trim((string) ($_POST['meta_title'] ?? ''));
        $description = trim((string) ($_POST['meta_description'] ?? ''));
        if (!isset($pages[$key]) || $title === '' || $description === '' || mb_strlen($title) > 180 || mb_strlen($description) > 255) {
            throw new RuntimeException('Select a valid page and enter a title (up to 180 characters) and description (up to 255 characters).');
        }
        $stmt = $pdo->prepare('INSERT INTO page_seo (page_key, meta_title, meta_description) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE meta_title = VALUES(meta_title), meta_description = VALUES(meta_description)');
        $stmt->execute([$key, $title, $description]);
        $message = $pages[$key][0] . ' SEO settings saved.';
    }
    foreach ($pdo->query('SELECT page_key, meta_title, meta_description FROM page_seo')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $settings[$row['page_key']] = $row;
    }
} catch (Throwable $e) {
    error_log('Page SEO: ' . $e->getMessage());
    $error = $e instanceof RuntimeException ? $e->getMessage() : 'SEO settings are unavailable. Please check the database configuration.';
}

require __DIR__ . '/includes/header.php';
?>
<div class="page-header"><div class="page-header-left"><h4>Page SEO</h4><p>Update the search title and description for each main page. Blog posts have their own SEO settings under Blogs.</p></div></div>
<?php if ($message): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
<div class="row g-4">
<?php foreach ($pages as $key => $page): $saved = $settings[$key] ?? []; ?>
    <div class="col-lg-6"><div class="admin-card"><div class="admin-card-header"><h6 class="admin-card-title"><?= h($page[0]) ?></h6></div>
        <div class="admin-card-body"><form method="post">
            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
            <input type="hidden" name="page_key" value="<?= h($key) ?>">
            <div class="mb-3"><label class="admin-form-label" for="title-<?= h($key) ?>">SEO title</label><input class="admin-form-control" id="title-<?= h($key) ?>" name="meta_title" maxlength="180" required value="<?= h($saved['meta_title'] ?? $page[1]) ?>"></div>
            <div class="mb-3"><label class="admin-form-label" for="description-<?= h($key) ?>">Meta description</label><textarea class="admin-form-control" id="description-<?= h($key) ?>" name="meta_description" maxlength="255" rows="3" required><?= h($saved['meta_description'] ?? $page[2]) ?></textarea></div>
            <button class="btn-primary-admin" type="submit">Save <?= h($page[0]) ?></button>
        </form></div>
    </div></div>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
