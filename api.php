<?php
/**
 * RESTful JSON API for Dynamic Portfolio
 * Supports GET, POST, PUT, DELETE, and PATCH methods
 * Ready for Postman, mobile apps, or frontend frameworks
 */

// Enable CORS for API consumers & Postman
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-HTTP-Method-Override');
header('Content-Type: application/json; charset=utf-8');

// Handle preflight OPTIONS request
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

// Helper to send JSON responses
function sendResponse($status, $message, $data = null, $statusCode = 200) {
    http_response_code($statusCode);
    $response = [
        'status' => $status,
        'message' => $message
    ];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function sendSuccess($message, $data = null, $statusCode = 200) {
    sendResponse('success', $message, $data, $statusCode);
}

function sendError($message, $statusCode = 400, $data = null) {
    sendResponse('error', $message, $data, $statusCode);
}

// Parse HTTP Method (support method overrides for Postman)
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
if ($method === 'POST') {
    if (isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
        $method = strtoupper($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE']);
    } elseif (isset($_POST['_method'])) {
        $method = strtoupper($_POST['_method']);
    }
}

// Parse request payload (supports JSON body, form-data, and x-www-form-urlencoded)
$rawBody = file_get_contents('php://input');
$jsonBody = json_decode($rawBody, true) ?: [];
$requestData = array_merge($_POST, $jsonBody);
if ($method === 'PUT' || $method === 'DELETE' || $method === 'PATCH') {
    if (empty($requestData) && !empty($rawBody)) {
        parse_str($rawBody, $parsed);
        if (is_array($parsed)) {
            $requestData = array_merge($requestData, $parsed);
        }
    }
}

// Determine resource and ID from query string or PATH_INFO
$resource = $_GET['resource'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Support PATH_INFO (e.g. /api.php/projects/1)
if (empty($resource) && !empty($_SERVER['PATH_INFO'])) {
    $parts = explode('/', trim($_SERVER['PATH_INFO'], '/'));
    if (!empty($parts[0])) {
        $resource = $parts[0];
    }
    if (isset($parts[1]) && is_numeric($parts[1])) {
        $id = (int)$parts[1];
    }
}

$resource = strtolower(trim($resource));
$action = strtolower(trim($_GET['action'] ?? $requestData['action'] ?? ''));

// If ID is in body, use it if not in URL
if ($id === null && isset($requestData['id']) && is_numeric($requestData['id'])) {
    $id = (int)$requestData['id'];
}

try {
    $db = getDb();
} catch (Exception $e) {
    sendError('Database connection failed: ' . $e->getMessage(), 500);
}

// ========================================================
// API ROUTING
// ========================================================

switch ($resource) {

    // ----------------------------------------------------
    // Root / Documentation & Full Portfolio Bundle
    // ----------------------------------------------------
    case '':
    case 'all':
    case 'portfolio':
        if ($method === 'GET') {
            $sections = $db->query("SELECT * FROM portfolio_sections WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
            $skills = $db->query("SELECT * FROM skills WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
            $projects = $db->query("SELECT * FROM projects WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
            $testimonials = $db->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
            $eduexp = $db->query("SELECT * FROM education_experience WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
            $social = $db->query("SELECT * FROM social_links WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
            $settings = getAllSettings();

            $fullData = [
                'settings' => $settings,
                'sections' => $sections,
                'skills' => $skills,
                'projects' => $projects,
                'testimonials' => $testimonials,
                'education_experience' => $eduexp,
                'social_links' => $social,
                '_endpoints_guide' => [
                    'skills' => 'api.php?resource=skills',
                    'projects' => 'api.php?resource=projects',
                    'testimonials' => 'api.php?resource=testimonials',
                    'education' => 'api.php?resource=education',
                    'social' => 'api.php?resource=social',
                    'sections' => 'api.php?resource=sections',
                    'settings' => 'api.php?resource=settings',
                    'messages' => 'api.php?resource=messages'
                ]
            ];
            sendSuccess('Complete portfolio data loaded successfully', $fullData);
        } else {
            sendError('Method not allowed on root endpoint', 405);
        }
        break;

    // ----------------------------------------------------
    // Resource: SKILLS (My Advantages)
    // ----------------------------------------------------
    case 'skills':
        if ($method === 'GET') {
            if ($id) {
                $stmt = $db->prepare("SELECT * FROM skills WHERE id = ?");
                $stmt->execute([$id]);
                $item = $stmt->fetch();
                if (!$item) sendError('Skill not found', 404);
                sendSuccess('Skill fetched successfully', $item);
            } else {
                $onlyActive = isset($_GET['active']) && $_GET['active'] == '1';
                $sql = "SELECT * FROM skills" . ($onlyActive ? " WHERE is_active = 1" : "") . " ORDER BY sort_order ASC";
                $items = $db->query($sql)->fetchAll();
                sendSuccess('Skills list fetched', $items);
            }
        } elseif ($method === 'POST') {
            $name = trim($requestData['name'] ?? '');
            $percentage = isset($requestData['percentage']) ? max(0, min(100, (int)$requestData['percentage'])) : 50;
            $icon = trim($requestData['icon'] ?? 'assets/advantages logo/hcj.png');
            $sortOrder = isset($requestData['sort_order']) ? (int)$requestData['sort_order'] : 0;
            $isActive = isset($requestData['is_active']) ? (int)$requestData['is_active'] : 1;

            if (empty($name)) sendError('Field "name" is required');

            $stmt = $db->prepare("INSERT INTO skills (name, percentage, icon, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $percentage, $icon, $sortOrder, $isActive]);
            $newId = (int)$db->lastInsertId();

            sendSuccess('Skill created successfully', ['id' => $newId, 'name' => $name, 'percentage' => $percentage], 201);
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            if (!$id) sendError('Skill ID is required for update');

            $stmt = $db->prepare("SELECT * FROM skills WHERE id = ?");
            $stmt->execute([$id]);
            $existing = $stmt->fetch();
            if (!$existing) sendError('Skill not found', 404);

            $name = isset($requestData['name']) ? trim($requestData['name']) : $existing['name'];
            $percentage = isset($requestData['percentage']) ? max(0, min(100, (int)$requestData['percentage'])) : $existing['percentage'];
            $icon = isset($requestData['icon']) ? trim($requestData['icon']) : $existing['icon'];
            $sortOrder = isset($requestData['sort_order']) ? (int)$requestData['sort_order'] : $existing['sort_order'];
            $isActive = isset($requestData['is_active']) ? (int)$requestData['is_active'] : $existing['is_active'];

            $upd = $db->prepare("UPDATE skills SET name = ?, percentage = ?, icon = ?, sort_order = ?, is_active = ? WHERE id = ?");
            $upd->execute([$name, $percentage, $icon, $sortOrder, $isActive, $id]);

            sendSuccess('Skill updated successfully', ['id' => $id, 'name' => $name, 'percentage' => $percentage]);
        } elseif ($method === 'DELETE') {
            if (!$id) sendError('Skill ID is required for deletion');
            $del = $db->prepare("DELETE FROM skills WHERE id = ?");
            $del->execute([$id]);
            if ($del->rowCount() === 0) sendError('Skill not found', 404);
            sendSuccess('Skill deleted successfully', ['deleted_id' => $id]);
        }
        break;

    // ----------------------------------------------------
    // Resource: PROJECTS (Featured Projects)
    // ----------------------------------------------------
    case 'projects':
        if ($method === 'GET') {
            if ($id) {
                $stmt = $db->prepare("SELECT * FROM projects WHERE id = ?");
                $stmt->execute([$id]);
                $item = $stmt->fetch();
                if (!$item) sendError('Project not found', 404);
                sendSuccess('Project fetched successfully', $item);
            } else {
                $onlyActive = isset($_GET['active']) && $_GET['active'] == '1';
                $sql = "SELECT * FROM projects" . ($onlyActive ? " WHERE is_active = 1" : "") . " ORDER BY sort_order ASC";
                $items = $db->query($sql)->fetchAll();
                sendSuccess('Projects list fetched', $items);
            }
        } elseif ($method === 'POST') {
            $title = trim($requestData['title'] ?? '');
            $description = trim($requestData['description'] ?? '');
            $image = trim($requestData['image'] ?? 'assets/projects/project 1.png');
            $link = trim($requestData['link'] ?? '#');
            $linkText = trim($requestData['link_text'] ?? 'View Project ➜');
            $sortOrder = isset($requestData['sort_order']) ? (int)$requestData['sort_order'] : 0;
            $isActive = isset($requestData['is_active']) ? (int)$requestData['is_active'] : 1;

            if (empty($title)) sendError('Field "title" is required');

            $stmt = $db->prepare("INSERT INTO projects (title, description, image, link, link_text, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $image, $link, $linkText, $sortOrder, $isActive]);
            $newId = (int)$db->lastInsertId();

            sendSuccess('Project created successfully', ['id' => $newId, 'title' => $title], 201);
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            if (!$id) sendError('Project ID is required for update');

            $stmt = $db->prepare("SELECT * FROM projects WHERE id = ?");
            $stmt->execute([$id]);
            $existing = $stmt->fetch();
            if (!$existing) sendError('Project not found', 404);

            $title = isset($requestData['title']) ? trim($requestData['title']) : $existing['title'];
            $description = isset($requestData['description']) ? trim($requestData['description']) : $existing['description'];
            $image = isset($requestData['image']) ? trim($requestData['image']) : $existing['image'];
            $link = isset($requestData['link']) ? trim($requestData['link']) : $existing['link'];
            $linkText = isset($requestData['link_text']) ? trim($requestData['link_text']) : $existing['link_text'];
            $sortOrder = isset($requestData['sort_order']) ? (int)$requestData['sort_order'] : $existing['sort_order'];
            $isActive = isset($requestData['is_active']) ? (int)$requestData['is_active'] : $existing['is_active'];

            $upd = $db->prepare("UPDATE projects SET title = ?, description = ?, image = ?, link = ?, link_text = ?, sort_order = ?, is_active = ? WHERE id = ?");
            $upd->execute([$title, $description, $image, $link, $linkText, $sortOrder, $isActive, $id]);

            sendSuccess('Project updated successfully', ['id' => $id, 'title' => $title]);
        } elseif ($method === 'DELETE') {
            if (!$id) sendError('Project ID is required for deletion');
            $del = $db->prepare("DELETE FROM projects WHERE id = ?");
            $del->execute([$id]);
            if ($del->rowCount() === 0) sendError('Project not found', 404);
            sendSuccess('Project deleted successfully', ['deleted_id' => $id]);
        }
        break;

    // ----------------------------------------------------
    // Resource: TESTIMONIALS
    // ----------------------------------------------------
    case 'testimonials':
        if ($method === 'GET') {
            if ($id) {
                $stmt = $db->prepare("SELECT * FROM testimonials WHERE id = ?");
                $stmt->execute([$id]);
                $item = $stmt->fetch();
                if (!$item) sendError('Testimonial not found', 404);
                sendSuccess('Testimonial fetched', $item);
            } else {
                $onlyActive = isset($_GET['active']) && $_GET['active'] == '1';
                $sql = "SELECT * FROM testimonials" . ($onlyActive ? " WHERE is_active = 1" : "") . " ORDER BY sort_order ASC";
                $items = $db->query($sql)->fetchAll();
                sendSuccess('Testimonials list fetched', $items);
            }
        } elseif ($method === 'POST') {
            $quote = trim($requestData['quote'] ?? '');
            $author = trim($requestData['author'] ?? '');
            $role = trim($requestData['role'] ?? 'Classmate');
            $sortOrder = isset($requestData['sort_order']) ? (int)$requestData['sort_order'] : 0;
            $isActive = isset($requestData['is_active']) ? (int)$requestData['is_active'] : 1;

            if (empty($quote) || empty($author)) sendError('Fields "quote" and "author" are required');

            $stmt = $db->prepare("INSERT INTO testimonials (quote, author, role, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$quote, $author, $role, $sortOrder, $isActive]);
            $newId = (int)$db->lastInsertId();

            sendSuccess('Testimonial created successfully', ['id' => $newId, 'author' => $author], 201);
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            if (!$id) sendError('Testimonial ID is required for update');

            $stmt = $db->prepare("SELECT * FROM testimonials WHERE id = ?");
            $stmt->execute([$id]);
            $existing = $stmt->fetch();
            if (!$existing) sendError('Testimonial not found', 404);

            $quote = isset($requestData['quote']) ? trim($requestData['quote']) : $existing['quote'];
            $author = isset($requestData['author']) ? trim($requestData['author']) : $existing['author'];
            $role = isset($requestData['role']) ? trim($requestData['role']) : $existing['role'];
            $sortOrder = isset($requestData['sort_order']) ? (int)$requestData['sort_order'] : $existing['sort_order'];
            $isActive = isset($requestData['is_active']) ? (int)$requestData['is_active'] : $existing['is_active'];

            $upd = $db->prepare("UPDATE testimonials SET quote = ?, author = ?, role = ?, sort_order = ?, is_active = ? WHERE id = ?");
            $upd->execute([$quote, $author, $role, $sortOrder, $isActive, $id]);

            sendSuccess('Testimonial updated successfully', ['id' => $id, 'author' => $author]);
        } elseif ($method === 'DELETE') {
            if (!$id) sendError('Testimonial ID is required for deletion');
            $del = $db->prepare("DELETE FROM testimonials WHERE id = ?");
            $del->execute([$id]);
            if ($del->rowCount() === 0) sendError('Testimonial not found', 404);
            sendSuccess('Testimonial deleted successfully', ['deleted_id' => $id]);
        }
        break;

    // ----------------------------------------------------
    // Resource: EDUCATION & EXPERIENCE
    // ----------------------------------------------------
    case 'education':
    case 'eduexp':
        if ($method === 'GET') {
            if ($id) {
                $stmt = $db->prepare("SELECT * FROM education_experience WHERE id = ?");
                $stmt->execute([$id]);
                $item = $stmt->fetch();
                if (!$item) sendError('Education entry not found', 404);
                sendSuccess('Education entry fetched', $item);
            } else {
                $items = $db->query("SELECT * FROM education_experience ORDER BY sort_order ASC")->fetchAll();
                sendSuccess('Education entries fetched', $items);
            }
        } elseif ($method === 'POST') {
            $period = trim($requestData['period'] ?? '');
            $gridClass = trim($requestData['grid_class'] ?? 'y2011');
            $contentHtml = trim($requestData['content_html'] ?? '');
            $sortOrder = isset($requestData['sort_order']) ? (int)$requestData['sort_order'] : 0;
            $isActive = isset($requestData['is_active']) ? (int)$requestData['is_active'] : 1;

            if (empty($period) || empty($contentHtml)) sendError('Fields "period" and "content_html" are required');

            $stmt = $db->prepare("INSERT INTO education_experience (period, grid_class, content_html, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$period, $gridClass, $contentHtml, $sortOrder, $isActive]);
            $newId = (int)$db->lastInsertId();

            sendSuccess('Education entry created', ['id' => $newId, 'period' => $period], 201);
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            if (!$id) sendError('Education ID is required for update');

            $stmt = $db->prepare("SELECT * FROM education_experience WHERE id = ?");
            $stmt->execute([$id]);
            $existing = $stmt->fetch();
            if (!$existing) sendError('Education entry not found', 404);

            $period = isset($requestData['period']) ? trim($requestData['period']) : $existing['period'];
            $gridClass = isset($requestData['grid_class']) ? trim($requestData['grid_class']) : $existing['grid_class'];
            $contentHtml = isset($requestData['content_html']) ? trim($requestData['content_html']) : $existing['content_html'];
            $sortOrder = isset($requestData['sort_order']) ? (int)$requestData['sort_order'] : $existing['sort_order'];
            $isActive = isset($requestData['is_active']) ? (int)$requestData['is_active'] : $existing['is_active'];

            $upd = $db->prepare("UPDATE education_experience SET period = ?, grid_class = ?, content_html = ?, sort_order = ?, is_active = ? WHERE id = ?");
            $upd->execute([$period, $gridClass, $contentHtml, $sortOrder, $isActive, $id]);

            sendSuccess('Education entry updated', ['id' => $id, 'period' => $period]);
        } elseif ($method === 'DELETE') {
            if (!$id) sendError('Education ID is required for deletion');
            $del = $db->prepare("DELETE FROM education_experience WHERE id = ?");
            $del->execute([$id]);
            if ($del->rowCount() === 0) sendError('Education entry not found', 404);
            sendSuccess('Education entry deleted', ['deleted_id' => $id]);
        }
        break;

    // ----------------------------------------------------
    // Resource: SOCIAL LINKS
    // ----------------------------------------------------
    case 'social':
    case 'social_links':
        if ($method === 'GET') {
            if ($id) {
                $stmt = $db->prepare("SELECT * FROM social_links WHERE id = ?");
                $stmt->execute([$id]);
                $item = $stmt->fetch();
                if (!$item) sendError('Social link not found', 404);
                sendSuccess('Social link fetched', $item);
            } else {
                $items = $db->query("SELECT * FROM social_links ORDER BY sort_order ASC")->fetchAll();
                sendSuccess('Social links fetched', $items);
            }
        } elseif ($method === 'POST') {
            $platform = trim($requestData['platform'] ?? '');
            $url = trim($requestData['url'] ?? '');
            $icon = trim($requestData['icon'] ?? 'assets/Icons/Github.png');
            $sortOrder = isset($requestData['sort_order']) ? (int)$requestData['sort_order'] : 0;
            $isActive = isset($requestData['is_active']) ? (int)$requestData['is_active'] : 1;

            if (empty($platform) || empty($url)) sendError('Fields "platform" and "url" are required');

            $stmt = $db->prepare("INSERT INTO social_links (platform, url, icon, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$platform, $url, $icon, $sortOrder, $isActive]);
            $newId = (int)$db->lastInsertId();

            sendSuccess('Social link created', ['id' => $newId, 'platform' => $platform], 201);
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            if (!$id) sendError('Social link ID is required for update');

            $stmt = $db->prepare("SELECT * FROM social_links WHERE id = ?");
            $stmt->execute([$id]);
            $existing = $stmt->fetch();
            if (!$existing) sendError('Social link not found', 404);

            $platform = isset($requestData['platform']) ? trim($requestData['platform']) : $existing['platform'];
            $url = isset($requestData['url']) ? trim($requestData['url']) : $existing['url'];
            $icon = isset($requestData['icon']) ? trim($requestData['icon']) : $existing['icon'];
            $sortOrder = isset($requestData['sort_order']) ? (int)$requestData['sort_order'] : $existing['sort_order'];
            $isActive = isset($requestData['is_active']) ? (int)$requestData['is_active'] : $existing['is_active'];

            $upd = $db->prepare("UPDATE social_links SET platform = ?, url = ?, icon = ?, sort_order = ?, is_active = ? WHERE id = ?");
            $upd->execute([$platform, $url, $icon, $sortOrder, $isActive, $id]);

            sendSuccess('Social link updated', ['id' => $id, 'platform' => $platform]);
        } elseif ($method === 'DELETE') {
            if (!$id) sendError('Social link ID is required for deletion');
            $del = $db->prepare("DELETE FROM social_links WHERE id = ?");
            $del->execute([$id]);
            if ($del->rowCount() === 0) sendError('Social link not found', 404);
            sendSuccess('Social link deleted', ['deleted_id' => $id]);
        }
        break;

    // ----------------------------------------------------
    // Resource: SECTIONS (Arrange & Toggle)
    // ----------------------------------------------------
    case 'sections':
        if ($method === 'GET') {
            $sections = $db->query("SELECT * FROM portfolio_sections ORDER BY sort_order ASC")->fetchAll();
            sendSuccess('Portfolio sections list', $sections);
        } elseif ($method === 'PUT' || $method === 'PATCH') {
            if ($action === 'reorder' && isset($requestData['sections']) && is_array($requestData['sections'])) {
                // Bulk reorder sections
                $upd = $db->prepare("UPDATE portfolio_sections SET sort_order = ? WHERE section_key = ?");
                foreach ($requestData['sections'] as $orderIndex => $key) {
                    $upd->execute([(int)$orderIndex + 1, $key]);
                }
                sendSuccess('Sections reordered successfully');
            } elseif ($id) {
                $stmt = $db->prepare("SELECT * FROM portfolio_sections WHERE id = ?");
                $stmt->execute([$id]);
                $sec = $stmt->fetch();
                if (!$sec) sendError('Section not found', 404);

                $title = isset($requestData['title']) ? trim($requestData['title']) : $sec['title'];
                $sortOrder = isset($requestData['sort_order']) ? (int)$requestData['sort_order'] : $sec['sort_order'];
                $isActive = isset($requestData['is_active']) ? (int)$requestData['is_active'] : $sec['is_active'];

                $upd = $db->prepare("UPDATE portfolio_sections SET title = ?, sort_order = ?, is_active = ? WHERE id = ?");
                $upd->execute([$title, $sortOrder, $isActive, $id]);

                sendSuccess('Section updated', ['id' => $id, 'title' => $title, 'is_active' => $isActive]);
            } else {
                sendError('Section ID or reorder payload required');
            }
        }
        break;

    // ----------------------------------------------------
    // Resource: SITE SETTINGS (Profile, Hero, About, Footer)
    // ----------------------------------------------------
    case 'settings':
        if ($method === 'GET') {
            $key = $_GET['key'] ?? null;
            if ($key) {
                $val = getSetting($key, null);
                if ($val === null) sendError('Setting key not found', 404);
                sendSuccess("Setting '$key' fetched", ['key' => $key, 'value' => $val]);
            } else {
                sendSuccess('All settings fetched', getAllSettings());
            }
        } elseif ($method === 'POST' || $method === 'PUT' || $method === 'PATCH') {
            // Allows updating key/value pair or bulk object { "hero_name": "...", "about_bio": "..." }
            $upd = $db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");

            if (isset($requestData['key']) && isset($requestData['value'])) {
                $upd->execute([$requestData['key'], $requestData['value'], $requestData['value']]);
                sendSuccess('Setting updated', ['key' => $requestData['key'], 'value' => $requestData['value']]);
            } else {
                $updatedKeys = [];
                foreach ($requestData as $k => $v) {
                    if ($k !== '_method' && $k !== 'action' && $k !== 'resource') {
                        $vStr = is_array($v) ? json_encode($v) : (string)$v;
                        $upd->execute([$k, $vStr, $vStr]);
                        $updatedKeys[] = $k;
                    }
                }
                sendSuccess('Settings updated successfully', ['updated_keys' => $updatedKeys]);
            }
        }
        break;

    // ----------------------------------------------------
    // Resource: CONTACT MESSAGES
    // ----------------------------------------------------
    case 'messages':
        if ($method === 'GET') {
            if ($id) {
                $stmt = $db->prepare("SELECT * FROM contact_messages WHERE id = ?");
                $stmt->execute([$id]);
                $msg = $stmt->fetch();
                if (!$msg) sendError('Message not found', 404);
                sendSuccess('Message fetched', $msg);
            } else {
                $items = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
                sendSuccess('Messages fetched', $items);
            }
        } elseif ($method === 'POST') {
            $name = trim($requestData['name'] ?? '');
            $email = trim($requestData['email'] ?? '');
            $message = trim($requestData['message'] ?? '');

            if (empty($name) || empty($email) || empty($message)) {
                sendError('Fields "name", "email", and "message" are required');
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                sendError('Invalid email format');
            }

            $stmt = $db->prepare("INSERT INTO contact_messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $message]);
            $newId = (int)$db->lastInsertId();

            sendSuccess('Your message has been sent successfully', ['id' => $newId], 201);
        } elseif ($method === 'PATCH' || $method === 'PUT') {
            if (!$id) sendError('Message ID is required');
            $isRead = isset($requestData['is_read']) ? (int)$requestData['is_read'] : 1;
            $upd = $db->prepare("UPDATE contact_messages SET is_read = ? WHERE id = ?");
            $upd->execute([$isRead, $id]);
            sendSuccess('Message read status updated', ['id' => $id, 'is_read' => $isRead]);
        } elseif ($method === 'DELETE') {
            if (!$id) sendError('Message ID is required for deletion');
            $del = $db->prepare("DELETE FROM contact_messages WHERE id = ?");
            $del->execute([$id]);
            if ($del->rowCount() === 0) sendError('Message not found', 404);
            sendSuccess('Message deleted successfully', ['deleted_id' => $id]);
        }
        break;

    default:
        sendError("Unknown resource '$resource'. Available resources: all, skills, projects, testimonials, education, social, sections, settings, messages", 404);
        break;
}

