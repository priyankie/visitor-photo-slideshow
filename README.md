# Visitor Photo Slideshow (Core PHP + MySQL)

A beginner-friendly PHP/MySQL project for visitor registration, private return links, photo uploads, moderation and a fullscreen slideshow.

## Requirements
- PHP 8.1+ with `pdo_mysql`, `fileinfo` and `gd` extensions enabled
- MySQL 8.0+ (or compatible MariaDB)
- Apache/XAMPP, WAMP, Laragon, or PHP's built-in server for local testing

## Quick setup (XAMPP on Windows)
1. Extract this ZIP.
2. Copy the `visitor-photo-slideshow` folder into `C:\xampp\htdocs\`.
3. Start **Apache** and **MySQL** in XAMPP.
4. Open phpMyAdmin at `http://localhost/phpmyadmin`.
5. Import `database.sql` (it creates the `visitor_slideshow` database and tables).
6. Open `app/config/config.php` and set the MySQL username/password if yours differ. XAMPP commonly uses `root` with an empty password.
7. Open a terminal in `C:\xampp\htdocs\visitor-photo-slideshow` and create the first admin:
   `C:\xampp\php\php.exe scripts\create_admin.php`
   Follow the prompts. (If `php` is on PATH, use `php scripts/create_admin.php`.)
8. Visit `http://localhost/visitor-photo-slideshow/public/`.

## First test
- Register using a name, tick the consent checkbox, and upload one or more JPG/PNG/WEBP images.
- Save the private return link shown after registration. It is the only way to reopen that visitor's private gallery.
- Open `http://localhost/visitor-photo-slideshow/public/admin-login.php` and sign in with the admin account you created.
- Approve one or more photos from the dashboard.
- Open `http://localhost/visitor-photo-slideshow/public/slideshow.php` in another browser tab or on the TV browser.

## Project structure
- `public/` — browser-accessible pages and CSS/JS
- `app/config/` — database and application settings
- `app/includes/` — reusable security, database and helper functions
- `storage/uploads/` — original photos, kept outside the public web directory
- `scripts/` — command-line admin creation utility
- `database.sql` — database schema

## Important deployment notes
- The slideshow displays **approved** photos only. It refreshes its queue every 10 seconds and each image stays on screen for 5 seconds.
- New photos enter the queue after an administrator approves them.
- The visitor's private token is shown once in the private link. The database stores only its SHA-256 hash.
- Do not publish this demo on the public internet without HTTPS, secure hosting configuration, backups, rate limiting, and a privacy policy appropriate to your location.
- Keep `storage/` and `app/config/` inaccessible from the web. The included `.htaccess` files help on Apache; configure equivalent rules on other servers.
- `storage/uploads/` must be writable by the web-server process.
- For a real deployment, configure PHP upload limits (`upload_max_filesize`, `post_max_size`, `max_file_uploads`) to match the app's 5 MB / 10-image limits.
