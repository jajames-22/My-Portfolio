<?php
/**
 * Advantages (Skills) Section
 */
$db = getDb();
$skillsStmt = $db->query("SELECT * FROM skills WHERE is_active = 1 ORDER BY sort_order ASC");
$skills = $skillsStmt->fetchAll();
?>
<section class="my-advantages" id="advantages">
    <h3>My Advantages</h3>
    <div class="advantages-container">
        <?php foreach ($skills as $skill): ?>
            <?php 
                $pct = max(0, min(100, (int)$skill['percentage'])); 
            ?>
            <div class="advantage">
                <div class="advantage-icon">
                    <img class="advantage-png" src="<?= e($skill['icon']) ?>" alt="<?= e($skill['name']) ?>">
                    <div class="percent-bar">
                        <div class="percent-fill" style="width: <?= $pct ?>%;"></div>
                    </div>
                </div>
                <p class="percent"><?= $pct ?>%</p>
                <p class="pl-name" style="text-align: center;"><?= e($skill['name']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

