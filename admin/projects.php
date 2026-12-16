<?php
$pageTitle = 'Manage Featured Projects';
require_once __DIR__ . '/auth_check.php';

$db = getDb();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM projects WHERE id = ?")->execute([$id]);
    setFlash('admin', 'Project deleted successfully!');
    header("Location: projects.php");
    exit;
}

// Handle Move Up / Move Down
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];

    if ($action === 'move_up') {
        $curr = $db->query("SELECT id, sort_order FROM projects WHERE id = $id")->fetch();
        if ($curr) {
            $prev = $db->query("SELECT id, sort_order FROM projects WHERE sort_order < {$curr['sort_order']} ORDER BY sort_order DESC LIMIT 1")->fetch();
            if ($prev) {
                $db->exec("UPDATE projects SET sort_order = {$prev['sort_order']} WHERE id = {$curr['id']}");
                $db->exec("UPDATE projects SET sort_order = {$curr['sort_order']} WHERE id = {$prev['id']}");
                setFlash('admin', 'Project moved up!');
            }
        }
    } elseif ($action === 'move_down') {
        $curr = $db->query("SELECT id, sort_order FROM projects WHERE id = $id")->fetch();
        if ($curr) {
            $next = $db->query("SELECT id, sort_order FROM projects WHERE sort_order > {$curr['sort_order']} ORDER BY sort_order ASC LIMIT 1")->fetch();
            if ($next) {
                $db->exec("UPDATE projects SET sort_order = {$next['sort_order']} WHERE id = {$curr['id']}");
                $db->exec("UPDATE projects SET sort_order = {$curr['sort_order']} WHERE id = {$next['id']}");
                setFlash('admin', 'Project moved down!');
            }
        }
    }
    header("Location: projects.php");
    exit;
}

// Handle Add / Edit
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $link = trim($_POST['link'] ?? '#');
    $linkText = trim($_POST['link_text'] ?? 'View Project ➜');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    $imagePath = trim($_POST['image_path'] ?? 'assets/projects/project 1.png');

    // Handle Image Upload
    if (!empty($_FILES['project_image_file']['name'])) {
        $uploaded = uploadImage($_FILES['project_image_file'], 'assets/projects/');
        if ($uploaded) {
            $imagePath = $uploaded;
        }
    }

    if (!empty($_POST['project_id'])) {
        $projId = (int)$_POST['project_id'];
        $stmt = $db->prepare("UPDATE projects SET title = ?, description = ?, image = ?, link = ?, link_text = ?, sort_order = ?, is_active = ? WHERE id = ?");
        $stmt->execute([$title, $description, $imagePath, $link, $linkText, $sortOrder, $isActive, $projId]);
        setFlash('admin', 'Project updated successfully!');
    } else {
        $stmt = $db->prepare("INSERT INTO projects (title, description, image, link, link_text, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $imagePath, $link, $linkText, $sortOrder, $isActive]);
        setFlash('admin', 'New project added successfully!');
    }

    header("Location: projects.php");
    exit;
}

$projects = $db->query("SELECT * FROM projects ORDER BY sort_order ASC")->fetchAll();
require_once __DIR__ . '/admin_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Manage Featured Projects</h1>
        <p class="page-subtitle">Add, edit, arrange, or upload screenshots for projects displayed in the carousel slider.</p>
    </div>
    <?php if ($editItem): ?>
        <a href="projects.php" class="btn btn-secondary">+ Add New Project Instead</a>
    <?php endif; ?>
</div>

<!-- Add / Edit Form Card -->
<div class="card">
    <div class="card-title"><?= $editItem ? 'Edit Project: ' . e($editItem['title']) : 'Add New Featured Project' ?></div>

    <form action="projects.php" method="POST" enctype="multipart/form-data">
        <?php if ($editItem): ?>
            <input type="hidden" name="project_id" value="<?= $editItem['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label for="title">Project Title</label>
                <input type="text" id="title" name="title" class="form-control" placeholder="e.g. Fair Fare, PokeDex" value="<?= e($editItem['title'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="link">Project Link (URL)</label>
                <input type="text" id="link" name="link" class="form-control" placeholder="https://... or #" value="<?= e($editItem['link'] ?? '#') ?>" required>
            </div>

            <div class="form-group">
                <label for="link_text">Button / Link Text</label>
                <input type="text" id="link_text" name="link_text" class="form-control" value="<?= e($editItem['link_text'] ?? 'View Project ➜') ?>" required>
            </div>

            <div class="form-group">
                <label for="sort_order">Sort Order Index</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="<?= (int)($editItem['sort_order'] ?? (count($projects) + 1)) ?>">
            </div>

            <div class="form-group full-width">
                <label for="description">Short Description</label>
                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Brief 1-2 sentence description..." required><?= e($editItem['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group full-width">
                <label for="project_image_file">Project Screenshot / Cover Image</label>
                <input type="file" id="project_image_file" name="project_image_file" class="form-control" accept="image/*">
                <input type="hidden" name="image_path" value="<?= e($editItem['image'] ?? 'assets/projects/project 1.png') ?>">

                <div class="file-preview">
                    <?php if (!empty($editItem['image'])): ?>
                        <img src="../<?= e($editItem['image']) ?>" alt="Preview" class="preview-thumb" onerror="this.src='../assets/projects/project 1.png'">
                    <?php endif; ?>
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">
                        Current file path: <code><?= e($editItem['image'] ?? 'Upload an image') ?></code>
                    </span>
                </div>
            </div>

            <div class="form-group full-width">
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" <?= (!$editItem || $editItem['is_active']) ? 'checked' : '' ?>>
                    <span>Display this project in the carousel</span>
                </label>
            </div>
        </div>

        <div style="margin-top: 10px;">
            <button type="submit" class="btn btn-primary">
                <?= $editItem ? '💾 Update Project' : '➕ Add Project' ?>
            </button>
            <?php if ($editItem): ?>
                <a href="projects.php" class="btn btn-secondary" style="margin-left: 10px;">Cancel Edit</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Projects Table -->
<div class="card">
    <div class="card-title">Projects List (Arrangable)</div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th style="width: 100px;">Image</th>
                    <th>Title & Description</th>
                    <th>Link</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $p): ?>
                    <tr>
                        <td style="text-align: center; font-weight: 600;"><?= $p['sort_order'] ?></td>
                        <td>
                            <img src="../<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" style="width: 70px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color);">
                        </td>
                        <td>
                            <strong style="font-size: 1rem; color: #fff;"><?= e($p['title']) ?></strong>
                            <p style="font-size: 0.82rem; color: var(--text-secondary); margin-top: 4px;"><?= e($p['description']) ?></p>
                        </td>
                        <td>
                            <a href="<?= e($p['link']) ?>" target="_blank" style="color: var(--primary); text-decoration: none; font-size: 0.85rem;">
                                <?= e($p['link_text']) ?>
                            </a>
                        </td>
                        <td>
                            <?= $p['is_active'] ? '<span class="badge badge-active">Active</span>' : '<span class="badge badge-inactive">Hidden</span>' ?>
                        </td>
                        <td style="text-align: right;">
                            <div class="order-controls">
                                <a href="projects.php?action=move_up&id=<?= $p['id'] ?>" class="order-btn" title="Move Up">▲</a>
                                <a href="projects.php?action=move_down&id=<?= $p['id'] ?>" class="order-btn" title="Move Down">▼</a>
                                <a href="projects.php?edit=<?= $p['id'] ?>" class="btn btn-secondary btn-sm" style="margin-left: 6px;">Edit</a>
                                <a href="projects.php?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('Are you sure you want to delete this project?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
