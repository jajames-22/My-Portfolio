<?php
$pageTitle = 'Manage Education & Experience';
require_once __DIR__ . '/auth_check.php';

$db = getDb();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM education_experience WHERE id = ?")->execute([$id]);
    setFlash('admin', 'Education entry deleted successfully!');
    header("Location: education.php");
    exit;
}

// Handle Move Up / Move Down
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];

    if ($action === 'move_up') {
        $curr = $db->query("SELECT id, sort_order FROM education_experience WHERE id = $id")->fetch();
        if ($curr) {
            $prev = $db->query("SELECT id, sort_order FROM education_experience WHERE sort_order < {$curr['sort_order']} ORDER BY sort_order DESC LIMIT 1")->fetch();
            if ($prev) {
                $db->exec("UPDATE education_experience SET sort_order = {$prev['sort_order']} WHERE id = {$curr['id']}");
                $db->exec("UPDATE education_experience SET sort_order = {$curr['sort_order']} WHERE id = {$prev['id']}");
                setFlash('admin', 'Timeline item moved up!');
            }
        }
    } elseif ($action === 'move_down') {
        $curr = $db->query("SELECT id, sort_order FROM education_experience WHERE id = $id")->fetch();
        if ($curr) {
            $next = $db->query("SELECT id, sort_order FROM education_experience WHERE sort_order > {$curr['sort_order']} ORDER BY sort_order ASC LIMIT 1")->fetch();
            if ($next) {
                $db->exec("UPDATE education_experience SET sort_order = {$next['sort_order']} WHERE id = {$curr['id']}");
                $db->exec("UPDATE education_experience SET sort_order = {$curr['sort_order']} WHERE id = {$next['id']}");
                setFlash('admin', 'Timeline item moved down!');
            }
        }
    }
    header("Location: education.php");
    exit;
}

// Handle Add / Edit
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM education_experience WHERE id = ?");
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $period = trim($_POST['period'] ?? '');
    $gridClass = trim($_POST['grid_class'] ?? 'y2011');
    $contentHtml = trim($_POST['content_html'] ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    if (!empty($_POST['entry_id'])) {
        $entryId = (int)$_POST['entry_id'];
        $stmt = $db->prepare("UPDATE education_experience SET period = ?, grid_class = ?, content_html = ?, sort_order = ?, is_active = ? WHERE id = ?");
        $stmt->execute([$period, $gridClass, $contentHtml, $sortOrder, $isActive, $entryId]);
        setFlash('admin', 'Timeline entry updated successfully!');
    } else {
        $stmt = $db->prepare("INSERT INTO education_experience (period, grid_class, content_html, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$period, $gridClass, $contentHtml, $sortOrder, $isActive]);
        setFlash('admin', 'New timeline entry added successfully!');
    }

    header("Location: education.php");
    exit;
}

$entries = $db->query("SELECT * FROM education_experience ORDER BY sort_order ASC")->fetchAll();
require_once __DIR__ . '/admin_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Manage Education & Experience</h1>
        <p class="page-subtitle">Add, edit, and arrange your academic history and experience cards.</p>
    </div>
    <?php if ($editItem): ?>
        <a href="education.php" class="btn btn-secondary">+ Add New Entry Instead</a>
    <?php endif; ?>
</div>

<!-- Add / Edit Form Card -->
<div class="card">
    <div class="card-title"><?= $editItem ? 'Edit Entry: ' . e($editItem['period']) : 'Add New Education / Experience Card' ?></div>

    <form action="education.php" method="POST">
        <?php if ($editItem): ?>
            <input type="hidden" name="entry_id" value="<?= $editItem['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label for="period">Period / Years</label>
                <input type="text" id="period" name="period" class="form-control" placeholder="e.g. 2018-2022, 2025-PRESENT" value="<?= e($editItem['period'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="grid_class">Grid Layout Slot</label>
                <select id="grid_class" name="grid_class" class="form-control">
                    <option value="y2011" <?= ($editItem['grid_class'] ?? '') === 'y2011' ? 'selected' : '' ?>>Top Left (y2011)</option>
                    <option value="y2018" <?= ($editItem['grid_class'] ?? '') === 'y2018' ? 'selected' : '' ?>>Bottom Left (y2018)</option>
                    <option value="y2022" <?= ($editItem['grid_class'] ?? '') === 'y2022' ? 'selected' : '' ?>>Middle Tall Column (y2022)</option>
                    <option value="y2025" <?= ($editItem['grid_class'] ?? '') === 'y2025' ? 'selected' : '' ?>>Right Tall Column (y2025)</option>
                </select>
                <span style="font-size: 0.8rem; color: var(--text-muted);">Defines which CSS grid cell this card snaps to.</span>
            </div>

            <div class="form-group">
                <label for="sort_order">Sort Order Index</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="<?= (int)($editItem['sort_order'] ?? (count($entries) + 1)) ?>">
            </div>

            <div class="form-group">
                <label style="margin-bottom: 12px;">Visibility Status</label>
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" <?= (!$editItem || $editItem['is_active']) ? 'checked' : '' ?>>
                    <span>Display this timeline card on portfolio</span>
                </label>
            </div>

            <div class="form-group full-width">
                <label for="content_html">Card Content (HTML)</label>
                <textarea id="content_html" name="content_html" class="form-control" rows="6" style="font-family: monospace; font-size: 0.88rem;" required><?= e($editItem['content_html'] ?? "<p class=\"top\">COLLEGE</p>\n<p class=\"main\">Western Mindanao State University</p>\n<div class=\"awards\">\n    <div class=\"green-dot\"></div>\n    <p class=\"award-name\">WITH HIGH HONORS</p>\n</div>") ?></textarea>
                <span style="font-size: 0.8rem; color: var(--text-secondary);">
                    Use <code>&lt;p class="top"&gt;CATEGORY&lt;/p&gt;</code>, <code>&lt;p class="main"&gt;School or Organization&lt;/p&gt;</code>, and <code>&lt;div class="awards"&gt;&lt;div class="green-dot"&gt;&lt;/div&gt;&lt;p class="award-name"&gt;AWARD&lt;/p&gt;&lt;/div&gt;</code>.
                </span>
            </div>
        </div>

        <div style="margin-top: 10px;">
            <button type="submit" class="btn btn-primary">
                <?= $editItem ? '💾 Update Timeline Entry' : '➕ Add Timeline Card' ?>
            </button>
            <?php if ($editItem): ?>
                <a href="education.php" class="btn btn-secondary" style="margin-left: 10px;">Cancel Edit</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Timeline Entries Table -->
<div class="card">
    <div class="card-title">Education & Experience Cards (Arrangable)</div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Period</th>
                    <th>Grid Class</th>
                    <th>Content Preview</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($entries as $e): ?>
                    <tr>
                        <td style="text-align: center; font-weight: 600;"><?= $e['sort_order'] ?></td>
                        <td><strong style="color: var(--primary);"><?= e($e['period']) ?></strong></td>
                        <td><code><?= e($e['grid_class']) ?></code></td>
                        <td style="max-width: 380px;">
                            <div style="background: #141414; padding: 10px 14px; border-radius: 6px; font-size: 0.82rem; border-left: 3px solid var(--primary);">
                                <?= $e['content_html'] ?>
                            </div>
                        </td>
                        <td>
                            <?= $e['is_active'] ? '<span class="badge badge-active">Active</span>' : '<span class="badge badge-inactive">Hidden</span>' ?>
                        </td>
                        <td style="text-align: right;">
                            <div class="order-controls">
                                <a href="education.php?action=move_up&id=<?= $e['id'] ?>" class="order-btn" title="Move Up">▲</a>
                                <a href="education.php?action=move_down&id=<?= $e['id'] ?>" class="order-btn" title="Move Down">▼</a>
                                <a href="education.php?edit=<?= $e['id'] ?>" class="btn btn-secondary btn-sm" style="margin-left: 6px;">Edit</a>
                                <a href="education.php?delete=<?= $e['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('Are you sure you want to delete this education entry?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
