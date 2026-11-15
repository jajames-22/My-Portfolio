<?php
/**
 * Database Configuration and Connection
 * Project: Dynamic PHP Portfolio
 * Default for XAMPP: host=localhost, user=root, pass="", dbname=portfolio_db
 */

if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', 'portfolio_db');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

function getDb() {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            $isApi = (strpos($_SERVER['SCRIPT_NAME'] ?? '', 'api.php') !== false) ||
                     (strpos($_SERVER['REQUEST_URI'] ?? '', 'api.php') !== false);
            if ($isApi) {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Database connection failed. Please ensure MySQL is running in XAMPP and portfolio_db is imported.',
                    'details' => $e->getMessage()
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                exit;
            }

            // Render a friendly setup guide if the database isn't imported yet or MySQL isn't running
            renderDbSetupGuide($e->getMessage());
            exit;
        }
    }

    return $pdo;
}

/**
 * Fetch all site settings as an associative key => value array
 */
function getAllSettings() {
    static $settings = null;
    if ($settings !== null) {
        return $settings;
    }

    try {
        $db = getDb();
        $stmt = $db->query("SELECT setting_key, setting_value FROM site_settings");
        $settings = [];
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get single setting value by key with optional fallback
 */
function getSetting($key, $default = '') {
    $all = getAllSettings();
    return isset($all[$key]) ? $all[$key] : $default;
}

/**
 * Shows an intuitive screen when database is not yet imported in phpMyAdmin
 */
function renderDbSetupGuide($errorMessage) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Portfolio Database Setup Needed</title>
        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body {
                background: #0d0f12;
                color: #e6edf3;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            .setup-card {
                background: #161b22;
                border: 1px solid #30363d;
                border-radius: 12px;
                max-width: 650px;
                width: 100%;
                padding: 32px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            }
            .badge {
                display: inline-block;
                background: rgba(29, 185, 84, 0.15);
                color: #1DB954;
                padding: 4px 12px;
                border-radius: 20px;
                font-size: 0.85rem;
                font-weight: 600;
                margin-bottom: 15px;
            }
            h1 { font-size: 1.6rem; margin-bottom: 12px; color: #ffffff; }
            p { font-size: 0.95rem; line-height: 1.6; color: #8b949e; margin-bottom: 20px; }
            .steps {
                background: #0d1117;
                border: 1px solid #21262d;
                border-radius: 8px;
                padding: 18px 24px;
                margin-bottom: 24px;
            }
            .step {
                display: flex;
                gap: 12px;
                margin-bottom: 12px;
                font-size: 0.95rem;
                align-items: flex-start;
            }
            .step:last-child { margin-bottom: 0; }
            .step-number {
                background: #1DB954;
                color: #000;
                font-weight: bold;
                border-radius: 50%;
                width: 24px;
                height: 24px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 0.8rem;
                flex-shrink: 0;
            }
            .step-text { color: #c9d1d9; }
            .step-text code {
                background: #21262d;
                color: #79c0ff;
                padding: 2px 6px;
                border-radius: 4px;
                font-family: monospace;
            }
            .error-box {
                background: rgba(248, 81, 73, 0.1);
                border: 1px solid rgba(248, 81, 73, 0.3);
                border-radius: 6px;
                padding: 12px;
                color: #ff7b72;
                font-size: 0.85rem;
                font-family: monospace;
                word-break: break-all;
                margin-bottom: 20px;
            }
            .btn {
                background: #1DB954;
                color: #000000;
                border: none;
                padding: 12px 24px;
                font-weight: 600;
                border-radius: 6px;
                cursor: pointer;
                text-decoration: none;
                display: inline-block;
                transition: 0.2s;
            }
            .btn:hover { background: #1ed760; }
        </style>
    </head>
    <body>
        <div class="setup-card">
            <span class="badge">XAMPP Portfolio Setup</span>
            <h1>Database Import Required</h1>
            <p>Antigravity has converted your portfolio to PHP with a full database backend! To display your live dynamic data, please make sure MySQL is running in XAMPP and import the database file.</p>
            
            <div class="steps">
                <div class="step">
                    <span class="step-number">1</span>
                    <span class="step-text">Open your <strong>XAMPP Control Panel</strong> and click <strong>Start</strong> on <strong>MySQL</strong> (and Apache).</span>
                </div>
                <div class="step">
                    <span class="step-number">2</span>
                    <span class="step-text">Open <a href="http://localhost/phpmyadmin" target="_blank" style="color: #1DB954;">http://localhost/phpmyadmin</a> in your browser.</span>
                </div>
                <div class="step">
                    <span class="step-number">3</span>
                    <span class="step-text">Click the <strong>Import</strong> tab at the top.</span>
                </div>
                <div class="step">
                    <span class="step-number">4</span>
                    <span class="step-text">Click <strong>Choose File</strong> and select <code>database.sql</code> located in <code>c:\xampp\htdocs\My-Portfolio\database.sql</code>.</span>
                </div>
                <div class="step">
                    <span class="step-number">5</span>
                    <span class="step-text">Scroll to the bottom and click <strong>Import</strong>. (It will automatically create <code>portfolio_db</code> and all tables with your data).</span>
                </div>
            </div>

            <div class="error-box">
                MySQL Connection Notice: <?= htmlspecialchars($errorMessage) ?>
            </div>

            <a href="" class="btn" onclick="window.location.reload(); return false;">I Imported It, Refresh Page ➜</a>
        </div>
    </body>
    </html>
    <?php
}

