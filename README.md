VERITAS BOOKKEEPING & SYSTEMS — LOCAL SETUP
================================================

REQUIREMENTS
- XAMPP with Apache and MySQL
- PHP 8.0+ recommended
- MySQL / MariaDB
- Visual Studio Code

1. COPY PROJECT
Extract the "veritas" folder into:
C:\xampp\htdocs\veritas

2. START XAMPP
Open XAMPP Control Panel and start Apache and MySQL.

3. CREATE DATABASE
Open:
http://localhost/phpmyadmin/

Choose Import, select veritas/database.sql, then click Import/Go.
This creates veritas_db and its users, documents, and audit_logs tables.

4. CHECK DATABASE CONNECTION
Open config/database.php.
Default XAMPP values are:
host = localhost
database = veritas_db
username = root
password = (blank)
Change these if your local MySQL credentials differ.

5. CREATE THE FIRST ADMIN
For safety, there is no public Admin or Bookkeeper registration.
Use phpMyAdmin to create the first admin account with a one-time PHP password hash:

A. Temporarily create a file named make_hash.php in the veritas folder:
<?php echo password_hash('ChangeThisPassword123!', PASSWORD_BCRYPT);

B. Visit http://localhost/veritas/make_hash.php and copy the generated hash.
C. In phpMyAdmin, open veritas_db > SQL and run (replace values):
INSERT INTO users (full_name,email,password_hash,role,is_active)
VALUES ('System Administrator','admin@example.com','PASTE_HASH_HERE','admin',1);

D. DELETE make_hash.php immediately.
E. Sign in at http://localhost/veritas/ using the email and password you chose.

6. CREATE BOOKKEEPER ACCOUNTS
Sign in as Admin > User directory > Create staff account.
The public registration page creates Client accounts only.

7. TEST THE WORKFLOW
- Register a Client account.
- Sign in as Client and upload a PDF/JPG up to 10 MB.
- Sign out and sign in as Bookkeeper (created by Admin).
- Open a pending document and click Verify.
- Sign in as Client again and confirm its status is Verified.
- Sign in as Admin and inspect live statistics and audit logs.

IMPORTANT SECURITY / PROJECT NOTES
- Uploaded file bytes are stored in /uploads with randomized names.
- File MIME type and size are checked server-side. JavaScript validation is only a convenience.
- Files are served through view_document.php after role/ownership checks.
- Passwords are stored using PHP password_hash() and checked with password_verify().
- Prepared statements are used for database queries containing user input.
- Audit logs are append-only in the application interface; ordinary users cannot edit them.
- For production, move uploads outside the public web root, use HTTPS, disable display_errors,
  configure backups, secure the database account, and review server permissions.
- A local XAMPP server is a demonstration environment. It is not automatically public or 24/7.

This is a college-project implementation starter. Test it locally and do not use real client financial
records until it has undergone a proper security review.
