<?php
/**
 * Admin Shared Header & Sidebar (No Login Required)
 */
require_once __DIR__ . '/auth_check.php';

$currentPage = basename($_SERVER['PHP_SELF']);
$db = getDb();

// Unread messages count
$unreadCount = 0;
try {
    $unreadStmt = $db->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0");
    $unreadCount = (int)$unreadStmt->fetchColumn();
} catch (Exception $e) {}

$siteLogo = getSetting('site_logo', '../assets/Portfolio-Logo.png');
$siteTitle = getSetting('site_title', 'JB Portfolio');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' - Portfolio Manager' : 'Portfolio Management' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <img src="../<?= e($siteLogo) ?>" alt="Logo" class="sidebar-logo" onerror="this.src='../assets/Portfolio-Logo.png'">
            <div class="sidebar-title">
                JB Portfolio
                <span>Content Manager</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-category">Main</div>
            <a href="index.php" class="nav-item <?= $currentPage === 'index.php' ? 'active' : '' ?>">
                <i>📊</i> <span>Dashboard</span>
            </a>
            <a href="settings.php" class="nav-item <?= $currentPage === 'settings.php' ? 'active' : '' ?>">
                <i>⚙️</i> <span>Site & Profile</span>
            </a>
            <a href="sections.php" class="nav-item <?= $currentPage === 'sections.php' ? 'active' : '' ?>">
                <i>📑</i> <span>Arrange Sections</span>
            </a>

            <div class="nav-category">Portfolio Content</div>
            <a href="skills.php" class="nav-item <?= $currentPage === 'skills.php' ? 'active' : '' ?>">
                <i>⚡</i> <span>My Advantages</span>
            </a>
            <a href="education.php" class="nav-item <?= $currentPage === 'education.php' ? 'active' : '' ?>">
                <i>🎓</i> <span>Education & Exp</span>
            </a>
            <a href="projects.php" class="nav-item <?= $currentPage === 'projects.php' ? 'active' : '' ?>">
                <i>💼</i> <span>Featured Projects</span>
            </a>
            <a href="testimonials.php" class="nav-item <?= $currentPage === 'testimonials.php' ? 'active' : '' ?>">
                <i>💬</i> <span>Testimonials</span>
            </a>
            <a href="social.php" class="nav-item <?= $currentPage === 'social.php' ? 'active' : '' ?>">
                <i>🔗</i> <span>Social Links</span>
            </a>

            <div class="nav-category">Inquiries</div>
            <a href="messages.php" class="nav-item <?= $currentPage === 'messages.php' ? 'active' : '' ?>">
                <i>✉️</i> <span>Messages</span>
                <?php if ($unreadCount > 0): ?>
                    <span class="nav-badge"><?= $unreadCount ?></span>
                <?php endif; ?>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="../index.php" target="_blank" class="btn-view-site" style="justify-content: center;">
                <span>View Live Site</span> ↗
            </a>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <span style="font-weight: 600; color: #a0a0a0;">Portfolio Manager &bull; <span style="color: var(--primary);">Edit, Delete, Add & Arrange</span></span>
            </div>
            <div class="topbar-right">
                <a href="../index.php" target="_blank" class="btn-view-site">
                    View Live Site ↗
                </a>
            </div>
        </header>

        <div class="admin-container">
            <?php 
                $adminFlash = getFlash('admin'); 
                if ($adminFlash): 
            ?>
                <div class="alert alert-<?= $adminFlash['type'] === 'error' ? 'danger' : 'success' ?>">
                    <span><?= e($adminFlash['message']) ?></span>
                </div>
            <?php endif; ?>
