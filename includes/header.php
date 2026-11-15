<?php
/**
 * Main Site Header
 */
$siteTitle = getSetting('site_title', 'JB Portfolio');
$siteLogo  = getSetting('site_logo', 'assets/Portfolio-Logo.png');
$navName   = getSetting('nav_name', 'James<br>Benedict.');

// Fetch active social links
$db = getDb();
$socialStmt = $db->query("SELECT * FROM social_links WHERE is_active = 1 ORDER BY sort_order ASC");
$socialLinks = $socialStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($siteTitle) ?></title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <style>
        /* Flash and alert styles */
        .form-feedback {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.95rem;
            animation: fadeIn 0.3s ease-in-out;
        }
        .form-feedback.success {
            background: rgba(29, 185, 84, 0.15);
            border: 1px solid var(--primary-color);
            color: #1DB954;
        }
        .form-feedback.error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid #ef4444;
            color: #f87171;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .admin-link-pill {
            margin-top: 15px;
            display: inline-block;
            font-size: 0.8rem;
            color: #777;
            text-decoration: none;
            transition: color 0.2s;
        }
        .admin-link-pill:hover {
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <header>
        <nav class="margin">
            <a href="index.php" style="display: flex; align-items: center; text-decoration: none; color: inherit;">
                <img src="<?= e($siteLogo) ?>" alt="Logo" class="logo">
                <h1 class="name"><?= $navName ?></h1>
            </a>
            <div class="nav-links">
                <?php foreach ($socialLinks as $link): ?>
                    <a href="<?= e($link['url']) ?>" target="_blank" title="<?= e($link['platform']) ?>">
                        <img class="icon" src="<?= e($link['icon']) ?>" alt="<?= e($link['platform']) ?>">
                    </a>
                <?php endforeach; ?>
            </div>
        </nav>
    </header>
    <div class="center-content">

