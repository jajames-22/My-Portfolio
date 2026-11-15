<?php
/**
 * Featured Projects Section
 */
$db = getDb();
$projStmt = $db->query("SELECT * FROM projects WHERE is_active = 1 ORDER BY sort_order ASC");
$projects = $projStmt->fetchAll();
?>
<section class="featured-projects" id="projects">
    <h3>Featured Projects</h3>
    <div class="projects-container">
        <div class="projects-carousel">
            <?php foreach ($projects as $project): ?>
                <div class="project-card">
                    <div class="image-container">
                        <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?>" class="project-image">
                    </div>
                    <p class="project-title"><?= e($project['title']) ?></p>
                    <p class="project-description"><?= e($project['description']) ?></p>
                    <?php if (!empty($project['link']) && $project['link'] !== '#'): ?>
                        <a href="<?= e($project['link']) ?>" target="_blank" class="view-project"><?= e($project['link_text'] ?: 'View Project ➜') ?></a>
                    <?php else: ?>
                        <a class="view-project"><?= e($project['link_text'] ?: 'View Project ➜') ?></a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="prevBtn arrowBtn" aria-label="Previous Project"><img src="assets/arrow_back.svg" alt="Previous"></button>
        <button class="nextBtn arrowBtn" aria-label="Next Project"><img src="assets/arrow_forward.svg" alt="Next"></button>
    </div>
</section>

