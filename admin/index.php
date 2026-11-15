<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/admin_header.php';

$db = getDb();

// Quick statistics
$totalSkills = (int)$db->query("SELECT COUNT(*) FROM skills")->fetchColumn();
$totalProjects = (int)$db->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$totalTestimonials = (int)$db->query("SELECT COUNT(*) FROM testimonials")->fetchColumn();
$totalMessages = (int)$db->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();

// Fetch recent 5 messages
$recentMessages = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Portfolio Dashboard</h1>
        <p class="page-subtitle">Overview of your dynamic portfolio content and visitor inquiries.</p>
    </div>
    <div>
        <a href="../index.php" target="_blank" class="btn btn-primary">
            Preview Portfolio ↗
        </a>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">⚡</div>
        <div>
            <div class="stat-value"><?= $totalSkills ?></div>
            <div class="stat-label">Active Skills / Advantages</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">💼</div>
        <div>
            <div class="stat-value"><?= $totalProjects ?></div>
            <div class="stat-label">Featured Projects</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">💬</div>
        <div>
            <div class="stat-value"><?= $totalTestimonials ?></div>
            <div class="stat-label">Testimonials</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">✉️</div>
        <div>
            <div class="stat-value"><?= $totalMessages ?></div>
            <div class="stat-label"><?= $unreadCount ?> Unread Message<?= $unreadCount == 1 ? '' : 's' ?></div>
        </div>
    </div>
</div>

<!-- Quick Shortcuts -->
<div class="card">
    <div class="card-title">Quick Content Management</div>
    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        <a href="settings.php" class="btn btn-secondary">⚙️ Edit Profile & Bio</a>
        <a href="sections.php" class="btn btn-secondary">📑 Arrange Section Order</a>
        <a href="skills.php" class="btn btn-secondary">⚡ Manage Skills</a>
        <a href="projects.php" class="btn btn-secondary">💼 Add / Edit Projects</a>
        <a href="education.php" class="btn btn-secondary">🎓 Education & Experience</a>
        <a href="testimonials.php" class="btn btn-secondary">💬 Testimonials</a>
        <a href="social.php" class="btn btn-secondary">🔗 Social Links</a>
    </div>
</div>

<!-- Recent Messages -->
<div class="card">
    <div class="card-title">
        <span>Recent Contact Inquiries</span>
        <a href="messages.php" class="btn btn-secondary btn-sm">View All Messages (<?= $totalMessages ?>)</a>
    </div>

    <?php if (empty($recentMessages)): ?>
        <p style="color: var(--text-secondary); padding: 12px 0;">No messages received yet. Visitor submissions through your "Reach Me" form will appear here!</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Sender</th>
                        <th>Email</th>
                        <th>Message Preview</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentMessages as $msg): ?>
                        <tr>
                            <td>
                                <?php if ($msg['is_read'] == 0): ?>
                                    <span class="badge badge-active">New</span>
                                <?php else: ?>
                                    <span class="badge badge-inactive">Read</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= e($msg['name']) ?></strong></td>
                            <td><a href="mailto:<?= e($msg['email']) ?>" style="color: var(--primary); text-decoration: none;"><?= e($msg['email']) ?></a></td>
                            <td style="max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= e($msg['message']) ?></td>
                            <td style="color: var(--text-secondary); font-size: 0.8rem;"><?= date('M d, Y H:i', strtotime($msg['created_at'])) ?></td>
                            <td>
                                <a href="messages.php?view=<?= $msg['id'] ?>" class="btn btn-secondary btn-sm">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>

