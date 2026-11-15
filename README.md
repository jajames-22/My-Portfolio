# Dynamic PHP Portfolio with Admin CMS & MySQL Database

This portfolio has been converted into a dynamic PHP application backed by a MySQL database with a Spotify-themed Admin Control Panel. Every single detail — from hero text, skills, projects, education/experience timeline, testimonials, to social media links — is editable and arrangable directly through the database and admin dashboard.

---

## 🚀 Quick Setup Instructions (XAMPP)

### Step 1: Start XAMPP Services
1. Open the **XAMPP Control Panel**.
2. Click **Start** for **Apache**.
3. Click **Start** for **MySQL**.

### Step 2: Import Database in phpMyAdmin
1. Open your browser and go to [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
2. Click the **Import** tab in the top navigation bar.
3. Click **Choose File** and select:
   ```
   C:\xampp\htdocs\My-Portfolio\database.sql
   ```
4. Scroll to the bottom and click **Import** (or **Go**).
5. The database `portfolio_db` and all tables will automatically be created and pre-populated with your portfolio's content!

### Step 3: View Your Live Portfolio
Visit:
```
http://localhost/My-Portfolio/
```

---

## ⚙️ Portfolio Content Manager

Manage, edit, add, delete, and rearrange all details of your portfolio without login barriers:

- **Manager URL:** [http://localhost/My-Portfolio/admin/](http://localhost/My-Portfolio/admin/)
- **Direct Access:** No login credentials needed. Direct open access so you can easily manage data, build custom APIs, and test endpoints via Postman.

---

## 🌟 What You Can Edit & Arrange

| Feature | Admin Page | Description |
| :--- | :--- | :--- |
| **Site Profile & Hero** | `admin/settings.php` | Edit full name, subtitle, hero image, logo, biography, contact email, phone, college year, services, and footer credit. Supports image uploads! |
| **Arrange Sections** | `admin/sections.php` | Move sections up/down to rearrange your homepage layout, or toggle visibility to show/hide sections. |
| **My Advantages (Skills)** | `admin/skills.php` | Add, edit, delete, and reorder skills (Figma, C++, PHP, HTML/CSS/JS, etc.). Adjust proficiency percentage slider (0-100%) and upload skill icons. |
| **Featured Projects** | `admin/projects.php` | Add, edit, delete, and reorder carousel projects. Upload project screenshots, edit descriptions, and set project links. |
| **Education & Experience** | `admin/education.php` | Add, edit, delete, and arrange academic history and experience cards. Snap cards to grid layout slots. |
| **Testimonials** | `admin/testimonials.php` | Add, edit, delete, and reorder quotes and reviews. |
| **Social Links** | `admin/social.php` | Manage GitHub, Facebook, Instagram, LinkedIn, etc. with custom icons and links. |
| **Contact Form Inbox** | `admin/messages.php` | Visitors can send you messages via the "Reach Me" section. View, mark as read, and reply directly from the inbox. |

---

## 📁 File Structure

```text
My-Portfolio/
├── config/
│   └── db.php                  # PDO database connection & settings loader
├── includes/
│   ├── functions.php           # Helper functions & secure image uploader
│   ├── header.php              # Header, navigation & social links
│   └── footer.php              # Footer, scripts & dynamic sliders
├── sections/                   # Modular section templates
│   ├── hero.php                # Hero banner
│   ├── about.php               # Biography & stats
│   ├── advantages.php          # Skills & percentage bars
│   ├── eduexp.php              # Education & experience timeline
│   ├── projects.php            # Featured projects carousel
│   ├── testimonials.php        # Testimonials slider
│   └── reach_me.php            # Interactive contact form
├── admin/                      # Admin Dashboard (CMS)
│   ├── index.php               # Overview & quick stats
│   ├── login.php               # Admin login screen
│   ├── logout.php              # Session logout
│   ├── auth_check.php          # Session verification
│   ├── settings.php            # Site Profile, Hero, Bio, Footer settings
│   ├── sections.php            # Section arrangement & visibility
│   ├── skills.php              # Skills & proficiency management
│   ├── education.php           # Education & Experience cards
│   ├── projects.php            # Featured projects management
│   ├── testimonials.php        # Testimonials management
│   ├── social.php              # Social links management
│   ├── messages.php            # Contact form messages inbox
│   ├── profile.php             # Admin account & password change
│   ├── admin_header.php        # Admin layout header & sidebar
│   ├── admin_footer.php        # Admin layout footer
│   └── admin_style.css         # Dark & Spotify-green admin dashboard styles
├── assets/
│   ├── uploads/                # User uploaded images
│   ├── advantages logo/        # Skill logos
│   ├── Icons/                  # Social media icons
│   └── projects/               # Project screenshots
├── index.php                   # Dynamic main portfolio page
├── index_backup.html           # Original HTML version backup
├── script.js                   # Client-side scripts
├── styles.css                  # Portfolio CSS styles
└── database.sql                # Complete SQL dump ready for phpMyAdmin
```

---

## 📡 REST API & Postman Testing

The portfolio includes a full JSON REST API located at [api.php](file:///c:/xampp/htdocs/My-Portfolio/api.php) with CORS support.

### Base Endpoint:
```
http://localhost/My-Portfolio/api.php
```

### Ready-To-Use Postman Collection:
You can import `Portfolio_API.postman_collection.json` directly into Postman:
1. Open Postman.
2. Click **Import** (top left).
3. Select `C:\xampp\htdocs\My-Portfolio\Portfolio_API.postman_collection.json`.
4. All endpoints and test payloads will be imported and ready to run with one click!

### Available Resources & HTTP Methods:

| Resource | Method | URL Query | Description |
| :--- | :--- | :--- | :--- |
| **All Data** | `GET` | `api.php?resource=all` | Complete portfolio bundle in one JSON response |
| **Skills** | `GET` | `api.php?resource=skills` | Fetch all skills (`?active=1` for active only) |
| | `GET` | `api.php?resource=skills&id=1` | Get single skill |
| | `POST` | `api.php?resource=skills` | Create new skill (`name`, `percentage`, `icon`) |
| | `PUT` | `api.php?resource=skills&id=1` | Update skill |
| | `DELETE` | `api.php?resource=skills&id=1` | Delete skill |
| **Projects** | `GET` | `api.php?resource=projects` | Fetch all featured projects |
| | `POST` | `api.php?resource=projects` | Create project (`title`, `description`, `image`, `link`) |
| | `PUT` | `api.php?resource=projects&id=1` | Update project |
| | `DELETE` | `api.php?resource=projects&id=1` | Delete project |
| **Testimonials** | `GET` | `api.php?resource=testimonials` | Fetch testimonials |
| | `POST` | `api.php?resource=testimonials` | Create testimonial (`quote`, `author`, `role`) |
| | `PUT` | `api.php?resource=testimonials&id=1` | Update testimonial |
| | `DELETE` | `api.php?resource=testimonials&id=1` | Delete testimonial |
| **Education** | `GET` | `api.php?resource=education` | Fetch education & experience cards |
| | `POST` | `api.php?resource=education` | Add education card (`period`, `grid_class`, `content_html`) |
| | `PUT` | `api.php?resource=education&id=1` | Update education card |
| | `DELETE` | `api.php?resource=education&id=1` | Delete education card |
| **Settings** | `GET` | `api.php?resource=settings` | Fetch all site settings (bio, hero, contacts) |
| | `POST` | `api.php?resource=settings` | Update setting key/values |
| **Messages** | `GET` | `api.php?resource=messages` | List contact form submissions |
| | `POST` | `api.php?resource=messages` | Submit contact message (`name`, `email`, `message`) |
| | `PATCH` | `api.php?resource=messages&id=1` | Mark message as read (`{"is_read": 1}`) |
| | `DELETE` | `api.php?resource=messages&id=1` | Delete message |

---

## ⚙️ Database Configuration

If your MySQL settings in XAMPP differ from standard defaults, you can adjust them in `config/db.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'portfolio_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // default in XAMPP is empty
```

