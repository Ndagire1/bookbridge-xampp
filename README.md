# BookBridge Library System

A beginner-friendly PHP and MySQL library project for browsing books, creating member accounts, requesting books, and reviewing requests as a librarian.

## Run with XAMPP

1. Copy this project folder into XAMPP's `htdocs` directory. For example: `C:\xampp\htdocs\bookbridge`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`, choose **Import**, select this project's `database.sql`, and click **Import**.
4. Open `includes/db.php`. The default settings work with a typical local XAMPP installation (`127.0.0.1`, database `bookbridge`, user `root`, blank password). If your MySQL credentials differ, set the `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` environment variables or update the local defaults there.
5. Visit `http://localhost/bookbridge/`.

The SQL file creates the database, tables, and seven sample books. Its sample-book inserts avoid adding the same title twice if you import it again. New registrations are member accounts.

## Make a librarian account

Register a normal account first. Then, in phpMyAdmin, select the `bookbridge` database, open the SQL tab, and run this query with the email address you registered:

```sql
UPDATE users SET role = 'librarian' WHERE email = 'your-email@example.com';
```

Log out and log back in so the librarian role is loaded into your session. Librarians can open **Dashboard → Review book requests**.

## Included features

- Public home page and searchable book catalogue
- Member registration and login with hashed passwords
- Member dashboard showing request statuses
- Book requests with duplicate and availability checks
- Librarian dashboard to approve or reject pending requests
- CSRF tokens, role checks, escaped output, and PDO prepared statements

This is a learning project, not a production-ready library service. Before deploying publicly, configure proper database credentials, HTTPS, backups, and production error handling.
