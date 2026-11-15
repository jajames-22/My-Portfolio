<?php
/**
 * About Section
 */
$aboutBio          = getSetting('about_bio', 'A dedicated Computer Science student and technology enthusiast with a keen eye for clean, responsive UI/UX and modern software development. He is passionate about transforming creative ideas into functional, user-centric web and mobile applications. Currently in his 2nd year pursuing a Bachelor of Science in Computer Science at Western Mindanao State University, he is committed to technical excellence, continuous learning, and building software solutions that create real-world value.');
$aboutEmail        = getSetting('about_email', 'rojasjamesbenedict@gmail.com');
$aboutPhone        = getSetting('about_phone', '09918258189');
$aboutCollegeYear  = getSetting('about_college_year', '2nd Year');
$aboutServices     = getSetting('about_services', "Web Design\r\nMobile Application Design\r\nProgramming");
$aboutProjectsDone = getSetting('about_projects_done', '5 Projects');
?>
<section class="about-section" id="about">
    <div class="container">
        <div class="biography">
            <h4>BIOGRAPHY</h4>
            <p><?= nl2br(e($aboutBio)) ?></p>
        </div>
        <div class="contacts">
            <h4>CONTACTS</h4>
            <p><?= e($aboutEmail) ?></p>
            <p><?= e($aboutPhone) ?></p>
        </div>
        <div class="college-year">
            <h4>COLLEGE YEAR</h4>
            <p><?= e($aboutCollegeYear) ?></p>
        </div>
        <div class="services">
            <h4>SERVICES</h4>
            <p><?= renderServicesHtml($aboutServices) ?></p>
        </div>
        <div class="projects-done">
            <h4>PROJECTS DONE</h4>
            <p><?= e($aboutProjectsDone) ?></p>
        </div>
    </div>
</section>

