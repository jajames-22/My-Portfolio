<?php
$pageTitle = 'Manage Social Links';
require_once __DIR__ . '/auth_check.php';

$db = getDb();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM social_links WHERE id = ?")->execute([$id]);
    setFlash('admin', 'Social link deleted successfully!');
    header("Location: social.php");
    exit;
}

// Handle Move Up / Move Down
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];

    if ($action === 'move_up') {
        $curr = $db->query("SELECT id, sort_order FROM social_links WHERE id = $id")->fetch();
        if ($curr) {
            $prev = $db->query("SELECT id, sort_order FROM social_links WHERE sort_order < {$curr['sort_order']} ORDER BY sort_order DESC LIMIT 1")->fetch();
            if ($prev) {
                $db->exec("UPDATE social_links SET sort_order = {$prev['sort_order']} WHERE id = {$curr['id']}");
                $db->exec("UPDATE social_links SET sort_order = {$curr['sort_order']} WHERE id = {$prev['id']}");
                setFlash('admin', 'Social link moved up!');
            }
        }
    } elseif ($action === 'move_down') {
        $curr = $db->query("SELECT id, sort_order FROM social_links WHERE id = $id")->fetch();
        if ($curr) {
            $next = $db->query("SELECT id, sort_order FROM social_links WHERE sort_order > {$curr['sort_order']} ORDER BY sort_order ASC LIMIT 1")->fetch();
            if ($next) {
                $db->exec("UPDATE social_links SET sort_order = {$next['sort_order']} WHERE id = {$curr['id']}");
                $db->exec("UPDATE social_links SET sort_order = {$curr['sort_order']} WHERE id = {$next['id']}");
                setFlash('admin', 'Social link moved down!');
            }
        }
    }
    header("Location: social.php");
    exit;
}

// Handle Add / Edit
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM social_links WHERE id = ?");
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $platform = trim($_POST['platform'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    $iconPath = trim($_POST['icon_path'] ?? 'assets/Icons/Github.png');

    // Handle Upload
    if (!empty($_FILES['icon_file']['name'])) {
        $uploaded = uploadImage($_FILES['icon_file'], 'assets/Icons/');
        if ($uploaded) {
            $iconPath = $uploaded;
        }
    }

    if (!empty($_POST['link_id'])) {
        $linkId = (int)$_POST['link_id'];
        $stmt = $db->prepare("UPDATE social_links SET platform = ?, url = ?, icon = ?, sort_order = ?, is_active = ? WHERE id = ?");
        $stmt->execute([$platform, $url, $iconPath, $sortOrder, $isActive, $linkId]);
        setFlash('admin', 'Social link updated successfully!');
    } else {
        $stmt = $db->prepare("INSERT INTO social_links (platform, url, icon, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$platform, $url, $iconPath, $sortOrder, $isActive]);
        setFlash('admin', 'New social link added successfully!');
    }

    header("Location: social.php");
    exit;
}

$links = $db->query("SELECT * FROM social_links ORDER BY sort_order ASC")->fetchAll();
require_once __DIR__ . '/admin_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Manage Social Media Links</h1>
        <p class="page-subtitle">Add, edit, and reorder social links shown in the top header and footer.</p>
    </div>
    <?php if ($editItem): ?>
        <a href="social.php" class="btn btn-secondary">+ Add New Link Instead</a>
    <?php endif; ?>
</div>

<!-- Add / Edit Form Card -->
<div class="card">
    <div class="card-title"><?= $editItem ? 'Edit Link: ' . e($editItem['platform']) : 'Add New Social Link' ?></div>

    <form action="social.php" method="POST" enctype="multipart/form-data">
        <?php if ($editItem): ?>
            <input type="hidden" name="link_id" value="<?= $editItem['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label for="platform">Platform Name</label>
                <input type="text" id="platform" name="platform" class="form-control" placeholder="e.g. GitHub, LinkedIn, Twitter" value="<?= e($editItem['platform'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="url">Profile / Page URL</label>
                <input type="url" id="url" name="url" class="form-control" placeholder="https://..." value="<?= e($editItem['url'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="sort_order">Sort Order Index</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="<?= (int)($editItem['sort_order'] ?? (count($links) + 1)) ?>">
            </div>

            <div class="form-group">
                <label style="margin-bottom: 12px;">Visibility Status</label>
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" <?= (!$editItem || $editItem['is_active']) ? 'checked' : '' ?>>
                    <span>Display this social link</span>
                </label>
            </div>

            <div class="form-group full-width">
                <label for="icon_file">Icon Image</label>
                <input type="file" id="icon_file" name="icon_file" class="form-control" accept="image/*">
                <input type="hidden" name="icon_path" value="<?= e($editItem['icon'] ?? 'assets/Icons/Github.png') ?>">

                <div class="file-preview">
                    <?php if (!empty($editItem['icon'])): ?>
                        <img src="../<?= e($editItem['icon']) ?>" alt="Icon" class="preview-thumb" onerror="this.src='../assets/Icons/Github.png'">
                    <?php endif; ?>
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">
                        Current file path: <code><?= e($editItem['icon'] ?? 'Choose an image file') ?></code>
                    </span>
                </div>
            </div>
        </div>

        <div style="margin-top: 10px;">
            <button type="submit" class="btn btn-primary">
                <?= $editItem ? '💾 Update Link' : '➕ Add Social Link' ?>
            </button>
            <?php if ($editItem): ?>
                <a href="social.php" class="btn btn-secondary" style="margin-left: 10px;">Cancel Edit</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Social Links Table -->
<div class="card">
    <div class="card-title">Social Links List (Arrangable)</div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th style="width: 70px;">Icon</th>
                    <th>Platform</th>
                    <th>URL</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($links as $l): ?>
                    <tr>
                        <td style="text-align: center; font-weight: 600;"><?= $l['sort_order'] ?></td>
                        <td>
                            <div style="width: 36px; height: 36px; background: #222; border-radius: 6px; display: flex; align-items: center; justify-content: center; padding: 6px;">
                                <img src="../<?= e($l['icon']) ?>" alt="<?= e($l['platform']) ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            </div>
                        </td>
                        <td><strong><?= e($l['platform']) ?></strong></td>
                        <td><a href="<?= e($l['url']) ?>" target="_blank" style="color: var(--primary); text-decoration: none;"><?= e($l['url']) ?></a></td>
                        <td>
                            <?= $l['is_active'] ? '<span class="badge badge-active">Active</span>' : '<span class="badge badge-inactive">Hidden</span>' ?>
                        </td>
                        <td style="text-align: right;">
                            <div class="order-controls">
                                <a href="social.php?action=move_up&id=<?= $l['id'] ?>" class="order-btn" title="Move Up">▲</a>
                                <a href="social.php?action=move_down&id=<?= $l['id'] ?>" class="order-btn" title="Move Down">▼</a>
                                <a href="social.php?edit=<?= $l['id'] ?>" class="btn btn-secondary btn-sm" style="margin-left: 6px;">Edit</a>
                                <a href="social.php?delete=<?= $l['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete('Are you sure you want to delete this social link?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
