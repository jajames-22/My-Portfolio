<?php
$pageTitle = 'Site & Profile Settings';
require_once __DIR__ . '/admin_header.php';

$db = getDb();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    // Process text settings
    $settingsKeys = [
        'site_title', 'nav_name', 'hero_name', 'hero_subtitle', 'hero_accent',
        'about_bio', 'about_email', 'about_phone', 'about_college_year', 'about_services', 'about_projects_done',
        'reach_me_title', 'reach_me_email', 'reach_me_phone',
        'footer_message', 'footer_credit'
    ];

    $updateStmt = $db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");

    foreach ($settingsKeys as $key) {
        if (isset($_POST[$key])) {
            $val = trim($_POST[$key]);
            $updateStmt->execute([$key, $val, $val]);
        }
    }

    // Handle File Uploads (Site Logo, Hero Image, Footer Logo)
    if (!empty($_FILES['site_logo_file']['name'])) {
        $uploaded = uploadImage($_FILES['site_logo_file']);
        if ($uploaded) {
            $updateStmt->execute(['site_logo', $uploaded, $uploaded]);
        }
    }

    if (!empty($_FILES['hero_image_file']['name'])) {
        $uploaded = uploadImage($_FILES['hero_image_file']);
        if ($uploaded) {
            $updateStmt->execute(['hero_image', $uploaded, $uploaded]);
        }
    }

    if (!empty($_FILES['footer_logo_file']['name'])) {
        $uploaded = uploadImage($_FILES['footer_logo_file']);
        if ($uploaded) {
            $updateStmt->execute(['footer_logo', $uploaded, $uploaded]);
        }
    }

    setFlash('admin', 'Site and profile settings updated successfully!', 'success');
    header("Location: settings.php");
    exit;
}

$s = getAllSettings();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Site & Profile Settings</h1>
        <p class="page-subtitle">Edit all personal details, header, hero texts, biography, services, and branding images.</p>
    </div>
</div>

<form action="settings.php" method="POST" enctype="multipart/form-data">

    <!-- Header & Navigation -->
    <div class="card">
        <div class="card-title">1. Header & Branding</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="site_title">Browser Page Title</label>
                <input type="text" id="site_title" name="site_title" class="form-control" value="<?= e($s['site_title'] ?? 'JB Portfolio') ?>" required>
            </div>
            <div class="form-group">
                <label for="nav_name">Header Name (supports &lt;br&gt;)</label>
                <input type="text" id="nav_name" name="nav_name" class="form-control" value="<?= e($s['nav_name'] ?? 'James<br>Benedict.') ?>" required>
            </div>
            <div class="form-group full-width">
                <label for="site_logo_file">Site Logo Image</label>
                <input type="file" id="site_logo_file" name="site_logo_file" class="form-control" accept="image/*">
                <div class="file-preview">
                    <img src="../<?= e($s['site_logo'] ?? 'assets/Portfolio-Logo.png') ?>" alt="Current Logo" class="preview-thumb" onerror="this.src='../assets/Portfolio-Logo.png'">
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">Current path: <code><?= e($s['site_logo'] ?? 'assets/Portfolio-Logo.png') ?></code> (Upload new to replace)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="card">
        <div class="card-title">2. Hero Banner</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="hero_name">Full Name (Line 1)</label>
                <input type="text" id="hero_name" name="hero_name" class="form-control" value="<?= e($s['hero_name'] ?? 'James Benedict Rojas') ?>" required>
            </div>
            <div class="form-group">
                <label for="hero_subtitle">Title / Subtitle (Line 2)</label>
                <input type="text" id="hero_subtitle" name="hero_subtitle" class="form-control" value="<?= e($s['hero_subtitle'] ?? 'Computer Science Student') ?>" required>
            </div>
            <div class="form-group">
                <label for="hero_accent">Highlighted Accent Text (Line 3)</label>
                <input type="text" id="hero_accent" name="hero_accent" class="form-control" value="<?= e($s['hero_accent'] ?? 'My Portfolio') ?>" required>
            </div>
            <div class="form-group full-width">
                <label for="hero_image_file">Profile Hero Image</label>
                <input type="file" id="hero_image_file" name="hero_image_file" class="form-control" accept="image/*">
                <div class="file-preview">
                    <img src="../<?= e($s['hero_image'] ?? 'assets/Profile-Pic.png') ?>" alt="Current Profile" class="preview-thumb" onerror="this.src='../assets/Profile-Pic.png'">
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">Current path: <code><?= e($s['hero_image'] ?? 'assets/Profile-Pic.png') ?></code> (Upload new to replace)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- About Section -->
    <div class="card">
        <div class="card-title">3. About Section</div>
        <div class="form-grid">
            <div class="form-group full-width">
                <label for="about_bio">Biography</label>
                <textarea id="about_bio" name="about_bio" class="form-control" rows="5" required><?= e($s['about_bio'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label for="about_email">Contact Email</label>
                <input type="email" id="about_email" name="about_email" class="form-control" value="<?= e($s['about_email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="about_phone">Contact Phone Number</label>
                <input type="text" id="about_phone" name="about_phone" class="form-control" value="<?= e($s['about_phone'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="about_college_year">College Year</label>
                <input type="text" id="about_college_year" name="about_college_year" class="form-control" value="<?= e($s['about_college_year'] ?? '2nd Year') ?>" required>
            </div>
            <div class="form-group">
                <label for="about_projects_done">Projects Done Count / Label</label>
                <input type="text" id="about_projects_done" name="about_projects_done" class="form-control" value="<?= e($s['about_projects_done'] ?? '5 Projects') ?>" required>
            </div>
            <div class="form-group full-width">
                <label for="about_services">Services Offered (1 service per line)</label>
                <textarea id="about_services" name="about_services" class="form-control" rows="4"><?= e($s['about_services'] ?? '') ?></textarea>
                <span style="font-size: 0.8rem; color: var(--text-muted);">Each line will be separated on the site with a clean line break.</span>
            </div>
        </div>
    </div>

    <!-- Reach Me Section -->
    <div class="card">
        <div class="card-title">4. Reach Me (Contact Info)</div>
        <div class="form-grid">
            <div class="form-group full-width">
                <label for="reach_me_title">Reach Me Heading / Tagline</label>
                <input type="text" id="reach_me_title" name="reach_me_title" class="form-control" value="<?= e($s['reach_me_title'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="reach_me_email">Contact Email</label>
                <input type="email" id="reach_me_email" name="reach_me_email" class="form-control" value="<?= e($s['reach_me_email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="reach_me_phone">Contact Phone</label>
                <input type="text" id="reach_me_phone" name="reach_me_phone" class="form-control" value="<?= e($s['reach_me_phone'] ?? '') ?>" required>
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    <div class="card">
        <div class="card-title">5. Footer Details</div>
        <div class="form-grid">
            <div class="form-group">
                <label for="footer_message">Footer Message</label>
                <input type="text" id="footer_message" name="footer_message" class="form-control" value="<?= e($s['footer_message'] ?? 'Thank you for reaching the end.') ?>" required>
            </div>
            <div class="form-group">
                <label for="footer_credit">Developer Copyright Credit</label>
                <input type="text" id="footer_credit" name="footer_credit" class="form-control" value="<?= e($s['footer_credit'] ?? 'Designed and developed by James Benedict Rojas') ?>" required>
            </div>
            <div class="form-group full-width">
                <label for="footer_logo_file">Footer Logo</label>
                <input type="file" id="footer_logo_file" name="footer_logo_file" class="form-control" accept="image/*">
                <div class="file-preview">
                    <img src="../<?= e($s['footer_logo'] ?? 'assets/Portfolio-Logo.png') ?>" alt="Current Footer Logo" class="preview-thumb" onerror="this.src='../assets/Portfolio-Logo.png'">
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">Current path: <code><?= e($s['footer_logo'] ?? 'assets/Portfolio-Logo.png') ?></code></span>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-bottom: 40px;">
        <button type="submit" class="btn btn-primary" style="padding: 14px 28px; font-size: 1rem;">
            💾 Save All Site Settings
        </button>
    </div>

</form>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
