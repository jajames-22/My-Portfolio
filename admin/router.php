<?php
/**
 * Admin Front-Controller Router for Vercel Hobby Plan
 * Consolidates all admin/*.php endpoints into a single serverless function
 * while keeping local XAMPP direct-file access intact.
 */

if (ob_get_level() === 0) {
    ob_start();
}

$allowedPages = [
    'index.php',
    'settings.php',
    'sections.php',
    'skills.php',
    'education.php',
    'projects.php',
    'testimonials.php',
    'social.php',
    'messages.php',
    'login.php',
    'logout.php',
];

$page = $_GET['__admin_page'] ?? '';
unset($_GET['__admin_page']);

if (empty($page)) {
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/admin/index.php', PHP_URL_PATH);
    $base = basename($uriPath);
    $page = ($base === 'admin' || $base === '' || $base === 'router.php') ? 'index.php' : $base;
}

if (!in_array($page, $allowedPages, true) || !file_exists(__DIR__ . '/' . $page)) {
    http_response_code(404);
    echo 'Admin page not found.';
    exit;
}

$_SERVER['PHP_SELF'] = '/admin/' . $page;
$_SERVER['SCRIPT_NAME'] = '/admin/' . $page;
chdir(__DIR__);
require __DIR__ . '/' . $page;

