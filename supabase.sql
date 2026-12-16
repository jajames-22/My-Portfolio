-- ========================================================
-- Database: Supabase (PostgreSQL)
-- Project: Dynamic PHP Portfolio CMS
-- Instructions: Copy & paste this entire file into the
-- Supabase SQL Editor and click "Run".
-- ========================================================

-- --------------------------------------------------------
-- Table structure for `site_settings`
-- --------------------------------------------------------
DROP TABLE IF EXISTS site_settings CASCADE;
CREATE TABLE site_settings (
  id SERIAL PRIMARY KEY,
  setting_key VARCHAR(50) NOT NULL UNIQUE,
  setting_value TEXT
);

INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_title', 'JB Portfolio'),
('site_logo', 'assets/Portfolio-Logo.png'),
('nav_name', 'James<br>Benedict.'),
('hero_name', 'James Benedict Rojas'),
('hero_subtitle', 'Computer Science Student'),
('hero_accent', 'My Portfolio'),
('hero_image', 'assets/Profile-Pic.png'),
('about_bio', 'A dedicated Computer Science student and technology enthusiast with a keen eye for clean, responsive UI/UX and modern software development. He is passionate about transforming creative ideas into functional, user-centric web and mobile applications. Currently in his 2nd year pursuing a Bachelor of Science in Computer Science at Western Mindanao State University, he is committed to technical excellence, continuous learning, and building software solutions that create real-world value.'),
('about_email', 'rojasjamesbenedict@gmail.com'),
('about_phone', '09918258189'),
('about_college_year', '2nd Year'),
('about_services', E'Web Design\nMobile Application Design\nProgramming'),
('about_projects_done', '5 Projects'),
('reach_me_title', 'Send me your message here or reach me through my contacts.'),
('reach_me_email', 'rojasjamesbenedict@gmail.com'),
('reach_me_phone', '09918258189'),
('footer_message', 'Thank you for reaching the end.'),
('footer_credit', 'Designed and developed by James Benedict Rojas'),
('footer_logo', 'assets/Portfolio-Logo.png');

-- --------------------------------------------------------
-- Table structure for `portfolio_sections`
-- --------------------------------------------------------
DROP TABLE IF EXISTS portfolio_sections CASCADE;
CREATE TABLE portfolio_sections (
  id SERIAL PRIMARY KEY,
  section_key VARCHAR(50) NOT NULL UNIQUE,
  title VARCHAR(100) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active SMALLINT NOT NULL DEFAULT 1
);

INSERT INTO portfolio_sections (id, section_key, title, sort_order, is_active) VALUES
(1, 'hero', 'Hero Section', 1, 1),
(2, 'about', 'About Section', 2, 1),
(3, 'advantages', 'My Advantages (Skills)', 3, 1),
(4, 'eduexp', 'Education and Experience', 4, 1),
(5, 'projects', 'Featured Projects', 5, 1),
(6, 'testimonials', 'Testimonials', 6, 1),
(7, 'reach_me', 'Reach Me (Contact)', 7, 1);

-- --------------------------------------------------------
-- Table structure for `social_links`
-- --------------------------------------------------------
DROP TABLE IF EXISTS social_links CASCADE;
CREATE TABLE social_links (
  id SERIAL PRIMARY KEY,
  platform VARCHAR(50) NOT NULL,
  url VARCHAR(255) NOT NULL,
  icon VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active SMALLINT NOT NULL DEFAULT 1
);

INSERT INTO social_links (id, platform, url, icon, sort_order, is_active) VALUES
(1, 'GitHub', 'https://github.com/jajames-22', 'assets/Icons/Github.png', 1, 1),
(2, 'Facebook', 'https://www.facebook.com/jamesbenedict.rojas.3/', 'assets/Icons/Facebook.png', 2, 1),
(3, 'Instagram', 'https://www.instagram.com/jajames.jb/', 'assets/Icons/Instagram.png', 3, 1);

-- --------------------------------------------------------
-- Table structure for `skills` (My Advantages)
-- --------------------------------------------------------
DROP TABLE IF EXISTS skills CASCADE;
CREATE TABLE skills (
  id SERIAL PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  percentage INT NOT NULL DEFAULT 0,
  icon VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active SMALLINT NOT NULL DEFAULT 1
);

INSERT INTO skills (id, name, percentage, icon, sort_order, is_active) VALUES
(1, 'Figma', 50, 'assets/advantages logo/figma.png', 1, 1),
(2, 'C++', 25, 'assets/advantages logo/cpp.png', 2, 1),
(3, 'HTML, CSS, JS', 50, 'assets/advantages logo/hcj.png', 3, 1),
(4, 'Java', 12, 'assets/advantages logo/java.png', 4, 1),
(5, 'Python', 1, 'assets/advantages logo/python.png', 5, 1),
(6, 'PHP', 0, 'assets/advantages logo/php.png', 6, 1);

-- --------------------------------------------------------
-- Table structure for `education_experience`
-- --------------------------------------------------------
DROP TABLE IF EXISTS education_experience CASCADE;
CREATE TABLE education_experience (
  id SERIAL PRIMARY KEY,
  period VARCHAR(50) NOT NULL,
  grid_class VARCHAR(50) NOT NULL DEFAULT 'y2011',
  content_html TEXT NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active SMALLINT NOT NULL DEFAULT 1
);

INSERT INTO education_experience (id, period, grid_class, content_html, sort_order, is_active) VALUES
(1, '2011-2018', 'y2011', E'<p class="top">ELEMENTARY</p>\n<p class="main">Southern Support Command Elementary School</p>', 1, 1),
(2, '2018-2022', 'y2018', E'<p class="top">HIGH SCHOOL</p>\n<p class="main">Southcom National High School</p>\n<div class="awards">\n    <div class="green-dot"></div>\n    <p class="award-name">WITH HIGH HONORS</p>\n</div>', 2, 1),
(3, '2022-2024', 'y2022', E'<p class="top">SENIOR HIGH SCHOOL</p>\n<p class="main">Zamboanga Peninsula Polytechnic State University</p>\n<div class="awards">\n    <div class="green-dot"></div>\n    <p class="award-name">WITH HIGH HONORS</p>\n</div>\n<p class="top">PUBLICATION</p>\n<p class="main">Ang Daluyan & The Main Coast</p>\n<div class="awards">\n    <div class="green-dot"></div>\n    <p class="award-name">LAYOUT ARTIST</p>\n</div>', 3, 1),
(4, '2025-PRESENT', 'y2025', E'<p class="top">COLLEGE</p>\n<p class="main">Western Mindanao State University</p>\n<div class="awards">\n    <p class="award-name">BS COMPUTER SCIENCE<br>2ND YEAR</p>\n</div>', 4, 1);

-- --------------------------------------------------------
-- Table structure for `projects` (Featured Projects)
-- --------------------------------------------------------
DROP TABLE IF EXISTS projects CASCADE;
CREATE TABLE projects (
  id SERIAL PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  image VARCHAR(255) NOT NULL,
  link VARCHAR(255) DEFAULT '#',
  link_text VARCHAR(50) DEFAULT 'View Project ➜',
  sort_order INT NOT NULL DEFAULT 0,
  is_active SMALLINT NOT NULL DEFAULT 1
);

INSERT INTO projects (id, title, description, image, link, link_text, sort_order, is_active) VALUES
(1, 'Fair Fare', 'Online bus travel booking in the Philippines.', 'assets/projects/project 1.png', '#', 'View Project ➜', 1, 1),
(2, 'PokeDex', 'API generated info with showned details for Pokemons.', 'assets/projects/project 2.png', '#', 'View Project ➜', 2, 1),
(3, 'Car Rental', 'Admin and user controlled rental system for cars.', 'assets/projects/project 3.png', '#', 'View Project ➜', 3, 1),
(4, 'Fair Fare (Mobile)', 'Online bus travel booking in the Philippines.', 'assets/projects/project 1.png', '#', 'View Project ➜', 4, 1),
(5, 'PokeDex 2.0', 'API generated info with showned details for Pokemons.', 'assets/projects/project 2.png', '#', 'View Project ➜', 5, 1);

-- --------------------------------------------------------
-- Table structure for `testimonials`
-- --------------------------------------------------------
DROP TABLE IF EXISTS testimonials CASCADE;
CREATE TABLE testimonials (
  id SERIAL PRIMARY KEY,
  quote TEXT NOT NULL,
  author VARCHAR(100) NOT NULL,
  role VARCHAR(100) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active SMALLINT NOT NULL DEFAULT 1
);

INSERT INTO testimonials (id, quote, author, role, sort_order, is_active) VALUES
(1, 'Dedicated, organized, and always dependable during project deadlines.', 'Graziella Saavedra', 'Classmate', 1, 1),
(2, 'A skilled programmer with a great eye for design and clean code.', 'Adrian Rivera', 'Classmate', 2, 1),
(3, 'A reliable team player who consistently delivers great work under pressure.', 'Joebert Sintoy', 'Classmate', 3, 1);

-- --------------------------------------------------------
-- Table structure for `contact_messages`
-- --------------------------------------------------------
DROP TABLE IF EXISTS contact_messages CASCADE;
CREATE TABLE contact_messages (
  id SERIAL PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  message TEXT NOT NULL,
  is_read SMALLINT NOT NULL DEFAULT 0,
  created_at TIMESTAMPTZ DEFAULT NOW()
);

-- --------------------------------------------------------
-- Reset PostgreSQL SERIAL sequences after explicit ID inserts
-- --------------------------------------------------------
SELECT setval(pg_get_serial_sequence('site_settings', 'id'), COALESCE((SELECT MAX(id) FROM site_settings), 1), true);
SELECT setval(pg_get_serial_sequence('portfolio_sections', 'id'), COALESCE((SELECT MAX(id) FROM portfolio_sections), 1), true);
SELECT setval(pg_get_serial_sequence('social_links', 'id'), COALESCE((SELECT MAX(id) FROM social_links), 1), true);
SELECT setval(pg_get_serial_sequence('skills', 'id'), COALESCE((SELECT MAX(id) FROM skills), 1), true);
SELECT setval(pg_get_serial_sequence('education_experience', 'id'), COALESCE((SELECT MAX(id) FROM education_experience), 1), true);
SELECT setval(pg_get_serial_sequence('projects', 'id'), COALESCE((SELECT MAX(id) FROM projects), 1), true);
SELECT setval(pg_get_serial_sequence('testimonials', 'id'), COALESCE((SELECT MAX(id) FROM testimonials), 1), true);

