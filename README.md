# Library Management System

A web-based library system for tracking books, book copies, members, loans, fines, and reservations. Built as a BSIT academic project at Cavite State University – Naic.

## Features
- Book catalog with title, author, ISBN, category, and copy counts
- Individual book copy tracking with availability status
- Member records: add, view, and manage
- Loan records with loan, due, and return dates
- Fine records linked to loans, with paid status
- Reservations for books
- Book search
- User sign up and login, with passwords stored as hashes
- User home page, profile, and reservation view
- Separate admin and user entry points

## Built With
- PHP
- MySQL / MariaDB
- HTML, CSS

## Database
The database is named `library_db` and has 7 tables:
- `book`
- `bookcopy`
- `member`
- `loan`
- `fine`
- `reservation`
- `login`

Relationships are enforced with foreign keys (a copy belongs to a book, a loan links a member to a copy, a fine belongs to a loan, and a reservation links a member to a book).

`library_db.sql` contains the database structure only, with no real data.

## How to Run (XAMPP)
1. Install XAMPP and start **Apache** and **MySQL**.
2. Copy the `library_system` folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin` and import `library_db.sql`. It creates the `library_db` database automatically.
4. Check `db.php`: it should use `localhost`, user `root`, an empty password, and the database `library_db`. Update it if your MySQL settings are different.
5. Open `http://localhost/library_system/splash.php` in your browser.
6. Sign up for a new account to log in.

## Author
Jovine Kyla B. Calumba
BSIT Student, Cavite State University – Naic
