# Company Website (Procedural PHP + HTML) - Mini CMS

This project is a simple, user-friendly procedural PHP (MySQLi) website with a lightweight CMS (admin panel) so non-technical users can edit pages, manage blog posts, and upload images.

## Features
- Procedural PHP using MySQLi (no classes/OO)
- Admin panel with login, pages, posts, media (image upload)
- WYSIWYG editor (TinyMCE via CDN) for non-technical editing
- File upload handling
- Simple, responsive frontend (HTML + CSS)

## Quick setup
1. Copy files to your web server (e.g., `/var/www/html/company_site`).
2. Create a MySQL database and user. Default DB name in config is `company_site`.
3. Import `db.sql` into your MySQL server:
   ```
   mysql -u root -p < db.sql
   ```
4. Edit `config.php` and set DB credentials (DB_HOST, DB_NAME, DB_USER, DB_PASS).
5. Ensure `assets/uploads/` is writable by the webserver:
   ```
   chmod -R 755 assets/uploads
   chown -R www-data:www-data assets/uploads   # (example on Debian/Ubuntu)
   ```
6. Open `/admin/login.php` in your browser. If no admin users exist yet, login with:
   - Username: `admin`
   - Password: `admin123`
   This will create the admin user and you can change the password later.

## Notes
- The admin panel uses sessions. Make sure PHP sessions work on your server.
- TinyMCE is loaded from CDN in the admin editor pages.
- This code is a starting point — customize templates and CSS to match your brand/competitors.
