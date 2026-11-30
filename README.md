# StyleCraft — PHP + MySQL Starter

This package converts the StyleCraft homepage to `index.php` and loads the homepage collections from MySQL. It also includes a basic admin dashboard for creating, editing, and deleting homepage collections.

## Important
- This is a local learning/demo starter, not a production-ready ecommerce system.
- A `.html` file cannot execute PHP. Open `index.php` through a PHP-enabled web server.
- MySQL must be installed and running. XAMPP is one possible local setup, but not the only one.
- The original homepage refers to image files by filename. Keep your existing images in the same project folder, or update the paths in the `categories` table.

## Files
- `index.php` — original homepage layout, with categories loaded from MySQL.
- `includes/db.php` — PDO database connection.
- `database.sql` — database, tables, and six sample categories.
- `admin/index.php` — admin login and category manager.

## Setup
1. Install/configure PHP with the PDO MySQL extension and a MySQL server.
2. Import `database.sql` into MySQL (phpMyAdmin or MySQL command line is fine).
3. Open `includes/db.php` and set the correct MySQL username/password.
4. Copy this project folder into your PHP server's web root, or use PHP's development server from the project directory:
   `php -S 127.0.0.1:8000`
   Then visit `http://127.0.0.1:8000/index.php`.
5. Admin page: `http://127.0.0.1:8000/admin/index.php`.

## Demo admin credentials
- Username: `admin`
- Password: `ChangeThisPassword123!`

Change the demo password before any non-local use. The demo credentials are hard-coded for classroom testing only. For a real deployment, implement secure admin users stored with `password_hash()`, CSRF protection, rate limiting, HTTPS, and authorization checks.

## Troubleshooting
- If `php` is not recognized, install PHP and add its folder to Windows PATH, or use a PHP/MySQL local stack.
- If the homepage reports a database connection problem, check MySQL is running, import `database.sql`, and verify `includes/db.php`.
- If category images are missing, place the image files at the paths saved in the database. Example: `center-removebg-preview.png` and category photos should be in the project root if their paths are just filenames.
