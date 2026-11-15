<?php
/**
 * Helper Functions
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape HTML output for safety
 */
function e($string) {
    return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize user input
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return trim(htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8'));
}

/**
 * Set or get a flash message
 */
function setFlash($key, $message, $type = 'success') {
    $_SESSION['flash'][$key] = [
        'message' => $message,
        'type' => $type
    ];
}

function getFlash($key) {
    if (isset($_SESSION['flash'][$key])) {
        $flash = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $flash;
    }
    return null;
}

/**
 * Handle secure image upload
 * Returns relative path from project root (e.g. "assets/uploads/filename.png") or false
 */
function uploadImage($file, $targetSubfolder = 'assets/uploads/') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $fileInfo = pathinfo($file['name']);
    $extension = strtolower($fileInfo['extension'] ?? '');

    if (!in_array($extension, $allowedExtensions)) {
        return false;
    }

    // Determine target directory on filesystem relative to project root
    $projectRoot = dirname(__DIR__);
    $uploadDir = $projectRoot . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $targetSubfolder);

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Generate unique filename
    $baseName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $fileInfo['filename']);
    $newFileName = $baseName . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    $destination = $uploadDir . DIRECTORY_SEPARATOR . $newFileName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return rtrim($targetSubfolder, '/\\') . '/' . $newFileName;
    }

    return false;
}

/**
 * Convert multiline services string into HTML with <br>
 */
function renderServicesHtml($rawText) {
    $lines = preg_split('/\r\n|\r|\n/', trim($rawText));
    $escapedLines = array_map('e', array_filter($lines, 'strlen'));
    return implode('<br>', $escapedLines);
}

