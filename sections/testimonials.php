<?php
/**
 * Testimonials Section
 */
$db = getDb();
$tStmt = $db->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC");
$testimonialsList = $tStmt->fetchAll();
$firstTestimonial = !empty($testimonialsList) ? $testimonialsList[0] : [
    'quote' => 'No testimonials added yet.',
    'author' => 'Anonymous',
    'role' => ''
];
?>
<section class="testimonials-section" id="testimonials">
    <h3>Testimonials</h3>
    <div class="testimonial-main">
        <div class="testimonial-container">
            <div class="quote-container">
                <img src="assets/quote left.svg" alt="Quote Icon">
            </div>
            <div class="testimonial-slider">
                <div class="testimonial-card">
                    <p class="testimonial-text"><?= e($firstTestimonial['quote']) ?></p>
                    <p class="testimonial-author"><?= e($firstTestimonial['author']) ?><br><span class="testimonial-role"><?= e($firstTestimonial['role']) ?></span></p>
                </div>
            </div>
        </div>
    </div>
    <div class="btn-container">
        <button class="prevBtn2 arrowBtn2" aria-label="Previous Testimonial"><img src="assets/arrow_back.svg" alt="Previous"></button>
        <div class="bar-lines">
            <?php foreach ($testimonialsList as $i => $item): ?>
                <div class="bar <?= $i === 0 ? 'active' : '' ?>"></div>
            <?php endforeach; ?>
        </div>
        <button class="nextBtn2 arrowBtn2" aria-label="Next Testimonial"><img src="assets/arrow_forward.svg" alt="Next"></button>
    </div>
</section>

