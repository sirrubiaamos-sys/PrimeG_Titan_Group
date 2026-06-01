# Primeg Titan Group — Installation Guide (XAMPP / Windows)

## 1) Requirements
- PHP 8.x (or 7.4+)
- MySQL (bundled with XAMPP)
- Enabled extensions: `pdo_mysql`, `openssl`

## 2) Copy project to XAMPP
1. Copy the folder `primeg-titan-group` into:
   - `C:\xampp\htdocs\primeg-titan-group` (or your desired htdocs path)
2. Ensure this structure exists:
   - `primeg-titan-group/assets/database/schema.sql`
   - `primeg-titan-group/assets/uploads/` (we will create folders during runtime)

## 3) Create database
1. Open `http://localhost/phpmyadmin`
2. Import schema:
   - Select the database `primeg_titan_group` (create if not exists)
   - Import `primeg-titan-group/assets/database/schema.sql`

## 4) Configure DB credentials (config.php)
- This project uses environment variables if set, otherwise defaults:
  - `DB_HOST=localhost`
  - `DB_NAME=primeg_titan_group`
  - `DB_USER=root`
  - `DB_PASS=` (blank)

For XAMPP defaults, it should work immediately.

## 5) Create admin password
The schema includes a placeholder hash. For a clean setup:
1. Create a password hash:
   - Use PHP: 
     - run: `php -r "echo password_hash('Admin@123', PASSWORD_DEFAULT);"`
2. Replace the `replace_with_admin_password_hash` in `schema.sql` with the generated hash.
3. Re-import the schema OR update the row in `admin_users`.

## 6) Run the site
- Public: `http://localhost/primeg-titan-group/index.php`
- Admin: `http://localhost/primeg-titan-group/admin/dashboard.php`
- Login: `http://localhost/primeg-titan-group/login.php`
- Register: `http://localhost/primeg-titan-group/register.php`

## 7) First admin login
- Admin email: `admin@primegtitandemo.com`
- Admin password: the one you set above.

