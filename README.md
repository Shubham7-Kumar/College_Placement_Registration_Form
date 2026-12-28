# CampusLaunch — College Placement Registration

A small VTU Web Technology Lab project using HTML, CSS, Bootstrap, jQuery, PHP, and MySQL. PHP uses basic `mysqli` and a prepared `INSERT` query, then runs a `SELECT` to fetch and display the saved application. The form checks data in JavaScript and PHP, saves a PDF resume, and stores selected job roles as comma-separated text.

## Files

- `index.html` — placement registration form
- `style.css` — responsive page styling
- `result.css` — submitted and error page styling
- `script.js` — jQuery animation and browser-side checks
- `db.php` — MySQL connection settings
- `submit.php` — validation, upload, database insert, and result page
- `database.sql` — table to import using phpMyAdmin
- `storage/uploads/` — uploaded PDF resumes

## Run locally

Use a PHP-enabled server with MySQL (for example XAMPP). Create a database, import `database.sql` in phpMyAdmin, then set the four values at the top of `db.php`. Put the project inside the server's web folder and open `index.html` through localhost.

## Upload to InfinityFree

1. Create a MySQL database in the InfinityFree control panel. Use the full database name, hostname, username, and account password shown there.
2. In phpMyAdmin, select that database and import `database.sql`.
3. Upload the project files and folders to `htdocs`. Keep `storage/uploads/.htaccess` in place.
4. Edit `db.php` in File Manager and replace the example database values. Do not upload real credentials to a public Git repository.
5. Ensure `storage/uploads` is writable by PHP. Submit one test registration with a PDF and check the saved row in phpMyAdmin.

The hosting service must allow PHP file uploads and have the `fileinfo` extension enabled for the PDF check.
