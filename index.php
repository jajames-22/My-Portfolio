<?php
/**
 * Dynamic Portfolio Homepage
 * Main Controller & Section Orchestrator
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

// Handle Contact Form Submission
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_contact_message') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $db = getDb();
            $stmt = $db->prepare("INSERT INTO contact_messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $message]);
            setFlash('contact', 'Thank you, ' . htmlspecialchars($name) . '! Your message has been sent successfully.', 'success');
        } catch (Exception $e) {
            setFlash('contact', 'Sorry, an error occurred while saving your message. Please try again.', 'error');
        }
    } else {
        setFlash('contact', 'Please fill in all fields with a valid email address.', 'error');
    }

    header("Location: index.php#reach-me");
    exit;
}

// Include Header
require_once __DIR__ . '/includes/header.php';

// Fetch active sections arranged by sort_order
$db = getDb();
$sectionsStmt = $db->query("SELECT * FROM portfolio_sections WHERE is_active = 1 ORDER BY sort_order ASC");
$activeSections = $sectionsStmt->fetchAll();

$sectionMap = [
    'hero'         => 'sections/hero.php',
    'about'        => 'sections/about.php',
    'advantages'   => 'sections/advantages.php',
    'eduexp'       => 'sections/eduexp.php',
    'projects'     => 'sections/projects.php',
    'testimonials' => 'sections/testimonials.php',
    'reach_me'     => 'sections/reach_me.php'
];

foreach ($activeSections as $sec) {
    $key = $sec['section_key'];
    if (isset($sectionMap[$key]) && file_exists(__DIR__ . '/' . $sectionMap[$key])) {
        include __DIR__ . '/' . $sectionMap[$key];
    }
}

// Include Footer
require_once __DIR__ . '/includes/footer.php';
