<?php
$pageTitle = 'Manage Testimonials';
require_once __DIR__ . '/auth_check.php';

$db = getDb();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM testimonials WHERE id = ?")->execute([$id]);
    setFlash('admin', 'Testimonial deleted successfully!');
    header("Location: testimonials.php");
    exit;
}

// Handle Move Up / Move Down
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];

    if ($action === 'move_up') {
        $curr = $db->query("SELECT id, sort_order FROM testimonials WHERE id = $id")->fetch();
        if ($curr) {
            $prev = $db->query("SELECT id, sort_order FROM testimonials WHERE sort_order < {$curr['sort_order']} ORDER BY sort_order DESC LIMIT 1")->fetch();
            if ($prev) {
                $db->exec("UPDATE testimonials SET sort_order = {$prev['sort_order']} WHERE id = {$curr['id']}");
                $db->exec("UPDATE testimonials SET sort_order = {$curr['sort_order']} WHERE id = {$prev['id']}");
                setFlash('admin', 'Testimonial moved up!');
            }
        }
    } elseif ($action === 'move_down') {
        $curr = $db->query("SELECT id, sort_order FROM testimonials WHERE id = $id")->fetch();
        if ($curr) {
            $next = $db->query("SELECT id, sort_order FROM testimonials WHERE sort_order > {$curr['sort_order']} ORDER BY sort_order ASC LIMIT 1")->fetch();
            if ($next) {
                $db->exec("UPDATE testimonials SET sort_order = {$next['sort_order']} WHERE id = {$curr['id']}");
                $db->exec("UPDATE testimonials SET sort_order = {$curr['sort_order']} WHERE id = {$next['id']}");
                setFlash('admin', 'Testimonial moved down!');
            }
        }
    }
    header("Location: testimonials.php");
    exit;
}

// Handle Add / Edit
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $quote = trim($_POST['quote'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    if (!empty($_POST['testimonial_id'])) {
        $tId = (int)$_POST['testimonial_id'];
        $stmt = $db->prepare("UPDATE testimonials SET quote = ?, author = ?, role = ?, sort_order = ?, is_active = ? WHERE id = ?");
        $stmt->execute([$quote, $author, $role, $sortOrder, $isActive, $tId]);
        setFlash('admin', 'Testimonial updated successfully!');
    } else {
        $stmt = $db->prepare("INSERT INTO testimonials (quote, author, role, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$quote, $author, $role, $sortOrder, $isActive]);
        setFlash('admin', 'New testimonial added successfully!');
    }

    header("Location: testimonials.php");
    exit;
}

$testimonials = $db->query("SELECT * FROM testimonials ORDER BY sort_order ASC")->fetchAll();
require_once __DIR__ . '/admin_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Manage Testimonials</h1>
        <p class="page-subtitle">Add, edit, and rearrange quotes and reviews from professors, clients, and colleagues.</p>
    </div>
    <?php if ($editItem): ?>
        <a href="testimonials.php" class="btn btn-secondary">+ Add New Testimonial Instead</a>
    <?php endif; ?>
</div>

<!-- Add / Edit Form Card -->
<div class="card">
    <div class="card-title"><?= $editItem ? 'Edit Testimonial by ' . e($editItem['author']) : 'Add New Testimonial' ?></div>

    <form action="testimonials.php" method="POST">
        <?php if ($editItem): ?>
            <input type="hidden" name="testimonial_id" value="<?= $editItem['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group full-width">
                <label for="quote">Quote / Recommendation Text</label>
                <textarea id="quote" name="quote" class="form-control" rows="3" placeholder="e.g. Dedicated, organized, and always dependable during project deadlines." required><?= e($editItem['quote'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="author">Author Name</label>
                <input type="text" id="author" name="author" class="form-control" placeholder="e.g. Graziella Saavedra, Adrian Rivera, Joebert Sintoy" value="<?= e($editItem['author'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="role">Role / Position / Relationship</label>
                <input type="text" id="role" name="role" class="form-control" placeholder="e.g. Classmate" value="<?= e($editItem['role'] ?? 'Classmate') ?>" required>
            </div>

            <div class="form-group">
                <label for="sort_order">Sort Order Index</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="<?= (int)($editItem['sort_order'] ?? (count($testimonials) + 1)) ?>">
            </div>

            <div class="form-group">
                <label style="margin-bottom: 12px;">Visibility Status</label>
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" <?= (!$editItem || $editItem['is_active']) ? 'checked' : '' ?>>
                    <span>Display this testimonial in the slider</span>
                </label>
            </div>
        </div>

        <div style="margin-top: 10px;">
            <button type="submit" class="btn btn-primary">
                <?= $editItem ? '💾 Update Testimonial' : '➕ Add Testimonial' ?>
            </button>
            <?php if ($editItem): ?>
                <a href="testimonials.php" class="btn btn-secondary" style="margin-left: 10px;">Cancel Edit</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Testimonials List Table -->
<div class="card">
    <div class="card-title">Testimonials List (Arrangable)</div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Quote</th>
                    <th>Author</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($testimonials as $t): ?>
                    <tr>
                        <td style="text-align: center; font-weight: 600;"><?= $t['sort_order'] ?></td>
                        <td style="max-width: 320px;"><em>“<?= e($t['quote']) ?>”</em></td>
                        <td><strong><?= e($t['author']) ?></strong></td>
                        <td style="color: var(--text-secondary);"><?= e($t['role']) ?></td>
                        <td>
                            <?= $t['is_active'] ? '<span class="badge badge-active">Active</span>' : '<span class="badge badge-inactive">Hidden</span>' ?>
                        </td>
                        <td style="text-align: right;">
                            <div class="order-controls">
                                <a href="testimonials.php?action=move_up&id=<?= $t['id'] ?>" class="order-btn" title="Move Up">▲</a>
                                <a href="testimonials.php?action=move_down&id=<?= $t['id'] ?>" class="order-btn" title="Move Down">▼</a>
                                <a href="testimonials.php?edit=<?= $t['id'] ?>" class="btn btn-secondary btn-sm" style="margin-left: 6px;">Edit</a>
                                <a href="testimonials.php?delete=<?= $t['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('Are you sure you want to delete this testimonial?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
