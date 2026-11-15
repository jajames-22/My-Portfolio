<?php
/**
 * Main Site Footer
 */
$footerLogo    = getSetting('footer_logo', 'assets/Portfolio-Logo.png');
$footerMessage = getSetting('footer_message', 'Thank you for reaching the end.');
$footerCredit  = getSetting('footer_credit', 'Designed and developed by James Benedict Rojas');

// Testimonials for Javascript Slider
$db = getDb();
$testimStmt = $db->query("SELECT quote AS text, author, role FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC");
$jsTestimonials = $testimStmt->fetchAll();
?>
    </div> <!-- /center-content -->

    <footer>
        <img src="<?= e($footerLogo) ?>" alt="Footer Logo" class="footer-logo">
        <p class="footer-message"><?= e($footerMessage) ?></p>
        <p><?= e($footerCredit) ?></p>
        <div class="footer-links">
            <?php foreach ($socialLinks as $link): ?>
                <a href="<?= e($link['url']) ?>" target="_blank" title="<?= e($link['platform']) ?>">
                    <img class="icon" src="<?= e($link['icon']) ?>" alt="<?= e($link['platform']) ?>">
                </a>
            <?php endforeach; ?>
        </div>
        <div>
            <a href="admin/index.php" class="admin-link-pill">⚙️ Manage Portfolio</a>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // --- Projects Carousel ---
        const slider = document.querySelector('.projects-carousel');
        const cards = document.querySelectorAll('.project-card');
        const nextButton = document.querySelector('.nextBtn');
        const prevButton = document.querySelector('.prevBtn');

        if (slider && cards.length > 0) {
            let currentIndex = 0;
            let itemsVisible = 3;

            function updateItemsVisible() {
                if (window.innerWidth <= 480) {
                    itemsVisible = 1;
                } else if (window.innerWidth <= 768) {
                    itemsVisible = 2;
                } else {
                    itemsVisible = 3;
                }
            }

            function updateCarousel() {
                updateItemsVisible();
                const totalCards = cards.length;
                const maxIndex = Math.max(0, totalCards - itemsVisible);

                if (currentIndex < 0) {
                    currentIndex = 0;
                } else if (currentIndex > maxIndex) {
                    currentIndex = maxIndex;
                }

                const card = cards[0];
                const computedStyle = window.getComputedStyle(slider);
                const gap = parseFloat(computedStyle.gap) || 0;
                const offset = -currentIndex * (card.offsetWidth + gap);
                slider.style.transform = `translateX(${offset}px)`;

                if (prevButton && nextButton) {
                    prevButton.disabled = currentIndex <= 0;
                    nextButton.disabled = currentIndex >= maxIndex;
                    prevButton.style.opacity = currentIndex <= 0 ? '0.4' : '1';
                    nextButton.style.opacity = currentIndex >= maxIndex ? '0.4' : '1';
                }
            }

            if (nextButton) {
                nextButton.addEventListener('click', () => {
                    currentIndex++;
                    updateCarousel();
                });
            }

            if (prevButton) {
                prevButton.addEventListener('click', () => {
                    currentIndex--;
                    updateCarousel();
                });
            }

            window.addEventListener('resize', updateCarousel);
            updateCarousel();
        }

        // --- Testimonials Slider ---
        const testimonials = <?= json_encode($jsTestimonials, JSON_UNESCAPED_UNICODE) ?>;
        
        if (testimonials && testimonials.length > 0) {
            let index = 0;
            const testimonialText = document.querySelector(".testimonial-text");
            const testimonialAuthor = document.querySelector(".testimonial-author");
            const bars = document.querySelectorAll(".bar");
            const nextBtn2 = document.querySelector('.nextBtn2');
            const prevBtn2 = document.querySelector('.prevBtn2');

            function showTestimonial(idx) {
                if (!testimonials[idx]) return;
                const t = testimonials[idx];
                if (testimonialText) testimonialText.textContent = t.text;
                if (testimonialAuthor) {
                    testimonialAuthor.innerHTML = `${escapeHtml(t.author)}<br><span class="testimonial-role">${escapeHtml(t.role)}</span>`;
                }

                bars.forEach(dot => dot.classList.remove("active"));
                if (bars[idx]) {
                    bars[idx].classList.add("active");
                }
            }

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            if (nextBtn2) {
                nextBtn2.addEventListener('click', () => {
                    index = (index + 1) % testimonials.length;
                    showTestimonial(index);
                });
            }

            if (prevBtn2) {
                prevBtn2.addEventListener('click', () => {
                    index = (index - 1 + testimonials.length) % testimonials.length;
                    showTestimonial(index);
                });
            }

            // Click on indicator bars directly
            bars.forEach((bar, barIdx) => {
                bar.style.cursor = 'pointer';
                bar.addEventListener('click', () => {
                    index = barIdx;
                    showTestimonial(index);
                });
            });

            showTestimonial(0);
        }
    });
    </script>
</body>
</html>

