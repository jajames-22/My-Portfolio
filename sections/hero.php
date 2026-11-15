<?php
/**
 * Hero Section
 */
$heroName     = getSetting('hero_name', 'James Benedict Rojas');
$heroSubtitle = getSetting('hero_subtitle', 'Computer Science Student');
$heroAccent   = getSetting('hero_accent', 'My Portfolio');
$heroImage    = getSetting('hero_image', 'assets/Profile-Pic.png');
?>
<section class="hero-section" id="hero">
    <div class="hero-container">
        <div class="hero-text">
            <h2><?= e($heroName) ?><br><?= e($heroSubtitle) ?><br><span><?= e($heroAccent) ?></span></h2>
        </div>
        <div class="profile-img">
            <img src="<?= e($heroImage) ?>" alt="<?= e($heroName) ?>" class="hero-pic">
        </div>
    </div>
</section>

