PROJECT TITLE : Library Book Inventory (CCS112 Prelim Lab 1 - CREATE & READ)
DOMAIN        : Library Book Inventory
DATABASE NAME : library_db   (table: books)

TECH STACK (and why)
- XAMPP (Apache + MySQL/MariaDB + PHP): free, all-in-one local server; required by the activity.
- PHP with PDO: built-in, supports prepared statements (prevents SQL injection) and
  exception-based error handling. One reusable connection in db.php.
- MySQL: relational database included in XAMPP, managed easily with phpMyAdmin.
- HTML5 + Bootstrap 5 (CDN) + small custom CSS: fast to build, responsive on desktop
  and mobile with no extra setup.

FILES
- index.php           READ: lists all books (table), shows "No records found." if empty
- create.php          CREATE: form + server-side validation + prepared INSERT
- db.php              PDO connection + e() helper for escaping output (XSS protection)
- assets/css/style.css custom styles
- database/project.sql table structure + 3 sample records

SETUP INSTRUCTIONS
1. Install XAMPP and start Apache and MySQL in the XAMPP Control Panel.
2. Copy the "library_inventory" folder into C:\xampp\htdocs\
3. Open http://localhost/phpmyadmin -> Import -> choose database/project.sql -> Go.
4. (If your MySQL password is not empty, edit $user/$pass in db.php.)
5. Open http://localhost/library_inventory/ in your browser.

HOW TO USE / TEST
- Records page shows saved books. Click "+ Add New Book" to open the form.
- Valid submit -> redirected to records with a green success message; new book appears.
- Blank fields / bad ISBN / invalid year or copies -> red error list, nothing is saved.
- Empty state: run "TRUNCATE books;" in phpMyAdmin -> page shows "No records found."

SECURITY
- INSERT uses PDO prepared statements with named parameters (no SQL concatenation).
- All displayed values go through htmlspecialchars() via e().
- Genre/Status are checked against an allowed list on the server.
