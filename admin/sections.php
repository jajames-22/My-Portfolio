<?php
$pageTitle = 'Arrange & Manage Sections';
require_once __DIR__ . '/auth_check.php';

$db = getDb();

// Handle Actions (Move Up, Move Down, Toggle Active)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];

    if ($action === 'move_up') {
        // Swap sort_order with previous item
        $curr = $db->query("SELECT id, sort_order FROM portfolio_sections WHERE id = $id")->fetch();
        if ($curr) {
            $prev = $db->query("SELECT id, sort_order FROM portfolio_sections WHERE sort_order < {$curr['sort_order']} ORDER BY sort_order DESC LIMIT 1")->fetch();
            if ($prev) {
                $db->exec("UPDATE portfolio_sections SET sort_order = {$prev['sort_order']} WHERE id = {$curr['id']}");
                $db->exec("UPDATE portfolio_sections SET sort_order = {$curr['sort_order']} WHERE id = {$prev['id']}");
                setFlash('admin', 'Section moved up!');
            }
        }
    } elseif ($action === 'move_down') {
        // Swap sort_order with next item
        $curr = $db->query("SELECT id, sort_order FROM portfolio_sections WHERE id = $id")->fetch();
        if ($curr) {
            $next = $db->query("SELECT id, sort_order FROM portfolio_sections WHERE sort_order > {$curr['sort_order']} ORDER BY sort_order ASC LIMIT 1")->fetch();
            if ($next) {
                $db->exec("UPDATE portfolio_sections SET sort_order = {$next['sort_order']} WHERE id = {$curr['id']}");
                $db->exec("UPDATE portfolio_sections SET sort_order = {$curr['sort_order']} WHERE id = {$next['id']}");
                setFlash('admin', 'Section moved down!');
            }
        }
    } elseif ($action === 'toggle') {
        $stmt = $db->prepare("UPDATE portfolio_sections SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('admin', 'Section visibility toggled!');
    }

    header("Location: sections.php");
    exit;
}

// Handle Form Submission for Bulk Update
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['update_sections'])) {
    $titles = $_POST['title'] ?? [];
    $orders = $_POST['sort_order'] ?? [];
    $actives = $_POST['is_active'] ?? [];

    $updateStmt = $db->prepare("UPDATE portfolio_sections SET title = ?, sort_order = ?, is_active = ? WHERE id = ?");

    foreach ($orders as $secId => $orderVal) {
        $secId = (int)$secId;
        $titleVal = trim($titles[$secId] ?? '');
        $orderInt = (int)$orderVal;
        $activeVal = isset($actives[$secId]) ? 1 : 0;

        $updateStmt->execute([$titleVal, $orderInt, $activeVal, $secId]);
    }

    setFlash('admin', 'Sections updated and reordered successfully!', 'success');
    header("Location: sections.php");
    exit;
}

// Fetch all sections ordered by sort_order
$sections = $db->query("SELECT * FROM portfolio_sections ORDER BY sort_order ASC")->fetchAll();
require_once __DIR__ . '/admin_header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Arrange & Toggle Portfolio Sections</h1>
        <p class="page-subtitle">Reorder how sections appear on your homepage or hide sections you don't want visible.</p>
    </div>
</div>

<div class="card">
    <div class="card-title">Homepage Section Layout</div>
    
    <form action="sections.php" method="POST">
        <input type="hidden" name="update_sections" value="1">
        
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Order</th>
                        <th>Section Key</th>
                        <th>Display Label</th>
                        <th>Visible on Site</th>
                        <th style="text-align: right;">Move / Arrange</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sections as $index => $sec): ?>
                        <tr>
                            <td>
                                <input type="number" name="sort_order[<?= $sec['id'] ?>]" value="<?= (int)$sec['sort_order'] ?>" class="form-control" style="width: 65px; padding: 6px 8px; text-align: center;">
                            </td>
                            <td>
                                <code><?= e($sec['section_key']) ?></code>
                            </td>
                            <td>
                                <input type="text" name="title[<?= $sec['id'] ?>]" value="<?= e($sec['title']) ?>" class="form-control" style="max-width: 300px; padding: 6px 10px;">
                            </td>
                            <td>
                                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; margin: 0;">
                                    <input type="checkbox" name="is_active[<?= $sec['id'] ?>]" value="1" <?= $sec['is_active'] ? 'checked' : '' ?>>
                                    <span><?= $sec['is_active'] ? '<span class="badge badge-active">Visible</span>' : '<span class="badge badge-inactive">Hidden</span>' ?></span>
                                </label>
                            </td>
                            <td style="text-align: right;">
                                <div class="order-controls">
                                    <a href="sections.php?action=move_up&id=<?= $sec['id'] ?>" class="order-btn" title="Move Up">▲</a>
                                    <a href="sections.php?action=move_down&id=<?= $sec['id'] ?>" class="order-btn" title="Move Down">▼</a>
                                    <a href="sections.php?action=toggle&id=<?= $sec['id'] ?>" class="btn btn-secondary btn-sm" style="margin-left: 8px;">
                                        <?= $sec['is_active'] ? 'Hide' : 'Show' ?>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 24px;">
            <button type="submit" class="btn btn-primary">
                💾 Save Section Arrangement
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
