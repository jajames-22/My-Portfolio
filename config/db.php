<?php
/**
 * Database Configuration and Connection
 * Project: Dynamic PHP Portfolio
 *
 * Supports:
 * 1. Supabase (PostgreSQL) via DATABASE_URL / SUPABASE_DB_URL / POSTGRES_URL
 *    or DB_CONNECTION=pgsql + DB_HOST/DB_PORT/DB_NAME/DB_USER/DB_PASS
 * 2. Local XAMPP (MySQL) fallback when no environment variables are set
 */

function getEnvVar($key, $default = null) {
    $val = getenv($key);
    if ($val !== false && $val !== '') {
        return $val;
    }
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return $_ENV[$key];
    }
    if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
        return $_SERVER[$key];
    }
    return $default;
}

function getDb() {
    static $pdo = null;

    if ($pdo === null) {
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $databaseUrl = getEnvVar('DATABASE_URL')
            ?? getEnvVar('SUPABASE_DB_URL')
            ?? getEnvVar('POSTGRES_URL')
            ?? getEnvVar('POSTGRES_PRISMA_URL');

        if ($databaseUrl) {
            $parsed = parse_url($databaseUrl);
            $scheme = strtolower($parsed['scheme'] ?? 'postgresql');
            $driver = ($scheme === 'mysql') ? 'mysql' : 'pgsql';
            $host   = $parsed['host'] ?? 'localhost';
            $port   = $parsed['port'] ?? ($driver === 'pgsql' ? 5432 : 3306);
            $dbName = ltrim($parsed['path'] ?? '/postgres', '/');
            $user   = isset($parsed['user']) ? urldecode($parsed['user']) : 'postgres';
            $pass   = isset($parsed['pass']) ? urldecode($parsed['pass']) : '';

            if ($driver === 'pgsql') {
                $dsn = "pgsql:host={$host};port={$port};dbname={$dbName};sslmode=require";
            } else {
                $dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4";
            }
        } else {
            $driver = strtolower(getEnvVar('DB_CONNECTION', 'mysql'));
            $host   = getEnvVar('DB_HOST', 'localhost');
            $port   = getEnvVar('DB_PORT', $driver === 'pgsql' ? '5432' : '3306');
            $dbName = getEnvVar('DB_NAME', $driver === 'pgsql' ? 'postgres' : 'portfolio_db');
            $user   = getEnvVar('DB_USER', $driver === 'pgsql' ? 'postgres' : 'root');
            $pass   = getEnvVar('DB_PASS', '');

            if ($driver === 'pgsql') {
                $dsn = "pgsql:host={$host};port={$port};dbname={$dbName};sslmode=require";
            } else {
                $dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4";
            }
        }

        $options[PDO::ATTR_EMULATE_PREPARES] = ($driver === 'pgsql');

        try {
            $pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            $isApi = (strpos($_SERVER['SCRIPT_NAME'] ?? '', 'api.php') !== false) ||
                     (strpos($_SERVER['REQUEST_URI'] ?? '', 'api.php') !== false);
            if ($isApi) {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Database connection failed. Check DATABASE_URL environment variable (Supabase) or local MySQL.',
                    'details' => $e->getMessage()
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                exit;
            }

            renderDbSetupGuide($e->getMessage());
            exit;
        }
    }

    return $pdo;
}

/**
 * Returns active PDO driver name ('pgsql' or 'mysql')
 */
function getDbDriver() {
    return getDb()->getAttribute(PDO::ATTR_DRIVER_NAME);
}

/**
 * Cross-database INSERT/UPDATE for site_settings (MySQL + PostgreSQL/Supabase)
 */
function upsertSetting($key, $value) {
    $db = getDb();
    if (getDbDriver() === 'pgsql') {
        $stmt = $db->prepare(
            "INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)
             ON CONFLICT (setting_key) DO UPDATE SET setting_value = EXCLUDED.setting_value"
        );
        return $stmt->execute([$key, $value]);
    } else {
        $stmt = $db->prepare(
            "INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = ?"
        );
        return $stmt->execute([$key, $value, $value]);
    }
}

/**
 * Cross-database lastInsertId helper (handles PostgreSQL sequences)
 */
function getLastInsertId($table) {
    $db = getDb();
    if (getDbDriver() === 'pgsql') {
        return (int)$db->lastInsertId("{$table}_id_seq");
    }
    return (int)$db->lastInsertId();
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
 * Shows an intuitive setup screen when database is not yet configured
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
                max-width: 700px;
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
            h2 { font-size: 1.05rem; margin-bottom: 10px; color: #1DB954; }
            p { font-size: 0.95rem; line-height: 1.6; color: #8b949e; margin-bottom: 18px; }
            .steps {
                background: #0d1117;
                border: 1px solid #21262d;
                border-radius: 8px;
                padding: 18px 24px;
                margin-bottom: 20px;
            }
            .step {
                display: flex;
                gap: 12px;
                margin-bottom: 12px;
                font-size: 0.92rem;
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
            <span class="badge">Database Connection Setup</span>
            <h1>Connect Your Database</h1>
            <p>Your portfolio is ready to connect to <strong>Supabase (PostgreSQL)</strong> on Vercel, or <strong>MySQL</strong> locally on XAMPP.</p>

            <div class="steps">
                <h2>Option A: Vercel + Supabase (Recommended for Production)</h2>
                <div class="step">
                    <span class="step-number">1</span>
                    <span class="step-text">Open your <strong>Supabase Dashboard &rarr; SQL Editor</strong>, paste the contents of <code>supabase.sql</code>, and click <strong>Run</strong>.</span>
                </div>
                <div class="step">
                    <span class="step-number">2</span>
                    <span class="step-text">In Supabase, click <strong>Connect</strong> (top bar) &rarr; copy the <strong>Transaction Pooler (IPv4)</strong> URI (port <code>6543</code>).</span>
                </div>
                <div class="step">
                    <span class="step-number">3</span>
                    <span class="step-text">In <strong>Vercel &rarr; Project Settings &rarr; Environment Variables</strong>, add <code>DATABASE_URL</code> with your Supabase URI, then <strong>Redeploy</strong>.</span>
                </div>
            </div>

            <div class="steps">
                <h2>Option B: Local XAMPP (MySQL)</h2>
                <div class="step">
                    <span class="step-number">1</span>
                    <span class="step-text">Start <strong>Apache</strong> and <strong>MySQL</strong> in the XAMPP Control Panel, then import <code>database.sql</code> in <code>http://localhost/phpmyadmin</code>.</span>
                </div>
            </div>

            <div class="error-box">
                Connection Error: <?= htmlspecialchars($errorMessage) ?>
            </div>

            <a href="" class="btn" onclick="window.location.reload(); return false;">Refresh Page ➜</a>
        </div>
    </body>
    </html>
    <?php
}
