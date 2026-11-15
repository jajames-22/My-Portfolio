<?php
/**
 * Education and Experience Section
 */
$db = getDb();
$eduexpStmt = $db->query("SELECT * FROM education_experience WHERE is_active = 1 ORDER BY sort_order ASC");
$timelineItems = $eduexpStmt->fetchAll();
?>
<section class="eduexp-section" id="eduexp">
    <h3>Education and Experience</h3>
    <div class="eduexp-container">
        <?php foreach ($timelineItems as $item): ?>
            <div class="<?= e($item['grid_class']) ?>">
                <h4><?= e($item['period']) ?></h4>
                <?= $item['content_html'] ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

