<?php
/**
 * Reach Me (Contact) Section
 */
$reachTitle = getSetting('reach_me_title', 'Send me your message here or reach me through my contacts.');
$reachEmail = getSetting('reach_me_email', 'rojasjamesbenedict@gmail.com');
$reachPhone = getSetting('reach_me_phone', '09918258189');
$flash = getFlash('contact');
?>
<section class="reach-me-section" id="reach-me">
    <h3>Reach Me!</h3>
    <div class="reach-me-container">
        <div class="reach-me-text">
            <p class="reach-me-title"><?= e($reachTitle) ?></p>
            <h4>CONTACTS</h4>
            <p><?= e($reachEmail) ?></p>
            <p><?= e($reachPhone) ?></p>
        </div>
        <div class="reach-me-form">
            <?php if ($flash): ?>
                <div class="form-feedback <?= e($flash['type']) ?>">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>

            <form action="index.php#reach-me" method="post">
                <input type="hidden" name="action" value="send_contact_message">
                <div class="input-group">
                    <input type="text" name="name" id="contact_name" required>
                    <label for="contact_name">Name</label>
                </div>
                <div class="input-group">
                    <input type="email" name="email" id="contact_email" required>
                    <label for="contact_email">E-mail</label>
                </div>
                <div class="input-group">
                    <textarea name="message" id="contact_message" rows="4" required></textarea> 
                    <label for="contact_message">Message</label>
                </div>
                <div class="input-group">
                    <button type="submit" class="view-project">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</section>

