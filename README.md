# School Management (PHP + MySQL)

A simple CRUD app for managing students.

## Quick Start

1. Create a MySQL database and import `database.sql`.
   - Default DB name: `school_db`
   - Default user: `root` (no password)
   - You can change credentials in `db.php`.

2. Place this folder (`school-management`) in your PHP server root (e.g., XAMPP's `htdocs` or WAMP's `www`).

3. Visit `http://localhost/school-management/`

4. Login with:
   - **Username:** admin
   - **Password:** admin123

## Files

- `index.php` — Landing page + login form
- `dashboard.php` — Main dashboard after login
- `add_student.php` — Create student
- `students.php` — List all students (with Edit/Delete)
- `edit_student.php` — Update student
- `delete_student.php` — Delete student
- `db.php` — Database connection (PDO)
- `auth.php` — Session guard (login required)
- `logout.php` — Logout
- `assets/styles.css` — Basic styles
- `database.sql` — Schema + seed admin

## Notes

- Passwords are hashed with `password_hash()`.
- Queries use prepared statements (PDO) to avoid SQL injection.
- This is a basic demo and not production-hardened.
