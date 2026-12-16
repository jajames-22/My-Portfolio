<?php
$pageTitle = 'Manage Skills (My Advantages)';
require_once __DIR__ . '/auth_check.php';

$db = getDb();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM skills WHERE id = ?")->execute([$id]);
    setFlash('admin', 'Skill deleted successfully!');
    header("Location: skills.php");
    exit;
}

// Handle Move Up / Move Down
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];

    if ($action === 'move_up') {
        $curr = $db->query("SELECT id, sort_order FROM skills WHERE id = $id")->fetch();
        if ($curr) {
            $prev = $db->query("SELECT id, sort_order FROM skills WHERE sort_order < {$curr['sort_order']} ORDER BY sort_order DESC LIMIT 1")->fetch();
            if ($prev) {
                $db->exec("UPDATE skills SET sort_order = {$prev['sort_order']} WHERE id = {$curr['id']}");
                $db->exec("UPDATE skills SET sort_order = {$curr['sort_order']} WHERE id = {$prev['id']}");
                setFlash('admin', 'Skill moved up!');
            }
        }
    } elseif ($action === 'move_down') {
        $curr = $db->query("SELECT id, sort_order FROM skills WHERE id = $id")->fetch();
        if ($curr) {
            $next = $db->query("SELECT id, sort_order FROM skills WHERE sort_order > {$curr['sort_order']} ORDER BY sort_order ASC LIMIT 1")->fetch();
            if ($next) {
                $db->exec("UPDATE skills SET sort_order = {$next['sort_order']} WHERE id = {$curr['id']}");
                $db->exec("UPDATE skills SET sort_order = {$curr['sort_order']} WHERE id = {$next['id']}");
                setFlash('admin', 'Skill moved down!');
            }
        }
    }
    header("Location: skills.php");
    exit;
}

// Handle Add / Edit POST
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $editStmt = $db->prepare("SELECT * FROM skills WHERE id = ?");
    $editStmt->execute([$editId]);
    $editItem = $editStmt->fetch();
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $percentage = max(0, min(100, (int)($_POST['percentage'] ?? 0)));
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    $iconPath = trim($_POST['icon_path'] ?? 'assets/advantages logo/hcj.png');

    // Handle Icon File Upload
    if (!empty($_FILES['icon_file']['name'])) {
        $uploaded = uploadImage($_FILES['icon_file'], 'assets/advantages logo/');
        if ($uploaded) {
            $iconPath = $uploaded;
        }
    }

    if (!empty($_POST['skill_id'])) {
        // Update existing
        $skillId = (int)$_POST['skill_id'];
        $stmt = $db->prepare("UPDATE skills SET name = ?, percentage = ?, icon = ?, sort_order = ?, is_active = ? WHERE id = ?");
        $stmt->execute([$name, $percentage, $iconPath, $sortOrder, $isActive, $skillId]);
        setFlash('admin', 'Skill updated successfully!');
    } else {
        // Insert new
        $stmt = $db->prepare("INSERT INTO skills (name, percentage, icon, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $percentage, $iconPath, $sortOrder, $isActive]);
        setFlash('admin', 'New skill added successfully!');
    }

    header("Location: skills.php");
    exit;
}

// Fetch all skills
$skills = $db->query("SELECT * FROM skills ORDER BY sort_order ASC")->fetchAll();
require_once __DIR__ . '/admin_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Manage Skills & Advantages</h1>
        <p class="page-subtitle">Add, edit, reorder, or update percentage for your skills and tool competencies.</p>
    </div>
    <?php if ($editItem): ?>
        <a href="skills.php" class="btn btn-secondary">+ Add New Skill Instead</a>
    <?php endif; ?>
</div>

<!-- Add or Edit Form Card -->
<div class="card">
    <div class="card-title"><?= $editItem ? 'Edit Skill: ' . e($editItem['name']) : 'Add New Skill' ?></div>
    
    <form action="skills.php" method="POST" enctype="multipart/form-data">
        <?php if ($editItem): ?>
            <input type="hidden" name="skill_id" value="<?= $editItem['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label for="name">Skill / Tool Name</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Figma, C++, PHP, React" value="<?= e($editItem['name'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="percentage">Proficiency Percentage (0 - 100%)</label>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <input type="range" id="percent_range" min="0" max="100" value="<?= (int)($editItem['percentage'] ?? 50) ?>" style="flex: 1;" oninput="document.getElementById('percentage').value = this.value">
                    <input type="number" id="percentage" name="percentage" class="form-control" min="0" max="100" value="<?= (int)($editItem['percentage'] ?? 50) ?>" style="width: 80px;" oninput="document.getElementById('percent_range').value = this.value" required>
                    <span>%</span>
                </div>
            </div>

            <div class="form-group">
                <label for="sort_order">Sort Order Index</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="<?= (int)($editItem['sort_order'] ?? (count($skills) + 1)) ?>">
            </div>

            <div class="form-group">
                <label style="margin-bottom: 12px;">Visibility Status</label>
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" <?= (!$editItem || $editItem['is_active']) ? 'checked' : '' ?>>
                    <span>Display this skill on portfolio</span>
                </label>
            </div>

            <div class="form-group full-width">
                <label for="icon_file">Skill Logo / Icon Image</label>
                <input type="file" id="icon_file" name="icon_file" class="form-control" accept="image/*">
                <input type="hidden" name="icon_path" value="<?= e($editItem['icon'] ?? 'assets/advantages logo/figma.png') ?>">
                
                <div class="file-preview">
                    <?php if (!empty($editItem['icon'])): ?>
                        <img src="../<?= e($editItem['icon']) ?>" alt="Icon" class="preview-thumb" onerror="this.src='../assets/advantages logo/figma.png'">
                    <?php endif; ?>
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">
                        Current file path: <code><?= e($editItem['icon'] ?? 'Upload a file or choose an existing icon') ?></code>
                    </span>
                </div>
            </div>
        </div>

        <div style="margin-top: 10px;">
            <button type="submit" class="btn btn-primary">
                <?= $editItem ? '💾 Update Skill' : '➕ Add Skill to Portfolio' ?>
            </button>
            <?php if ($editItem): ?>
                <a href="skills.php" class="btn btn-secondary" style="margin-left: 10px;">Cancel Edit</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Skills List Table -->
<div class="card">
    <div class="card-title">Current Skills (Arrangable)</div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th style="width: 80px;">Icon</th>
                    <th>Skill Name</th>
                    <th>Percentage</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($skills as $s): ?>
                    <tr>
                        <td style="text-align: center; font-weight: 600;"><?= $s['sort_order'] ?></td>
                        <td>
                            <div style="width: 44px; height: 44px; background: #222; border-radius: 8px; display: flex; align-items: center; justify-content: center; padding: 6px;">
                                <img src="../<?= e($s['icon']) ?>" alt="<?= e($s['name']) ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            </div>
                        </td>
                        <td><strong><?= e($s['name']) ?></strong></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="background: #282828; width: 100px; height: 8px; border-radius: 4px; overflow: hidden;">
                                    <div style="background: var(--primary); width: <?= (int)$s['percentage'] ?>%; height: 100%;"></div>
                                </div>
                                <span style="font-weight: 600;"><?= (int)$s['percentage'] ?>%</span>
                            </div>
                        </td>
                        <td>
                            <?= $s['is_active'] ? '<span class="badge badge-active">Active</span>' : '<span class="badge badge-inactive">Hidden</span>' ?>
                        </td>
                        <td style="text-align: right;">
                            <div class="order-controls">
                                <a href="skills.php?action=move_up&id=<?= $s['id'] ?>" class="order-btn" title="Move Up">▲</a>
                                <a href="skills.php?action=move_down&id=<?= $s['id'] ?>" class="order-btn" title="Move Down">▼</a>
                                <a href="skills.php?edit=<?= $s['id'] ?>" class="btn btn-secondary btn-sm" style="margin-left: 6px;">Edit</a>
                                <a href="skills.php?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('Are you sure you want to delete this skill?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
